<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('product_code')->nullable();
            $table->string('subcategory')->nullable();
            $table->decimal('weight_carats', 10, 3)->nullable();
            $table->string('certificate_path')->nullable();
            $table->string('video_url', 2048)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['product_code', 'subcategory', 'weight_carats', 'certificate_path', 'video_url']);
        });
    }
};
