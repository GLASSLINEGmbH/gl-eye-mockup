<?php

declare(strict_types=1);

namespace Src\Domain\Customers\Observers;

use Src\Domain\Customers\Entities\Customer;
use Src\Domain\Customers\Events\CustomerCreated;
use Src\Domain\Customers\Events\CustomerUpdated;

class CustomerObserver
{
    public function created(Customer $customer): void
    {
        event(new CustomerCreated(
            customerId: $customer->id,
            email: $customer->email,
            name: $customer->name,
            company: $customer->company
        ));
    }

    public function updated(Customer $customer): void
    {
        event(new CustomerUpdated(customerId: $customer->id));
    }
}
