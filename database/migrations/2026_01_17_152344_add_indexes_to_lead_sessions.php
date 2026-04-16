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
        Schema::table('lead_sessions', function (Blueprint $table) {
            // Add primary key if missing
            // Note: If the table already has a primary key, remove this line
            // $table->primary('id');

            // Critical index for SUM subqueries
            $table->index('lead_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('lead_sessions', function (Blueprint $table) {
            $table->dropIndex(['lead_id']);
        });
    }
};
