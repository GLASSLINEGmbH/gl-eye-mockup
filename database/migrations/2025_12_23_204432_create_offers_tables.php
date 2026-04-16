<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Offer Templates
        Schema::create('offer_templates', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('locale', 8)->nullable();
            $table->foreignId('workspace_id')->nullable()->constrained('workspaces')->nullOnDelete();
            $table->boolean('active')->default(true);
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['workspace_id', 'active']);
            $table->index(['locale', 'active']);
        });

        Schema::create('offer_template_blocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('offer_template_id')->constrained('offer_templates')->cascadeOnDelete();
            $table->enum('type', ['text', 'image', 'table', 'legal', 'custom']);
            $table->json('content_json')->comment('Template block content');
            $table->integer('sort_order')->default(0);
            $table->boolean('active')->default(true);
            $table->timestamps();

            $table->index(['offer_template_id', 'sort_order']);
        });

        // Offer Steps
        Schema::create('offer_steps', function (Blueprint $table) {
            $table->id();
            $table->integer('step_number')->unique();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('icon')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        // Offers
        Schema::create('offers', function (Blueprint $table) {
            $table->id();

            // Context
            $table->foreignId('workspace_id')->nullable()->constrained('workspaces')->nullOnDelete();
            $table->foreignId('country_id')->constrained('countries');
            $table->foreignId('currency_id')->constrained('currencies');
            $table->foreignId('customer_id')->constrained('customers');
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->unsignedBigInteger('system_id')->nullable()->comment('System reference - FK will be added when systems table is created');
            $table->foreignId('price_list_id')->nullable()->constrained('price_lists')->nullOnDelete();
            $table->foreignId('template_id')->nullable()->constrained('offer_templates')->nullOnDelete();

            // Offer identification
            $table->string('offer_no')->unique();
            $table->string('title')->nullable();
            $table->enum('status', ['draft', 'sent', 'viewed', 'accepted', 'rejected', 'expired'])->default('draft');

            // Pricing totals
            $table->decimal('vat_rate', 5, 2)->default(0);
            $table->decimal('global_discount', 5, 2)->default(0)->comment('Global discount percentage');
            $table->decimal('subtotal', 12, 4)->default(0);
            $table->decimal('vat', 12, 4)->default(0);
            $table->decimal('total', 12, 4)->default(0);

            // Workflow
            $table->integer('current_step')->default(1)->comment('Current step (1=customer, 2=context, 3=items, 4=summary)');
            $table->timestamp('valid_until')->nullable();

            // Notes
            $table->text('notes')->nullable();

            // Terms (foreign keys to OfferTerms domain - will be created later)
            $table->unsignedBigInteger('payment_term_type_id')->nullable();
            $table->unsignedBigInteger('delivery_term_type_id')->nullable();
            $table->unsignedBigInteger('shipping_method_type_id')->nullable();
            $table->unsignedBigInteger('shipping_method_description_type_id')->nullable();

            // Additional data
            $table->json('contact_partner_ids')->nullable()->comment('Selected contact partner IDs');
            $table->json('system_configuration')->nullable()->comment('System configuration snapshot');

            // PDF confirmation
            $table->timestamp('pdf_preview_confirmed_at')->nullable();
            $table->foreignId('confirmed_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();

            $table->index(['customer_id', 'status']);
            $table->index(['user_id', 'status']);
            $table->index(['workspace_id', 'status']);
            $table->index(['country_id', 'status']);
            $table->index('offer_no');
            $table->index('valid_until');
            $table->index('current_step');
        });

        // Offer Items
        Schema::create('offer_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('offer_id')->constrained('offers')->cascadeOnDelete();
            $table->string('item_id')->nullable()->comment('Unique identifier for the item within the offer');

            // Product reference
            $table->foreignId('product_id')->nullable()->constrained('products')->nullOnDelete();
            $table->foreignId('product_variant_id')->nullable()->constrained('product_variants')->nullOnDelete();

            // Item details
            $table->string('name')->nullable();
            $table->decimal('quantity', 10, 3)->default(1);
            $table->string('uom')->nullable()->comment('Unit of measure');
            $table->decimal('unit_price', 12, 4)->default(0);
            $table->decimal('discount', 5, 2)->default(0)->comment('Discount percentage');

            // Variant-specific attributes
            $table->string('delivery_length')->nullable()->comment('Length in mm or dimensions');
            $table->json('variant_attributes')->nullable()->comment('Product variant attributes');

            // Pricing totals
            $table->decimal('price_net', 12, 4)->default(0);
            $table->decimal('discount_value', 12, 4)->default(0);
            $table->decimal('price_total_net', 12, 4)->default(0);

            $table->timestamps();

            $table->index(['offer_id', 'item_id']);
            $table->index(['offer_id', 'product_variant_id']);
            $table->index('product_variant_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('offer_items');
        Schema::dropIfExists('offers');
        Schema::dropIfExists('offer_steps');
        Schema::dropIfExists('offer_template_blocks');
        Schema::dropIfExists('offer_templates');
    }
};
