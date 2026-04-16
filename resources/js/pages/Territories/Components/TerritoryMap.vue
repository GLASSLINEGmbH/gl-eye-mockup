/// <reference types="@types/google.maps" />
<script setup lang="ts">
import { ref, onMounted, watch, onUnmounted, shallowRef } from 'vue';
import { Card, CardContent, CardHeader, CardTitle, CardDescription } from '@/shared/components/ui/card';
import { Map as MapIcon, Loader2 } from 'lucide-vue-next';
import { importLibrary, setOptions } from '@googlemaps/js-api-loader';

// ... existing interface ...
interface Region {
    id: number;
    name: string;
    boundary_geojson?: any;
    countryName: string;
}

const props = defineProps<{
    selectedRegions: Region[];
    apiKey: string;
}>();

const mapContainer = ref<HTMLDivElement | null>(null);
const map = shallowRef<google.maps.Map | null>(null);
const isLoading = ref(true);

const initMap = async () => {
    if (!mapContainer.value) return;

    setOptions({
        key: props.apiKey,
        v: "weekly",
        libraries: ["maps", "geometry"]
    });

    try {
        const { Map } = await importLibrary("maps") as google.maps.MapsLibrary;

        map.value = new Map(mapContainer.value, {
            center: { lat: 51.1657, lng: 10.4515 }, // Center of Germany
            zoom: 6,
            mapId: "TERRITORY_MAP",
            disableDefaultUI: false,
            zoomControl: true,
            mapTypeControl: false,
            streetViewControl: false,
            fullscreenControl: false,
        });

        // Set Data Layer Style for Polygons
        map.value.data.setStyle({
            fillColor: '#3b82f6',
            strokeColor: '#3b82f6',
            strokeWeight: 2,
            fillOpacity: 0.2
        });

        isLoading.value = false;
        updateMap();

    } catch (e) {
        console.error("Failed to load Google Maps", e);
        isLoading.value = false;
    }
};

const updateMap = () => {
    if (!map.value) return;

    // Clear existing data
    map.value.data.forEach((feature: google.maps.Data.Feature) => {
        map.value?.data.remove(feature);
    });

    const features = props.selectedRegions
        .filter(r => r.boundary_geojson)
        .map(r => r.boundary_geojson);

    if (features.length === 0) {
        return;
    }

    // Add new features
    const bounds = new google.maps.LatLngBounds();
    
    features.forEach(geojson => {
        map.value?.data.addGeoJson(geojson);
    });

    // Calculate bounds manually
    map.value.data.forEach((feature: google.maps.Data.Feature) => {
        const geometry = feature.getGeometry();
        if (geometry) {
             processGeometry(geometry, bounds);
        }
    });

    if (!bounds.isEmpty()) {
        map.value.fitBounds(bounds, 20); // 20px padding
    }
};

const processGeometry = (geometry: google.maps.Data.Geometry, bounds: google.maps.LatLngBounds) => {
    if (geometry.getType() === 'Polygon') {
        const polygon = geometry as google.maps.Data.Polygon;
        polygon.getArray().forEach((path: google.maps.MVCArray<google.maps.LatLng>) => {
            path.getArray().forEach((latLng: google.maps.LatLng) => bounds.extend(latLng));
        });
    } else if (geometry.getType() === 'MultiPolygon') {
        const multiPolygon = geometry as google.maps.Data.MultiPolygon;
        multiPolygon.getArray().forEach((polygon: google.maps.Data.Polygon) => {
            polygon.getArray().forEach((path: google.maps.MVCArray<google.maps.LatLng>) => {
                path.getArray().forEach((latLng: google.maps.LatLng) => bounds.extend(latLng));
            });
        });
    }
}
// ... rest of the file

watch(() => props.selectedRegions, updateMap, { deep: true });

onMounted(() => {
    initMap();
});

onUnmounted(() => {
    if (map.value) {
        // Cleanup if needed
        map.value = null;
    }
});
</script>

<template>
    <Card
        class="bg-white/50 dark:bg-zinc-900/50 backdrop-blur-xl border-zinc-200/50 dark:border-white/5 shadow-xl overflow-hidden flex flex-col h-full">
        <CardHeader class="pb-3 px-4 shrink-0">
            <div class="flex items-center gap-2">
                <MapIcon class="h-4 w-4 text-primary" />
                <CardTitle class="text-base font-semibold">Territory Preview</CardTitle>
            </div>
            <CardDescription class="text-xs">
                Visualizing selected sales regions on the map.
            </CardDescription>
        </CardHeader>
        <CardContent class="p-0 relative flex-1 min-h-0">
            <div ref="mapContainer" class="h-full w-full z-10 brightness-[0.9] contrast-[1.1] grayscale-[0.1]"></div>

            <div v-if="isLoading" 
                 class="absolute inset-0 z-20 flex items-center justify-center bg-zinc-100/50 dark:bg-zinc-950/50 backdrop-blur-sm">
                <Loader2 class="h-8 w-8 animate-spin text-primary" />
            </div>

            <div v-if="!isLoading && selectedRegions.filter(r => r.boundary_geojson).length === 0"
                class="absolute inset-0 z-20 flex flex-col items-center justify-center bg-zinc-100/50 dark:bg-zinc-950/50 backdrop-blur-sm px-6 text-center pointer-events-none">
                <div class="p-3 rounded-full bg-zinc-200 dark:bg-zinc-800 mb-3 text-zinc-400">
                    <MapIcon class="h-6 w-6" />
                </div>
                <p class="text-sm font-medium">No boundary data available</p>
                <p class="text-xs text-muted-foreground mt-1">
                    Select regions with geographic data to see them highlighted on the map.
                </p>
            </div>
        </CardContent>
    </Card>
</template>

<style>
/* Remove Leaflet styles */
</style>
