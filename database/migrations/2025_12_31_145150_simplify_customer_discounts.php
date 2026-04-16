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
        // Drop the FK constraint tables in the correct order
        Schema::dropIfExists('customer_subject_areas');
        Schema::dropIfExists('subject_area_customer');

        // Now we can safely drop subject_areas table
        Schema::dropIfExists('subject_areas');

        // Add the JSON discounts column
        Schema::table('customers', function (Blueprint $table) {
            $table->json('discounts')->nullable()->after('notes');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->dropColumn('discounts');
        });

        // Recreate subject_areas (basic structure) if rolling back
        Schema::create('subject_areas', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->unique();
            $table->text('description')->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        // Recreate pivot table
        Schema::create('subject_area_customer', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
            $table->foreignId('subject_area_id')->constrained()->cascadeOnDelete();
            $table->decimal('percentage', 5, 2);
            $table->boolean('is_list')->default(false);
            $table->timestamps();
        });
    }
};
