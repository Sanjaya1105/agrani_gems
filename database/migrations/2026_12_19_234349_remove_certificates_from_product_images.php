<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('products')->whereNotNull('certificate_path')->whereNotNull('images')->orderBy('id')->chunkById(100, function ($products): void {
            foreach ($products as $product) {
                $images = json_decode($product->images, true);
                if (! is_array($images) || ! in_array($product->certificate_path, $images, true)) {
                    continue;
                }

                $images = array_values(array_filter($images, fn ($path) => $path !== $product->certificate_path));
                DB::table('products')->where('id', $product->id)->update(['images' => json_encode($images, JSON_THROW_ON_ERROR)]);
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Certificate paths should not be restored to product image galleries.
    }
};
