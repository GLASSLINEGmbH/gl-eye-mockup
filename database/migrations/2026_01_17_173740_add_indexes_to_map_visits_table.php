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
            // Index for date range queries (most common filter)
            $table->index('visited_at', 'idx_map_visits_visited_at');

            // Index for user filtering
            $table->index('user_id', 'idx_map_visits_user_id');

            // Composite index for polymorphic relationship queries
            $table->index(['visitable_type', 'visitable_id'], 'idx_map_visits_visitable');

            // Composite index for user + date range (common analytics query pattern)
            $table->index(['user_id', 'visited_at'], 'idx_map_visits_user_date');

            // Index for industry filtering
            $table->index('industry_id', 'idx_map_visits_industry_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('map_visits', function (Blueprint $table) {
            $table->dropIndex('idx_map_visits_visited_at');
            $table->dropIndex('idx_map_visits_user_id');
            $table->dropIndex('idx_map_visits_visitable');
            $table->dropIndex('idx_map_visits_user_date');
            $table->dropIndex('idx_map_visits_industry_id');
        });
    }
};
