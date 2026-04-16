<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;

// Load module API routes
Route::middleware(['web', 'auth'])->group(function () {
    // Reference Data API
    require __DIR__.'/../src/Presentation/ReferenceDataManagement/routes/api.php';

    // Contact Partners API
    require __DIR__.'/../src/Presentation/ContactPartnersManagement/routes/api.php';

    // Terms Packages API
    require __DIR__.'/../src/Presentation/TermsPackagesManagement/routes/api.php';

    // Customers API
    require __DIR__.'/../src/Presentation/CustomersManagement/routes/api.php';

    // Offer Management API
    require __DIR__.'/../src/Presentation/OfferManagement/routes/api.php';

    // Custom Products API
    require __DIR__.'/../src/Presentation/CustomProductManagement/routes/api.php';
});
