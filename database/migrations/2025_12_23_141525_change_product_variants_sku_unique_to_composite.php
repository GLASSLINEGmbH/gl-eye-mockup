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
            // First add collection_id column if not exists
            if (! Schema::hasColumn('product_variants', 'collection_id')) {
                $table->foreignId('collection_id')->nullable()->after('product_id')->constrained('collections')->nullOnDelete();
            }

            // Drop the unique constraint on sku alone
            $table->dropUnique(['sku']);

            // Add composite unique on sku + collection_id
            // This allows the same SKU in different collections
            $table->unique(['sku', 'collection_id'], 'product_variants_sku_collection_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('product_variants', function (Blueprint $table) {
            $table->dropUnique('product_variants_sku_collection_unique');
            $table->unique('sku');
        });
    }
};
