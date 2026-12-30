<?php

namespace App\Models;

use Database\Factories\OrderFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Support\Facades\Storage;

class Order extends Model
{
    /** @use HasFactory<OrderFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id', 'reference', 'name', 'first_name', 'last_name', 'company',
        'email', 'phone', 'country', 'address', 'address_2', 'city', 'state',
        'postal_code', 'notes', 'payment_method', 'total', 'status',
        'payment_proof_path', 'payment_proof_original_name', 'payment_proof_uploaded_at',
    ];

    protected $casts = [
        'total' => 'decimal:2',
        'payment_proof_uploaded_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function countryName(): string
    {
        $countries = config('billing.countries', []);

        return $countries[$this->country] ?? (string) $this->country;
    }

    public function provinceName(): ?string
    {
        if ($this->state === null || $this->state === '') {
            return null;
        }

        $provinces = config('billing.provinces', []);

        return $provinces[$this->state] ?? $this->state;
    }

    public function paymentLabel(): string
    {
        $methods = config('billing.payment_methods', []);

        return $methods[$this->payment_method] ?? ucfirst((string) $this->payment_method);
    }

    public function statusLabel(): string
    {
        $statuses = config('billing.statuses', []);

        return $statuses[$this->status] ?? ucfirst((string) $this->status);
    }

    public function isBankTransfer(): bool
    {
        return in_array($this->payment_method, ['bonifico', 'vorkasse'], true);
    }

    public function hasPaymentProof(): bool
    {
        return filled($this->payment_proof_path);
    }

    public function paymentProofIsImage(): bool
    {
        $mime = $this->paymentProofMime();

        return is_string($mime) && str_starts_with($mime, 'image/');
    }

    public function paymentProofIsPdf(): bool
    {
        return $this->paymentProofMime() === 'application/pdf';
    }

    public function paymentProofMime(): ?string
    {
        if (! $this->hasPaymentProof()) {
            return null;
        }

        $stored = Storage::disk('local')->mimeType((string) $this->payment_proof_path);

        return is_string($stored) && $stored !== '' ? $stored : null;
    }

    public function paymentProofAttachment(): ?Attachment
    {
        if (! $this->hasPaymentProof()) {
            return null;
        }

        $name = $this->payment_proof_original_name ?: basename((string) $this->payment_proof_path);

        return Attachment::fromStorageDisk('local', $this->payment_proof_path)
            ->as($name);
    }
}
