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
        Schema::table('map_visits', function (Blueprint $table) {
            $table->timestamp('visited_until')->nullable()->after('visited_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('map_visits', function (Blueprint $table) {
            $table->dropColumn('visited_until');
        });
    }
};
