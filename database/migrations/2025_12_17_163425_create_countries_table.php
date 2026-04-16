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
        Schema::create('countries', function (Blueprint $table) {
            $table->id();
            $table->string('code', 2)->unique();        // ISO 3166-1 alpha-2 (DE, FR, RO)
            $table->string('name', 150);                // Germany, France, Romania
            $table->foreignId('currency_id')->constrained()->restrictOnDelete();
            $table->string('phone_code', 10)->nullable();  // +49, +33, +40
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();

            $table->index('code');
            $table->index('currency_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('countries');
    }
};
