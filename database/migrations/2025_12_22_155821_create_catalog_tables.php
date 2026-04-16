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
        // Products
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('sku_prefix')->nullable();
            $table->text('description')->nullable();
            $table->string('product_type'); // railing_system, accessory, glass, etc.
            $table->string('main_image_path')->nullable();
            $table->boolean('active')->default(true);
            $table->boolean('featured')->default(false);
            $table->json('translations')->nullable(); // {locale: {name, description}}
            $table->timestamps();

            $table->index(['active', 'product_type']);
            $table->index('featured');
        });

        // Categories (flexible taxonomy)
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->foreignId('parent_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->string('type'); // system, component_type, material, surface_finish, application
            $table->text('description')->nullable();
            $table->string('icon')->nullable();
            $table->integer('sort')->default(0);
            $table->boolean('active')->default(true);
            $table->json('translations')->nullable();
            $table->timestamps();

            $table->index(['type', 'active']);
            $table->index('sort');
        });

        // Category-Product pivot (many-to-many)
        Schema::create('category_product', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('categories')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->boolean('is_primary')->default(false);
            $table->timestamps();

            $table->unique(['category_id', 'product_id']);
            $table->index('is_primary');
        });

        // Collections (marketing groupings)
        Schema::create('collections', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('type'); // system, seasonal, promotional, bundle
            $table->string('image_path')->nullable();
            $table->integer('sort')->default(0);
            $table->boolean('active')->default(true);
            $table->boolean('featured')->default(false);
            $table->timestamp('valid_from')->nullable();
            $table->timestamp('valid_until')->nullable();
            $table->json('translations')->nullable();
            $table->timestamps();

            $table->index(['type', 'active']);
            $table->index('featured');
        });

        // Collection-Product pivot (many-to-many)
        Schema::create('collection_product', function (Blueprint $table) {
            $table->id();
            $table->foreignId('collection_id')->constrained('collections')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->boolean('featured')->default(false);
            $table->integer('sort')->default(0);
            $table->timestamps();

            $table->unique(['collection_id', 'product_id']);
        });

        // Unit of Measures
        Schema::create('unit_of_measures', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique(); // stk, m, ve, m2
            $table->string('symbol');
            $table->decimal('conversion_factor', 10, 4)->default(1.0000);
            $table->boolean('active')->default(true);
            $table->json('translations')->nullable();
            $table->timestamps();
        });

        // Product Variants
        Schema::create('product_variants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->string('sku')->unique();
            $table->string('slug');
            $table->string('name')->nullable();
            $table->string('image_path')->nullable();
            $table->foreignId('uom_id')->constrained('unit_of_measures');
            $table->boolean('active')->default(true);
            $table->integer('sort')->default(0);
            // Physical properties
            $table->decimal('length', 10, 2)->nullable()->comment('Length in mm');
            $table->decimal('width', 10, 2)->nullable()->comment('Width in mm');
            $table->decimal('height', 10, 2)->nullable()->comment('Height in mm');
            $table->decimal('weight', 10, 2)->nullable()->comment('Weight in kg');
            $table->string('model_3d_path')->nullable();
            $table->json('model_3d_metadata')->nullable();
            $table->json('translations')->nullable();
            $table->timestamps();

            $table->index(['product_id', 'active']);
            $table->index('sku');
        });

        // Attributes (dynamic product properties)
        Schema::create('attributes', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique(); // delivery_length, height, material, etc.
            $table->string('name');
            $table->string('type'); // string, number, boolean, enum, range
            $table->string('unit')->nullable(); // mm, cm, m, kg, etc.
            $table->json('config_json')->nullable(); // Type-specific config (min/max/step/options)
            $table->json('validation_rules')->nullable(); // Validation logic
            $table->json('visibility_rules')->nullable(); // Conditional visibility
            $table->boolean('filterable')->default(true);
            $table->boolean('active')->default(true);
            $table->json('translations')->nullable();
            $table->timestamps();

            $table->index(['type', 'active']);
            $table->index('filterable');
        });

        // Attribute Options (predefined values for enum-type attributes)
        Schema::create('attribute_options', function (Blueprint $table) {
            $table->id();
            $table->foreignId('attribute_id')->constrained('attributes')->cascadeOnDelete();
            $table->string('value');
            $table->integer('sort_order')->default(0);
            $table->boolean('active')->default(true);
            $table->json('translations')->nullable(); // {locale: {label}}
            $table->timestamps();

            $table->unique(['attribute_id', 'value']);
            $table->index('sort_order');
        });

        // Category-Attribute pivot (available attributes per category)
        Schema::create('category_attributes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('categories')->cascadeOnDelete();
            $table->foreignId('attribute_id')->constrained('attributes')->cascadeOnDelete();
            $table->boolean('required')->default(false);
            $table->boolean('visible')->default(true);
            $table->string('default_value')->nullable();
            $table->timestamps();

            $table->unique(['category_id', 'attribute_id']);
        });

        // ProductVariant-AttributeOption pivot (selected attributes for variants)
        Schema::create('product_variant_attribute_options', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_variant_id')->constrained('product_variants')->cascadeOnDelete();
            $table->foreignId('attribute_id')->constrained('attributes')->cascadeOnDelete();
            $table->foreignId('attribute_option_id')->constrained('attribute_options')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['product_variant_id', 'attribute_id'], 'variant_attribute_unique');
        });

        // Product Images (polymorphic - for both products and variants)
        Schema::create('product_images', function (Blueprint $table) {
            $table->id();
            $table->morphs('imageable'); // imageable_type, imageable_id
            $table->string('type'); // main, gallery, 360_view, technical, thumbnail
            $table->string('path');
            $table->integer('sort')->default(0);
            $table->string('alt_text')->nullable();
            $table->json('metadata_json')->nullable(); // width, height, credits, etc.
            $table->timestamps();

            $table->index(['imageable_type', 'imageable_id', 'type']);
            $table->index('sort');
        });

        // Compatibility Rules (variant compatibility for offering system)
        Schema::create('compatibility_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('source_variant_id')->constrained('product_variants')->cascadeOnDelete();
            $table->foreignId('target_variant_id')->constrained('product_variants')->cascadeOnDelete();
            $table->string('type'); // compatible, incompatible, recommended, requires
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['source_variant_id', 'target_variant_id'], 'variant_compatibility_unique');
            $table->index('type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('compatibility_rules');
        Schema::dropIfExists('product_images');
        Schema::dropIfExists('product_variant_attribute_options');
        Schema::dropIfExists('category_attributes');
        Schema::dropIfExists('attribute_options');
        Schema::dropIfExists('attributes');
        Schema::dropIfExists('product_variants');
        Schema::dropIfExists('unit_of_measures');
        Schema::dropIfExists('collection_product');
        Schema::dropIfExists('collections');
        Schema::dropIfExists('category_product');
        Schema::dropIfExists('categories');
        Schema::dropIfExists('products');
    }
};
