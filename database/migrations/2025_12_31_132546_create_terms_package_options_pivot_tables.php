<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Create all pivot tables first (without foreign keys)
        Schema::create('terms_package_payment_options', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('terms_package_id');
            $table->unsignedBigInteger('payment_term_type_id');
            $table->boolean('is_default')->default(false);
            $table->timestamps();
            $table->unique(['terms_package_id', 'payment_term_type_id'], 'pkg_payment_unique');
        });

        Schema::create('terms_package_delivery_options', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('terms_package_id');
            $table->unsignedBigInteger('delivery_term_type_id');
            $table->boolean('is_default')->default(false);
            $table->timestamps();
            $table->unique(['terms_package_id', 'delivery_term_type_id'], 'pkg_delivery_unique');
        });

        Schema::create('terms_package_shipping_method_options', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('terms_package_id');
            $table->unsignedBigInteger('shipping_method_type_id');
            $table->boolean('is_default')->default(false);
            $table->timestamps();
            $table->unique(['terms_package_id', 'shipping_method_type_id'], 'pkg_shipping_unique');
        });

        Schema::create('terms_package_shipping_description_options', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('terms_package_id');
            $table->unsignedBigInteger('shipping_method_description_type_id');
            $table->boolean('is_default')->default(false);
            $table->timestamps();
            $table->unique(['terms_package_id', 'shipping_method_description_type_id'], 'pkg_desc_unique');
        });

        // Add foreign keys after all tables are created
        Schema::table('terms_package_payment_options', function (Blueprint $table) {
            $table->foreign('terms_package_id', 'fk_pkg_pay_pkg')->references('id')->on('terms_packages')->onDelete('cascade');
            $table->foreign('payment_term_type_id', 'fk_pkg_pay_term')->references('id')->on('payment_term_types')->onDelete('cascade');
        });

        Schema::table('terms_package_delivery_options', function (Blueprint $table) {
            $table->foreign('terms_package_id', 'fk_pkg_del_pkg')->references('id')->on('terms_packages')->onDelete('cascade');
            $table->foreign('delivery_term_type_id', 'fk_pkg_del_term')->references('id')->on('delivery_term_types')->onDelete('cascade');
        });

        Schema::table('terms_package_shipping_method_options', function (Blueprint $table) {
            $table->foreign('terms_package_id', 'fk_pkg_ship_pkg')->references('id')->on('terms_packages')->onDelete('cascade');
            $table->foreign('shipping_method_type_id', 'fk_pkg_ship_meth')->references('id')->on('shipping_method_types')->onDelete('cascade');
        });

        Schema::table('terms_package_shipping_description_options', function (Blueprint $table) {
            $table->foreign('terms_package_id', 'fk_pkg_desc_pkg')->references('id')->on('terms_packages')->onDelete('cascade');
            $table->foreign('shipping_method_description_type_id', 'fk_pkg_desc_type')->references('id')->on('shipping_method_description_types')->onDelete('cascade');
        });

        // Migrate existing data from old columns to pivot tables
        $packages = DB::table('terms_packages')->get();
        foreach ($packages as $package) {
            if ($package->payment_term_type_id) {
                DB::table('terms_package_payment_options')->insert([
                    'terms_package_id' => $package->id,
                    'payment_term_type_id' => $package->payment_term_type_id,
                    'is_default' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            if ($package->delivery_term_type_id) {
                DB::table('terms_package_delivery_options')->insert([
                    'terms_package_id' => $package->id,
                    'delivery_term_type_id' => $package->delivery_term_type_id,
                    'is_default' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            if ($package->shipping_method_type_id) {
                DB::table('terms_package_shipping_method_options')->insert([
                    'terms_package_id' => $package->id,
                    'shipping_method_type_id' => $package->shipping_method_type_id,
                    'is_default' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            if ($package->shipping_method_description_type_id) {
                DB::table('terms_package_shipping_description_options')->insert([
                    'terms_package_id' => $package->id,
                    'shipping_method_description_type_id' => $package->shipping_method_description_type_id,
                    'is_default' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        // Make old columns nullable (keep for backward compatibility)
        Schema::table('terms_packages', function (Blueprint $table) {
            $table->unsignedBigInteger('payment_term_type_id')->nullable()->change();
            $table->unsignedBigInteger('delivery_term_type_id')->nullable()->change();
            $table->unsignedBigInteger('shipping_method_type_id')->nullable()->change();
            $table->unsignedBigInteger('shipping_method_description_type_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Restore data from pivot tables back to old columns
        $packages = DB::table('terms_packages')->get();
        foreach ($packages as $package) {
            $defaultPayment = DB::table('terms_package_payment_options')
                ->where('terms_package_id', $package->id)
                ->where('is_default', true)
                ->first();

            $defaultDelivery = DB::table('terms_package_delivery_options')
                ->where('terms_package_id', $package->id)
                ->where('is_default', true)
                ->first();

            $defaultShipping = DB::table('terms_package_shipping_method_options')
                ->where('terms_package_id', $package->id)
                ->where('is_default', true)
                ->first();

            $defaultDescription = DB::table('terms_package_shipping_description_options')
                ->where('terms_package_id', $package->id)
                ->where('is_default', true)
                ->first();

            DB::table('terms_packages')->where('id', $package->id)->update([
                'payment_term_type_id' => $defaultPayment?->payment_term_type_id,
                'delivery_term_type_id' => $defaultDelivery?->delivery_term_type_id,
                'shipping_method_type_id' => $defaultShipping?->shipping_method_type_id,
                'shipping_method_description_type_id' => $defaultDescription?->shipping_method_description_type_id,
            ]);
        }

        // Restore NOT NULL constraints
        Schema::table('terms_packages', function (Blueprint $table) {
            $table->unsignedBigInteger('payment_term_type_id')->nullable(false)->change();
            $table->unsignedBigInteger('delivery_term_type_id')->nullable(false)->change();
            $table->unsignedBigInteger('shipping_method_type_id')->nullable(false)->change();
            $table->unsignedBigInteger('shipping_method_description_type_id')->nullable(false)->change();
        });

        // Drop pivot tables
        Schema::dropIfExists('terms_package_shipping_description_options');
        Schema::dropIfExists('terms_package_shipping_method_options');
        Schema::dropIfExists('terms_package_delivery_options');
        Schema::dropIfExists('terms_package_payment_options');
    }
};
