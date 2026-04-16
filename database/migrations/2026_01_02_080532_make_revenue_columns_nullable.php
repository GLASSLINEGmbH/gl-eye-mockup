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
        Schema::table('customer_yearly_revenues', function (Blueprint $table) {
            $table->decimal('revenue', 15, 2)->nullable()->change();
            $table->decimal('offer_volume', 15, 2)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('customer_yearly_revenues', function (Blueprint $table) {
            $table->decimal('revenue', 15, 2)->nullable(false)->change();
            $table->decimal('offer_volume', 15, 2)->nullable(false)->change();
        });
    }
};
