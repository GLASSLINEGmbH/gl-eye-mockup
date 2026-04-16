<script setup lang="ts">
import { ref, watch } from 'vue';
import { useI18n } from 'vue-i18n';
import draggable from 'vuedraggable';
import { useRoutePlanner } from '@/Maps/Composables/useRoutePlanner';
import { X, GripVertical, MapPin, Navigation, Route, Trash2, Save, Loader2, ChevronDown, ChevronUp, Clock, MapPinned, Minus } from 'lucide-vue-next';
import { Button } from '@/shared/components/ui/button';
import { ScrollArea } from '@/shared/components/ui/scroll-area';

const { t } = useI18n();

const {
    stops,
    startingPoint,
    routeResult,
    isCalculating,
    savedRoutes,
    isLoadingRoutes,
    currentLocation,
    hasStops,
    canOptimize,
    stopCount,
    isFull,
    removeStop,
    reorderStops,
    clearStops,
    requestCurrentLocation,
    calculateRoute,
    optimizeRoute,
    openInGoogleMaps,
    saveRoute,
    loadRoute,
    deleteSavedRoute,
    exitRouteMode,
    formatDistance,
    formatDuration,
    formatAddress,
} = useRoutePlanner();

const showSavedRoutes = ref(false);
const isSaving = ref(false);
const routeName = ref('');

// Request current location on mount
requestCurrentLocation().catch(() => {
    // User denied or geolocation not available — that's okay
});

function onDragEnd() {
    reorderStops([...stops.value]);
}

async function handleOptimize() {
    await optimizeRoute();
}

async function handleCalculate() {
    await calculateRoute();
}

async function handleSave() {
    isSaving.value = true;
    try {
        await saveRoute(routeName.value || undefined);
        routeName.value = '';
    } finally {
        isSaving.value = false;
    }
}

async function handleLoadRoute(routeId: number) {
    await loadRoute(routeId);
    showSavedRoutes.value = false;
}

async function handleDeleteRoute(routeId: number) {
    await deleteSavedRoute(routeId);
}

function formatRouteDate(isoDate: string): string {
    return new Date(isoDate).toLocaleDateString('de-DE', {
        day: '2-digit',
        month: '2-digit',
        year: 'numeric',
    });
}

function formatSavedDistance(meters: number | null): string {
    if (!meters) return '';
    return formatDistance(meters);
}

function formatSavedDuration(seconds: number | null): string {
    if (!seconds) return '';
    return formatDuration(seconds);
}
</script>

<template>
    <div
        class="absolute top-4 right-4 bottom-4 w-[380px] z-30 flex flex-col rounded-2xl bg-zinc-900/85 backdrop-blur-xl border border-white/10 shadow-2xl overflow-hidden"
    >
        <!-- Header -->
        <div class="flex items-center justify-between px-5 py-4 border-b border-white/5">
            <div class="flex items-center gap-2.5">
                <Route class="h-5 w-5 text-blue-400" />
                <h2 class="text-base font-bold text-white tracking-tight">
                    {{ t('maps.route_planner.title', 'Route Planner') }}
                </h2>
            </div>
            <button
                @click="exitRouteMode"
                class="p-1.5 rounded-lg hover:bg-white/10 text-zinc-400 hover:text-white transition-colors"
            >
                <X class="h-4 w-4" />
            </button>
        </div>

        <!-- Scrollable body -->
        <ScrollArea class="flex-1 overflow-hidden min-h-0">
            <div class="px-5 py-4 space-y-3 max-w-full">
            <!-- Starting point -->
            <div class="flex items-center gap-3 p-3 rounded-xl bg-zinc-800/60 border border-white/5">
                <div class="flex items-center justify-center w-8 h-8 rounded-lg bg-emerald-500/20">
                    <MapPin class="h-4 w-4 text-emerald-400" />
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-[11px] font-semibold text-zinc-500 uppercase tracking-wider">
                        {{ t('maps.route_planner.start_point', 'Start Point') }}
                    </p>
                    <p class="text-sm text-white truncate">
                        <template v-if="currentLocation">
                            {{ t('maps.route_planner.current_location', 'Current Location') }}
                        </template>
                        <template v-else-if="startingPoint.address">
                            {{ startingPoint.address }}
                        </template>
                        <template v-else>
                            <button
                                @click="requestCurrentLocation()"
                                class="text-blue-400 hover:text-blue-300 text-xs"
                            >
                                {{ t('maps.route_planner.use_my_location', '📍 Use My Location') }}
                            </button>
                        </template>
                    </p>
                </div>
            </div>

            <!-- Empty state -->
            <div v-if="!hasStops" class="py-8 flex flex-col items-center gap-2 text-center">
                <MapPinned class="h-10 w-10 text-zinc-600" />
                <p class="text-sm text-zinc-400 font-medium">
                    {{ t('maps.route_planner.empty_title', 'No stops added yet') }}
                </p>
                <p class="text-xs text-zinc-500">
                    {{ t('maps.route_planner.empty_hint', 'Click on markers on the map to add stops to your route') }}
                </p>
            </div>

            <!-- Stops list (draggable) -->
            <draggable
                v-if="hasStops"
                :list="stops"
                item-key="order"
                handle=".drag-handle"
                ghost-class="opacity-30"
                @end="onDragEnd"
                class="space-y-1"
            >
                <template #item="{ element, index }">
                    <div>
                        <!-- Stop card -->
                        <div class="flex items-center gap-2.5 p-3 rounded-xl bg-zinc-800/60 border border-white/5 group hover:border-white/10 transition-colors">
                            <!-- Drag handle -->
                            <div class="drag-handle cursor-grab active:cursor-grabbing p-0.5 text-zinc-600 hover:text-zinc-400 transition-colors">
                                <GripVertical class="h-4 w-4" />
                            </div>

                            <!-- Number badge -->
                            <div class="flex items-center justify-center w-7 h-7 rounded-lg bg-blue-500/20 text-blue-400 text-xs font-bold shrink-0">
                                {{ index + 1 }}
                            </div>

                            <!-- Info -->
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-semibold text-white break-words">
                                    {{ element.point.company || element.point.name || 'Unknown' }}
                                </p>
                                <p class="text-[11px] text-zinc-500 truncate">
                                    {{ formatAddress(element.point) || 'No address' }}
                                </p>
                            </div>

                            <!-- Remove button -->
                            <button
                                @click="removeStop(index)"
                                class="p-1 rounded-md opacity-0 group-hover:opacity-100 hover:bg-red-500/20 text-zinc-500 hover:text-red-400 transition-all"
                            >
                                <Minus class="h-3.5 w-3.5" />
                            </button>
                        </div>

                        <!-- Leg info (between stops) -->
                        <div
                            v-if="routeResult && routeResult.legs[index] && index < stops.length - 1"
                            class="flex items-center justify-center gap-1.5 py-1.5"
                        >
                            <div class="h-3 border-l border-dashed border-zinc-700" />
                            <span class="text-[10px] text-zinc-500 font-medium">
                                {{ routeResult.legs[index]?.distance }} · {{ routeResult.legs[index]?.duration }}
                            </span>
                            <div class="h-3 border-l border-dashed border-zinc-700" />
                        </div>
                    </div>
                </template>
            </draggable>

            <!-- Stop count / limit -->
            <div v-if="hasStops" class="flex items-center justify-between px-1">
                <span class="text-[10px] text-zinc-600 font-medium">
                    {{ stopCount }}/{{ 25 }} {{ t('maps.route_planner.stops', 'stops') }}
                </span>
                <button
                    @click="clearStops"
                    class="text-[10px] text-zinc-500 hover:text-red-400 font-medium transition-colors"
                >
                    {{ t('maps.route_planner.clear_all', 'Clear all') }}
                </button>
            </div>

            <!-- Route summary -->
            <div
                v-if="routeResult"
                class="p-3.5 rounded-xl bg-zinc-800/80 border border-white/5 space-y-2"
            >
                <div class="flex items-center justify-between">
                    <span class="text-[11px] text-zinc-500 font-semibold uppercase tracking-wider">
                        {{ t('maps.route_planner.total_distance', 'Total Distance') }}
                    </span>
                    <span class="text-sm font-bold text-white">
                        {{ routeResult.totalDistance }}
                    </span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-[11px] text-zinc-500 font-semibold uppercase tracking-wider">
                        {{ t('maps.route_planner.total_time', 'Total Time') }}
                    </span>
                    <span class="text-sm font-bold text-white">
                        {{ routeResult.totalDuration }}
                    </span>
                </div>
            </div>

            <!-- Saved routes section -->
            <div class="pt-2">
                <button
                    @click="showSavedRoutes = !showSavedRoutes"
                    class="flex items-center justify-between w-full px-1 py-2 text-xs font-semibold text-zinc-400 hover:text-zinc-300 transition-colors"
                >
                    <span>{{ t('maps.route_planner.my_routes', 'My Routes') }} ({{ savedRoutes.length }})</span>
                    <ChevronDown v-if="!showSavedRoutes" class="h-3.5 w-3.5" />
                    <ChevronUp v-else class="h-3.5 w-3.5" />
                </button>

                <div v-if="showSavedRoutes" class="space-y-2">
                    <div v-if="isLoadingRoutes" class="flex items-center justify-center py-4">
                        <Loader2 class="h-4 w-4 text-zinc-500 animate-spin" />
                    </div>

                    <div v-else-if="savedRoutes.length === 0" class="py-3 text-center">
                        <p class="text-xs text-zinc-600">
                            {{ t('maps.route_planner.no_saved_routes', 'No saved routes yet') }}
                        </p>
                    </div>

                    <div
                        v-else
                        v-for="route in savedRoutes"
                        :key="route.id"
                        class="flex items-center gap-3 p-3 rounded-xl bg-zinc-800/40 border border-white/5 hover:border-white/10 transition-colors"
                    >
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-white truncate">
                                {{ route.name || 'Unnamed Route' }}
                            </p>
                            <div class="flex items-center gap-2 mt-0.5">
                                <span class="text-[10px] text-zinc-500">
                                    {{ formatRouteDate(route.created_at) }}
                                </span>
                                <span class="text-[10px] text-zinc-600">·</span>
                                <span class="text-[10px] text-zinc-500">
                                    {{ route.stops_count }} {{ t('maps.route_planner.stops', 'stops') }}
                                </span>
                                <template v-if="route.total_distance_meters">
                                    <span class="text-[10px] text-zinc-600">·</span>
                                    <span class="text-[10px] text-zinc-500">
                                        {{ formatSavedDistance(route.total_distance_meters) }}
                                    </span>
                                </template>
                            </div>
                        </div>
                        <div class="flex items-center gap-1">
                            <button
                                @click="handleLoadRoute(route.id)"
                                class="p-1.5 rounded-md hover:bg-blue-500/20 text-zinc-500 hover:text-blue-400 transition-colors"
                                :title="t('maps.route_planner.load_route', 'Load Route')"
                            >
                                <Route class="h-3.5 w-3.5" />
                            </button>
                            <button
                                @click="handleDeleteRoute(route.id)"
                                class="p-1.5 rounded-md hover:bg-red-500/20 text-zinc-500 hover:text-red-400 transition-colors"
                                :title="t('maps.route_planner.delete_route', 'Delete Route')"
                            >
                                <Trash2 class="h-3.5 w-3.5" />
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            </div>
        </ScrollArea>

        <!-- Footer actions -->
        <div v-if="hasStops" class="px-5 py-4 border-t border-white/5 space-y-3">
            <!-- Save input -->
            <div class="flex items-center gap-2">
                <input
                    v-model="routeName"
                    type="text"
                    :placeholder="t('maps.route_planner.route_name_placeholder', 'Route name...')"
                    class="flex-1 h-8 px-3 rounded-lg bg-zinc-800/80 border border-white/10 text-sm text-white placeholder-zinc-600 focus:outline-none focus:border-blue-500/50 transition-colors"
                />
                <Button
                    @click="handleSave"
                    :disabled="isSaving"
                    variant="ghost"
                    size="sm"
                    class="h-8 px-3 text-zinc-400 hover:text-white"
                >
                    <Loader2 v-if="isSaving" class="h-3.5 w-3.5 animate-spin" />
                    <Save v-else class="h-3.5 w-3.5" />
                </Button>
            </div>

            <!-- Action buttons -->
            <div class="flex gap-2">
                <Button
                    @click="canOptimize ? handleOptimize() : handleCalculate()"
                    :disabled="isCalculating || !canOptimize"
                    class="flex-1 h-9 gap-2 rounded-xl bg-blue-600 hover:bg-blue-500 text-white text-xs font-bold"
                >
                    <Loader2 v-if="isCalculating" class="h-3.5 w-3.5 animate-spin" />
                    <Route v-else class="h-3.5 w-3.5" />
                    {{ t('maps.route_planner.optimize', 'Optimize Route') }}
                </Button>
                <Button
                    @click="openInGoogleMaps"
                    :disabled="!hasStops"
                    class="flex-1 h-9 gap-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold"
                >
                    <Navigation class="h-3.5 w-3.5" />
                    {{ t('maps.route_planner.open_in_maps', 'Open in Maps') }}
                </Button>
            </div>
        </div>
    </div>
</template>
