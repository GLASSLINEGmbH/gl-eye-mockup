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
        Schema::table('customer_map_data', function (Blueprint $table) {
            $table->json('viewport')->nullable()->after('location_type');
            $table->boolean('partial_match')->default(false)->after('viewport');
        });

        Schema::table('lead_map_data', function (Blueprint $table) {
            $table->json('viewport')->nullable()->after('location_type');
            $table->boolean('partial_match')->default(false)->after('viewport');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('customer_map_data', function (Blueprint $table) {
            $table->dropColumn(['viewport', 'partial_match']);
        });

        Schema::table('lead_map_data', function (Blueprint $table) {
            $table->dropColumn(['viewport', 'partial_match']);
        });
    }
};
