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
        Schema::table('customer_preferences', function (Blueprint $table) {
            // Drop columns (no foreign keys exist)
            $table->dropColumn([
                'payment_term_type_id',
                'delivery_term_type_id',
                'shipping_method_type_id',
                'shipping_method_description_type_id',
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('customer_preferences', function (Blueprint $table) {
            // Restore columns
            $table->unsignedBigInteger('payment_term_type_id')->nullable();
            $table->unsignedBigInteger('delivery_term_type_id')->nullable();
            $table->unsignedBigInteger('shipping_method_type_id')->nullable();
            $table->unsignedBigInteger('shipping_method_description_type_id')->nullable();
        });
    }
};
