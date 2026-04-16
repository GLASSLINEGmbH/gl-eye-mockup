<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Src\Domain\Customers\Entities\CustomerType;
use Src\Domain\Customers\Entities\DeliveryTermType;
use Src\Domain\Customers\Entities\Industry;
use Src\Domain\Customers\Entities\PaymentTermType;
use Src\Domain\Customers\Entities\ShippingMethodType;

class ReferenceDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->seedCustomerTypes();
        $this->seedIndustries();
        $this->seedPaymentTermTypes();
        $this->seedDeliveryTermTypes();
        $this->seedShippingMethodTypes();
    }

    private function seedCustomerTypes(): void
    {
        $customerTypes = [
            ['code' => 'VIP', 'name' => 'Vip Kunden', 'description' => 'Most important customers', 'active' => true, 'sort_order' => 1],
            ['code' => 'RESELLER', 'name' => 'Händler Kunden', 'description' => 'Distributors and retailers', 'active' => true, 'sort_order' => 2],
            ['code' => 'CUSTOMER', 'name' => 'Kunden', 'description' => 'General customers', 'active' => true, 'sort_order' => 3],
            ['code' => 'ARCHITECT', 'name' => 'Arkitekten', 'description' => 'Architects and design firms', 'active' => true, 'sort_order' => 4],
        ];

        foreach ($customerTypes as $type) {
            CustomerType::updateOrCreate(['code' => $type['code']], $type);
        }
    }

    private function seedIndustries(): void
    {
        $industries = [
            ['code' => 'ARCH', 'name' => 'Architekten', 'description' => 'Architectural firms', 'active' => true, 'sort_order' => 1],
            ['code' => 'ENGR', 'name' => 'Ingenieurbüros', 'description' => 'Engineering offices', 'active' => true, 'sort_order' => 2],
            ['code' => 'METAL', 'name' => 'Metallbau', 'description' => 'Metal construction', 'active' => true, 'sort_order' => 3],
            ['code' => 'GLASS', 'name' => 'Glasbau', 'description' => 'Glass construction', 'active' => true, 'sort_order' => 4],
            ['code' => 'FAS', 'name' => 'Fassadenbau', 'description' => 'Facade construction', 'active' => true, 'sort_order' => 5],
            ['code' => 'GEN', 'name' => 'Generalunternehmer', 'description' => 'General contractors', 'active' => true, 'sort_order' => 6],
            // NEW from Excel import
            ['code' => 'VER', 'name' => 'Verarbeiter', 'description' => 'Processors (from Excel import - 9,453 customers)', 'active' => true, 'sort_order' => 7],
            ['code' => 'HAN', 'name' => 'Händler', 'description' => 'Dealers/Traders (from Excel import - 1,192 customers)', 'active' => true, 'sort_order' => 8],
        ];

        foreach ($industries as $industry) {
            Industry::updateOrCreate(['code' => $industry['code']], $industry);
        }
    }

    private function seedPaymentTermTypes(): void
    {
        $paymentTerms = [
            ['code' => '0-SONDER', 'name' => '50% der Auftragssumme sofort fällig. Rest 50% innerhalb von 30 Tagen (ohne Abzug).', 'description' => null, 'days' => 30, 'sort_order' => 1],
            ['code' => '07-3-30', 'name' => '7 Tage mt 3% Skonto, 30 Tage rein netto (ohne Abzug)', 'description' => null, 'days' => 30, 'sort_order' => 2],
            ['code' => '14-2-30', 'name' => '14 Tage mit 2% Skonto, 30 Tage netto', 'description' => null, 'days' => 30, 'sort_order' => 3],
            ['code' => 'EINZUG 0%', 'name' => 'Der fällige Betrag wird per Bankeinzug ohne Abzug beglichen. Ihre Einzugsermächtigung liegt uns vor.', 'description' => null, 'days' => null, 'sort_order' => 4],
            ['code' => 'EINZUG 3%', 'name' => 'Der fällige Betrag wird per Bankeinzug abzgl. 3% Skonto beglichen. Ihre Einzugsermächtigung liegt uns vor.', 'description' => null, 'days' => null, 'sort_order' => 5],
            ['code' => 'EINZUG 4%', 'name' => 'Der fällige Betrag wird per Bankeinzug abzgl. 4% Skonto beglichen. Ihre Einzugsermächtigung liegt uns vor.', 'description' => null, 'days' => null, 'sort_order' => 6],
            ['code' => 'SOFORT', 'name' => 'Zahlung bei Lieferung sofort rein netto ohne Abzug.', 'description' => null, 'days' => 0, 'sort_order' => 7],
            ['code' => 'VEREINB', 'name' => 'nach Vereinbarung', 'description' => null, 'days' => null, 'sort_order' => 8],
            ['code' => 'voraus 0%', 'name' => 'Vorauskasse: Der Gesamtbetrag ist bei Beauftragung fällig.', 'description' => null, 'days' => 0, 'sort_order' => 9],
            ['code' => 'voraus 2%', 'name' => 'Vorauskasse abzgl. 2% Skonto', 'description' => null, 'days' => 0, 'sort_order' => 10],
            ['code' => 'voraus 3%', 'name' => 'Vorauskasse abzgl. 3% Skonto', 'description' => null, 'days' => 0, 'sort_order' => 11],
        ];

        PaymentTermType::whereNotIn('code', array_column($paymentTerms, 'code'))->delete();

        foreach ($paymentTerms as $term) {
            PaymentTermType::updateOrCreate(['code' => $term['code']], $term);
        }
    }

    private function seedDeliveryTermTypes(): void
    {
        $deliveryTerms = [
            ['code' => 'CPT', 'name' => 'CPT D-Adelsheim', 'description' => null, 'sort_order' => 1],
            ['code' => 'inkl. Verp', 'name' => 'Inklusive Verpackung', 'description' => null, 'sort_order' => 2],
            ['code' => 'WERK o. VE', 'name' => 'Ab Werk/ ausschliesslich Verpackung', 'description' => null, 'sort_order' => 3],
        ];

        DeliveryTermType::whereNotIn('code', array_column($deliveryTerms, 'code'))->delete();

        foreach ($deliveryTerms as $term) {
            DeliveryTermType::updateOrCreate(['code' => $term['code']], $term);
        }
    }

    private function seedShippingMethodTypes(): void
    {
        $shippingMethods = [
            ['code' => 'AB WERK', 'name' => 'Ab Werk zzgl. Transportkosten', 'description' => null, 'sort_order' => 1],
            ['code' => 'DPD FREI', 'name' => 'DPD/ frei Haus', 'description' => null, 'sort_order' => 2],
            ['code' => 'DPU', 'name' => 'DPU - Delivered At Place unloaded Geliefert benannter Ort entladen', 'description' => null, 'sort_order' => 3],
            ['code' => 'EXPRESS', 'name' => 'Expresszustellung', 'description' => null, 'sort_order' => 4],
            ['code' => 'Stand DAP', 'name' => 'Lieferung / Incoterm DAP "Delivered at Place" (= geliefert benannter Ort entladen', 'description' => null, 'sort_order' => 5],
        ];

        ShippingMethodType::whereNotIn('code', array_column($shippingMethods, 'code'))->delete();

        foreach ($shippingMethods as $method) {
            ShippingMethodType::updateOrCreate(['code' => $method['code']], $method);
        }
    }
}
