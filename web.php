<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard.index');
})->middleware(['auth'])->name('home');

Route::get('dashboard', function () {
    return redirect()->route('dashboard.index');
})->middleware(['auth', 'verified'])->name('dashboard');

require __DIR__.'/workspace.php';
require __DIR__.'/settings.php';

// Users Management
require __DIR__.'/../src/Presentation/UsersManagement/routes/users.php';

// Leads Management
require __DIR__.'/../src/Presentation/LeadsManagement/routes/leads.php';

// Customers Management
require __DIR__.'/../src/Presentation/CustomersManagement/routes/web.php';

// Catalog Management
require __DIR__.'/../src/Presentation/CatalogManagement/routes/web.php';
require __DIR__.'/../src/Presentation/OfferManagement/routes/web.php';

// Pricing Management
require __DIR__.'/../src/Presentation/PricingManagement/routes/pricing.php';

// Terms Packages Management
require __DIR__.'/../src/Presentation/TermsPackagesManagement/routes/web.php';

// Reference Data Management
require __DIR__.'/../src/Presentation/ReferenceDataManagement/routes/web.php';

// Authorization Management
require __DIR__.'/../src/Presentation/AuthorizationManagement/routes/web.php';

// Maps Management
require __DIR__.'/../src/Presentation/MapsManagement/routes/maps.php';

// Dashboard (formerly Analytics)
require __DIR__.'/../src/Presentation/AnalyticsManagement/routes/analytics.php';

// Territories Management
require __DIR__.'/../src/Presentation/TerritoriesManagement/routes/territories.php';

// Error Logs Management (Admin)
require __DIR__.'/../src/Presentation/ErrorLogsManagement/routes/error-logs.php';

// Calendar Management
require __DIR__.'/../src/Presentation/CalendarManagement/routes/web.php';

// Public Invitation Routes
Route::post('/invitations', [\Src\Presentation\UsersManagement\Controllers\InvitationController::class, 'store'])
    ->name('invitations.store');

Route::get('/invitations/accept/{token}', [\Src\Presentation\UsersManagement\Controllers\InvitationController::class, 'accept'])
    ->name('invitations.accept');

Route::post('/invitations/process/{token}', [\Src\Presentation\UsersManagement\Controllers\InvitationController::class, 'process'])
    ->name('invitations.process');
