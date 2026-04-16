<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Create pivot table if missing
        if (! Schema::hasTable('map_visit_participants')) {
            Schema::create('map_visit_participants', function (Blueprint $table) {
                $table->id();
                $table->foreignId('map_visit_id')->constrained('map_visits')->onDelete('cascade');
                $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
                $table->timestamps();

                $table->unique(['map_visit_id', 'user_id']);
            });
        }

        // 2. Add industry_id column if missing
        Schema::table('map_visits', function (Blueprint $table) {
            if (! Schema::hasColumn('map_visits', 'industry_id')) {
                $table->foreignId('industry_id')->nullable()->after('industry')->constrained('industries')->nullOnDelete();
            }
        });

        // 3. Migrate data
        // Migrate industry string to industry_id
        if (Schema::hasColumn('map_visits', 'industry')) {
            DB::table('map_visits')
                ->whereNotNull('industry')
                ->whereNull('industry_id')
                ->orderBy('id')
                ->chunk(100, function ($visits) {
                    foreach ($visits as $visit) {
                        $industryId = DB::table('industries')
                            ->where('name', $visit->industry)
                            ->value('id');

                        if ($industryId) {
                            DB::table('map_visits')
                                ->where('id', $visit->id)
                                ->update(['industry_id' => $industryId]);
                        }
                    }
                });
        }

        // Migrate participants JSON to pivot
        if (Schema::hasColumn('map_visits', 'participants')) {
            DB::table('map_visits')
                ->whereNotNull('participants')
                ->orderBy('id')
                ->chunk(100, function ($visits) {
                    foreach ($visits as $visit) {
                        $participantIds = json_decode($visit->participants, true);
                        if (is_array($participantIds)) {
                            foreach ($participantIds as $userId) {
                                // Check if user exists to avoid FK error
                                if (DB::table('users')->where('id', $userId)->exists()) {
                                    DB::table('map_visit_participants')->insertOrIgnore([
                                        'map_visit_id' => $visit->id,
                                        'user_id' => $userId,
                                        'created_at' => now(),
                                        'updated_at' => now(),
                                    ]);
                                }
                            }
                        }
                    }
                });
        }

        // 4. Drop old columns and rename notes
        Schema::table('map_visits', function (Blueprint $table) {
            if (Schema::hasColumn('map_visits', 'industry')) {
                $table->dropColumn('industry');
            }
            if (Schema::hasColumn('map_visits', 'participants')) {
                $table->dropColumn('participants');
            }
            if (Schema::hasColumn('map_visits', 'notes') && ! Schema::hasColumn('map_visits', 'protocol')) {
                $table->renameColumn('notes', 'protocol');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert schema changes roughly
        Schema::table('map_visits', function (Blueprint $table) {
            if (Schema::hasColumn('map_visits', 'protocol')) {
                $table->renameColumn('protocol', 'notes');
            }
            if (! Schema::hasColumn('map_visits', 'participants')) {
                $table->json('participants')->nullable();
            }
            if (! Schema::hasColumn('map_visits', 'industry')) {
                $table->string('industry')->nullable();
            }
        });

        // Restore data (basic attempt)
        if (Schema::hasTable('map_visit_participants')) {
            // ... restoration logic omitted for safety/complexity
        }

        Schema::table('map_visits', function (Blueprint $table) {
            if (Schema::hasColumn('map_visits', 'industry_id')) {
                $table->dropForeign(['industry_id']);
                $table->dropColumn('industry_id');
            }
        });

        Schema::dropIfExists('map_visit_participants');
    }
};
