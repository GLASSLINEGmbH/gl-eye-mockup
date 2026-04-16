<?php

namespace Tests\Feature\Offer;

use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection as SupportCollection;
use ReflectionClass;
use Src\Application\Offer\Commands\GenerateOfferPdfCommand;
use Src\Domain\Catalog\Entities\Collection;
use Src\Domain\Customers\Entities\CustomerAddress;
use Src\Domain\Customers\Enums\AddressType;
use Src\Domain\Country\Entities\Country;
use Src\Domain\Currency\Entities\Currency;
use Src\Domain\Customers\Entities\Customer;
use Src\Domain\Offer\Entities\Offer;
use Src\Domain\Workspace\Entities\Workspace;
use Tests\TestCase;

class SystemOfferTextPdfTest extends TestCase
{
    public function test_it_appends_system_offer_text_after_offer_notes_in_pdf_data(): void
    {
        $system = new Collection([
            'id' => 200,
            'translations' => [
                'de' => [
                    'name' => 'Balardo Core',
                    'description' => 'Short card text',
                    'offer_text' => 'System appendix text',
                ],
            ],
        ]);

        $offer = $this->makeOffer(
            system: $system,
            notes: 'Manual offer note',
        );

        $command = app(GenerateOfferPdfCommand::class);
        $reflection = new ReflectionClass($command);
        $method = $reflection->getMethod('prepareData');
        $method->setAccessible(true);

        $data = $method->invoke($command, $offer, collect(), 'de');

        $this->assertSame("Manual offer note\n\nSystem appendix text", $data['notes']);
    }

    public function test_it_uses_system_offer_text_when_offer_notes_are_empty(): void
    {
        $system = new Collection([
            'id' => 201,
            'translations' => [
                'de' => [
                    'name' => 'Balardo Core',
                    'description' => 'Short card text',
                    'offer_text' => 'System appendix text',
                ],
            ],
        ]);

        $offer = $this->makeOffer(
            system: $system,
            notes: null,
        );

        $command = app(GenerateOfferPdfCommand::class);
        $reflection = new ReflectionClass($command);
        $method = $reflection->getMethod('prepareData');
        $method->setAccessible(true);

        $data = $method->invoke($command, $offer, collect(), 'de');

        $this->assertSame('System appendix text', $data['notes']);
    }

    private function makeOffer(Collection $system, ?string $notes): Offer
    {
        $currency = new Currency([
            'id' => 1,
            'code' => 'EUR',
            'symbol' => '€',
        ]);

        $country = new Country([
            'id' => 1,
            'code' => 'DE',
            'name' => 'Germany',
            'locale' => 'de',
            'currency_id' => 1,
            'vat_rate' => 19.0,
            'is_active' => true,
        ]);
        $country->setRelation('currency', $currency);

        $workspace = new Workspace([
            'id' => 1,
            'name' => 'Glassline',
            'slug' => 'glassline',
            'country_id' => 1,
            'is_active' => true,
        ]);
        $workspace->setRelation('country', $country);

        $customer = new Customer([
            'id' => 1,
            'workspace_id' => 1,
            'country_id' => 1,
            'name' => 'Jane Doe',
            'company' => 'Example GmbH',
            'email' => 'jane@example.com',
        ]);

        $address = new CustomerAddress([
            'customer_id' => 1,
            'country_id' => 1,
            'address_type' => AddressType::Billing,
            'street' => 'Main Street 1',
            'postal_code' => '12345',
            'city' => 'Berlin',
            'is_default' => true,
        ]);
        $address->setRelation('country', $country);
        $customer->setRelation('addresses', new SupportCollection([$address]));

        $user = new User([
            'id' => 1,
            'name' => 'Sales User',
            'email' => 'sales@example.com',
        ]);

        $offer = new Offer([
            'id' => 1,
            'offer_no' => 'OFF-1001',
            'workspace_id' => 1,
            'country_id' => 1,
            'currency_id' => 1,
            'customer_id' => 1,
            'user_id' => 1,
            'system_id' => $system->id,
            'vat_rate' => 19.0,
            'subtotal' => 1000.0,
            'vat' => 190.0,
            'total' => 1190.0,
            'global_discount' => 0,
            'delivery_cost' => 0,
            'packaging_cost' => 0,
            'notes' => $notes,
        ]);
        $offer->created_at = Carbon::parse('2026-03-10');

        $offer->setRelation('workspace', $workspace);
        $offer->setRelation('customer', $customer);
        $offer->setRelation('currency', $currency);
        $offer->setRelation('user', $user);
        $offer->setRelation('items', new SupportCollection());
        $offer->setRelation('paymentTermType', null);
        $offer->setRelation('deliveryTermType', null);
        $offer->setRelation('shippingMethodType', null);
        $offer->setRelation('system', $system);

        return $offer;
    }
}
