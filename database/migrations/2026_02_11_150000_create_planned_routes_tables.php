<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('planned_routes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('workspace_id')->constrained()->cascadeOnDelete();
            $table->string('name')->nullable();
            $table->string('starting_address')->nullable();
            $table->decimal('starting_lat', 10, 7)->nullable();
            $table->decimal('starting_lng', 10, 7)->nullable();
            $table->unsignedInteger('total_distance_meters')->nullable();
            $table->unsignedInteger('total_duration_seconds')->nullable();
            $table->boolean('optimized')->default(false);
            $table->timestamps();

            $table->index(['user_id', 'workspace_id']);
        });

        Schema::create('planned_route_stops', function (Blueprint $table) {
            $table->id();
            $table->foreignId('planned_route_id')->constrained()->cascadeOnDelete();
            $table->string('stoppable_type');
            $table->unsignedBigInteger('stoppable_id');
            $table->unsignedSmallInteger('order')->default(0);
            $table->string('name')->nullable();
            $table->string('address')->nullable();
            $table->decimal('lat', 10, 7)->nullable();
            $table->decimal('lng', 10, 7)->nullable();
            $table->unsignedInteger('leg_distance_meters')->nullable();
            $table->unsignedInteger('leg_duration_seconds')->nullable();
            $table->timestamps();

            $table->index(['planned_route_id', 'order']);
            $table->index(['stoppable_type', 'stoppable_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('planned_route_stops');
        Schema::dropIfExists('planned_routes');
    }
};
