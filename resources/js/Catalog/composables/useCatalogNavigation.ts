import { router } from '@inertiajs/vue3';
import type { CatalogPageProps } from '../types/Catalog';

/**
 * Composable for catalog navigation
 * Handles navigation between general categories, systems, and component types
 */
export function useCatalogNavigation(props?: CatalogPageProps) {
    /**
     * Navigate to a general category
     */
    const selectGeneralCategory = (id: number) => {
        router.get(`/catalog/general-category/${id}`, {}, {
            preserveState: true,
            preserveScroll: true,
            only: ['selectedGeneralCategory', 'systems', 'selectedNode'],
        });
    };

    /**
     * Navigate to a system
     */
    const selectSystem = (id: number) => {
        router.get(`/catalog/system/${id}`, {}, {
            preserveState: true,
            preserveScroll: true,
            only: ['selectedSystem', 'componentTypes', 'selectedNode'],
        });
    };

    /**
     * Navigate to a component type (category) within a system
     */
    const selectCategory = (id: number, systemId: number) => {
        router.get(`/catalog/system/${systemId}/category/${id}`, {}, {
            preserveState: true,
            preserveScroll: true,
            only: ['selectedCategory', 'loadedProducts', 'availableAttributes', 'selectedNode'],
        });
    };

    /**
     * Prefetch data for a route (Inertia v2 feature)
     */
    const prefetchGeneralCategory = (id: number) => {
        router.prefetch(`/catalog/general-category/${id}`);
    };

    const prefetchSystem = (id: number) => {
        router.prefetch(`/catalog/system/${id}`);
    };

    const prefetchCategory = (id: number, systemId: number) => {
        router.prefetch(`/catalog/system/${systemId}/category/${id}`);
    };

    return {
        selectGeneralCategory,
        selectSystem,
        selectCategory,
        prefetchGeneralCategory,
        prefetchSystem,
        prefetchCategory,
    };
}

