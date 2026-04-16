<?php

declare(strict_types=1);

namespace Src\Domain\TermsPackages\Seeders;

use Illuminate\Database\Seeder;
use Src\Domain\Customers\Entities\DeliveryTermType;
use Src\Domain\Customers\Entities\PaymentTermType;
use Src\Domain\Customers\Entities\ShippingMethodType;
use Src\Domain\TermsPackages\Entities\TermsPackage;
use Src\Domain\Workspace\Entities\Workspace;

class TermsPackageSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('📦 Seeding Terms Packages from reference data...');

        Workspace::query()->get()->each(function (Workspace $workspace): void {
            $this->seedWorkspacePackage($workspace);
        });

        $this->command->info('✓ Terms Packages seeded successfully');
    }

    private function seedWorkspacePackage(Workspace $workspace): void
    {
        $package = TermsPackage::updateOrCreate(
            ['workspace_id' => $workspace->id],
            [
                'name' => "{$workspace->name} Package",
                'description' => "Standard offer terms for {$workspace->name}",
                'is_default' => true,
            ]
        );

        $paymentOptions = $this->buildPivotPayload(PaymentTermType::active()->ordered()->get('id'));
        $deliveryOptions = $this->buildPivotPayload(DeliveryTermType::active()->ordered()->get('id'));
        $shippingOptions = $this->buildPivotPayload(ShippingMethodType::active()->ordered()->get('id'));

        $package->paymentOptions()->sync($paymentOptions);
        $package->deliveryOptions()->sync($deliveryOptions);
        $package->shippingMethodOptions()->sync($shippingOptions);

        $package->update([
            'payment_term_type_id' => $this->firstId($paymentOptions),
            'delivery_term_type_id' => $this->firstId($deliveryOptions),
            'shipping_method_type_id' => $this->firstId($shippingOptions),
        ]);

        $this->command->info("  ✓ {$workspace->name} package synchronized.");
    }

    private function buildPivotPayload($items): array
    {
        $payload = [];

        foreach ($items->values() as $index => $item) {
            $payload[$item->id] = ['is_default' => $index === 0];
        }

        return $payload;
    }

    private function firstId(array $payload): ?int
    {
        $firstKey = array_key_first($payload);

        return $firstKey !== null ? (int) $firstKey : null;
    }
}
