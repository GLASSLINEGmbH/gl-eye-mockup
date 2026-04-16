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
        Schema::table('prices', function (Blueprint $table) {
            $table->decimal('minimum_price', 12, 4)->nullable()->after('amount');
        });

        Schema::table('custom_products', function (Blueprint $table) {
            $table->decimal('minimum_price', 12, 4)->nullable()->after('unit_price');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('prices', function (Blueprint $table) {
            $table->dropColumn('minimum_price');
        });

        Schema::table('custom_products', function (Blueprint $table) {
            $table->dropColumn('minimum_price');
        });
    }
};
