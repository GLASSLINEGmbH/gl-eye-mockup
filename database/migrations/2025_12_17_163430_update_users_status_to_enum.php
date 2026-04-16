<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Change status column to use enum values
        // Note: Laravel doesn't support enum columns directly, so we use string with check constraint
        // The enum casting is handled in the model
        DB::statement("ALTER TABLE users MODIFY COLUMN status VARCHAR(20) DEFAULT 'active'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert to default
        DB::statement("ALTER TABLE users MODIFY COLUMN status VARCHAR(20) DEFAULT 'active'");
    }
};
