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
        // Update obsolete visit types to 'other' to prevent errors when changing enum
        DB::table('map_visits')
            ->whereIn('visit_type', ['planner_architect', 'general_contractor', 'executor_trade'])
            ->update(['visit_type' => 'other']);

        Schema::table('map_visits', function (Blueprint $table) {
            if (! Schema::hasColumn('map_visits', 'protocol')) {
                $table->renameColumn('notes', 'protocol');
            }
            if (Schema::hasColumn('map_visits', 'participants')) {
                $table->dropColumn('participants'); // Remove if exists, as we move to pivot
            }
            if (! Schema::hasColumn('map_visits', 'industry_id')) {
                $table->foreignId('industry_id')->nullable()->constrained('industries')->nullOnDelete();
            }

            // Re-define enum with new allowed values
            $table->enum('visit_type', [
                'email',
                'telephone',
                'on_site_visit',
                'online_meeting',
                'other',
            ])->default('other')->change();

            if (Schema::hasColumn('map_visits', 'industry')) {
                $table->dropColumn('industry');
            }
        });

        if (! Schema::hasTable('map_visit_participants')) {
            Schema::create('map_visit_participants', function (Blueprint $table) {
                $table->id();
                $table->foreignId('map_visit_id')->constrained('map_visits')->onDelete('cascade');
                $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
                $table->timestamps();

                $table->unique(['map_visit_id', 'user_id']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('map_visit_participants');

        Schema::table('map_visits', function (Blueprint $table) {
            if (! Schema::hasColumn('map_visits', 'industry')) {
                $table->string('industry')->nullable();
            }

            // convert new types to 'other' before reverting enum
            DB::table('map_visits')
                ->whereNotIn('visit_type', ['planner_architect', 'general_contractor', 'executor_trade', 'other'])
                ->update(['visit_type' => 'other']);

            // Revert enum values
            $table->enum('visit_type', [
                'planner_architect',
                'general_contractor',
                'executor_trade',
                'other',
            ])->default('other')->change();

            if (Schema::hasColumn('map_visits', 'industry_id')) {
                $table->dropForeign(['industry_id']);
                $table->dropColumn('industry_id');
            }
            // We don't restore participants text column content as it was moved/dropped
            // But we can recreate the column
            if (! Schema::hasColumn('map_visits', 'participants')) {
                $table->text('participants')->nullable();
            }
            if (Schema::hasColumn('map_visits', 'protocol')) {
                $table->renameColumn('protocol', 'notes');
            }
        });
    }
};
