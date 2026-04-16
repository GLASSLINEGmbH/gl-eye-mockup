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
            $table->boolean('is_external')->default(false)->after('visit_type')
                ->comment('True if visit was created by External Sales Rep');
            $table->index('is_external');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('map_visits', function (Blueprint $table) {
            $table->dropIndex(['is_external']);
            $table->dropColumn('is_external');
        });
    }
};
