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
            // Drop the unique constraint on slug alone
            $table->dropUnique(['slug']);

            // Add composite unique on slug + collection_id
            // This allows the same slug in different collections
            $table->unique(['slug', 'collection_id'], 'products_slug_collection_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropUnique('products_slug_collection_unique');
            $table->unique('slug');
        });
    }
};
