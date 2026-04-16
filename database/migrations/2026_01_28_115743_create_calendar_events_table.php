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
        Schema::create('calendar_events', function (Blueprint $table) {
            $table->id();
            $table->string('title', 255);
            $table->text('description')->nullable();
            $table->string('location', 255)->nullable();
            $table->dateTime('starts_at');
            $table->dateTime('ends_at');
            $table->boolean('all_day')->default(false);
            $table->string('color', 7)->nullable(); // Hex color
            $table->string('status', 20)->default('pending'); // pending, confirmed, cancelled
            $table->string('event_type', 20)->default('other'); // visit, meeting, call, other
            $table->string('custom_type_label', 100)->nullable(); // For "other" type
            $table->string('source_type', 50)->default('manual'); // manual, visit_auto
            $table->unsignedBigInteger('source_id')->nullable(); // Link to source (e.g., map_visit)
            $table->string('recurrence_pattern', 20)->default('none'); // none, daily, weekly, monthly, yearly
            $table->date('recurrence_end_date')->nullable();
            $table->foreignId('parent_event_id')
                ->nullable()
                ->constrained('calendar_events')
                ->nullOnDelete();
            $table->foreignId('created_by')
                ->constrained('users')
                ->cascadeOnDelete();
            $table->foreignId('workspace_id')
                ->constrained('workspaces')
                ->cascadeOnDelete();
            $table->timestamps();

            // Indexes for common queries
            $table->index(['workspace_id', 'starts_at']);
            $table->index(['created_by']);
            $table->index(['source_type', 'source_id']);
            $table->index(['starts_at', 'ends_at']);
        });

        Schema::create('calendar_event_participants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('calendar_event_id')
                ->constrained('calendar_events')
                ->cascadeOnDelete();
            $table->string('participant_type', 100); // User, Customer, Lead class
            $table->unsignedBigInteger('participant_id');
            $table->string('role', 20)->default('other'); // organizer, lead, customer, other
            $table->string('status', 20)->default('pending'); // pending, accepted, declined
            $table->timestamps();

            // Polymorphic index with explicit short name
            $table->index(['participant_type', 'participant_id'], 'cep_participant_idx');
            // Unique constraint to prevent duplicate participants
            $table->unique(['calendar_event_id', 'participant_type', 'participant_id'], 'unique_event_participant');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('calendar_event_participants');
        Schema::dropIfExists('calendar_events');
    }
};
