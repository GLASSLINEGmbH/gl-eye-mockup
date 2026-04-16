<?php

declare(strict_types=1);

namespace Src\Domain\Maps\Seeders;

use Illuminate\Database\Seeder;
use Src\Domain\Customers\Entities\Customer;
use Src\Domain\Leads\Entities\Lead;
use Src\Domain\Maps\Entities\MapVisit;
use Src\Domain\Users\Entities\User;

final class MapVisitSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();
        if (! $user) {
            return;
        }

        $customers = Customer::limit(50)->get();
        foreach ($customers as $customer) {
            // Create 1-3 visits per customer
            $count = rand(0, 3);
            if ($count > 0) {
                MapVisit::factory()
                    ->count($count)
                    ->forCustomer($customer)
                    ->create(['user_id' => $user->id]);
            }
        }

        $leads = Lead::limit(20)->get();
        foreach ($leads as $lead) {
            // Create 0-1 visits per lead
            if (rand(0, 5) === 0) {
                MapVisit::factory()
                    ->forLead($lead)
                    ->create(['user_id' => $user->id]);
            }
        }
    }
}
