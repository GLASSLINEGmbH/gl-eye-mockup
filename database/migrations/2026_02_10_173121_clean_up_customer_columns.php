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
        Schema::table('customers', function (Blueprint $table) {
            if (Schema::hasColumn('customers', 'discount_percentage')) {
                $table->dropColumn('discount_percentage');
            }
            if (Schema::hasColumn('customers', 'is_active')) {
                $table->dropColumn('is_active');
            }
        });

        Schema::table('customer_map_data', function (Blueprint $table) {
            if (Schema::hasColumn('customer_map_data', 'participants')) {
                $table->dropColumn('participants');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->decimal('discount_percentage', 5, 2)->nullable();
            $table->boolean('is_active')->default(true);
        });

        Schema::table('customer_map_data', function (Blueprint $table) {
            $table->string('participants')->nullable();
        });
    }
};
