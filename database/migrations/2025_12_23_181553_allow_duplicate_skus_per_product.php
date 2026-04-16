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
        Schema::table('product_variants', function (Blueprint $table) {
            // Drop the constraint created in 2025_12_23_141525
            // Using the index name explicitly defined there
            try {
                $table->dropUnique('product_variants_sku_collection_unique');
            } catch (\Exception $e) {
                // Ignore if not exists (e.g. if previous migration failed partly)
            }

            // New constraint: Unique SKU per PRODUCT
            $table->unique(['sku', 'product_id'], 'product_variants_sku_product_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('product_variants', function (Blueprint $table) {
            try {
                $table->dropUnique('product_variants_sku_product_unique');
            } catch (\Exception $e) {
            }

            $table->unique(['sku', 'collection_id'], 'product_variants_sku_collection_unique');
        });
    }
};
