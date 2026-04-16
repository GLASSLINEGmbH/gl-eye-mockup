<?php

declare(strict_types=1);

namespace Src\Domain\Offer\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Src\Domain\Customers\Entities\Customer;
use Src\Domain\Offer\Entities\Offer;
use Src\Domain\Offer\Entities\OfferItem;
use Src\Domain\Offer\Enums\OfferSalesStage;
use Src\Domain\Offer\Enums\OfferStatus;
use Src\Domain\Users\Entities\User;

class OfferSampleSeeder extends Seeder
{
    private const WORKSPACE_ID = 1;

    private const COUNTRY_ID = 1;       // Deutschland

    private const CURRENCY_ID = 1;      // EUR

    private const PRICE_LIST_ID = 1;

    private const VAT_RATE = 19.0;

    private const PRODUCT_ID = 58;      // Tragprofil Side 1 (balardo-hybrid-lite)

    private const OFFER_COUNT = 50;

    private const UNIT_PRICE = 150.00;

    private const VARIANT_IDS = [228, 229, 230, 231];

    /** @var array<int, string> */
    private const VARIANT_NAMES = [
        228 => 'Tragprofil   Side 1 - Side 1 - 3.000 mm - natur',
        229 => 'Tragprofil   Side 1 - Side 1 - 3.000 mm - E6/EV1',
        230 => 'Tragprofil   Side 1 - Side 1 - 6.000 mm - natur',
        231 => 'Tragprofil   Side 1 - Side 1 - 6.000 mm - E6/EV1',
    ];

    private const SHIPPING_IDS = [1, 2, 3, 4, 5];

    private const PAYMENT_IDS = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11];

    private const DELIVERY_IDS = [1, 2, 3];

    public function run(): void
    {
        $this->command->info('🧾 Seeding 50 sample confirmed offers (Deutschland)...');

        // Load a pool of German customer IDs
        $customerIds = Customer::where('workspace_id', self::WORKSPACE_ID)
            ->where('country_id', self::COUNTRY_ID)
            ->inRandomOrder()
            ->limit(self::OFFER_COUNT * 2)
            ->pluck('id')
            ->toArray();

        $userIds = User::pluck('id')->toArray();
        $salesStages = OfferSalesStage::cases(); // 7 stages
        $year = date('Y');

        // Continue from the last offer_no in the sequence
        $lastOffer = Offer::where('offer_no', 'like', "OFF-{$year}-%")
            ->orderBy('offer_no', 'desc')
            ->first();

        $nextNumber = $lastOffer
            ? (int) str_replace("OFF-{$year}-", '', $lastOffer->offer_no) + 1
            : 1;

        for ($i = 0; $i < self::OFFER_COUNT; $i++) {
            $customerId = $customerIds[$i % count($customerIds)];
            $userId = $userIds[array_rand($userIds)];

            // Distribute sales stages evenly across all 7 values
            $salesStage = $salesStages[$i % count($salesStages)];

            $offerNo = sprintf('OFF-%s-%05d', $year, $nextNumber + $i);

            // Randomize shipping / payment / delivery
            $shippingId = self::SHIPPING_IDS[array_rand(self::SHIPPING_IDS)];
            $paymentId = self::PAYMENT_IDS[array_rand(self::PAYMENT_IDS)];
            $deliveryId = self::DELIVERY_IDS[array_rand(self::DELIVERY_IDS)];

            // Build 1–3 offer items and calculate totals
            $itemCount = rand(1, 3);
            $items = [];
            $subtotal = 0.0;

            for ($j = 0; $j < $itemCount; $j++) {
                $variantId = self::VARIANT_IDS[array_rand(self::VARIANT_IDS)];
                $quantity = rand(10, 200);
                $discount = fake()->randomElement([0.0, 5.0, 10.0, 15.0]);
                $priceNet = round(self::UNIT_PRICE * (1 - $discount / 100), 2);
                $discountValue = round(self::UNIT_PRICE - $priceNet, 2);
                $priceTotalNet = round($priceNet * $quantity, 2);
                $subtotal += $priceTotalNet;

                $items[] = [
                    'variant_id' => $variantId,
                    'quantity' => $quantity,
                    'discount' => $discount,
                    'price_net' => $priceNet,
                    'discount_value' => $discountValue,
                    'price_total_net' => $priceTotalNet,
                ];
            }

            $subtotal = round($subtotal, 2);
            $vatAmount = round($subtotal * self::VAT_RATE / 100, 2);
            $total = round($subtotal + $vatAmount, 2);

            // Confirmed somewhere in the past 60 days
            $confirmedAt = now()->subDays(rand(1, 60));

            $offer = Offer::create([
                'offer_no' => $offerNo,
                'workspace_id' => self::WORKSPACE_ID,
                'country_id' => self::COUNTRY_ID,
                'currency_id' => self::CURRENCY_ID,
                'customer_id' => $customerId,
                'user_id' => $userId,
                'price_list_id' => self::PRICE_LIST_ID,
                'title' => 'Angebot - Tragprofil Side 1',
                'status' => OfferStatus::Sent,
                'sales_stage' => $salesStage,
                'vat_rate' => self::VAT_RATE,
                'global_discount' => 0.0,
                'subtotal' => $subtotal,
                'vat' => $vatAmount,
                'total' => $total,
                'delivery_cost' => 0.0,
                'packaging_cost' => 0.0,
                'current_step' => 5,
                'valid_until' => now()->addDays(30),
                'payment_term_type_id' => $paymentId,
                'delivery_term_type_id' => $deliveryId,
                'shipping_method_type_id' => $shippingId,
                'pdf_preview_confirmed_at' => $confirmedAt,
                'confirmed_by' => $userId,
            ]);

            foreach ($items as $item) {
                OfferItem::create([
                    'offer_id' => $offer->id,
                    'item_id' => (string) Str::uuid(),
                    'product_id' => self::PRODUCT_ID,
                    'product_variant_id' => $item['variant_id'],
                    'name' => self::VARIANT_NAMES[$item['variant_id']],
                    'quantity' => $item['quantity'],
                    'uom' => 'Stück',
                    'unit_price' => self::UNIT_PRICE,
                    'discount' => $item['discount'],
                    'price_net' => $item['price_net'],
                    'discount_value' => $item['discount_value'],
                    'price_total_net' => $item['price_total_net'],
                ]);
            }

            $this->command->info(
                sprintf(
                    '  ✓ %s | %s | customer #%d | %d item(s)',
                    $offerNo,
                    $salesStage->value,
                    $customerId,
                    count($items),
                )
            );
        }

        $this->command->newLine();
        $this->command->info('✅ 50 sample offers seeded. Run again to add more.');
    }
}
