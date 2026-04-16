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
            $table->string('location_type')->nullable()->index()->after('longitude');
        });

        Schema::table('lead_map_data', function (Blueprint $table) {
            $table->string('location_type')->nullable()->index()->after('longitude');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('customer_map_data', function (Blueprint $table) {
            $table->dropColumn('location_type');
        });

        Schema::table('lead_map_data', function (Blueprint $table) {
            $table->dropColumn('location_type');
        });
    }
};
