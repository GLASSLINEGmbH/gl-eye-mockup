<?php

declare(strict_types=1);

namespace Src\Presentation\CatalogManagement\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Src\Domain\Catalog\Entities\Category;
use Src\Domain\Catalog\Entities\Collection;
use Src\Presentation\CatalogManagement\Requests\UpdateCategoryTranslationsRequest;
use Src\Presentation\CatalogManagement\Resources\CategoryResource;

class CategoryTranslationController
{
    /**
     * Get categories with translations for a collection
     */
    public function index(Request $request): JsonResponse
    {
        $collectionId = $request->query('collection_id');

        if ($collectionId) {
            $collection = Collection::findOrFail($collectionId);
            $categories = $collection->componentCategories()
                ->orderByPivot('sort')
                ->get();
        } else {
            $categories = Category::orderBy('name')->get();
        }

        return response()->json([
            'categories' => CategoryResource::collection($categories)->resolve(),
        ]);
    }

    /**
     * Update category translations in bulk
     */
    public function update(UpdateCategoryTranslationsRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $locale = $validated['locale'];
        $updates = $validated['categories'];

        if (empty($updates)) {
            return response()->json([
                'success' => false,
                'message' => 'No categories to update',
            ], 400);
        }

        $updatedCategories = [];
        $failedCategories = [];

        DB::beginTransaction();

        try {
            foreach ($updates as $update) {
                $categoryId = $update['id'];
                $translation = $update['translation'];

                try {
                    $category = Category::findOrFail($categoryId);

                    // Get existing translations or initialize empty array
                    $translations = $category->translations ?? [];

                    // Update translation for the specific locale, preserving other fields
                    $existingLocaleData = $translations[$locale] ?? [];
                    $translations[$locale] = array_merge($existingLocaleData, [
                        'name' => $translation,
                    ]);

                    // Save updated translations
                    $category->translations = $translations;
                    $category->save();

                    $updatedCategories[] = [
                        'id' => $categoryId,
                        'name' => $category->name,
                        'locale' => $locale,
                        'translation' => $translation,
                    ];

                    Log::info("Category translation updated: ID={$categoryId}, locale={$locale}, translation={$translation}");
                } catch (\Exception $e) {
                    $failedCategories[] = [
                        'id' => $categoryId,
                        'error' => $e->getMessage(),
                    ];
                    Log::error("Failed to update category translation: ID={$categoryId}, error={$e->getMessage()}");
                }
            }

            if (! empty($failedCategories)) {
                DB::rollBack();

                return response()->json([
                    'success' => false,
                    'message' => 'Some translations failed to update',
                    'updated_count' => 0,
                    'failed_count' => count($failedCategories),
                    'failed_categories' => $failedCategories,
                ], 422);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => count($updatedCategories).' translation(s) updated successfully',
                'updated_count' => count($updatedCategories),
                'updated_categories' => $updatedCategories,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Category translation update failed: '.$e->getMessage(), [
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
