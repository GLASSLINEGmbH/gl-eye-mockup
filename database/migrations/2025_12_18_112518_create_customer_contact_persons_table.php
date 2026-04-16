<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customer_contact_persons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained('customers')->onDelete('cascade');
            $table->string('salutation', 20)->nullable();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('department')->nullable();
            $table->string('function')->nullable();
            $table->string('phone')->nullable();
            $table->string('fax')->nullable();
            $table->string('mobile')->nullable();
            $table->string('email')->nullable();
            $table->string('email_private')->nullable();
            $table->string('homepage')->nullable();
            $table->string('phone_private')->nullable();
            $table->string('fax_private')->nullable();
            $table->boolean('is_main_contact')->default(false);
            $table->boolean('crm_sync')->default(false);
            $table->integer('sort_order')->default(0);
            $table->timestamps();

            $table->index('customer_id');
            $table->index(['customer_id', 'is_main_contact']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customer_contact_persons');
    }
};
