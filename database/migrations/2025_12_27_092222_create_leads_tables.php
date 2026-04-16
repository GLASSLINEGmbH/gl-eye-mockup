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
        // 1. Lead Sources (SalesViewer, Brevo, Website, etc.)
        Schema::create('lead_sources', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('identifier')->unique();
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        // 2. Lead Companies (Normalized company data)
        Schema::create('lead_companies', function (Blueprint $table) {
            $table->id();
            $table->string('fingerprint')->unique(); // Unique implies index
            $table->string('name');
            $table->string('street')->nullable();
            $table->string('city')->nullable();
            $table->string('zip')->nullable();
            $table->string('state')->nullable();
            $table->string('state_code', 10)->nullable();
            $table->string('country')->nullable();
            $table->string('country_code', 2)->nullable(); // DE
            $table->string('country_code3', 3)->nullable(); // DEU
            $table->string('phone_code', 10)->nullable();
            $table->string('website')->nullable();
            $table->string('sector')->nullable();
            $table->text('intro')->nullable();
            $table->text('xing_url')->nullable();
            $table->text('linkedin_url')->nullable();
            $table->text('card_url')->nullable();

            // Relationship flags
            $table->boolean('is_customer')->default(false)->index();
            $table->boolean('is_favorite')->default(false);
            $table->boolean('is_competitor')->default(false);

            // Link to existing customer if matched
            $table->foreignId('matched_customer_id')->nullable()->constrained('customers')->nullOnDelete();

            $table->text('notes')->nullable();
            $table->timestamps();

            // Indexes for performance
            $table->index(['country_code', 'city']);
            // is_customer is already indexed above
        });

        // 3. Leads (Core lead information - simplified!)
        Schema::create('leads', function (Blueprint $table) {
            $table->id();

            // Multi-tenancy
            $table->foreignId('workspace_id')->constrained()->cascadeOnDelete();

            // Source and Company relationships
            $table->foreignId('lead_source_id')->nullable()->constrained('lead_sources')->nullOnDelete();
            $table->foreignId('company_id')->constrained('lead_companies')->cascadeOnDelete();

            // Contact Information (person-specific)
            $table->string('contact_name')->nullable();
            $table->string('contact_email')->nullable()->index();
            $table->string('contact_phone', 50)->nullable();

            // Status and Priority
            $table->enum('status', ['new', 'in_progress', 'interested', 'converted', 'no_interest'])->default('new')->index();
            $table->enum('priority', ['low', 'medium', 'high', 'very_high'])->default('medium')->index();

            // Blocking
            $table->boolean('is_blocked')->default(false)->index();
            $table->text('block_reason')->nullable();

            // Assignment
            $table->foreignId('assigned_to_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('assigned_at')->nullable();
            $table->timestamp('first_contacted_at')->nullable();

            // Conversion
            $table->boolean('is_converted')->default(false)->index();
            $table->boolean('manually_created')->default(false);

            // Import tracking
            $table->timestamp('imported_at')->nullable();

            $table->timestamps();

            // Composite indexes for common queries
            $table->index(['workspace_id', 'status']);
            $table->index(['workspace_id', 'assigned_to_user_id']);
            $table->index(['company_id', 'status']);
        });

        // 4. Lead Sessions (Tracking data from SalesViewer, etc.)
        Schema::create('lead_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lead_id')->constrained()->cascadeOnDelete();

            // Session identifiers
            $table->string('session_guid')->nullable()->unique();

            // Session timing
            $table->timestamp('started_at')->nullable();
            $table->timestamp('last_activity_at')->nullable()->index();
            $table->integer('duration_seconds')->nullable();

            // Session metadata
            $table->string('language', 10)->nullable();
            $table->text('video_url')->nullable();

            // Referer information
            $table->text('referer_url')->nullable();
            $table->string('referer_medium')->nullable();
            $table->string('referer_source')->nullable();
            $table->string('referer_term')->nullable();

            // Campaign tracking
            $table->boolean('campaign')->default(false);
            $table->boolean('offline_campaign')->default(false);

            // Clicks/interactions
            $table->integer('clicks')->default(0);

            // Raw data for debugging (full original API response)
            $table->json('raw_data')->nullable();

            $table->timestamps();

            $table->index(['lead_id', 'started_at']);
        });

        // 5. Lead Visits (Individual page visits within sessions)
        Schema::create('lead_visits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('session_id')->constrained('lead_sessions')->cascadeOnDelete();

            $table->text('url');
            $table->string('page_title')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('ended_at')->nullable();
            $table->integer('duration_seconds')->nullable();

            $table->timestamps();

            $table->index(['session_id', 'started_at']);
        });

        // 6. Lead Map Data (Geographic/map features - optional)
        Schema::create('lead_map_data', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lead_id')->unique()->constrained()->cascadeOnDelete();

            $table->boolean('visited')->default(false);
            $table->timestamp('last_visited_at')->nullable();
            $table->enum('shape', ['circle', 'triangle', 'square'])->default('circle');
            $table->timestamp('shape_changed_at')->nullable();
            $table->text('notes')->nullable();

            $table->timestamps();
        });

        // 7. Lead Activities (tracking actions/changes)
        Schema::create('lead_activities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lead_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();

            // Activity details
            $table->string('type'); // status_change, priority_change, assignment, note, call, email, etc.
            $table->string('activity_type')->nullable();
            $table->string('old_value')->nullable();
            $table->string('new_value')->nullable();
            $table->longText('content')->nullable();
            $table->json('metadata')->nullable();

            $table->timestamps();

            $table->index(['lead_id', 'created_at']);
            $table->index(['user_id', 'created_at']);
        });

        // 8. Lead Notes
        Schema::create('lead_notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lead_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->text('note');
            $table->timestamps();

            $table->index(['lead_id', 'created_at']);
        });

        // 9. Lead Files
        Schema::create('lead_files', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lead_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title')->nullable();
            $table->string('filename');
            $table->string('path');
            $table->string('mime_type')->nullable();
            $table->integer('size')->nullable(); // in bytes
            $table->timestamps();

            // lead_id index handled by foreignId
        });

        // 10. Lead Interactions (simple tracking)
        Schema::create('lead_interactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lead_id')->unique()->constrained()->cascadeOnDelete();
            $table->boolean('called')->default(false);
            $table->boolean('emailed')->default(false);
            $table->timestamp('last_called_at')->nullable();
            $table->timestamp('last_emailed_at')->nullable();
            $table->timestamps();
        });

        // 11. Lead-User Assignment (Pivot table for multi-user assignment)
        Schema::create('lead_user', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lead_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('assigned_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['lead_id', 'user_id']);
            $table->index('user_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lead_user');
        Schema::dropIfExists('lead_interactions');
        Schema::dropIfExists('lead_files');
        Schema::dropIfExists('lead_notes');
        Schema::dropIfExists('lead_activities');
        Schema::dropIfExists('lead_map_data');
        Schema::dropIfExists('lead_visits');
        Schema::dropIfExists('lead_sessions');
        Schema::dropIfExists('leads');
        Schema::dropIfExists('lead_companies');
        Schema::dropIfExists('lead_sources');
    }
};
