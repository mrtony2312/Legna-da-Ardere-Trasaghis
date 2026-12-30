<?php

use App\Models\Product;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('products') || ! Schema::hasColumn('products', 'stock_quantity')) {
            return;
        }

        Product::query()->update([
            'stock_quantity' => Product::DEFAULT_STOCK_QUANTITY,
            'in_stock' => true,
            'availability_override' => null,
        ]);
    }

    public function down(): void
    {
        // Catalog stock is operational data; do not restore previous quantities.
    }
};
