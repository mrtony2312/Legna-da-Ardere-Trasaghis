<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Support\CatalogStockSync;
use Illuminate\Http\RedirectResponse;

class AdminCatalogSyncController extends Controller
{
    public function store(CatalogStockSync $sync): RedirectResponse
    {
        $result = $sync->apply();

        return redirect()
            ->route('admin.edit')
            ->with('success', 'Base mise à jour. '.$result['restocked'].' produits remis en stock ('.Product::DEFAULT_STOCK_QUANTITY.' unités).');
    }
}
