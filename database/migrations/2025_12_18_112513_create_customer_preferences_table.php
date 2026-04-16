<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customer_preferences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->unique()->constrained('customers')->onDelete('cascade');
            $table->string('payment_type')->nullable();
            $table->foreignId('payment_term_type_id')->nullable();
            $table->foreignId('delivery_term_type_id')->nullable();
            $table->foreignId('shipping_method_type_id')->nullable();
            $table->foreignId('shipping_method_description_type_id')->nullable();
            $table->string('preferred_contact_method', 20)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customer_preferences');
    }
};
