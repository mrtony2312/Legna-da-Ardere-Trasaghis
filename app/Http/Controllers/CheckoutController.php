<?php

namespace App\Http\Controllers;

use App\Mail\NewOrderAdminNotification;
use App\Mail\OrderConfirmation;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\File;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function index(): View|RedirectResponse
    {
        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart')->with('error', 'Il tuo carrello è vuoto.');
        }

        $products = Product::query()->whereIn('id', array_keys($cart))->get()->keyBy('id');

        if ($products->isEmpty()) {
            session()->forget('cart');

            return redirect()->route('cart')->with('error', 'Il tuo carrello è vuoto.');
        }

        $total = $this->cartTotal($cart, $products);

        return view('checkout', compact('cart', 'products', 'total'));
    }

    public function store(Request $request): RedirectResponse
    {
        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart')->with('error', 'Il tuo carrello è vuoto.');
        }

        $provinceCodes = array_keys(config('billing.provinces', []));

        $data = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'first_name' => ['required', 'string', 'max:120'],
            'last_name' => ['required', 'string', 'max:120'],
            'company' => ['nullable', 'string', 'max:255'],
            'country' => ['required', 'string', Rule::in(array_keys(config('billing.countries', [])))],
            'address' => ['required', 'string', 'max:255'],
            'address_2' => ['nullable', 'string', 'max:255'],
            'postal_code' => ['required', 'string', 'max:20'],
            'city' => ['required', 'string', 'max:255'],
            'state' => ['nullable', 'string', Rule::in($provinceCodes)],
            'phone' => ['nullable', 'string', 'max:50'],
            'payment_method' => ['required', Rule::in(['bonifico'])],
            'add_note' => ['nullable'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $products = Product::query()->whereIn('id', array_keys($cart))->get()->keyBy('id');
        $stockError = $this->cartStockError($cart, $products);

        if ($stockError !== null) {
            return back()->withInput()->with('error', $stockError);
        }

        $total = $this->cartTotal($cart, $products);

        try {
            $order = DB::transaction(function () use ($data, $cart, $total) {
                $products = Product::query()
                    ->whereIn('id', array_keys($cart))
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                $stockError = $this->cartStockError($cart, $products);
                if ($stockError !== null) {
                    throw new \DomainException($stockError);
                }

                $fullName = trim($data['first_name'].' '.$data['last_name']);

                do {
                    $reference = (string) random_int(10000, 99999);
                } while (Order::where('reference', $reference)->exists());

                $order = Order::create([
                    'user_id' => Auth::id(),
                    'reference' => $reference,
                    'name' => $fullName,
                    'first_name' => $data['first_name'],
                    'last_name' => $data['last_name'],
                    'company' => $data['company'] ?? null,
                    'email' => $data['email'],
                    'phone' => $data['phone'] ?? null,
                    'country' => $data['country'],
                    'address' => $data['address'],
                    'address_2' => $data['address_2'] ?? null,
                    'city' => $data['city'],
                    'state' => $data['state'] ?? null,
                    'postal_code' => $data['postal_code'],
                    'notes' => ! empty($data['add_note']) ? ($data['notes'] ?? null) : null,
                    'payment_method' => $data['payment_method'],
                    'total' => $total,
                    'status' => 'pending',
                ]);

                foreach ($cart as $productId => $qty) {
                    $product = $products->get((int) $productId) ?? $products->get($productId);
                    if (! $product) {
                        continue;
                    }

                    $quantity = max(1, (int) $qty);

                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'quantity' => $quantity,
                        'unit_price' => $product->price,
                    ]);

                    if (! $product->reserveStock($quantity)) {
                        throw new \DomainException('Un articolo del carrello non è più disponibile nella quantità richiesta.');
                    }
                }

                return $order;
            });
        } catch (\DomainException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        } catch (\Throwable $e) {
            report($e);

            return back()->withInput()->with('error', 'Impossibile completare l’ordine. Riprova tra poco.');
        }

        $order->load('items');
        session()->forget('cart');
        $this->rememberCheckoutOrder($order);
        $this->sendOrderMails($order);

        return redirect()->route('checkout.success', $order);
    }

    public function success(Order $order): View
    {
        $order->load('items');

        return view('checkout-success', [
            'order' => $order,
            'canUploadProof' => $this->canUploadPaymentProof($order),
        ]);
    }

    public function uploadProof(Request $request, Order $order): RedirectResponse
    {
        if (! $this->canUploadPaymentProof($order)) {
            abort(403);
        }

        $request->validate([
            'payment_proof' => [
                'required',
                File::types(['pdf', 'jpg', 'jpeg', 'png', 'webp'])->max(8 * 1024),
            ],
        ], [
            'payment_proof.required' => 'Carica la ricevuta del bonifico in PDF o come foto.',
        ]);

        $file = $request->file('payment_proof');
        $path = $file->store('payment-proofs/'.$order->id, 'local');

        $order->update([
            'payment_proof_path' => $path,
            'payment_proof_original_name' => $file->getClientOriginalName(),
            'payment_proof_uploaded_at' => now(),
            'status' => 'processing',
        ]);

        $this->sendOrderMails($order->fresh(['items']));

        return redirect()
            ->route('checkout.success', $order)
            ->with('success', 'Grazie. Abbiamo ricevuto la prova del bonifico e ti abbiamo inviato una conferma via e-mail.');
    }

    /**
     * @param  array<int|string, mixed>  $cart
     * @param  Collection<int|string, Product>  $products
     */
    private function cartStockError(array $cart, $products): ?string
    {
        foreach ($cart as $productId => $qty) {
            $product = $products->get((int) $productId) ?? $products->get($productId);
            $quantity = max(1, (int) $qty);

            if (! $product || ! $product->isAvailable()) {
                return 'Un articolo del carrello non è più disponibile nella quantità richiesta.';
            }
        }

        return null;
    }

    /**
     * @param  array<int|string, mixed>  $cart
     * @param  Collection<int|string, Product>  $products
     */
    private function cartTotal(array $cart, $products): float
    {
        $total = 0.0;

        foreach ($cart as $productId => $qty) {
            $product = $products->get((int) $productId) ?? $products->get($productId);
            if (! $product) {
                continue;
            }

            $total += ((float) $product->price) * max(1, (int) $qty);
        }

        return round($total, 2);
    }

    private function rememberCheckoutOrder(Order $order): void
    {
        $ids = session('checkout_order_ids', []);
        $ids[] = $order->id;
        session(['checkout_order_ids' => array_values(array_unique(array_map('intval', $ids)))]);
    }

    private function canUploadPaymentProof(Order $order): bool
    {
        if ($order->hasPaymentProof()) {
            return false;
        }

        $ids = array_map('intval', session('checkout_order_ids', []));

        return in_array((int) $order->id, $ids, true);
    }

    private function sendOrderMails(Order $order): void
    {
        try {
            $adminAddress = config('mail.admin_address');
            if ($adminAddress) {
                Mail::to($adminAddress)->send(new NewOrderAdminNotification($order));
            }
            Mail::to($order->email)->send(new OrderConfirmation($order));
        } catch (\Throwable $e) {
            report($e);
        }
    }
}
