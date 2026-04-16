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
        Schema::create('customer_yearly_revenues', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained('customers')->cascadeOnDelete();
            $table->integer('year');
            $table->decimal('revenue', 15, 2)->default(0);
            $table->decimal('offer_volume', 15, 2)->nullable();
            $table->string('currency_code', 3)->nullable();
            $table->timestamps();

            $table->index(['customer_id', 'year']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customer_yearly_revenues');
    }
};
