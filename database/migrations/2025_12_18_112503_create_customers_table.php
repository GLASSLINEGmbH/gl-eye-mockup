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
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workspace_id')->constrained('workspaces')->onDelete('cascade');
            $table->foreignId('customer_type_id')->nullable()->constrained('customer_types')->onDelete('set null');
            $table->foreignId('industry_id')->nullable()->constrained('industries')->onDelete('set null');
            $table->foreignId('country_id')->nullable()->constrained('countries')->onDelete('set null');
            $table->unsignedBigInteger('lead_id')->nullable(); // TODO: Add foreign key when Leads module exists

            // Core contact information
            $table->string('email')->index();
            $table->string('name')->nullable();
            $table->string('company')->nullable();
            $table->string('salutation', 20)->nullable();

            // Contact details
            $table->string('phone')->nullable();
            $table->string('mobile')->nullable();
            $table->string('fax')->nullable();
            $table->string('website')->nullable();

            // Tax information
            $table->string('tax_number')->nullable();
            $table->string('vat_number')->nullable();
            $table->string('vat_id_number')->nullable();

            // Additional info
            $table->text('notes')->nullable();
            $table->text('message')->nullable();

            // Status
            $table->boolean('is_active')->default(true);
            $table->boolean('is_prospect')->default(false);
            $table->string('status', 20)->default('active');

            $table->timestamps();

            // Indexes
            $table->index('workspace_id');
            $table->index('status');
            $table->index(['workspace_id', 'status']);
            $table->unique(['email', 'workspace_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
