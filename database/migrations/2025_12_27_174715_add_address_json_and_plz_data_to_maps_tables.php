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
            $table->json('address_json')->nullable()->after('email');
        });

        Schema::table('leads', function (Blueprint $table) {
            $table->json('plz_data')->nullable()->after('contact_phone');
        });
    }

    public function down(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->dropColumn('address_json');
        });

        Schema::table('leads', function (Blueprint $table) {
            $table->dropColumn('plz_data');
        });
    }
};
