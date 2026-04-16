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
        if (! Schema::hasColumn('leads', 'matched_customer_id')) {
            Schema::table('leads', function (Blueprint $table) {
                $table->foreignId('matched_customer_id')->nullable()->after('company_id')->constrained('customers')->nullOnDelete();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            $table->dropForeign(['matched_customer_id']);
            $table->dropColumn('matched_customer_id');
        });
    }
};
