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
        Schema::create('map_visits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('customer_id')->nullable()->constrained('customers')->onDelete('cascade');
            $table->foreignId('lead_id')->nullable()->constrained('leads')->onDelete('cascade');
            $table->timestamp('visited_at');
            $table->text('notes')->nullable();
            $table->json('participants')->nullable();
            $table->string('industry')->nullable();
            $table->boolean('box_given')->default(false);
            $table->string('box_type')->nullable();
            $table->enum('visit_type', ['planner_architect', 'general_contractor', 'executor_trade', 'other'])->default('other');
            $table->timestamps();

            $table->index(['customer_id', 'visited_at']);
            $table->index(['lead_id', 'visited_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('map_visits');
    }
};
