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
        Schema::create('error_logs', function (Blueprint $table) {
            $table->id();

            // Error classification
            $table->string('severity', 20)->default('error');
            $table->string('status', 20)->default('new');

            // Error details
            $table->text('message');
            $table->string('exception_class', 255)->nullable();
            $table->string('file', 500)->nullable();
            $table->unsignedInteger('line')->nullable();
            $table->longText('stack_trace')->nullable();
            $table->json('context')->nullable();

            // Request context
            $table->string('url', 500)->nullable();
            $table->string('method', 10)->nullable();
            $table->text('user_agent')->nullable();
            $table->string('ip_address', 45)->nullable();

            // Relationships
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('workspace_id')->nullable()->constrained('workspaces')->nullOnDelete();

            // Resolution tracking
            $table->foreignId('resolved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('resolved_at')->nullable();
            $table->text('notes')->nullable();

            // Fingerprinting for grouping similar errors
            $table->string('fingerprint', 64);
            $table->unsignedInteger('occurrences')->default(1);
            $table->timestamp('last_occurrence_at');

            $table->timestamps();

            // Indexes for common queries
            $table->index('severity');
            $table->index('status');
            $table->index('user_id');
            $table->index('fingerprint');
            $table->index('created_at');
            $table->index('last_occurrence_at');
            $table->index(['status', 'severity']); // Composite for common filter
            $table->index(['status', 'created_at']); // Composite for dashboard queries
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('error_logs');
    }
};
