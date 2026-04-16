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
            $table->boolean('map_visited')->default(false)->after('email');
            $table->timestamp('map_last_visited_at')->nullable()->after('map_visited');
            $table->enum('map_shape', ['circle', 'triangle', 'square'])->default('circle')->after('map_last_visited_at');
            $table->text('map_notes')->nullable()->after('map_shape');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->dropColumn(['map_visited', 'map_last_visited_at', 'map_shape', 'map_notes']);
        });
    }
};
