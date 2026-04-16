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
        Schema::table('lead_visits', function (Blueprint $table) {
            $table->text('referer_url')->nullable()->after('page_title');
            $table->string('referer_medium')->nullable()->after('referer_url');
            $table->string('referer_source')->nullable()->after('referer_medium');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('lead_visits', function (Blueprint $table) {
            //
        });
    }
};
