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
            $table->json('cached_colors')->nullable()->after('map_notes');
        });

        Schema::table('lead_map_data', function (Blueprint $table) {
            $table->json('cached_colors')->nullable()->after('notes');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('customer_map_data', function (Blueprint $table) {
            $table->dropColumn('cached_colors');
        });

        Schema::table('lead_map_data', function (Blueprint $table) {
            $table->dropColumn('cached_colors');
        });
    }
};
