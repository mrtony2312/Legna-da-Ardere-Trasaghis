<?php

use App\Support\PublishedDeliveryCopy;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('products')->orderBy('id')->each(function (object $product): void {
            $updated = PublishedDeliveryCopy::replaceUnverifiedClaims($product->description);

            if ($updated === (string) $product->description) {
                return;
            }

            DB::table('products')->where('id', $product->id)->update([
                'description' => $updated,
                'updated_at' => now(),
            ]);
        });
    }

    public function down(): void
    {
        // The previous carrier promises were not verified and are not restored.
    }
};
