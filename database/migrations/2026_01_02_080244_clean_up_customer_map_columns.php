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
        Schema::table('customers', function (Blueprint $table) {
            // Drop columns if they exist to avoid duplication with customer_map_data
            if (Schema::hasColumn('customers', 'latitude')) {
                $table->dropColumn('latitude');
            }
            if (Schema::hasColumn('customers', 'longitude')) {
                $table->dropColumn('longitude');
            }
        });

        // Also cleanup leads if they have them
        Schema::table('leads', function (Blueprint $table) {
            if (Schema::hasColumn('leads', 'latitude')) {
                $table->dropColumn('latitude');
            }
            if (Schema::hasColumn('leads', 'longitude')) {
                $table->dropColumn('longitude');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
        });

        Schema::table('leads', function (Blueprint $table) {
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
        });
    }
};
