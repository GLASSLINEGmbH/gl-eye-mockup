<?php

use Illuminate\Support\Facades\Route;
use Src\Presentation\WorkspaceManagement\Controllers\WorkspaceController;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard.index')
        : redirect()->route('login');
})->name('home');

require base_path('settings.php');

Route::middleware('auth')->group(function () {
    Route::get('workspaces', [WorkspaceController::class, 'index'])->name('workspaces.index');
    Route::post('workspace/switch', [WorkspaceController::class, 'switch'])->name('workspace.switch');
});

require base_path('src/Presentation/AnalyticsManagement/routes/analytics.php');
require base_path('src/Presentation/AIManagement/routes/ai.php');
require base_path('src/Presentation/AuthorizationManagement/routes/web.php');
require base_path('src/Presentation/CalendarManagement/routes/web.php');
require base_path('src/Presentation/CatalogManagement/routes/web.php');
require base_path('src/Presentation/ContactPartnersManagement/routes/web.php');
require base_path('src/Presentation/CustomersManagement/routes/web.php');
require base_path('src/Presentation/ErrorLogsManagement/routes/error-logs.php');
require base_path('src/Presentation/LeadsManagement/routes/leads.php');
require base_path('src/Presentation/MapsManagement/routes/maps.php');
require base_path('src/Presentation/OfferManagement/routes/web.php');
require base_path('src/Presentation/PricingManagement/routes/pricing.php');
require base_path('src/Presentation/ReferenceDataManagement/routes/web.php');
require base_path('src/Presentation/TermsPackagesManagement/routes/web.php');
require base_path('src/Presentation/TerritoriesManagement/routes/territories.php');
require base_path('src/Presentation/UsersManagement/routes/users.php');
