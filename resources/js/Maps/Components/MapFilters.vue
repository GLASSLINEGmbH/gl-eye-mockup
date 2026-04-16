<script setup lang="ts">
import { ref, computed } from 'vue';
import { useI18n } from 'vue-i18n';
import { Card, CardContent, CardHeader, CardTitle } from '@/shared/components/ui/card';
import { Button } from '@/shared/components/ui/button';
import { Checkbox } from '@/shared/components/ui/checkbox';
import { Search, Filter, RefreshCcw, Loader2 } from 'lucide-vue-next';
import { usePage } from '@inertiajs/vue3';
import { ScrollArea } from '@/shared/components/ui/scroll-area';

const { t } = useI18n();
const page = usePage();

interface ColorConfig {
    [key: string]: { color: string; label: string };
}

interface Props {
    searchQuery: string;
    showCustomers: boolean;
    showLeads: boolean;
    selectedShapes: string[];
    selectedColors: string[];
    selectedRegions: number[];
    colorConfig: ColorConfig;
    regions?: Array<{ id: number; name: string }>;
    isLoading: boolean;
    isSearching: boolean;
}

const props = withDefaults(defineProps<Props>(), {
    selectedRegions: () => [],
    regions: () => [],
});

const emit = defineEmits<{
    (e: 'update:searchQuery', value: string): void;
    (e: 'update:showCustomers', value: boolean): void;
    (e: 'update:showLeads', value: boolean): void;
    (e: 'update:selectedShapes', value: string[]): void;
    (e: 'update:selectedColors', value: string[]): void;
    (e: 'update:selectedRegions', value: number[]): void;
    (e: 'reload'): void;
}>();

const modelShowCustomers = computed({
    get: () => props.showCustomers,
    set: (val) => emit('update:showCustomers', val)
});

const modelShowLeads = computed({
    get: () => props.showLeads,
    set: (val) => emit('update:showLeads', val)
});

const showRegions = computed(() => {
    const workspace = page.props.workspace as any;
    return workspace?.active?.country?.code === 'DE';
});

const toggleShape = (shape: string) => {
    const newShapes = props.selectedShapes.includes(shape)
        ? props.selectedShapes.filter(s => s !== shape)
        : [...props.selectedShapes, shape];

    emit('update:selectedShapes', newShapes);
};

const toggleColor = (color: string) => {
    const newColors = props.selectedColors.includes(color)
        ? props.selectedColors.filter(c => c !== color)
        : [...props.selectedColors, color];

    emit('update:selectedColors', newColors);
};

const toggleRegion = (regionId: number) => {
    const newRegions = props.selectedRegions.includes(regionId)
        ? props.selectedRegions.filter(id => id !== regionId)
        : [...props.selectedRegions, regionId];

    emit('update:selectedRegions', newRegions);
};
</script>

<template>
    <Card
        class="w-80 shrink-0 flex flex-col h-full border border-zinc-200/50 dark:border-white/5 bg-white/50 dark:bg-zinc-900/50 backdrop-blur-xl shadow-xl overflow-hidden">
        <CardHeader class="pb-3 space-y-4">
            <div class="flex items-center justify-between">
                <CardTitle class="flex items-center gap-2.5 text-lg font-bold">
                    <div class="p-2 rounded-lg bg-primary/10 text-primary">
                        <Filter class="h-4 w-4" />
                    </div>
                    {{ t('maps.filters.title') || 'Map Filters' }}
                </CardTitle>
                <Button variant="ghost" size="icon" @click="emit('reload')" :disabled="isLoading"
                    class="h-9 w-9 rounded-xl hover:bg-zinc-100 dark:hover:bg-white/5 transition-all">
                    <RefreshCcw class="h-4 w-4 text-zinc-500" :class="{ 'animate-spin': isLoading }" />
                </Button>
            </div>

            <!-- Search Input -->
            <div class="relative group">
                <Search
                    class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-zinc-500 group-focus-within:text-primary transition-colors" />
                <input :value="searchQuery"
                    @input="emit('update:searchQuery', ($event.target as HTMLInputElement).value)" type="search"
                    :placeholder="t('common.search') || 'Search name, company...'"
                    class="flex h-11 w-full rounded-xl border border-zinc-200 dark:border-white/10 bg-white/50 dark:bg-zinc-950/50 px-4 py-2 text-sm shadow-sm transition-all focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none pl-10" />
                <Loader2 v-if="isSearching"
                    class="absolute right-3 top-1/2 -translate-y-1/2 h-4 w-4 animate-spin text-primary" />
            </div>
        </CardHeader>

        <ScrollArea class="flex-1 px-6 min-h-0">
            <div class="py-4 space-y-8">
                <!-- Type Filters -->
                <div class="space-y-4">
                    <h3 class="text-[10px] font-bold uppercase tracking-widest text-zinc-500 px-1">
                        {{ t('maps.filters.types') || 'Point Types' }}
                    </h3>
                    <div class="space-y-3">
                        <div
                            class="flex items-center gap-3 p-3 rounded-xl bg-white/40 dark:bg-white/5 border border-transparent hover:border-zinc-200 dark:hover:border-white/10 transition-all cursor-pointer group">
                            <Checkbox id="show-customers" :model-value="modelShowCustomers"
                                @update:model-value="modelShowCustomers = $event === true" />
                            <label for="show-customers"
                                class="text-sm font-semibold cursor-pointer select-none text-zinc-700 dark:text-zinc-300 group-hover:text-zinc-900 dark:group-hover:text-white transition-colors">
                                {{ t('common.navigation.customers') }}
                            </label>
                        </div>
                        <div
                            class="flex items-center gap-3 p-3 rounded-xl bg-white/40 dark:bg-white/5 border border-transparent hover:border-zinc-200 dark:hover:border-white/10 transition-all cursor-pointer group">
                            <Checkbox id="show-leads" :model-value="modelShowLeads"
                                @update:model-value="modelShowLeads = $event === true" />
                            <label for="show-leads"
                                class="text-sm font-semibold cursor-pointer select-none text-zinc-700 dark:text-zinc-300 group-hover:text-zinc-900 dark:group-hover:text-white transition-colors">
                                {{ t('common.navigation.leads') }}
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Status Filters (Shapes) -->
                <div class="space-y-4">
                    <h3 class="text-[10px] font-bold uppercase tracking-widest text-zinc-500 px-1">
                        {{ t('maps.filters.status') || 'Visit Status' }}
                    </h3>
                    <div class="space-y-2">
                        <!-- Not Visited (Circle) -->
                        <div class="flex items-center gap-3 p-2.5 rounded-xl border border-transparent hover:bg-white/40 dark:hover:bg-white/5 transition-all cursor-pointer group"
                            @click="toggleShape('circle')">
                            <Checkbox id="shape-circle" :model-value="selectedShapes.includes('circle')"
                                @update:model-value="toggleShape('circle')" @click.stop />
                            <div class="flex items-center justify-between flex-1 min-w-0">
                                <label for="shape-circle"
                                    class="text-xs font-semibold cursor-pointer select-none text-zinc-700 dark:text-zinc-300 group-hover:text-zinc-900 dark:group-hover:text-white transition-colors">
                                    {{ t('maps.filters.not_visited') || 'Not Visited' }}
                                </label>
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none"
                                    xmlns="http://www.w3.org/2000/svg"
                                    class="text-zinc-500 group-hover:text-primary transition-colors">
                                    <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2.5" />
                                    <circle cx="12" cy="12" r="4" fill="currentColor" />
                                </svg>
                            </div>
                        </div>

                        <!-- Visited Recently (Triangle -> External) -->
                        <div class="flex items-center gap-3 p-2.5 rounded-xl border border-transparent hover:bg-white/40 dark:hover:bg-white/5 transition-all cursor-pointer group"
                            @click="toggleShape('triangle')">
                            <Checkbox id="shape-triangle" :model-value="selectedShapes.includes('triangle')"
                                @update:model-value="toggleShape('triangle')" @click.stop />
                            <div class="flex items-center justify-between flex-1 min-w-0">
                                <label for="shape-triangle"
                                    class="text-xs font-semibold cursor-pointer select-none text-zinc-700 dark:text-zinc-300 group-hover:text-zinc-900 dark:group-hover:text-white transition-colors">
                                    {{ t('maps.filters.external_visit') || 'External Visit' }}
                                </label>
                                <svg width="14" height="14" viewBox="0 0 30 30" fill="none"
                                    xmlns="http://www.w3.org/2000/svg"
                                    class="text-zinc-500 group-hover:text-primary transition-colors">
                                    <path d="M15 2L28 25H2L15 2Z" stroke="currentColor" stroke-width="3" />
                                    <path d="M15 8L22 21H8L15 8Z" fill="currentColor" />
                                </svg>
                            </div>
                        </div>

                        <!-- Internal Visit (Hexagon) -->
                        <div class="flex items-center gap-3 p-2.5 rounded-xl border border-transparent hover:bg-white/40 dark:hover:bg-white/5 transition-all cursor-pointer group"
                            @click="toggleShape('hexagon')">
                            <Checkbox id="shape-hexagon" :model-value="selectedShapes.includes('hexagon')"
                                @update:model-value="toggleShape('hexagon')" @click.stop />
                            <div class="flex items-center justify-between flex-1 min-w-0">
                                <label for="shape-hexagon"
                                    class="text-xs font-semibold cursor-pointer select-none text-zinc-700 dark:text-zinc-300 group-hover:text-zinc-900 dark:group-hover:text-white transition-colors">
                                    {{ t('maps.filters.internal_visit') || 'Internal Visit' }}
                                </label>
                                <!-- Hexagon SVG -->
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="text-zinc-500 group-hover:text-primary transition-colors">
                                    <path d="M12 2L21 7V17L12 22L3 17V7L12 2Z" stroke="currentColor" stroke-width="2.5" stroke-linejoin="round"/>
                                    <path d="M12 6L18 9V15L12 18L6 15V9L12 6Z" fill="currentColor" opacity="0.5"/>
                                </svg>
                            </div>
                        </div>

                        <!-- Visited Long Ago (Square) -->
                        <div class="flex items-center gap-3 p-2.5 rounded-xl border border-transparent hover:bg-white/40 dark:hover:bg-white/5 transition-all cursor-pointer group"
                            @click="toggleShape('square')">
                            <Checkbox id="shape-square" :model-value="selectedShapes.includes('square')"
                                @update:model-value="toggleShape('square')" @click.stop />
                            <div class="flex items-center justify-between flex-1 min-w-0">
                                <label for="shape-square"
                                    class="text-xs font-semibold cursor-pointer select-none text-zinc-700 dark:text-zinc-300 group-hover:text-zinc-900 dark:group-hover:text-white transition-colors">
                                    {{ t('maps.filters.visited_long_ago') || 'Visited (> 1 Year)' }}
                                </label>
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none"
                                    xmlns="http://www.w3.org/2000/svg"
                                    class="text-zinc-500 group-hover:text-primary transition-colors">
                                    <rect x="3" y="3" width="18" height="18" rx="2" stroke="currentColor"
                                        stroke-width="2.5" />
                                    <rect x="8" y="8" width="8" height="8" rx="1" fill="currentColor" />
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Region Filters -->
                <div v-if="regions.length && showRegions" class="space-y-4">
                    <h3 class="text-[10px] font-bold uppercase tracking-widest text-zinc-500 px-1">
                        {{ t('maps.filters.regions') || 'Regions / Territories' }}
                    </h3>
                    <div class="flex flex-wrap gap-2">
                        <div v-for="region in regions" :key="region.id" @click="toggleRegion(region.id)"
                            class="px-3 py-1.5 rounded-full text-[10px] font-bold border transition-all cursor-pointer select-none"
                            :class="selectedRegions.includes(region.id)
                                ? 'bg-primary/20 border-primary text-primary shadow-sm ring-1 ring-primary/20'
                                : 'bg-white/40 dark:bg-white/5 border-transparent text-zinc-500 hover:border-zinc-200 dark:hover:border-white/20 hover:text-zinc-700 dark:hover:text-zinc-300'
                                ">
                            {{ region.name }}
                        </div>
                    </div>
                </div>

                <!-- Color Filters -->
                <div class="space-y-4">
                    <h3 class="text-[10px] font-bold uppercase tracking-widest text-zinc-500 px-1">
                        {{ t('maps.filters.colors') || 'Revenue Status' }}
                    </h3>
                    <div class="grid gap-2">
                        <div v-for="(config, color) in colorConfig" :key="color"
                            class="flex items-center gap-3 p-2.5 rounded-xl border border-transparent hover:bg-white/40 dark:hover:bg-white/5 transition-all cursor-pointer group"
                            @click="toggleColor(String(color))">
                            <Checkbox :id="`color-${color}`" :model-value="selectedColors.includes(String(color))"
                                @update:model-value="toggleColor(String(color))" @click.stop />
                            <div class="flex items-center gap-3 flex-1 min-w-0">
                                <div class="h-2.5 w-2.5 rounded-full shadow-sm ring-2 ring-white/10"
                                    :style="{ backgroundColor: config.color }"></div>
                                <label :for="`color-${color}`"
                                    class="text-xs font-medium cursor-pointer leading-none text-zinc-500 dark:text-zinc-400 group-hover:text-zinc-200 transition-colors truncate">
                                    {{ config.label }}
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <slot name="stats"></slot>
            </div>
        </ScrollArea>
    </Card>
</template>
