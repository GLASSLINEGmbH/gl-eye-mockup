<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customer_action_pivot', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained('customers')->onDelete('cascade');
            $table->foreignId('action_id')->constrained('customer_actions')->onDelete('cascade');
            $table->boolean('is_list')->default(false);
            $table->boolean('is_checked')->default(false);
            $table->timestamps();

            $table->unique(['customer_id', 'action_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customer_action_pivot');
    }
};
