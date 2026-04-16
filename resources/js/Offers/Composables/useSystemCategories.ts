import { router, usePage } from '@inertiajs/vue3';
import { computed, ref, unref, watch, type ComputedRef, type Ref } from 'vue';
import type { Category } from '../Types';

// Define types locally if not in main types file yet
// Define types locally if not in main types file yet
export type SystemCategory = Category;

export interface SystemCategoriesData {
    categories: SystemCategory[];
}

/**
 * Composable for managing system categories loading and state.
 * Handles loading categories from backend via Inertia.
 */
export function useSystemCategories(
    systemId: Ref<number | null> | ComputedRef<number | null>,
    countryId: Ref<number | null> | ComputedRef<number | null>,
) {
    const page = usePage();
    const isLoading = ref(false);
    const categories = ref<SystemCategory[]>([]);
    const loadedSystemId = ref<number | null>(null);

    // Get initial categories from props if available
    const initialCategories = computed(() => {
        const systemCategories = page.props.systemCategories;

        // Handle both array format and object format for backward compatibility
        if (Array.isArray(systemCategories)) {
            return systemCategories;
        }

        // Legacy format: { categories: [...] }
        if (systemCategories && typeof systemCategories === 'object' && 'categories' in systemCategories) {
            return (systemCategories as SystemCategoriesData).categories ?? [];
        }

        return [];
    });

    // Load categories from API
    const loadCategories = async (targetSystemId: number) => {
        // If we already have the categories for this system, don't reload unless forced
        if (isLoading.value || loadedSystemId.value === targetSystemId) {
            return;
        }

        // Clear current categories to show skeleton/loading state
        categories.value = [];
        isLoading.value = true;
        try {
            const urlParams = new URLSearchParams(window.location.search);
            const draftId = urlParams.get('draft');

            router.reload({
                data: {
                    system_id: targetSystemId,
                    country_id: countryId.value || null,
                },
                only: ['systemCategories'],
                onSuccess: (page) => {
                    // Clean URL - keep only draft ID (same as old logic)
                    if (window.location.search.includes('system_id')) {
                        const cleanUrl = new URL(window.location.href);
                        const newParams = new URLSearchParams();
                        if (draftId) newParams.set('draft', draftId);

                        // We might want to keep other params? Old code cleared them.
                        // We will replicate old behavior roughly but safer
                        cleanUrl.search = newParams.toString();

                        // Only replace if changed
                        if (cleanUrl.toString() !== window.location.href) {
                            window.history.replaceState({}, '', cleanUrl.toString());
                        }
                    }

                    const systemCategories = page.props.systemCategories;

                    // Handle both array and object formats
                    if (Array.isArray(systemCategories)) {
                        categories.value = systemCategories;
                        loadedSystemId.value = targetSystemId;
                    } else if (systemCategories && typeof systemCategories === 'object' && 'categories' in systemCategories) {
                        const data = systemCategories as SystemCategoriesData;
                        categories.value = data.categories ?? [];
                        loadedSystemId.value = targetSystemId;
                    } else {
                        // Fallback: update loadedSystemId anyway to stop loading state
                        categories.value = [];
                        loadedSystemId.value = targetSystemId;
                    }
                },
                onError: () => {
                    console.error(
                        '[useSystemCategories] Error loading categories',
                    );
                    categories.value = [];
                    // Ensure we stop the loading state by marking the current system as "loaded" (even if it failed/errored)
                    loadedSystemId.value = targetSystemId;
                },
                onFinish: () => {
                    isLoading.value = false;
                },
            });
        } catch (error) {
            console.error(
                '[useSystemCategories] Error loading categories:',
                error,
            );
            categories.value = [];
            isLoading.value = false;
        }
    };

    // Watch for systemId changes to fetch new categories
    watch(
        () => unref(systemId),
        (newId, oldId) => {
            if (newId !== null) {
                // If the system ID changed, we must clear old categories and reload
                // unless we are already loading it.
                if (newId !== oldId || (categories.value.length === 0 && !isLoading.value)) {
                    loadCategories(newId);
                }
            } else {
                categories.value = [];
                loadedSystemId.value = null;
                isLoading.value = false;
            }
        },
        { immediate: true },
    );

    // Watch for initialCategories (server props) to update local state
    // This handles the initial page load or forced refreshes from outside
    // IMPORTANT: Only update if we're NOT currently loading, otherwise we'll
    // restore old data while fetching new data
    watch(
        initialCategories,
        (newVal) => {
            const currentSystemId = unref(systemId);
            // Only accept new data if:
            // 1. We have a valid system ID
            // 2. The new data is not empty
            // 3. We are NOT currently loading (to avoid restoring stale data)
            // 4. Either we have no data yet, or the loaded system doesn't match current
            if (
                currentSystemId !== null &&
                newVal.length > 0 &&
                !isLoading.value && // KEY: Don't update while loading!
                (categories.value.length === 0 ||
                    loadedSystemId.value !== currentSystemId)
            ) {
                categories.value = newVal;
                loadedSystemId.value = currentSystemId;
            }
        },
        { immediate: true },
    );

    return {
        categories: computed(() => categories.value),
        isLoading: computed(() => {
            const currentSystemId = unref(systemId);
            if (currentSystemId === null) return false;

            // It's only "loading" if we are currently fetching, 
            // OR if we have a system selected but haven't loaded its specific data yet.
            return isLoading.value || (loadedSystemId.value !== currentSystemId);
        }),
        loadCategories,
        reload: () => {
            const currentSystemId = unref(systemId);
            if (currentSystemId !== null) {
                loadedSystemId.value = null;
                loadCategories(currentSystemId);
            }
        },
    };
}

