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
            // First drop existing foreign key so we can modify the column
            $table->dropForeign(['country_id']);

            // Modify column to be non-nullable
            $table->unsignedBigInteger('country_id')->nullable(false)->change();

            // Re-add foreign key constraint with cascade (or restrict/no action, usually strict relation implies cascade or restrict)
            /*
               The user said "always assigned to the country/workspace".
               If country is deleted, what happens? Ideally countries aren't deleted.
               We'll stick to simple constraint for now.
            */
            $table->foreign('country_id')->references('id')->on('countries')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->dropForeign(['country_id']);
            $table->unsignedBigInteger('country_id')->nullable()->change();
            $table->foreign('country_id')->references('id')->on('countries')->onDelete('set null');
        });
    }
};
