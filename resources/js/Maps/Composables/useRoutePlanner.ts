import { ref, computed } from 'vue';
import axios from 'axios';
import type { MapPoint, RouteStop, RouteLeg, RouteResult, StartingPoint, SavedRoute } from '@/Maps/Types/MapPoint';

const MAX_STOPS = 25;

// ── Shared state (singleton across components) ──
const routeMode = ref(false);
const stops = ref<RouteStop[]>([]);
const startingPoint = ref<StartingPoint>({ type: 'current_location' });
const routeResult = ref<RouteResult | null>(null);
const isCalculating = ref(false);
const savedRoutes = ref<SavedRoute[]>([]);
const isLoadingRoutes = ref(false);
const currentLocation = ref<{ lat: number; lng: number } | null>(null);

export function useRoutePlanner() {

    // ── Computed ──
    const hasStops = computed(() => stops.value.length > 0);
    const canOptimize = computed(() => stops.value.length >= 2);
    const stopCount = computed(() => stops.value.length);
    const isFull = computed(() => stops.value.length >= MAX_STOPS);

    // ── Stop management ──
    function addStop(point: MapPoint) {
        if (isFull.value) return;

        // Prevent duplicates
        const exists = stops.value.some(
            s => s.point.id === point.id && s.point.type === point.type
        );
        if (exists) return;

        stops.value.push({
            point,
            order: stops.value.length,
        });

        // Clear previous route result since stops changed
        routeResult.value = null;
    }

    function removeStop(index: number) {
        stops.value.splice(index, 1);
        // Re-index orders
        stops.value.forEach((s, i) => (s.order = i));
        routeResult.value = null;
    }

    function reorderStops(newStops: RouteStop[]) {
        stops.value = newStops.map((s, i) => ({ ...s, order: i }));
        routeResult.value = null;
    }

    function clearStops() {
        stops.value = [];
        routeResult.value = null;
    }

    // ── Current location ──
    function requestCurrentLocation(): Promise<void> {
        return new Promise((resolve, reject) => {
            if (!navigator.geolocation) {
                reject(new Error('Geolocation not supported'));
                return;
            }
            navigator.geolocation.getCurrentPosition(
                (pos) => {
                    currentLocation.value = {
                        lat: pos.coords.latitude,
                        lng: pos.coords.longitude,
                    };
                    startingPoint.value = {
                        type: 'current_location',
                        lat: pos.coords.latitude,
                        lng: pos.coords.longitude,
                    };
                    resolve();
                },
                (err) => reject(err),
                { enableHighAccuracy: true, timeout: 10000 }
            );
        });
    }

    // ── Route calculation ──
    async function calculateRoute(optimize = false): Promise<RouteResult | null> {
        if (stops.value.length < 2) return null;

        isCalculating.value = true;

        try {
            const directionsService = new google.maps.DirectionsService();

            // Build origin/destination/waypoints
            const origin = startingPoint.value.lat && startingPoint.value.lng
                ? { lat: startingPoint.value.lat, lng: startingPoint.value.lng }
                : { lat: stops.value[0].point.lat!, lng: stops.value[0].point.lng! };

            const waypoints = stops.value.map(s => ({
                location: { lat: s.point.lat!, lng: s.point.lng! },
                stopover: true,
            }));

            // If we have a starting location, all stops are waypoints except last = destination
            let destination: google.maps.LatLngLiteral;
            let waypointSlice: google.maps.DirectionsWaypoint[];

            if (startingPoint.value.lat && startingPoint.value.lng) {
                destination = waypoints[waypoints.length - 1].location;
                waypointSlice = waypoints.slice(0, -1);
            } else {
                destination = waypoints[waypoints.length - 1].location;
                waypointSlice = waypoints.slice(1, -1);
            }

            const result = await directionsService.route({
                origin,
                destination,
                waypoints: waypointSlice,
                optimizeWaypoints: optimize,
                travelMode: google.maps.TravelMode.DRIVING,
                unitSystem: google.maps.UnitSystem.METRIC,
            });

            if (result.routes.length === 0) return null;

            const route = result.routes[0];
            const legs: RouteLeg[] = route.legs.map(leg => ({
                distance: leg.distance?.text ?? '',
                duration: leg.duration?.text ?? '',
                distanceMeters: leg.distance?.value ?? 0,
                durationSeconds: leg.duration?.value ?? 0,
            }));

            const totalDistanceMeters = legs.reduce((sum, l) => sum + l.distanceMeters, 0);
            const totalDurationSeconds = legs.reduce((sum, l) => sum + l.durationSeconds, 0);

            // If optimized, reorder stops to match
            let optimizedOrder: number[] | null = null;
            if (optimize && route.waypoint_order) {
                optimizedOrder = route.waypoint_order;
                const reordered = route.waypoint_order.map(i => stops.value[i]);
                // Add the last stop back (it wasn't a waypoint)
                if (startingPoint.value.lat && startingPoint.value.lng) {
                    reordered.push(stops.value[stops.value.length - 1]);
                } else {
                    reordered.unshift(stops.value[0]);
                    reordered.push(stops.value[stops.value.length - 1]);
                }
                stops.value = reordered.map((s, i) => ({ ...s, order: i }));
            }

            routeResult.value = {
                legs,
                totalDistance: formatDistance(totalDistanceMeters),
                totalDuration: formatDuration(totalDurationSeconds),
                totalDistanceMeters,
                totalDurationSeconds,
                directionsResult: result,
                optimizedOrder,
            };

            return routeResult.value;
        } finally {
            isCalculating.value = false;
        }
    }

    function optimizeRoute() {
        return calculateRoute(true);
    }

    // ── Google Maps export ──
    function openInGoogleMaps() {
        const base = 'https://www.google.com/maps/dir/';
        const parts: string[] = [];

        // Starting point
        if (startingPoint.value.lat && startingPoint.value.lng) {
            parts.push(`${startingPoint.value.lat},${startingPoint.value.lng}`);
        }

        // All stops
        for (const stop of stops.value) {
            if (stop.point.lat && stop.point.lng) {
                parts.push(`${stop.point.lat},${stop.point.lng}`);
            }
        }

        window.open(base + parts.join('/'), '_blank');
    }

    // ── Persistence ──
    async function loadSavedRoutes() {
        isLoadingRoutes.value = true;
        try {
            const { data } = await axios.get('/maps/routes');
            savedRoutes.value = data.routes;
        } catch (err) {
            console.error('Failed to load saved routes:', err);
        } finally {
            isLoadingRoutes.value = false;
        }
    }

    async function saveRoute(name?: string) {
        const payload = {
            name: name || `Route ${new Date().toLocaleDateString('de-DE')}`,
            starting_address: startingPoint.value.address ?? null,
            starting_lat: startingPoint.value.lat ?? null,
            starting_lng: startingPoint.value.lng ?? null,
            total_distance_meters: routeResult.value?.totalDistanceMeters ?? null,
            total_duration_seconds: routeResult.value?.totalDurationSeconds ?? null,
            optimized: !!routeResult.value?.optimizedOrder,
            stops: stops.value.map((s, i) => ({
                stoppable_type: s.point.type,
                stoppable_id: s.point.id,
                order: i,
                name: s.point.company || s.point.name || null,
                address: formatAddress(s.point),
                lat: s.point.lat ?? null,
                lng: s.point.lng ?? null,
                leg_distance_meters: routeResult.value?.legs[i]?.distanceMeters ?? null,
                leg_duration_seconds: routeResult.value?.legs[i]?.durationSeconds ?? null,
            })),
        };

        const { data } = await axios.post('/maps/routes', payload);
        await loadSavedRoutes();
        return data.route;
    }

    async function loadRoute(routeId: number) {
        const { data } = await axios.get(`/maps/routes/${routeId}`);
        const route: SavedRoute = data.route;

        // Load starting point
        if (route.starting_lat && route.starting_lng) {
            startingPoint.value = {
                type: 'address',
                address: route.starting_address ?? undefined,
                lat: route.starting_lat,
                lng: route.starting_lng,
            };
        }

        // Load stops as RouteStops with MapPoint-like data
        stops.value = (route.stops ?? []).map((s, i) => ({
            point: {
                id: s.stoppable_id,
                type: s.stoppable_type as 'customer' | 'lead',
                company: s.name ?? undefined,
                lat: s.lat ?? undefined,
                lng: s.lng ?? undefined,
                street: s.address ?? undefined,
            } as MapPoint,
            order: i,
        }));

        routeResult.value = null;
        routeMode.value = true;
    }

    async function deleteSavedRoute(routeId: number) {
        await axios.delete(`/maps/routes/${routeId}`);
        savedRoutes.value = savedRoutes.value.filter(r => r.id !== routeId);
    }

    // ── Mode toggle ──
    function toggleRouteMode() {
        routeMode.value = !routeMode.value;
        if (routeMode.value) {
            loadSavedRoutes();
        }
    }

    function exitRouteMode() {
        routeMode.value = false;
        clearStops();
    }

    // ── Helpers ──
    function formatDistance(meters: number): string {
        if (meters >= 1000) {
            return `${(meters / 1000).toFixed(1)} km`;
        }
        return `${meters} m`;
    }

    function formatDuration(seconds: number): string {
        const hours = Math.floor(seconds / 3600);
        const minutes = Math.floor((seconds % 3600) / 60);
        if (hours > 0) {
            return `${hours}h ${minutes}min`;
        }
        return `${minutes} min`;
    }

    function formatAddress(point: MapPoint): string {
        return [point.street, point.postalCode, point.city]
            .filter(Boolean)
            .join(', ');
    }

    return {
        // State
        routeMode,
        stops,
        startingPoint,
        routeResult,
        isCalculating,
        savedRoutes,
        isLoadingRoutes,
        currentLocation,

        // Computed
        hasStops,
        canOptimize,
        stopCount,
        isFull,

        // Actions
        addStop,
        removeStop,
        reorderStops,
        clearStops,
        requestCurrentLocation,
        calculateRoute,
        optimizeRoute,
        openInGoogleMaps,
        saveRoute,
        loadRoute,
        loadSavedRoutes,
        deleteSavedRoute,
        toggleRouteMode,
        exitRouteMode,

        // Helpers
        formatDistance,
        formatDuration,
        formatAddress,
    };
}
