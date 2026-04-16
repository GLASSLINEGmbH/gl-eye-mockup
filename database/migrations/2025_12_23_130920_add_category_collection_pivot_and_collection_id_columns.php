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
        // Create category_collection pivot table for many-to-many relationship
        Schema::create('category_collection', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('categories')->cascadeOnDelete();
            $table->foreignId('collection_id')->constrained('collections')->cascadeOnDelete();
            $table->integer('sort')->default(0);
            $table->timestamps();

            $table->unique(['category_id', 'collection_id']);
            $table->index('collection_id');
        });

        // Add collection_id to products table (nullable - for system-specific products)
        Schema::table('products', function (Blueprint $table) {
            $table->foreignId('collection_id')->nullable()->after('slug')->constrained('collections')->nullOnDelete();
            $table->index('collection_id');
        });

        // Add collection_id to product_variants table (nullable - denormalized for fast queries)
        Schema::table('product_variants', function (Blueprint $table) {
            $table->foreignId('collection_id')->nullable()->after('product_id')->constrained('collections')->nullOnDelete();
            $table->index('collection_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('product_variants', function (Blueprint $table) {
            $table->dropForeign(['collection_id']);
            $table->dropColumn('collection_id');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropForeign(['collection_id']);
            $table->dropColumn('collection_id');
        });

        Schema::dropIfExists('category_collection');
    }
};
