<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customer_subject_areas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained('customers')->onDelete('cascade');
            $table->foreignId('subject_area_id')->constrained('subject_areas')->onDelete('cascade');
            $table->decimal('percentage', 5, 2)->nullable();
            $table->boolean('is_list')->default(false);
            $table->timestamps();

            $table->unique(['customer_id', 'subject_area_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customer_subject_areas');
    }
};
