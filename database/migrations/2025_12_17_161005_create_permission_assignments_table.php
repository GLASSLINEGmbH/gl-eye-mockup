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
        Schema::create('permission_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('permission_id')->constrained()->cascadeOnDelete();
            $table->string('assignable_type', 20); // 'role', 'department', or 'user'
            $table->unsignedBigInteger('assignable_id');
            $table->boolean('granted'); // true = grant, false = deny
            $table->timestamps();

            // Unique constraint to prevent duplicate assignments
            $table->unique(['permission_id', 'assignable_type', 'assignable_id'], 'permission_assignable_unique');

            // Composite index for efficient permission resolution queries
            $table->index(['assignable_type', 'assignable_id', 'permission_id'], 'assignable_permission_idx');

            // Index for granted lookups (filtering grants vs denials)
            $table->index(['assignable_type', 'assignable_id', 'granted'], 'assignable_granted_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('permission_assignments');
    }
};
