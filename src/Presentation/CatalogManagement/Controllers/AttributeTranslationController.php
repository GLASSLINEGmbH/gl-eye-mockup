<?php

declare(strict_types=1);

namespace Src\Presentation\CatalogManagement\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Src\Domain\Catalog\Entities\Attribute;
use Src\Domain\Catalog\Seeders\CustomProductsCatalogSeeder;
use Src\Domain\CustomProduct\Entities\CustomProduct;
use Src\Presentation\CatalogManagement\Requests\UpdateAttributeTranslationsRequest;
use Src\Presentation\CatalogManagement\Resources\AttributeResource;

class AttributeTranslationController
{
    /**
     * Get attributes with translations (only those used in products)
     */
    public function index(Request $request): JsonResponse
    {
        $categoryId = $request->query('category_id');

        if (! $categoryId) {
            return response()->json(['attributes' => []]);
        }

        $category = \Src\Domain\Catalog\Entities\Category::findOrFail($categoryId);

        // Check if this is the custom products category
        if ($category->slug === CustomProductsCatalogSeeder::CUSTOM_PRODUCTS_CATEGORY_SLUG) {
            return $this->getCustomProductAttributes();
        }

        // Get all products for this category
        $products = $category->products()->with('variants.attributeOptions.attribute')->get();

        // Extract unique attributes from all product variants
        $attributeIds = collect();
        foreach ($products as $product) {
            foreach ($product->variants as $variant) {
                foreach ($variant->attributeOptions as $attributeOption) {
                    if ($attributeOption->attribute) {
                        $attributeIds->push($attributeOption->attribute->id);
                    }
                }
            }
        }

        // Get unique attributes
        $attributes = Attribute::whereIn('id', $attributeIds->unique())
            ->where('active', true)
            ->orderBy('name')
            ->get();

        return response()->json([
            'attributes' => AttributeResource::collection($attributes)->resolve(),
        ]);
    }

    /**
     * Get attributes from custom products for the current workspace
     */
    private function getCustomProductAttributes(): JsonResponse
    {
        $workspaceId = auth()->user()?->getActiveWorkspaceId();

        if (! $workspaceId) {
            return response()->json(['attributes' => []]);
        }

        // Get all custom products for this workspace with their attributes
        $customProducts = CustomProduct::withoutGlobalScopes()
            ->where('workspace_id', $workspaceId)
            ->active()
            ->with('attributeOptions.attribute')
            ->get();

        // Extract unique attributes from all custom products
        $attributeIds = collect();
        foreach ($customProducts as $customProduct) {
            foreach ($customProduct->attributeOptions as $attributeOption) {
                if ($attributeOption->attribute) {
                    $attributeIds->push($attributeOption->attribute->id);
                }
            }
        }

        // Get unique attributes
        $attributes = Attribute::whereIn('id', $attributeIds->unique())
            ->where('active', true)
            ->orderBy('name')
            ->get();

        return response()->json([
            'attributes' => AttributeResource::collection($attributes)->resolve(),
        ]);
    }

    /**
     * Update attribute translations in bulk
     */
    public function update(UpdateAttributeTranslationsRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $locale = $validated['locale'];
        $updates = $validated['attributes'];

        if (empty($updates)) {
            return response()->json([
                'success' => false,
                'message' => 'No attributes to update',
            ], 400);
        }

        $updatedAttributes = [];
        $failedAttributes = [];

        DB::beginTransaction();

        try {
            foreach ($updates as $update) {
                $attributeId = $update['id'];
                $translation = $update['translation'];

                try {
                    $attribute = Attribute::findOrFail($attributeId);

                    // Get existing translations or initialize empty array
                    $translations = $attribute->translations ?? [];

                    // Update translation for the specific locale, preserving other fields
                    $existingLocaleData = $translations[$locale] ?? [];
                    $translations[$locale] = array_merge($existingLocaleData, [
                        'name' => $translation,
                    ]);

                    // Save updated translations
                    $attribute->translations = $translations;
                    $attribute->save();

                    $updatedAttributes[] = [
                        'id' => $attributeId,
                        'name' => $attribute->name,
                        'locale' => $locale,
                        'translation' => $translation,
                    ];

                    Log::info("Attribute translation updated: ID={$attributeId}, locale={$locale}, translation={$translation}");
                } catch (\Exception $e) {
                    $failedAttributes[] = [
                        'id' => $attributeId,
                        'error' => $e->getMessage(),
                    ];
                    Log::error("Failed to update attribute translation: ID={$attributeId}, error={$e->getMessage()}");
                }
            }

            if (! empty($failedAttributes)) {
                DB::rollBack();

                return response()->json([
                    'success' => false,
                    'message' => 'Some translations failed to update',
                    'updated_count' => 0,
                    'failed_count' => count($failedAttributes),
                    'failed_attributes' => $failedAttributes,
                ], 422);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => count($updatedAttributes).' translation(s) updated successfully',
                'updated_count' => count($updatedAttributes),
                'updated_attributes' => $updatedAttributes,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Attribute translation update failed: '.$e->getMessage(), [
                'locale' => $locale,
                'updates' => $updates,
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to update translations: '.$e->getMessage(),
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
