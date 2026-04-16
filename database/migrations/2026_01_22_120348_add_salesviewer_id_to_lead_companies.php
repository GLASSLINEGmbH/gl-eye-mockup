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
        Schema::table('lead_companies', function (Blueprint $table) {
            // Add SalesViewer ID column (primary deduplication key)
            $table->string('salesviewer_id')->nullable()->after('id');

            // Add additional company data columns
            $table->string('phone')->nullable()->after('website');
            $table->string('email')->nullable()->after('phone');
            $table->text('description')->nullable()->after('intro');

            // CRITICAL: Unique constraint prevents race conditions in queue imports
            // This ensures no two companies can have the same SalesViewer ID
            $table->unique('salesviewer_id', 'lead_companies_salesviewer_id_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('lead_companies', function (Blueprint $table) {
            // Drop unique constraint first
            $table->dropUnique('lead_companies_salesviewer_id_unique');

            // Drop columns
            $table->dropColumn(['salesviewer_id', 'phone', 'email', 'description']);
        });
    }
};
