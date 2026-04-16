<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use Src\Domain\ContactPartners\Entities\ContactPartner;
use Src\Domain\ContactPartners\Policies\ContactPartnerPolicy;
use Src\Domain\Customers\Entities\Customer;
use Src\Domain\Customers\Policies\CustomerPolicy;
use Src\Domain\Leads\Entities\Lead;
use Src\Domain\Leads\Policies\LeadPolicy;
use Src\Domain\Offer\Entities\Offer;
use Src\Domain\Offer\Policies\OfferPolicy;
use Src\Domain\Pricing\Entities\PriceList;
use Src\Domain\Pricing\Policies\PriceListPolicy;
use Src\Domain\Users\Entities\User;
use Src\Domain\Users\Policies\UserPolicy;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        User::class => UserPolicy::class,
        Customer::class => CustomerPolicy::class,
        ContactPartner::class => ContactPartnerPolicy::class,
        Lead::class => LeadPolicy::class,
        Offer::class => OfferPolicy::class,
        PriceList::class => PriceListPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        // Register policies
        Gate::policy(User::class, UserPolicy::class);
        Gate::policy(Customer::class, CustomerPolicy::class);
        Gate::policy(ContactPartner::class, ContactPartnerPolicy::class);
        Gate::policy(\Src\Domain\Leads\Entities\Lead::class, \Src\Domain\Leads\Policies\LeadPolicy::class);
        Gate::policy(Offer::class, OfferPolicy::class);
        Gate::policy(PriceList::class, PriceListPolicy::class);

        // Define catalog.manage-pricing gate using the policy
        Gate::define('catalog.manage-pricing', function (User $user) {
            return Gate::forUser($user)->allows('managePricing', PriceList::class);
        });
    }
}
