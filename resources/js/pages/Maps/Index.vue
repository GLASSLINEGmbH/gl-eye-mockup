<script setup lang="ts">
import { ref, onMounted, computed } from 'vue';
import { Head, usePage } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';
import AppLayout from '@/layouts/AppLayout.vue';
import { index as mapsIndex } from '@/actions/Src/Presentation/MapsManagement/Controllers/MapController';
import type { MapData, MapFilters, Industry, MapPoint } from '@/Maps/Types/MapPoint';
import { useMapState } from '@/Maps/Composables/useMapState';

// Components
import MapFilterSidebar from '@/Maps/Components/MapFilters.vue';
import MapView from '@/Maps/Components/MapView.vue';
import MapStats from '@/Maps/Components/MapStats.vue';
import PointDetailDialog from '@/Maps/Components/PointDetailDialog.vue';
import VisitDetailDialog from '@/Maps/Components/VisitDetailDialog.vue';
import MyActivityDialog from '@/Maps/Components/MyActivityDialog.vue';
import RoutePlannerPanel from '@/Maps/Components/RoutePlannerPanel.vue';
import { Button } from '@/shared/components/ui/button';
import { TrendingUp, Route } from 'lucide-vue-next';
import { useRoutePlanner } from '@/Maps/Composables/useRoutePlanner';

// Props
interface Props {
    mapData: MapData;
    filters?: MapFilters;
    industries?: Industry[];
    users?: { id: number; name: string }[];
    googleMapsApiKey: string;
    googleMapsMapId?: string;
}

const props = defineProps<Props>();

const { t } = useI18n();
const page = usePage();

const breadcrumbs = [
    { label: t('common.home'), href: '/', title: t('common.home') },
    { label: t('common.navigation.maps'), href: mapsIndex().url, title: t('common.navigation.maps') },
];

// Get workspace ID for state persistence
const workspaceId = (page.props as any).auth?.user?.current_workspace_id ?? 1;

// Persistent map state
const {
    zoom: savedZoom,
    center: savedCenter,
    showCustomers,
    showLeads,
    selectedShapes,
    selectedColors,
    selectedRegions,
    searchQuery,
    updateMapPosition,
} = useMapState(workspaceId);

// Master data (unfiltered, loaded once from server)
const masterPoints = ref<MapPoint[]>([]);
const isLoading = ref(false);
const isSearching = ref(false);

// Config
const colorConfig = {
    red: { color: '#ef4444', label: t('maps.revenue.red') || 'Nur Anfrage (0 Aufträge/Angebote)' },
    green: { color: '#22c55e', label: t('maps.revenue.green') || 'Aktuelles Geschäftsjahr (Umsatz)' },
    blue: { color: '#3b82f6', label: t('maps.revenue.blue') || 'Letzte 2 Geschäftsjahre (Umsatz)' },
    yellow: { color: '#eab308', label: t('maps.revenue.yellow') || 'Nur Interessente' },
    orange: { color: '#f97316', label: t('maps.revenue.orange') || 'Historischer Umsatz (3-6 Jahre)' },
};

// Dialog state
const selectedPoint = ref<MapPoint | null>(null);
const showDetailDialog = ref(false);
const selectedVisit = ref<any>(null);
const showVisitDialog = ref(false);
const showMyActivityDialog = ref(false);

// Route planner
const {
    routeMode,
    stops: routeStops,
    routeResult,
    currentLocation,
    addStop,
    toggleRouteMode,
} = useRoutePlanner();

// ---- Client-side filtering ----
const filteredPoints = computed<MapPoint[]>(() => {
    const query = searchQuery.value.toLowerCase().trim();
    const custOn = showCustomers.value;
    const leadOn = showLeads.value;
    const shapes = selectedShapes.value;
    const regions = selectedRegions.value;

    // Fast path: no filters active → return all points without iterating
    if (custOn && leadOn && shapes.length === 0 && regions.length === 0 && !query) {
        return masterPoints.value;
    }

    // Convert arrays to Sets for O(1) lookups instead of O(n) .includes()
    const shapeSet = shapes.length > 0 ? new Set(shapes) : null;
    const regionSet = regions.length > 0 ? new Set(regions) : null;

    return masterPoints.value.filter(point => {
        // Type filter
        if (point.type === 'customer' && !custOn) return false;
        if (point.type === 'lead' && !leadOn) return false;

        // Shape filter (O(1) Set lookup)
        if (shapeSet && !shapeSet.has(point.mapShape || 'circle')) return false;

        // Region filter (O(1) Set lookup)
        if (regionSet && (!point.regionId || !regionSet.has(point.regionId))) return false;

        // Search filter
        if (query) {
            const name = (point.name || '').toLowerCase();
            const company = (point.company || '').toLowerCase();
            const email = (point.email || '').toLowerCase();
            if (!name.includes(query) && !company.includes(query) && !email.includes(query)) {
                return false;
            }
        }

        return true;
    });
});

// ---- Data loading (one-time, no filters) ----
const loadMapData = async () => {
    isLoading.value = true;

    try {
        const response = await fetch(`/maps/load-data?limit=100000`);
        const data = await response.json();

        if (data.error) {
            console.error('Server reported error:', data.error, data.message);
            alert('Server Error: ' + data.message);
            return;
        }

        const customers = data.mapData?.customers || [];
        const leads = data.mapData?.leads || [];
        masterPoints.value = [...customers, ...leads];
    } catch (error) {
        console.error('Failed to load map data:', error);
    } finally {
        isLoading.value = false;
        isSearching.value = false;
    }
};

let searchTimeout: ReturnType<typeof setTimeout>;

const handleSearchInput = (value: string) => {
    searchQuery.value = value;
    isSearching.value = true;
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => {
        isSearching.value = false;
    }, 200);

    // Sync URL query parameter
    const url = new URL(window.location.href);
    if (value) {
        url.searchParams.set('search', value);
    } else {
        url.searchParams.delete('search');
    }
    window.history.replaceState({}, '', url.toString());
};

// Map position change handler
const handleMapPositionChange = (newZoom: number, newCenter: { lat: number; lng: number }) => {
    updateMapPosition(newZoom, newCenter);
};

// Handlers
const onMarkerClick = (point: MapPoint) => {
    selectedPoint.value = point;
    showDetailDialog.value = true;
};

const handlePointUpdated = (updatedPoint: Partial<MapPoint>) => {
    // Update in masterPoints so computed re-evaluates
    const index = masterPoints.value.findIndex(p => p.id === updatedPoint.id && p.type === updatedPoint.type);
    if (index !== -1) {
        masterPoints.value[index] = { ...masterPoints.value[index], ...updatedPoint };
    }
};

const pointDetailRef = ref<any>(null);

const handleVisitMarkerClick = (visit: any) => {
    selectedVisit.value = visit;
    showVisitDialog.value = true;
};

const handleViewPointFromVisit = (pointData: any) => {
    showVisitDialog.value = false;
    const point = masterPoints.value.find(p => p.id === pointData.id && p.type === pointData.type);
    if (point) {
        if (pointData.map_visited !== undefined) {
            point.mapVisited = pointData.map_visited;
            point.mapLastVisitedAt = pointData.map_last_visited_at;
            point.mapShape = pointData.map_shape;
        }
        selectedPoint.value = point;
        showDetailDialog.value = true;
    }
};

const handleEditVisitFromDialog = (visit: any) => {
    showVisitDialog.value = false;
    const point = masterPoints.value.find(p =>
        p.id === visit.visitable.id && p.type === visit.visitable.type
    );
    if (point) {
        selectedPoint.value = point;
        showDetailDialog.value = true;
    }
};

onMounted(() => {
    // Check for search param in URL
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('search')) {
        searchQuery.value = urlParams.get('search') || '';
        isSearching.value = !!searchQuery.value;
    }

    loadMapData();
    window.addEventListener('ai-action', handleAiActionMaps);
});

import { onUnmounted } from 'vue';
const handleAiActionMaps = async (e: Event) => {
    const customEvent = e as CustomEvent;
    const action = customEvent.detail?.action;
    const payload = customEvent.detail?.payload;

    if (action === 'plan_route_with_stops' && payload?.stops?.length) {
        if (!routeMode.value) toggleRouteMode();
        
        const { clearStops, addStop, optimizeRoute } = useRoutePlanner();
        clearStops();
        
        payload.stops.forEach((stop: any) => {
            addStop({
                id: stop.id || Math.random() * 10000,
                type: stop.type || 'lead',
                lat: stop.lat,
                lng: stop.lng,
                company: stop.name,
                name: stop.name,
            } as MapPoint);
        });

        setTimeout(async () => {
            await optimizeRoute();
        }, 500);
    } else if (action === 'create_visit_protocol') {
        const customerName = payload.customer_name?.toLowerCase();
        if (customerName) {
            // Find the matching point
            const point = masterPoints.value.find(p => 
                (p.company && p.company.toLowerCase().includes(customerName)) || 
                (p.name && p.name.toLowerCase().includes(customerName))
            );
            
            if (point && typeof point.lat === 'number' && typeof point.lng === 'number') {
                // Focus the map
                savedZoom.value = 14;
                savedCenter.value = { lat: point.lat, lng: point.lng };
                
                // Open the dialog
                selectedPoint.value = point;
                showDetailDialog.value = true;
                
                // Trigger the form prepopulation shortly after dialog opens
                setTimeout(() => {
                    if (pointDetailRef.value?.openCreateVisitFromAi) {
                        pointDetailRef.value.openCreateVisitFromAi(payload);
                    }
                }, 300);
            }
        }
    }
};

onUnmounted(() => {
    window.removeEventListener('ai-action', handleAiActionMaps);
});
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">

        <Head :title="t('common.navigation.maps')" />

        <div class="flex flex-col gap-4 px-6 py-6 lg:px-10 h-[calc(100vh-4rem)] overflow-hidden">
            <!-- Header -->
            <div class="flex items-center justify-between shrink-0">
                <div>
                    <h1 class="text-3xl font-extrabold tracking-tight text-white mb-1">
                        {{ t('common.navigation.maps') }}
                    </h1>
                    <p class="text-sm text-zinc-500 font-medium">
                        {{ t('maps.subtitle') || 'Visualized customer and lead locations with status tracking' }}
                    </p>
                </div>
                <div class="flex items-center gap-3">
                    <div
                        class="flex h-10 px-4 items-center justify-center rounded-xl bg-zinc-900/50 border border-white/5 text-zinc-400 text-xs font-bold uppercase tracking-widest backdrop-blur-xl">
                        {{ filteredPoints.length }} {{ t('maps.total_points') || 'Points' }}
                    </div>
                    <Button 
                        @click="showMyActivityDialog = true"
                        variant="secondary"
                        class="h-10 gap-2 font-bold"
                    >
                        <TrendingUp class="h-4 w-4" />
                        {{ t('maps.my_activity') || 'My Activity' }}
                    </Button>
                    <Button 
                        @click="toggleRouteMode()"
                        :variant="routeMode ? 'default' : 'secondary'"
                        :class="[
                            'h-10 gap-2 font-bold',
                            routeMode ? 'bg-blue-600 hover:bg-blue-500 text-white' : ''
                        ]"
                    >
                        <Route class="h-4 w-4" />
                        {{ t('maps.route_planner.title', 'Route Planner') }}
                    </Button>
                </div>
            </div>

            <!-- Content -->
            <div class="flex-1 flex gap-6 overflow-hidden min-h-0">
                <!-- Filter Sidebar -->
                <MapFilterSidebar :search-query="searchQuery" :show-customers="showCustomers" :show-leads="showLeads"
                    :selected-shapes="selectedShapes" :selected-colors="selectedColors"
                    :selected-regions="selectedRegions" :regions="filters?.regions" :color-config="colorConfig"
                    :is-loading="isLoading" :is-searching="isSearching" @update:search-query="handleSearchInput"
                    @update:show-customers="showCustomers = $event" @update:show-leads="showLeads = $event"
                    @update:selected-shapes="selectedShapes = $event" @update:selected-colors="selectedColors = $event"
                    @update:selected-regions="selectedRegions = $event" @reload="loadMapData">
                    <template #stats>
                        <MapStats :all-points="filteredPoints" />
                    </template>
                </MapFilterSidebar>

                <!-- Map View (relative container for overlay) -->
                <div class="flex-1 relative min-h-0">
                    <MapView :points="filteredPoints" :selected-colors="selectedColors" :color-config="colorConfig"
                        :is-loading="isLoading" :api-key="googleMapsApiKey" :map-id="googleMapsMapId"
                        :initial-zoom="savedZoom" :initial-center="savedCenter"
                        :route-mode="routeMode"
                        :route-stops="routeStops"
                        :directions-result="routeResult?.directionsResult"
                        :current-location="currentLocation"
                        @marker-click="onMarkerClick" @add-to-route="addStop"
                        @position-change="handleMapPositionChange" />

                    <!-- Route Planner Overlay -->
                    <RoutePlannerPanel v-if="routeMode" />
                </div>
            </div>
        </div>

        <!-- Dialogs -->
        <PointDetailDialog ref="pointDetailRef" v-model:open="showDetailDialog" :point="selectedPoint"
            :industries="industries" :users="users" @point-updated="handlePointUpdated" />

        <VisitDetailDialog v-model:open="showVisitDialog" :visitable="selectedVisit"
            @view-point="handleViewPointFromVisit" @edit-visit="handleEditVisitFromDialog" />

        <MyActivityDialog v-model:open="showMyActivityDialog" />

    </AppLayout>
</template>

