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
        Schema::table('import_logs', function (Blueprint $table) {
            // Change enum to string to allow flexible statuses like 'queued'
            $table->string('status')->default('running')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('import_logs', function (Blueprint $table) {
            // Revert back to enum if needed (though data might be lost/truncated if it contains 'queued')
            // Using DB::statement because reverting to enum with change() can be tricky
            // $table->enum('status', ['running', 'completed', 'failed'])->default('running')->change();
        });
    }
};
