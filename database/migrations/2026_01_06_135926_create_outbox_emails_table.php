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
        Schema::create('outbox_emails', function (Blueprint $table) {
            $table->id();
            $table->string('to_email');
            $table->string('to_name')->nullable();
            $table->string('subject');
            $table->text('body_text')->nullable();
            $table->longText('body_html')->nullable();
            $table->string('status')->default('pending'); // pending, sent, failed
            $table->string('provider')->nullable();
            $table->string('provider_message_id')->nullable();

            // Polymorphic relation (e.g., Offer, Invoice)
            $table->string('related_type')->nullable();
            $table->unsignedBigInteger('related_id')->nullable();
            $table->index(['related_type', 'related_id']);

            $table->json('attachments_json')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->json('error_json')->nullable();

            // Tracking
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('workspace_id')->nullable()->constrained()->nullOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('outbox_emails');
    }
};
