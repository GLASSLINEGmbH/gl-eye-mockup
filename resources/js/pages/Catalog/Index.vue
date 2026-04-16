<script setup lang="ts">
import { computed, onMounted, ref } from 'vue';
import { usePage } from '@inertiajs/vue3';
import { Package2, TrendingUp, Search, X, Languages } from 'lucide-vue-next';
import { SidebarProvider, SidebarInset } from '@/shared/components/ui/sidebar';
import { Toaster } from '@/shared/components/ui/sonner';
import { ScrollArea } from '@/shared/components/ui/scroll-area';
import { Card, CardContent, CardHeader, CardTitle } from '@/shared/components/ui/card';
import { Separator } from '@/shared/components/ui/separator';
import { Button } from '@/shared/components/ui/button';
import { Input } from '@/shared/components/ui/input';
import { Badge } from '@/shared/components/ui/badge';
import AppSidebar from '@/shared/components/AppSidebar.vue';
import AppSidebarHeader from '@/shared/components/AppSidebarHeader.vue';
import EverySidebar from '@/layouts/sidebar/EverySidebar.vue';
import SystemOverviewCard from '@/Catalog/components/SystemOverviewCard.vue';
import ProductCard from '@/Catalog/components/ProductCard.vue';
import CategoryTranslationDialog from '@/Catalog/components/CategoryTranslationDialog.vue';
import AttributeTranslationDialog from '@/Catalog/components/AttributeTranslationDialog.vue';
import ProductVariantNameDialog from '@/Catalog/components/ProductVariantNameDialog.vue';
import { useCatalogNavigation } from '@/Catalog/composables/useCatalogNavigation';
import { useLocale } from '@/shared/composables/useLocale';
import type { CatalogPageProps, Product, ProductVariant, VariantAttribute, AttributeFilterGroup } from '@/Catalog/types/Catalog';

const props = defineProps<CatalogPageProps>();

const page = usePage();
const { t, localize } = useLocale();
const { selectGeneralCategory, selectSystem, selectCategory, prefetchSystem } = useCatalogNavigation(props);

const isOpen = computed(() => page.props.sidebarOpen ?? true);

// Translation dialog state
const isTranslationDialogOpen = ref(false);
const isAttributeTranslationDialogOpen = ref(false);
const isVariantNameDialogOpen = ref(false);
const selectedVariantForEdit = ref<ProductVariant | null>(null);
const canTranslateCatalog = computed(() => (page.props.auth as any)?.can?.['catalog.translate'] || false);
const currentWorkspace = computed(() => (page.props.workspace as any)?.active || null);
const selectedCollection = computed(() => {
    if (props.selectedNode?.type === 'system') {
        return sortedSystems.value.find(s => s.id === props.selectedNode?.id);
    } else if (props.selectedNode?.type === 'category' && props.selectedNode?.system_id) {
        return sortedSystems.value.find(s => s.id === props.selectedNode?.system_id);
    }
    return null;
});

const openTranslationDialog = () => {
    isTranslationDialogOpen.value = true;
};

const openAttributeTranslationDialog = () => {
    isAttributeTranslationDialogOpen.value = true;
};

const openVariantNameDialog = (variant: ProductVariant) => {
    selectedVariantForEdit.value = variant;
    isVariantNameDialogOpen.value = true;
};

// Computed data
const sortedGeneralCategories = computed(() => props.generalCategories || []);

const selectedGeneralCategory = computed(() => {
    if (!props.selectedNode) return null;

    const generalCategoryId = props.selectedNode.type === 'general_category'
        ? props.selectedNode.id
        : props.selectedNode.general_category_id;

    if (!generalCategoryId) return null;

    return sortedGeneralCategories.value.find(c => c.id === generalCategoryId);
});

const sortedSystems = computed(() => {
    if (!selectedGeneralCategory.value) return [];
    return props.systems || [];
});

const selectedSystem = computed(() => {
    if (!props.selectedNode) return null;

    if (props.selectedNode.type === 'system') {
        return props.selectedNode.id;
    } else if (props.selectedNode.type === 'category' && props.selectedNode.system_id) {
        return props.selectedNode.system_id;
    }

    return null;
});

const sortedCategories = computed(() => {
    if (!selectedSystem.value) return [];
    return props.componentTypes || [];
});

const selectedCategory = computed(() => {
    if (!props.selectedNode || props.selectedNode.type !== 'category') return null;
    return props.selectedNode.id;
});

// Variants from products
const sortedVariants = computed(() => {
    if (!selectedCategory.value) return [];
    const products = props.loadedProducts || [];
    const variants: Array<{ variant: ProductVariant; product: Product }> = [];

    products.forEach(product => {
        if (product.category_id === selectedCategory.value) {
            product.variants.forEach(variant => {
                variants.push({ variant, product });
            });
        }
    });

    return variants;
});

// Search and filters
const searchQuery = ref('');
const selectedAttributeFilters = ref<string[]>([]);

// Available attribute filters
const availableAttributeFilters = computed<AttributeFilterGroup[]>(() => {
    const filters: AttributeFilterGroup[] = [];

    if (!props.availableAttributes) return filters;

    props.availableAttributes.forEach(attr => {
        const values = new Map<string, string>();
        sortedVariants.value.forEach(({ variant }) => {
            variant.selected_options?.forEach((vAttr: VariantAttribute) => {
                if (vAttr.attribute_code === attr.code && vAttr.filterable) {
                    values.set(vAttr.value, vAttr.label || vAttr.value);
                }
            });
        });

        if (values.size > 0) {
            filters.push({
                key: attr.code,
                name: localize(attr.name),
                values: Array.from(values.entries()).map(([canonical, display]) => ({
                    canonical,
                    display,
                })),
            });
        }
    });

    return filters;
});

const hasActiveFilters = computed(
    () => searchQuery.value.trim() !== '' || selectedAttributeFilters.value.length > 0
);

// Filtered variants
const filteredVariants = computed(() => {
    let variants = sortedVariants.value;

    // Apply search
    if (searchQuery.value.trim()) {
        const query = searchQuery.value.toLowerCase();
        variants = variants.filter(({ variant, product }) => {
            const variantName = variant.name
                ? localize(variant.name)
                : localize(product.name);
            return (
                variantName.toLowerCase().includes(query) ||
                variant.sku.toLowerCase().includes(query)
            );
        });
    }

    // Apply attribute filters
    if (selectedAttributeFilters.value.length > 0) {
        const filtersByAttribute = new Map<string, string[]>();
        selectedAttributeFilters.value.forEach(filter => {
            const [key, value] = filter.split(':');
            if (!filtersByAttribute.has(key)) {
                filtersByAttribute.set(key, []);
            }
            filtersByAttribute.get(key)!.push(value);
        });

        variants = variants.filter(({ variant }) => {
            return Array.from(filtersByAttribute.entries()).every(([attributeKey, attributeValues]) => {
                return variant.selected_options?.some(
                    (attr: VariantAttribute) =>
                        attr.attribute_code === attributeKey && attributeValues.includes(attr.value)
                );
            });
        });
    }

    return variants;
});

// Event handlers
const handleGeneralCategorySelect = (category: { id: number }) => {
    selectGeneralCategory(category.id);
};

const handleSystemSelect = (systemId: number) => {
    selectSystem(systemId);
};

const handleProductCategorySelect = (category: { id: number }) => {
    if (selectedSystem.value) {
        selectCategory(category.id, selectedSystem.value);
    }
};

const toggleAttributeFilter = (key: string, value: string) => {
    const filterKey = `${key}:${value}`;
    const index = selectedAttributeFilters.value.indexOf(filterKey);
    if (index > -1) {
        selectedAttributeFilters.value.splice(index, 1);
    } else {
        selectedAttributeFilters.value.push(filterKey);
    }
};

const clearAllFilters = () => {
    searchQuery.value = '';
    selectedAttributeFilters.value = [];
};

// Scroll heights
const layoutHeight = ref('calc(100vh - 4rem)');
const columnHeight = ref('calc(100vh - 8rem)');
const systemsScrollHeight = ref('calc(100vh - 16rem)');
const categoriesScrollHeight = ref('calc(100vh - 16rem)');
const productsScrollHeight = ref('calc(100vh - 20rem)');

onMounted(() => {
    const updateHeights = () => {
        const headerHeight = 64;
        const availableHeight = window.innerHeight - headerHeight;
        layoutHeight.value = `${availableHeight}px`;
        columnHeight.value = `${availableHeight - 32}px`;
        systemsScrollHeight.value = `${availableHeight - 128}px`;
        categoriesScrollHeight.value = `${availableHeight - 128}px`;
        productsScrollHeight.value = `${availableHeight - 160}px`;
    };

    updateHeights();
    window.addEventListener('resize', updateHeights);
});

// Breadcrumbs
const breadcrumbs = computed(() => [
    { title: t('catalog.catalog'), href: '/catalog' },
]);


</script>

<template>
    <SidebarProvider :default-open="isOpen">
        <AppSidebar />
        <SidebarInset class="overflow-x-hidden">
            <AppSidebarHeader :breadcrumbs="breadcrumbs" :app-nav-items="[]" />

            <EverySidebar class="rounded-lg bg-background h-full" :layout-height="layoutHeight"
                :sidebar-height="columnHeight" :content-height="columnHeight" sidebar-min-width="fit-content">
                <!-- Column 1: General Categories -->
                <template #sidebar>
                    <div class="flex flex-col gap-2 px-5 h-full">
                        <div class="flex flex-col gap-4 shrink-0">
                            <h2 class="text-xl font-bold text-muted-foreground">
                                {{ t('catalog.categories') }}
                            </h2>
                        </div>
                        <Separator class="my-2" />

                        <div v-if="sortedGeneralCategories.length"
                            class="space-y-2 flex-1 overflow-y-auto min-h-[12rem]">
                            <div class="px-1 pb-1 text-xs uppercase text-foreground/60 font-semibold">
                                {{ t('catalog.generalCategories') }}
                            </div>
                            <div class="flex flex-col gap-1">
                                <Button v-for="category in sortedGeneralCategories" :key="category.id" variant="ghost"
                                    class="justify-start text-left h-auto py-2 px-3 hover:bg-accent transition-colors"
                                    :class="{
                                        'bg-primary/10 text-primary font-semibold':
                                            props.selectedNode?.type === 'general_category' &&
                                            props.selectedNode?.id === category.id,
                                    }" @click="handleGeneralCategorySelect(category)">
                                    <div class="flex flex-col items-start w-full gap-0.5">
                                        <span class="font-medium text-sm">{{ localize(category.name) }}</span>
                                        <span class="text-xs text-muted-foreground flex items-center gap-1.5">
                                            {{ category.collections_count ?? 0 }}
                                            {{
                                                (category.collections_count ?? 0) === 1
                                                    ? t('catalog.system')
                                                    : t('catalog.systems')
                                            }}
                                        </span>
                                    </div>
                                </Button>
                            </div>
                        </div>
                        <div v-else
                            class="flex-1 flex items-center justify-center text-sm text-muted-foreground min-h-[12rem]">
                            <p>{{ t('catalog.noCategoriesFound') }}</p>
                        </div>
                    </div>
                </template>

                <!-- Columns 2 & 3: Systems + Products -->
                <main class="flex-1 min-w-0 min-h-0 flex flex-col">
                    <div v-if="props.selectedNode" class="flex-1 flex flex-col lg:flex-row gap-4 min-h-0">
                        <!-- Column 2: Systems -->
                        <div v-if="
                            props.selectedNode?.type === 'general_category' ||
                            props.selectedNode?.type === 'system' ||
                            props.selectedNode?.type === 'category'
                        "
                            class="shrink-0 min-h-0 flex flex-col transition-all duration-300 ease-in-out w-fit overflow-hidden max-w-[24rem]">
                            <Card class="flex-1 flex flex-col min-h-0 overflow-hidden w-full">
                                <CardHeader class="shrink-0">
                                    <CardTitle class="flex items-center gap-2">
                                        <TrendingUp class="h-5 w-5" />
                                        {{ t('catalog.systems') }}
                                    </CardTitle>
                                </CardHeader>

                                <CardContent class="flex-1 p-0 min-h-0 overflow-hidden">
                                    <ScrollArea :style="{ height: systemsScrollHeight }" class="border-t">
                                        <div class="p-4 space-y-3 pb-8">
                                            <div v-if="sortedSystems.length === 0" class="text-center py-8">
                                                <p class="text-muted-foreground">
                                                    {{ t('catalog.noSystemsAvailable') }}
                                                </p>
                                            </div>
                                            <SystemOverviewCard v-else v-for="system in sortedSystems" :key="system.id"
                                                :system="system" :is-selected="selectedSystem === system.id"
                                                @select="handleSystemSelect" @mouseenter="prefetchSystem(system.id)" />
                                        </div>
                                    </ScrollArea>
                                </CardContent>
                            </Card>
                        </div>

                        <!-- Column 3: Component Types + Products -->
                        <div class="flex-1 flex flex-col lg:flex-row gap-2 lg:gap-3 min-h-0">
                            <!-- Component Types Sidebar -->
                            <div v-if="props.selectedNode?.type === 'system' || props.selectedNode?.type === 'category'"
                                class="shrink-0 min-h-0 flex flex-col transition-all duration-300 ease-in-out w-fit overflow-hidden max-w-[20rem]">
                                <Card class="flex-1 flex flex-col min-h-0 overflow-hidden">
                                    <CardHeader class="pb-2 shrink-0">
                                        <CardTitle class="flex items-center justify-between text-sm">
                                            <span>{{ t('catalog.categories') }}</span>
                                            <div class="flex items-center gap-2">
                                                <Button
                                                    v-if="canTranslateCatalog && (props.selectedNode?.type === 'system' || props.selectedNode?.type === 'category')"
                                                    variant="ghost"
                                                    size="icon"
                                                    class="h-7 w-7"
                                                    @click="openTranslationDialog"
                                                    :title="t('catalog.manageTranslations')"
                                                >
                                                    <Languages class="h-4 w-4" />
                                                </Button>
                                                <span v-if="sortedCategories.length > 0"
                                                    class="text-xs text-muted-foreground">
                                                    {{ sortedCategories.length }}
                                                </span>
                                            </div>
                                        </CardTitle>
                                    </CardHeader>

                                    <CardContent class="flex-1 p-0 min-h-0 overflow-hidden">
                                        <ScrollArea :style="{ height: categoriesScrollHeight }" class="border-t">
                                            <div class="p-4 space-y-3 pb-8">
                                                <div v-if="sortedCategories.length === 0" class="text-center py-8">
                                                    <p class="text-muted-foreground">
                                                        {{ t('catalog.noCategoriesAvailable') }}
                                                    </p>
                                                </div>
                                                <!-- Category cards matching System card style -->
                                                <Card v-else v-for="category in sortedCategories" :key="category.id"
                                                    class="cursor-pointer transition-all duration-200 hover:shadow-md mb-3 border-muted-foreground/30"
                                                    :class="{
                                                        'border-primary bg-primary/10 shadow-sm': selectedCategory === category.id,
                                                        'hover:border-primary/50': selectedCategory !== category.id,
                                                    }"
                                                    @click="handleProductCategorySelect(category)">
                                                    <CardContent class="p-3">
                                                        <div class="flex items-start gap-2">
                                                            <!-- Category Icon -->
                                                            <div class="w-12 h-12 rounded-md flex items-center justify-center shrink-0 bg-muted">
                                                                <Package2 class="w-6 h-6 text-muted-foreground" />
                                                            </div>
                                                            <!-- Category Info -->
                                                            <div class="flex-1 min-w-0">
                                                                <h3 class="font-semibold text-xs truncate"
                                                                    :class="selectedCategory === category.id ? 'text-primary' : 'text-foreground'">
                                                                    {{ localize(category.name) }}
                                                                </h3>
                                                                <div class="flex items-center gap-2 mt-1.5 text-[11px] text-muted-foreground">
                                                                    <span class="flex items-center gap-1">
                                                                        Total variants:
                                                                        <span class="font-medium">{{ category.variants_count ?? 0 }}</span>
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </CardContent>
                                                </Card>
                                            </div>
                                        </ScrollArea>
                                    </CardContent>
                                </Card>
                            </div>

                            <!-- Products Display -->
                            <div class="flex-1 min-h-0 flex flex-col">
                                <div v-if="selectedCategory" class="flex-1 min-h-0 flex flex-col">
                                    <Card class="flex-1 flex flex-col gap-0 min-h-0 overflow-hidden">
                                        <CardHeader class="pb-2 shrink-0">
                                            <div class="flex items-center gap-2">
                                                <div class="p-1.5 rounded-md bg-primary/10">
                                                    <Package2 class="h-4 w-4 text-primary" />
                                                </div>
                                                <div>
                                                    <div class="flex items-center gap-2">
                                                        <CardTitle class="text-lg font-semibold">
                                                            {{
                                                                localize(
                                                                    sortedCategories.find(c => c.id === selectedCategory)
                                                                        ?.name || {},
                                                                )
                                                            }}
                                                        </CardTitle>
                                                        <Button
                                                            v-if="canTranslateCatalog && selectedCategory"
                                                            variant="ghost"
                                                            size="icon"
                                                            class="h-7 w-7"
                                                            @click="openAttributeTranslationDialog"
                                                            :title="t('catalog.manageAttributeTranslations')"
                                                        >
                                                            <Languages class="h-4 w-4" />
                                                        </Button>
                                                    </div>
                                                    <p class="text-xs text-muted-foreground">
                                                        {{ filteredVariants.length }}
                                                        {{
                                                            filteredVariants.length === 1
                                                                ? t('catalog.variant')
                                                                : t('catalog.variantPlural')
                                                        }}
                                                    </p>
                                                </div>
                                            </div>

                                            <!-- Search and Filters -->
                                            <div class="mt-4 space-y-2">
                                                <div class="flex items-center gap-2">
                                                    <div class="relative flex-1">
                                                        <Search
                                                            class="absolute left-3 top-1/2 transform -translate-y-1/2 h-4 w-4 text-muted-foreground" />
                                                        <Input v-model="searchQuery"
                                                            :placeholder="t('catalog.searchVariants')"
                                                            class="pl-9 pr-9 h-9" />
                                                        <button v-if="searchQuery.trim()" @click="searchQuery = ''"
                                                            class="absolute right-3 top-1/2 transform -translate-y-1/2 text-muted-foreground hover:text-foreground">
                                                            <X class="h-4 w-4" />
                                                        </button>
                                                    </div>
                                                    <Button v-if="hasActiveFilters" variant="ghost" size="sm"
                                                        @click="clearAllFilters" class="h-9 text-xs shrink-0">
                                                        <X class="h-3 w-3 mr-1" />
                                                        {{ t('common.clear') }}
                                                    </Button>
                                                </div>

                                                <!-- Filter Badges -->
                                                <div v-if="availableAttributeFilters.length > 0"
                                                    class="flex flex-wrap items-center gap-x-2 gap-y-1.5">
                                                    <template v-for="filter in availableAttributeFilters"
                                                        :key="filter.key">
                                                        <span
                                                            class="text-xs font-medium text-muted-foreground capitalize shrink-0">
                                                            {{ filter.name }}:
                                                        </span>
                                                        <div class="flex flex-wrap gap-1.5">
                                                            <Badge v-for="value in filter.values" :key="value.canonical"
                                                                :variant="selectedAttributeFilters.includes(
                                                                    `${filter.key}:${value.canonical}`,
                                                                )
                                                                    ? 'default'
                                                                    : 'outline'
                                                                    "
                                                                class="cursor-pointer text-xs transition-colors h-6 px-2"
                                                                @click="toggleAttributeFilter(filter.key, value.canonical)">
                                                                {{ value.display }}
                                                            </Badge>
                                                        </div>
                                                    </template>
                                                </div>
                                            </div>
                                        </CardHeader>

                                        <CardContent class="flex-1 p-0 min-h-0 flex flex-col overflow-hidden">
                                            <ScrollArea :style="{ height: productsScrollHeight }"
                                                class="transition-[height] duration-200 ease-out">
                                                <div v-if="filteredVariants.length === 0" class="text-center py-12">
                                                    <div class="flex flex-col items-center gap-4">
                                                        <div class="p-4 rounded-full bg-muted/50">
                                                            <Package2 class="h-8 w-8 text-muted-foreground" />
                                                        </div>
                                                        <div>
                                                            <p class="font-medium">{{ t('catalog.noProductsFound') }}
                                                            </p>
                                                            <p class="text-sm text-muted-foreground mt-1">
                                                                {{ t('catalog.tryDifferentFilters') }}
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div v-else class="p-4 pb-6 product-grid grid gap-2">
                                                    <ProductCard v-for="{ variant, product } in filteredVariants"
                                                        :key="variant.id" :variant="variant" :product="product"
                                                        @edit-name="openVariantNameDialog" />
                                                </div>
                                            </ScrollArea>
                                        </CardContent>
                                    </Card>
                                </div>
                            </div>
                        </div>
                    </div>
                </main>
            </EverySidebar>
        </SidebarInset>

        <!-- Category Translation Dialog -->
        <CategoryTranslationDialog
            v-model:open="isTranslationDialogOpen"
            :workspace="currentWorkspace"
            :collection-id="selectedCollection?.id || null"
            :collection-name="selectedCollection ? localize(selectedCollection.name) : ''"
            @success="() => {}"
        />

        <!-- Attribute Translation Dialog -->
        <AttributeTranslationDialog
            v-model:open="isAttributeTranslationDialogOpen"
            :workspace="currentWorkspace"
            :category-id="selectedCategory || null"
            :category-name="selectedCategory ? localize(sortedCategories.find(c => c.id === selectedCategory)?.name || {}) : ''"
            @success="() => {}"
        />

        <!-- Product Variant Name Dialog -->
        <ProductVariantNameDialog
            v-model:open="isVariantNameDialogOpen"
            :workspace="currentWorkspace"
            :variant="selectedVariantForEdit"
            :variant-sku="selectedVariantForEdit?.sku"
            @success="() => {}"
        />
    </SidebarProvider>

    <!-- Toast notifications -->
    <Toaster position="bottom-left" :expand="true" rich-colors />
</template>

<style scoped>
.product-grid {
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
}
</style>

