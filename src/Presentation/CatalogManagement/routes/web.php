<?php

use Illuminate\Support\Facades\Route;
use Src\Presentation\CatalogManagement\Controllers\AttributeTranslationController;
use Src\Presentation\CatalogManagement\Controllers\CatalogController;
use Src\Presentation\CatalogManagement\Controllers\CategoryTranslationController;
use Src\Presentation\CatalogManagement\Controllers\CustomProductNameController;
use Src\Presentation\CatalogManagement\Controllers\ProductVariantNameController;

Route::middleware(['auth'])->group(function () {
    // Catalog index
    Route::get('/catalog', [CatalogController::class, 'index'])
        ->name('catalog.index')
        ->middleware('can:catalog.view-any');

    // General category (show systems)
    Route::get('/catalog/general-category/{id}', [CatalogController::class, 'showGeneralCategory'])
        ->name('catalog.general-category.show')
        ->middleware('can:catalog.view-any');

    // System (show component types)
    Route::get('/catalog/system/{id}', [CatalogController::class, 'showSystem'])
        ->name('catalog.system.show')
        ->middleware('can:catalog.view-any');

    // Category (show products)
    Route::get('/catalog/system/{systemId}/category/{categoryId}', [CatalogController::class, 'showCategory'])
        ->name('catalog.category.show')
        ->middleware('can:catalog.view-any');

    // Category translations
    Route::get('/catalog/translations/categories', [CategoryTranslationController::class, 'index'])
        ->name('catalog.translations.categories.index')
        ->middleware('can:catalog.update');

    Route::put('/catalog/translations/categories', [CategoryTranslationController::class, 'update'])
        ->name('catalog.translations.categories.update')
        ->middleware('can:catalog.update');

    // Attribute translations
    Route::get('/catalog/translations/attributes', [AttributeTranslationController::class, 'index'])
        ->name('catalog.translations.attributes.index')
        ->middleware('can:catalog.update');

    Route::put('/catalog/translations/attributes', [AttributeTranslationController::class, 'update'])
        ->name('catalog.translations.attributes.update')
        ->middleware('can:catalog.update');

    // Product Variant name translation (single variant update)
    Route::patch('/catalog/variants/{variant}/name', [ProductVariantNameController::class, 'update'])
        ->name('catalog.variants.name.update')
        ->middleware('can:catalog.update');

    // Custom Product name translation (single custom product update)
    Route::patch('/catalog/custom-products/{customProductId}/name', [CustomProductNameController::class, 'update'])
        ->name('catalog.custom-products.name.update')
        ->middleware('can:catalog.update');
});
