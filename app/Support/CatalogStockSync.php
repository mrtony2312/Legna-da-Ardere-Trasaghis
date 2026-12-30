<?php

namespace App\Support;

use App\Models\Product;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;

class CatalogStockSync
{
    /**
     * @return array{restocked: int, output: string}
     */
    public function apply(): array
    {
        Artisan::call('migrate', ['--force' => true]);
        $output = trim(Artisan::output());

        $restocked = 0;
        if (Schema::hasColumn('products', 'stock_quantity')) {
            $restocked = Product::query()->update([
                'stock_quantity' => 40,
                'in_stock' => true,
            ]);
        }

        return [
            'restocked' => $restocked,
            'output' => $output,
        ];
    }
}
