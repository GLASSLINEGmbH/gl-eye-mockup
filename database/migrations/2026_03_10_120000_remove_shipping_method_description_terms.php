<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('offers') && Schema::hasColumn('offers', 'shipping_method_description_type_id')) {
            try {
                // Manually drop foreign key if it exists
                DB::statement('ALTER TABLE `offers` DROP FOREIGN KEY IF EXISTS `offers_shipping_method_description_type_id_foreign`');
                // Manually drop index if it exists (Laravel often creates an index for the foreign key)
                DB::statement('ALTER TABLE `offers` DROP INDEX IF EXISTS `offers_shipping_method_description_type_id_foreign`');
                // Drop the column
                DB::statement('ALTER TABLE `offers` DROP COLUMN `shipping_method_description_type_id`');
            } catch (\Exception $e) {
                // Fallback to Blueprint if SQL fails
                Schema::table('offers', function (Blueprint $table) {
                    $table->dropColumn('shipping_method_description_type_id');
                });
            }
        }

        if (Schema::hasTable('customers') && Schema::hasColumn('customers', 'shipping_method_description_type_id')) {
            try {
                DB::statement('ALTER TABLE `customers` DROP FOREIGN KEY IF EXISTS `customers_shipping_method_description_type_id_foreign`');
                DB::statement('ALTER TABLE `customers` DROP INDEX IF EXISTS `customers_shipping_method_description_type_id_foreign`');
                DB::statement('ALTER TABLE `customers` DROP COLUMN `shipping_method_description_type_id`');
            } catch (\Exception $e) {
                Schema::table('customers', function (Blueprint $table) {
                    $table->dropColumn('shipping_method_description_type_id');
                });
            }
        }

        if (Schema::hasTable('terms_packages') && Schema::hasColumn('terms_packages', 'shipping_method_description_type_id')) {
            try {
                DB::statement('ALTER TABLE `terms_packages` DROP FOREIGN KEY IF EXISTS `terms_packages_shipping_method_description_type_id_foreign`');
                DB::statement('ALTER TABLE `terms_packages` DROP INDEX IF EXISTS `terms_packages_shipping_method_description_type_id_foreign`');
                DB::statement('ALTER TABLE `terms_packages` DROP COLUMN `shipping_method_description_type_id`');
            } catch (\Exception $e) {
                Schema::table('terms_packages', function (Blueprint $table) {
                    $table->dropColumn('shipping_method_description_type_id');
                });
            }
        }

        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('terms_package_shipping_description_options');
        Schema::dropIfExists('shipping_method_description_types');
        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        Schema::create('shipping_method_description_types', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50)->unique();
            $table->string('name');
            $table->text('description')->nullable();
            $table->boolean('active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();

            $table->index('active');
            $table->index('code');
        });

        Schema::create('terms_package_shipping_description_options', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('terms_package_id');
            $table->unsignedBigInteger('shipping_method_description_type_id');
            $table->boolean('is_default')->default(false);
            $table->timestamps();

            $table->unique(['terms_package_id', 'shipping_method_description_type_id'], 'pkg_desc_unique');
            $table->foreign('terms_package_id', 'fk_pkg_desc_pkg')->references('id')->on('terms_packages')->onDelete('cascade');
            $table->foreign('shipping_method_description_type_id', 'fk_pkg_desc_type')->references('id')->on('shipping_method_description_types')->onDelete('cascade');
        });

        if (Schema::hasTable('offers') && ! Schema::hasColumn('offers', 'shipping_method_description_type_id')) {
            Schema::table('offers', function (Blueprint $table) {
                $table->foreignId('shipping_method_description_type_id')->nullable()->constrained('shipping_method_description_types')->nullOnDelete();
            });
        }

        if (Schema::hasTable('customers') && ! Schema::hasColumn('customers', 'shipping_method_description_type_id')) {
            Schema::table('customers', function (Blueprint $table) {
                $table->foreignId('shipping_method_description_type_id')->nullable()->constrained('shipping_method_description_types')->nullOnDelete();
            });
        }

        if (Schema::hasTable('terms_packages') && ! Schema::hasColumn('terms_packages', 'shipping_method_description_type_id')) {
            Schema::table('terms_packages', function (Blueprint $table) {
                $table->foreignId('shipping_method_description_type_id')->nullable()->constrained('shipping_method_description_types')->nullOnDelete();
            });
        }
    }
};
