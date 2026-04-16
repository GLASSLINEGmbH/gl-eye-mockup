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
        Schema::create('terms_packages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workspace_id')->constrained('workspaces')->onDelete('cascade');
            $table->string('name');
            $table->text('description')->nullable();
            $table->foreignId('payment_term_type_id')->constrained('payment_term_types')->onDelete('restrict');
            $table->foreignId('delivery_term_type_id')->nullable()->constrained('delivery_term_types')->onDelete('set null');
            $table->foreignId('shipping_method_type_id')->nullable()->constrained('shipping_method_types')->onDelete('set null');
            $table->foreignId('shipping_method_description_type_id')->nullable()->constrained('shipping_method_description_types')->onDelete('set null');
            $table->boolean('is_default')->default(false);
            $table->timestamps();

            $table->index(['workspace_id', 'is_default']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('terms_packages');
    }
};
