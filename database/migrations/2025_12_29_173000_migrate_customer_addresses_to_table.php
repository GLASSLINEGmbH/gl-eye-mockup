<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Migrate Data
        echo "Migrating customer addresses...\n";

        DB::table('customers')
            ->whereNotNull('address_json')
            ->orderBy('id')
            ->chunk(100, function ($customers) {
                $addresses = [];
                $now = now();

                foreach ($customers as $customer) {
                    $json = $customer->address_json;
                    if (empty($json)) {
                        continue;
                    }

                    $data = json_decode($json, true);
                    if (! is_array($data)) {
                        continue;
                    }

                    // Map fields
                    $street = $data['street'] ?? null;
                    $city = $data['city'] ?? null;
                    $postalCode = $data['postal_code'] ?? null;

                    // Skip empty addresses
                    if (! $street && ! $city && ! $postalCode) {
                        continue;
                    }

                    $addresses[] = [
                        'customer_id' => $customer->id,
                        'address_type' => 'billing', // Default to billing/main
                        'street' => $street,
                        'city' => $city,
                        'state' => $data['state'] ?? null,
                        'postal_code' => $postalCode,
                        'country_id' => $customer->country_id, // Use customer's country
                        'is_default' => true,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }

                if (! empty($addresses)) {
                    DB::table('customer_addresses')->insert($addresses);
                }
            });

        // 2. Drop Column
        Schema::table('customers', function (Blueprint $table) {
            $table->dropColumn('address_json');
        });
    }

    public function down(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->json('address_json')->nullable();
        });

        // We are not reversing the data migration as it would be complex and lossy
        // to put it back into a simplistic JSON structure if multiple addresses exist.
    }
};
