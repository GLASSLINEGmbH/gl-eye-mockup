<?php

declare(strict_types=1);

namespace Src\Presentation\CatalogManagement\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Src\Domain\CustomProduct\Entities\CustomProduct;

class CustomProductNameController
{
    /**
     * Update a single custom product name translation
     */
    public function update(int $customProductId, Request $request): JsonResponse
    {
        $validated = $request->validate([
            'locale' => ['required', 'string', 'max:5'],
            'name' => ['required', 'string', 'max:255'],
        ]);

        $locale = $validated['locale'];
        $translatedName = $validated['name'];

        try {
            // Find the custom product (bypassing workspace scope since we need to check ownership separately)
            $customProduct = CustomProduct::withoutGlobalScopes()->findOrFail($customProductId);

            // Verify the user has access to this workspace
            $userWorkspaceId = auth()->user()?->getActiveWorkspaceId();
            if ($customProduct->workspace_id !== $userWorkspaceId) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized access to this custom product',
                ], 403);
            }

            // Get existing translations or initialize empty array
            $translations = $customProduct->translations ?? [];

            // Update translation for the specific locale
            $existingLocaleData = $translations[$locale] ?? [];
            $translations[$locale] = array_merge($existingLocaleData, [
                'name' => $translatedName,
            ]);

            // Save updated translations
            $customProduct->translations = $translations;
            $customProduct->save();

            Log::info("Custom product translation updated: ID={$customProductId}, locale={$locale}, name={$translatedName}");

            return response()->json([
                'success' => true,
                'message' => 'Translation updated successfully',
                'custom_product' => [
                    'id' => $customProduct->id,
                    'name' => $customProduct->name,
                    'translations' => $translations,
                ],
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            Log::error("Custom product not found: ID={$customProductId}");

            return response()->json([
                'success' => false,
                'message' => 'Custom product not found',
            ], 404);
        } catch (\Exception $e) {
            Log::error("Failed to update custom product translation: ID={$customProductId}, error={$e->getMessage()}");

            return response()->json([
                'success' => false,
                'message' => 'Failed to update translation: '.$e->getMessage(),
            ], 500);
        }
    }
}
