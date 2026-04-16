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
        Schema::table('map_visits', function (Blueprint $table) {
            // Add external_participants field
            $table->text('external_participants')->nullable();

            // Add new box_types JSON column
            $table->json('box_types')->nullable()->after('box_type');
        });

        // Migrate existing single box_type values to array format
        DB::table('map_visits')
            ->whereNotNull('box_type')
            ->get()
            ->each(function ($visit) {
                DB::table('map_visits')
                    ->where('id', $visit->id)
                    ->update(['box_types' => json_encode([$visit->box_type])]);
            });

        // Drop old box_type column
        Schema::table('map_visits', function (Blueprint $table) {
            $table->dropColumn('box_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('map_visits', function (Blueprint $table) {
            // Restore box_type column
            $table->string('box_type')->nullable()->after('box_given');
        });

        // Migrate box_types array back to single box_type (take first element)
        DB::table('map_visits')
            ->whereNotNull('box_types')
            ->get()
            ->each(function ($visit) {
                $boxTypes = json_decode($visit->box_types, true);
                if (is_array($boxTypes) && count($boxTypes) > 0) {
                    DB::table('map_visits')
                        ->where('id', $visit->id)
                        ->update(['box_type' => $boxTypes[0]]);
                }
            });

        Schema::table('map_visits', function (Blueprint $table) {
            // Drop new columns
            $table->dropColumn(['external_participants', 'box_types']);
        });
    }
};
