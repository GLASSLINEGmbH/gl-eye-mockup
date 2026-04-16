<?php

declare(strict_types=1);

namespace Src\Presentation\CatalogManagement\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Src\Domain\Catalog\Entities\ProductVariant;
use Src\Presentation\CatalogManagement\Requests\UpdateProductVariantNameRequest;

class ProductVariantNameController
{
    /**
     * Update a single product variant name translation
     */
    public function update(ProductVariant $variant, UpdateProductVariantNameRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $locale = $validated['locale'];
        $translatedName = $validated['name'];

        try {
            // Get existing translations or initialize empty array
            $translations = $variant->translations ?? [];

            // Update translation for the specific locale
            $existingLocaleData = $translations[$locale] ?? [];
            $translations[$locale] = array_merge($existingLocaleData, [
                'name' => $translatedName,
            ]);

            // Save updated translations
            $variant->translations = $translations;
            $variant->save();

            Log::info("Product variant translation updated: ID={$variant->id}, locale={$locale}, name={$translatedName}");

            return response()->json([
                'success' => true,
                'message' => 'Translation updated successfully',
                'variant' => [
                    'id' => $variant->id,
                    'translations' => $translations,
                ],
            ]);
        } catch (\Exception $e) {
            Log::error("Failed to update product variant translation: ID={$variant->id}, error={$e->getMessage()}");

            return response()->json([
                'success' => false,
                'message' => 'Failed to update translation: '.$e->getMessage(),
            ], 500);
        }
    }
}
