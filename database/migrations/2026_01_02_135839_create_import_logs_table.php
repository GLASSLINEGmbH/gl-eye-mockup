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
        Schema::create('import_logs', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // e.g. "SalesViewer Import 01.01.2025 - 31.12.2025"
            $table->enum('status', ['running', 'completed', 'failed'])->default('running');
            $table->string('type')->default('salesviewer'); // for future: other import types
            $table->integer('total_items')->nullable(); // estimated total sessions
            $table->integer('processed_items')->default(0); // sessions imported so far
            $table->integer('errors')->default(0);
            $table->timestamp('started_at');
            $table->timestamp('completed_at')->nullable();
            $table->json('metadata')->nullable(); // date_from, date_to, mode, etc.
            $table->timestamps();

            $table->index('status');
            $table->index('started_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('import_logs');
    }
};
