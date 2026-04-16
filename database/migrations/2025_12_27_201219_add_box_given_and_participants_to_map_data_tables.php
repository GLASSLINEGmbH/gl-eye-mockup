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
        Schema::table('customer_map_data', function (Blueprint $table) {
            $table->boolean('box_given')->default(false);
            $table->string('participants')->nullable();
        });

        Schema::table('lead_map_data', function (Blueprint $table) {
            $table->boolean('box_given')->default(false);
            $table->string('participants')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('customer_map_data', function (Blueprint $table) {
            $table->dropColumn(['box_given', 'participants']);
        });

        Schema::table('lead_map_data', function (Blueprint $table) {
            $table->dropColumn(['box_given', 'participants']);
        });
    }
};
