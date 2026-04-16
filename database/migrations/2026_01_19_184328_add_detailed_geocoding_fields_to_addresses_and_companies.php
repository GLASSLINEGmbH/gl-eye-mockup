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
        Schema::table('customer_addresses', function (Blueprint $table) {
            $table->string('place_id')->nullable()->index()->after('state');
            $table->string('formatted_address')->nullable()->after('place_id');
        });

        Schema::table('lead_companies', function (Blueprint $table) {
            $table->string('place_id')->nullable()->index()->after('state');
            $table->string('formatted_address')->nullable()->after('place_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('customer_addresses', function (Blueprint $table) {
            $table->dropColumn(['place_id', 'formatted_address']);
        });

        Schema::table('lead_companies', function (Blueprint $table) {
            $table->dropColumn(['place_id', 'formatted_address']);
        });
    }
};
