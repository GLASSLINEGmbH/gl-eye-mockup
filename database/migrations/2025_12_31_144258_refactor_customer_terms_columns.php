<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Modify Customers Table
        Schema::table('customers', function (Blueprint $table) {
            // Add term columns if they don't exist
            if (! Schema::hasColumn('customers', 'payment_term_type_id')) {
                $table->foreignId('payment_term_type_id')->nullable()->after('industry_id')->constrained('payment_term_types')->nullOnDelete();
            }
            if (! Schema::hasColumn('customers', 'delivery_term_type_id')) {
                $table->foreignId('delivery_term_type_id')->nullable()->after('payment_term_type_id')->constrained('delivery_term_types')->nullOnDelete();
            }
            if (! Schema::hasColumn('customers', 'shipping_method_type_id')) {
                $table->foreignId('shipping_method_type_id')->nullable()->after('delivery_term_type_id')->constrained('shipping_method_types')->nullOnDelete();
            }
            if (! Schema::hasColumn('customers', 'shipping_method_description_type_id')) {
                $table->foreignId('shipping_method_description_type_id')->nullable()->after('shipping_method_type_id')->constrained('shipping_method_description_types')->nullOnDelete();
            }

            // Remove terms_package_id
            if (Schema::hasColumn('customers', 'terms_package_id')) {
                $table->dropForeign(['terms_package_id']);
                $table->dropColumn('terms_package_id');
            }
        });

        // 2. Modify Offers Table
        Schema::table('offers', function (Blueprint $table) {
            // Remove terms_package_id
            if (Schema::hasColumn('offers', 'terms_package_id')) {
                $table->dropForeign(['terms_package_id']);
                $table->dropColumn('terms_package_id');
            }
        });
    }

    public function down(): void
    {
        // Reverse changes
        Schema::table('customers', function (Blueprint $table) {
            if (! Schema::hasColumn('customers', 'terms_package_id')) {
                $table->foreignId('terms_package_id')->nullable()->constrained('terms_packages')->nullOnDelete();
            }
            // We won't drop the new columns in down() to prevent data loss if rolled back,
            // or we could, but let's keep it safe.
            // $table->dropColumn(['payment_term_type_id', ...]);
        });

        Schema::table('offers', function (Blueprint $table) {
            if (! Schema::hasColumn('offers', 'terms_package_id')) {
                $table->foreignId('terms_package_id')->nullable()->constrained('terms_packages')->nullOnDelete();
            }
        });
    }
};
