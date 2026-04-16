<script lang="ts">
// Module-level flag: survives HMR, ensures setOptions is called only once
let isApiInitialized = false;
</script>

<script setup lang="ts">
import { ref, onMounted, watch, onUnmounted, shallowRef, computed, markRaw } from 'vue';
import type { MapPoint, RouteStop } from '@/Maps/Types/MapPoint';
import { Card, CardContent } from '@/shared/components/ui/card';
import { Loader2, Layers, MapPin, LocateFixed } from 'lucide-vue-next';
import { importLibrary, setOptions } from '@googlemaps/js-api-loader';
import { GoogleMapsOverlay } from '@deck.gl/google-maps';
import { ScatterplotLayer, TextLayer, LineLayer, IconLayer } from '@deck.gl/layers';
import { HeatmapLayer } from '@deck.gl/aggregation-layers';
import Supercluster from 'supercluster';
import { useI18n } from 'vue-i18n';

const { t } = useI18n();

interface ColorConfig {
    [key: string]: { color: string; label: string };
}

interface Props {
    points: MapPoint[];
    selectedColors: string[];
    colorConfig: ColorConfig;
    isLoading: boolean;
    heatPoints?: { lat: number; lng: number; intensity: number }[];
    autoHeatmap?: boolean;
    apiKey: string;
    mapId?: string;
    initialZoom?: number;
    initialCenter?: { lat: number; lng: number };
    routeMode?: boolean;
    routeStops?: RouteStop[];
    directionsResult?: google.maps.DirectionsResult | null;
    currentLocation?: { lat: number; lng: number } | null;
}

const props = defineProps<Props>();

const emit = defineEmits<{
    (e: 'marker-click', point: MapPoint): void;
    (e: 'add-to-route', point: MapPoint): void;
    (e: 'position-change', zoom: number, center: { lat: number; lng: number }): void;
}>();

const mapContainer = ref<HTMLDivElement | null>(null);
const map = shallowRef<google.maps.Map | null>(null);
const deckOverlay = shallowRef<GoogleMapsOverlay | null>(null);
const isMapLoaded = ref(false);
const showHeatmap = ref(false);
const currentZoom = ref(6);
const userLocation = ref<{ lat: number; lng: number } | null>(null);
const isLocating = ref(false);

// Route planning
let directionsRenderer: google.maps.DirectionsRenderer | null = null;
let currentLocationOverlay: google.maps.OverlayView | null = null;

// Dark map style (matching Glassline branding)
const darkMapStyle: google.maps.MapTypeStyle[] = [
    { elementType: 'geometry', stylers: [{ color: '#1d2c4d' }] },
    { elementType: 'labels.text.stroke', stylers: [{ color: '#1a3646' }] },
    { elementType: 'labels.text.fill', stylers: [{ color: '#8ec3b9' }] },
    { featureType: 'administrative.country', elementType: 'geometry.stroke', stylers: [{ color: '#4b6878' }] },
    { featureType: 'administrative.land_parcel', elementType: 'labels.text.fill', stylers: [{ color: '#64779e' }] },
    { featureType: 'administrative.province', elementType: 'geometry.stroke', stylers: [{ color: '#4b6878' }] },
    { featureType: 'landscape.man_made', elementType: 'geometry.stroke', stylers: [{ color: '#334e87' }] },
    { featureType: 'landscape.natural', elementType: 'geometry', stylers: [{ color: '#1d2c4d' }] },
    { featureType: 'poi', elementType: 'geometry', stylers: [{ color: '#283d6a' }] },
    { featureType: 'poi', elementType: 'labels.text.fill', stylers: [{ color: '#6f9ba5' }] },
    { featureType: 'poi', elementType: 'labels.text.stroke', stylers: [{ color: '#1d2c4d' }] },
    { featureType: 'poi.park', elementType: 'geometry.fill', stylers: [{ color: '#1a3d3d' }] },
    { featureType: 'poi.park', elementType: 'labels.text.fill', stylers: [{ color: '#3C7680' }] },
    { featureType: 'road', elementType: 'geometry', stylers: [{ color: '#304a7d' }] },
    { featureType: 'road', elementType: 'labels.text.fill', stylers: [{ color: '#98a5be' }] },
    { featureType: 'road', elementType: 'labels.text.stroke', stylers: [{ color: '#1d2c4d' }] },
    { featureType: 'road.highway', elementType: 'geometry', stylers: [{ color: '#2c6675' }] },
    { featureType: 'road.highway', elementType: 'geometry.stroke', stylers: [{ color: '#255763' }] },
    { featureType: 'road.highway', elementType: 'labels.text.fill', stylers: [{ color: '#b0d5ce' }] },
    { featureType: 'road.highway', elementType: 'labels.text.stroke', stylers: [{ color: '#023e58' }] },
    { featureType: 'transit', elementType: 'labels.text.fill', stylers: [{ color: '#98a5be' }] },
    { featureType: 'transit', elementType: 'labels.text.stroke', stylers: [{ color: '#1d2c4d' }] },
    { featureType: 'transit.line', elementType: 'geometry.fill', stylers: [{ color: '#283d6a' }] },
    { featureType: 'transit.station', elementType: 'geometry', stylers: [{ color: '#3a4762' }] },
    { featureType: 'water', elementType: 'geometry', stylers: [{ color: '#0e1626' }] },
    { featureType: 'water', elementType: 'labels.text.fill', stylers: [{ color: '#4e6d70' }] },
];

// Handle marker clicks — routes to either add-to-route or marker-click
const handleMarkerClick = (point: MapPoint) => {
    if (props.routeMode) {
        const isInRoute = props.routeStops?.some(s => s.point.id === point.id && s.point.type === point.type);
        if (isInRoute) {
            // Already added to route (e.g., by AI or previously), so just open the point details
            emit('marker-click', point);
        } else {
            // Click to add to the route silently
            emit('add-to-route', point);
        }
    } else {
        emit('marker-click', point);
    }
};

let clusterIndex: Supercluster | null = null;

// WeakMap cache for GeoJSON features — avoids re-allocating 38K objects on every filter
const featureCache = new WeakMap<MapPoint, any>();
const getFeature = (point: MapPoint) => {
    let f = featureCache.get(point);
    if (!f) {
        f = {
            type: 'Feature' as const,
            properties: { point },
            geometry: { type: 'Point' as const, coordinates: [point.lng!, point.lat!] }
        };
        featureCache.set(point, f);
    }
    return f;
};

// Cached icon atlas (regenerated only when colorConfig changes)
let cachedIconAtlas: string | null = null;
let cachedIconMapping: Record<string, { x: number; y: number; width: number; height: number; mask: boolean }> | null = null;
let cachedColorConfigKey: string | null = null;

// Cached static layers for efficient pulse animation
// When updateMarkers() builds layers, we cache them here.
// The pulse animation only rebuilds ONE small blinking layer
// and reuses these cached references — deck.gl skips unchanged layers.
let cachedStaticLayers: any[] = [];
let cachedBlinkingLeads: MapPoint[] = [];

// Spiderify state - stores points that have been expanded from a cluster
const spiderfiedPoints = ref<{ point: MapPoint; lng: number; lat: number }[]>([]);
const spiderifyCenter = ref<{ lng: number; lat: number } | null>(null);

// --- Pulse Animation State ---
let pulseAlpha = 255;
let pulseRadius = 12;
let pulseTimerId: ReturnType<typeof setTimeout> | null = null;

const startPulseAnimation = () => {
    const animate = () => {
        const time = Date.now() / 200;
        // Sharper pulse curve — spends more time bright, quick dip to dim
        const raw = (Math.sin(time) + 1) / 2;
        const eased = raw * raw * (3 - 2 * raw); // smoothstep for snappier feel
        pulseAlpha = Math.floor(eased * 230 + 25);
        pulseRadius = 8 + eased * 4; // 8px → 12px radius pulse (subtle)
        // Only rebuild the blinking layer (lightweight)
        updateBlinkingLayer();
        // Use setTimeout instead of rAF — deck.gl layer rebuild is expensive
        // (~260ms on Edge), so ~7fps is plenty for a subtle pulse effect
        pulseTimerId = setTimeout(animate, 150);
    };
    animate();
};

const stopPulseAnimation = () => {
    if (pulseTimerId !== null) {
        clearTimeout(pulseTimerId);
        pulseTimerId = null;
    }
};

// Sync internal state with prop
watch(() => props.autoHeatmap, (val) => {
    if (val !== undefined) showHeatmap.value = val;
}, { immediate: true });

// Convert hex color to RGB array for deck.gl
const hexToRgb = (hex: string): [number, number, number, number] => {
    const result = /^#?([a-f\d]{2})([a-f\d]{2})([a-f\d]{2})$/i.exec(hex);
    if (result) {
        return [
            parseInt(result[1], 16),
            parseInt(result[2], 16),
            parseInt(result[3], 16),
            255
        ];
    }
    return [107, 114, 128, 255]; // gray default
};

// Filtered points based on color selection
const filteredPoints = computed(() => {
    return props.points.filter(point => {
        if (!point.lat || !point.lng) return false;
        
        let pointColors = point.colors || [];
        if (pointColors.length === 0 && point.type === 'lead') {
            pointColors = ['yellow'];
        }
        
        return pointColors.length === 0 || pointColors.some(color => props.selectedColors.includes(color));
    });
});

// Build cluster index when filtered points change
const buildClusterIndex = () => {
    // Reuse existing instance to avoid re-allocation
    if (!clusterIndex) {
        clusterIndex = new Supercluster({
            radius: 60,
            maxZoom: 20,
            minPoints: 2,
        });
    }

    // Use cached GeoJSON features (WeakMap avoids re-allocating objects)
    const features = filteredPoints.value.map(getFeature);
    clusterIndex.load(features);
};

// Get clusters for current viewport and zoom
const getClusters = () => {
    if (!clusterIndex || !map.value) return [];
    
    const bounds = map.value.getBounds();
    if (!bounds) return [];
    
    const sw = bounds.getSouthWest();
    const ne = bounds.getNorthEast();
    
    return clusterIndex.getClusters(
        [sw.lng(), sw.lat(), ne.lng(), ne.lat()],
        Math.floor(currentZoom.value)
    );
};

const initMap = async () => {
    if (!mapContainer.value || isMapLoaded.value) return;

    // Only set options once to avoid "Google Maps JavaScript API has already been initialized" warnings
    if (!isApiInitialized) {
        setOptions({
            key: props.apiKey,
            v: "weekly",
            libraries: ["maps", "marker"]
        });
        isApiInitialized = true;
    }

    try {
        const { Map } = await importLibrary("maps") as google.maps.MapsLibrary;
        
        // Ensure container is still mounted
        if (!mapContainer.value) return;
        
        map.value = markRaw(new Map(mapContainer.value, {
            center: props.initialCenter ?? { lat: 51.1657, lng: 10.4515 },
            zoom: props.initialZoom ?? 6,
            styles: darkMapStyle,
            disableDefaultUI: false,
            zoomControl: true,
            mapTypeControl: false,
            streetViewControl: false,
            fullscreenControl: false,
            draggableCursor: 'default',
            draggingCursor: 'grabbing',
        }));

        // Initialize DirectionsRenderer for route planning
        directionsRenderer = new google.maps.DirectionsRenderer({
            map: map.value,
            suppressMarkers: true,
            polylineOptions: {
                strokeColor: '#3b82f6',
                strokeWeight: 5,
                strokeOpacity: 0.8,
            },
        });

        // Initialize deck.gl overlay
        deckOverlay.value = markRaw(new GoogleMapsOverlay({}));
        deckOverlay.value.setMap(map.value);

        // Fix z-index: Google Maps internal panes have z-index up to 1,000,002
        // which causes the deck.gl canvas (z-index: 101) to render BELOW map labels.
        // We add a CSS class with !important to the deck.gl container so Google Maps
        // can never override it via inline styles — this prevents flicker entirely.
        const tagDeckContainer = () => {
            if (!mapContainer.value) return;
            const canvas = mapContainer.value.querySelector('canvas');
            if (!canvas) return false;
            let parent = canvas.parentElement;
            while (parent && parent !== mapContainer.value) {
                const style = window.getComputedStyle(parent);
                if (style.zIndex === '101') {
                    parent.classList.add('deck-overlay-fix');
                    return true;
                }
                parent = parent.parentElement;
            }
            return false;
        };

        // Try immediately, if deck.gl container isn't in DOM yet, use a short-lived
        // MutationObserver just to find and tag it once.
        if (!tagDeckContainer()) {
            const observer = new MutationObserver(() => {
                if (tagDeckContainer()) observer.disconnect();
            });
            observer.observe(mapContainer.value!, { childList: true, subtree: true });
            setTimeout(() => observer.disconnect(), 10000);
        }
        // Update on zoom/pan
        let lastIdleZoom: number | null = null;

        map.value.addListener('idle', () => {
            if (!map.value) return;
            const newZoom = map.value.getZoom() || 6;
            const zoomChanged = lastIdleZoom !== null && lastIdleZoom !== newZoom;
            lastIdleZoom = newZoom;
            currentZoom.value = newZoom;
            
            // Emit position change for persistence
            const center = map.value.getCenter();
            if (center) {
                emit('position-change', newZoom, { lat: center.lat(), lng: center.lng() });
            }
            
            // Clear spiderify when map moves
            if (spiderfiedPoints.value.length > 0) {
                spiderfiedPoints.value = [];
                spiderifyCenter.value = null;
            }
            
            // Re-render markers on every idle (pan + zoom) so Supercluster
            // recalculates visible points for the new viewport bbox
            if (!showHeatmap.value) {
                updateMarkers();
            }
        });

        isMapLoaded.value = true;
        buildClusterIndex();
        updateMapMode();
    } catch (error) {
        console.error("Error loading Google Maps:", error);
    }
};

const clearMap = () => {
    if (deckOverlay.value) {
        deckOverlay.value.setProps({ layers: [] });
    }
    // Clear spiderify state
    spiderfiedPoints.value = [];
    spiderifyCenter.value = null;
};

const updateMarkers = () => {
    if (!map.value || !isMapLoaded.value || !deckOverlay.value || !clusterIndex) return;

    const clusters = getClusters();
    
    // Separate clusters and individual points
    const clusterData: { lng: number; lat: number; count: number; id: number }[] = [];
    const pointData: MapPoint[] = [];

    clusters.forEach(cluster => {
        const [lng, lat] = cluster.geometry.coordinates;
        
        if (cluster.properties.cluster) {
            // It's a cluster
            clusterData.push({
                lng,
                lat,
                count: cluster.properties.point_count,
                id: cluster.properties.cluster_id
            });
        } else {
            // It's an individual point
            pointData.push(cluster.properties.point);
        }
    });

    const layers: any[] = [];

    // If showing heatmap, add that layer only
    if (showHeatmap.value && props.heatPoints && props.heatPoints.length > 0) {
        // Validate heat points to avoid WebGL errors
        const validHeatPoints = props.heatPoints.filter(d => 
            typeof d.lat === 'number' && !isNaN(d.lat) && 
            typeof d.lng === 'number' && !isNaN(d.lng)
        );

        if (validHeatPoints.length > 0) {
            const heatmapLayer = new HeatmapLayer({
                id: 'heatmap-layer',
                data: validHeatPoints,
                getPosition: (d: any) => [d.lng, d.lat],
                getWeight: (d: any) => d.intensity,
                radiusPixels: 25,
                intensity: 1,
                threshold: 0.1,
                aggregation: 'SUM',
                colorRange: [
                    [0, 255, 255],
                    [0, 255, 255],
                    [0, 191, 255],
                    [0, 127, 255],
                    [0, 63, 255],
                    [0, 0, 255],
                    [0, 0, 223],
                    [0, 0, 191],
                    [0, 0, 159],
                    [0, 0, 127],
                    [63, 0, 91],
                    [127, 0, 63],
                    [191, 0, 31],
                    [255, 0, 0]
                ],
                opacity: 0.6
            });
            
            layers.push(heatmapLayer);
        }
        
        // Update deck overlay with just heatmap
        deckOverlay.value.setProps({ layers });
        return;
    }

    // Cluster circles layer
    const clusterLayer = new ScatterplotLayer({
        id: 'clusters-layer',
        data: clusterData,
        pickable: true,
        opacity: 0.9,
        stroked: true,
        filled: true,
        radiusScale: 1,
        radiusMinPixels: 20,
        radiusMaxPixels: 60,
        lineWidthMinPixels: 2,
        getPosition: (d) => [d.lng, d.lat],
        getRadius: (d) => {
            // Size based on point count
            const count = d.count;
            if (count >= 1000) return 50;
            if (count >= 100) return 40;
            if (count >= 10) return 30;
            return 20;
        },
        getFillColor: [14, 165, 233, 220], // sky-500 with some transparency
        getLineColor: [255, 255, 255, 255],
        getLineWidth: 2,
        onClick: (info) => {
            // Zoom in when clicking a cluster
            if (info.object && map.value && clusterIndex) {
                const expansionZoom = clusterIndex.getClusterExpansionZoom(info.object.id);
                const currentZoomVal = map.value.getZoom() || 6;
                
                // If we're at or past max zoom, spiderify instead of zooming
                if (currentZoomVal >= 14 || expansionZoom > 18) {
                    // Get the leaves (individual points) of this cluster
                    const leaves = clusterIndex.getLeaves(info.object.id, Infinity);
                    if (leaves.length > 1) {
                        // Scale radius based on zoom level to ensure visibility
                        // 22 is ~max zoom. We want constant pixel size roughly.
                        // At zoom 14 (far): radius needs to be larger
                        // At zoom 20 (close): radius needs to be smaller
                        const zoomScale = Math.pow(2, 21 - currentZoomVal);
                        const radius = 0.00005 * zoomScale;
                        
                        const angleStep = (2 * Math.PI) / leaves.length;
                        
                        spiderfiedPoints.value = leaves.map((leaf, i) => {
                            const angle = i * angleStep;
                            return {
                                point: leaf.properties.point,
                                lng: info.object.lng + radius * Math.cos(angle),
                                lat: info.object.lat + radius * Math.sin(angle)
                            };
                        });
                        spiderifyCenter.value = { lng: info.object.lng, lat: info.object.lat };
                        updateMarkers();
                    }
                } else {
                    // Clear any spiderify and zoom in
                    spiderfiedPoints.value = [];
                    spiderifyCenter.value = null;
                    map.value.setZoom(Math.min(expansionZoom, 18));
                    map.value.panTo({ lat: info.object.lat, lng: info.object.lng });
                }
            }
        },
    });

    // Cluster count labels
    const clusterLabelLayer = new TextLayer({
        id: 'cluster-labels',
        data: clusterData,
        pickable: false,
        getPosition: (d) => [d.lng, d.lat],
        getText: (d) => String(d.count),
        getSize: 14,
        getColor: [255, 255, 255, 255],
        getTextAnchor: 'middle',
        getAlignmentBaseline: 'center',
        fontWeight: 'bold',
    });

    // Individual points layer - split by shape
    const circlePoints = pointData.filter((d: MapPoint) => !d.mapShape || d.mapShape === 'circle');
    const trianglePoints = pointData.filter((d: MapPoint) => d.mapShape === 'triangle');
    const squarePoints = pointData.filter((d: MapPoint) => d.mapShape === 'square');

    // Circle points are now handled by the circle points layer later in the function.

    // Generate icon atlas only when colorConfig changes (expensive canvas operation)
    const currentColorKey = JSON.stringify(props.colorConfig);
    if (cachedColorConfigKey !== currentColorKey || !cachedIconAtlas) {
    const iconMapping: Record<string, { x: number; y: number; width: number; height: number; mask: boolean }> = {};
    const colorKeys = Object.keys(props.colorConfig);
    const iconSize = 32;
    const iconAtlasCanvas = document.createElement('canvas');
    iconAtlasCanvas.width = Math.max(64, (colorKeys.length + 1) * iconSize);
    iconAtlasCanvas.height = 96;
    const ctx = iconAtlasCanvas.getContext('2d')!;
    ctx.lineJoin = 'round';
    
    colorKeys.forEach((colorKey, i) => {
        const color = props.colorConfig[colorKey]?.color || '#6b7280';
        const tx = i * iconSize;
        
        // --- Triangle Icon ---
        ctx.fillStyle = color;
        ctx.strokeStyle = '#ffffff';
        ctx.lineWidth = 2;
        ctx.beginPath();
        // Shift triangle to first row Y=0
        const triX = tx;
        const triY = 0;
        ctx.moveTo(triX + 16, triY + 4);
        ctx.lineTo(triX + 28, triY + 28);
        ctx.lineTo(triX + 4, triY + 28);
        ctx.closePath();
        ctx.fill();
        ctx.stroke();
        
        iconMapping[`triangle-${colorKey}`] = { x: tx, y: 0, width: iconSize, height: iconSize, mask: false };
        
        // --- Square Icon ---
        // Second row Y=32
        const sqX = tx;
        const sqY = 32;
        ctx.fillStyle = color;
        ctx.fillRect(sqX + 4, sqY + 4, 24, 24);
        ctx.strokeRect(sqX + 4, sqY + 4, 24, 24);
        
        iconMapping[`square-${colorKey}`] = { x: tx, y: 32, width: iconSize, height: iconSize, mask: false };

        // --- Hexagon Icon ---
        // Third row Y=64
        const hexX = tx;
        const hexY = 64;
        const size = iconSize;

        ctx.fillStyle = color;
        ctx.strokeStyle = '#ffffff';
        ctx.lineWidth = 2;
        ctx.beginPath();
        
        const r = size / 2 - 4; // Slightly reduce radius to fit stroke within 32px box comfortably
        const cx = hexX + size / 2;
        const cy = hexY + size / 2;
        
        for (let j = 0; j < 6; j++) {
            const angle = (Math.PI / 3) * j;
            const x = cx + r * Math.cos(angle);
            const y = cy + r * Math.sin(angle);
            if (j === 0) ctx.moveTo(x, y);
            else ctx.lineTo(x, y);
        }
        ctx.closePath();
        ctx.fill();
        ctx.stroke();

        iconMapping[`hexagon-${colorKey}`] = { x: hexX, y: 64, width: iconSize, height: iconSize, mask: false };
    });
    
    // --- Generate Masks for Priority Borders ---
    // Draw generic white filled shapes at the end of the strip
    const maskX = colorKeys.length * iconSize;
    const white = '#ffffff';

    // Mask: Triangle
    ctx.fillStyle = white;
    ctx.strokeStyle = white;
    ctx.lineWidth = 2; // Match foreground stroke width
    ctx.beginPath();
    const triMx = maskX;
    const triMy = 0;
    ctx.moveTo(triMx + 16, triMy + 4);
    ctx.lineTo(triMx + 28, triMy + 28);
    ctx.lineTo(triMx + 4, triMy + 28);
    ctx.closePath();
    ctx.fill();
    ctx.stroke(); // Important: Match the footprint of the stroked foreground
    iconMapping['triangle-mask'] = { x: maskX, y: 0, width: iconSize, height: iconSize, mask: true };

    // Mask: Square
    ctx.fillStyle = white;
    ctx.strokeStyle = white; // Square uses strokeRect
    const sqMx = maskX;
    const sqMy = 32;
    ctx.fillRect(sqMx + 4, sqMy + 4, 24, 24);
    ctx.strokeRect(sqMx + 4, sqMy + 4, 24, 24); // Match footprint
    iconMapping['square-mask'] = { x: maskX, y: 32, width: iconSize, height: iconSize, mask: true };

    // Mask: Hexagon
    ctx.fillStyle = white;
    ctx.strokeStyle = white;
    const hexMx = maskX;
    const hexMy = 64;
    const size = iconSize;
    ctx.beginPath();
    const r = size / 2 - 4; // Match the reduced radius used above
    const cx = hexMx + size / 2;
    const cy = hexMy + size / 2;
    for (let j = 0; j < 6; j++) {
        const angle = (Math.PI / 3) * j;
        const x = cx + r * Math.cos(angle);
        const y = cy + r * Math.sin(angle);
        if (j === 0) ctx.moveTo(x, y);
        else ctx.lineTo(x, y);
    }
    ctx.closePath();
    ctx.fill();
    ctx.stroke(); // Match footprint
    iconMapping['hexagon-mask'] = { x: maskX, y: 64, width: iconSize, height: iconSize, mask: true };
    
    cachedIconAtlas = iconAtlasCanvas.toDataURL();
    cachedIconMapping = iconMapping;
    cachedColorConfigKey = currentColorKey;
    } // end icon atlas cache check

    const iconAtlas = cachedIconAtlas!;
    const iconMapping = cachedIconMapping!;

    // Triangle points layer
    const trianglePointsLayer = new IconLayer({
        id: 'triangle-points-layer',
        data: trianglePoints,
        pickable: true,
        iconAtlas,
        iconMapping,
        getPosition: (d: MapPoint) => [d.lng!, d.lat!],
        getIcon: (d: MapPoint) => {
            const pointColors = d.colors?.length ? d.colors : (d.type === 'lead' ? ['yellow'] : []);
            const colorKey = pointColors[0] || 'gray';
            return `triangle-${colorKey}`;
        },
        getSize: 36,
        sizeScale: 1,
        sizeMinPixels: 26,
        sizeMaxPixels: 50,
        onClick: (info) => {
            if (info.object) handleMarkerClick(info.object as MapPoint);
        },
        updateTriggers: {
            getIcon: [props.colorConfig, props.selectedColors],
        },
    });

    // Square points layer
    const squarePointsLayer = new IconLayer({
        id: 'square-points-layer',
        data: squarePoints,
        pickable: true,
        iconAtlas,
        iconMapping,
        getPosition: (d: MapPoint) => [d.lng!, d.lat!],
        getIcon: (d: MapPoint) => {
            const pointColors = d.colors?.length ? d.colors : (d.type === 'lead' ? ['yellow'] : []);
            const colorKey = pointColors[0] || 'gray';
            return `square-${colorKey}`;
        },
        getSize: 32,
        sizeScale: 1,
        sizeMinPixels: 24,
        sizeMaxPixels: 46,
        onClick: (info) => {
            if (info.object) handleMarkerClick(info.object as MapPoint);
        },
        updateTriggers: {
            getIcon: [props.colorConfig, props.selectedColors],
        },
    });

    // Hexagon points layer
    const hexagonPoints = pointData.filter((d: MapPoint) => d.mapShape === 'hexagon');
    
    const hexagonPointsLayer = new IconLayer({
        id: 'hexagon-points-layer',
        data: hexagonPoints,
        pickable: true,
        iconAtlas,
        iconMapping,
        getPosition: (d: MapPoint) => [d.lng!, d.lat!],
        getIcon: (d: MapPoint) => {
            const pointColors = d.colors?.length ? d.colors : (d.type === 'lead' ? ['yellow'] : []);
            const colorKey = pointColors[0] || 'gray';
            return `hexagon-${colorKey}`;
        },
        getSize: 34,
        sizeScale: 1,
        sizeMinPixels: 24,
        sizeMaxPixels: 48,
        onClick: (info) => {
            if (info.object) handleMarkerClick(info.object as MapPoint);
        },
        updateTriggers: {
            getIcon: [props.colorConfig, props.selectedColors],
        },
    });

    const RED_COLOR = '#ef4444'; 
    const isHighPriorityLead = (d: MapPoint): boolean => {
        return d.type === 'lead' && d.priority_color?.toLowerCase() === RED_COLOR;
    };

    // Circle points layer (standard static layer)
    const circlePointsLayer = new ScatterplotLayer({
        id: 'circle-points-layer',
        data: circlePoints,
        pickable: true,
        opacity: 0.9,
        stroked: true,
        filled: true,
        radiusScale: 1,
        radiusUnits: 'pixels',
        radiusMinPixels: 10,
        radiusMaxPixels: 25,
        lineWidthMinPixels: 1,
        getPosition: (d: MapPoint) => [d.lng!, d.lat!],
        getRadius: (d: MapPoint) => d.mapVisited ? 12 : 10,
        getFillColor: (d: MapPoint) => {
            const pointColors = d.colors?.length ? d.colors : (d.type === 'lead' ? ['yellow'] : []);
            const colorKey = pointColors[0] || 'gray';
            return hexToRgb(props.colorConfig[colorKey]?.color || '#6b7280');
        },
        getLineColor: (d: MapPoint) => {
            // High-priority leads get a red border ring as a static indicator
            if (isHighPriorityLead(d)) return hexToRgb(RED_COLOR);
            return [255, 255, 255, 255] as [number, number, number, number];
        },
        getLineWidth: (d: MapPoint) => isHighPriorityLead(d) ? 3 : 2,
        onClick: (info) => { if (info.object) handleMarkerClick(info.object as MapPoint); },
        updateTriggers: { 
            getFillColor: [props.colorConfig, props.selectedColors],
        }
    });

    // Collect blinking leads for the separate pulse layer
    const allPoints = [...circlePoints, ...trianglePoints, ...squarePoints, ...hexagonPoints];
    cachedBlinkingLeads = allPoints.filter(isHighPriorityLead);

    layers.push(
        clusterLayer, 
        clusterLabelLayer, 
        circlePointsLayer, 
        trianglePointsLayer, 
        squarePointsLayer, 
        hexagonPointsLayer
    );

    if (spiderfiedPoints.value.length > 0 && spiderifyCenter.value) {
        // Spider legs (lines from center to each point)
        const spiderLegsLayer = new LineLayer({
            id: 'spider-legs',
            data: spiderfiedPoints.value,
            pickable: false,
            getSourcePosition: () => [spiderifyCenter.value!.lng, spiderifyCenter.value!.lat],
            getTargetPosition: (d) => [d.lng, d.lat],
            getColor: [100, 100, 100, 150],
            getWidth: 2,
        });
        
        // Spiderfied points
        const spiderPointsLayer = new ScatterplotLayer({
            id: 'spider-points',
            data: spiderfiedPoints.value,
            pickable: true,
            opacity: 1,
            stroked: true,
            filled: true,
            radiusMinPixels: 12,
            radiusMaxPixels: 30,
            lineWidthMinPixels: 2,
            getPosition: (d) => [d.lng, d.lat],
            getRadius: 12,
            getFillColor: (d) => {
                const pointColors = d.point.colors?.length ? d.point.colors : (d.point.type === 'lead' ? ['yellow'] : []);
                const colorKey = pointColors[0] || 'gray';
                const markerColor = props.colorConfig[colorKey]?.color || '#6b7280';
                return hexToRgb(markerColor);
            },
            getLineColor: [255, 255, 255, 255],
            getLineWidth: 3,
            onClick: (info) => {
                if (info.object) {
                    handleMarkerClick(info.object.point as MapPoint);
                }
            },
        });
        
        layers.push(spiderLegsLayer, spiderPointsLayer);
    }

    // Cache static layers for the pulse animation to reuse
    cachedStaticLayers = [...layers];

    // Add the blinking layer on top
    if (cachedBlinkingLeads.length > 0) {
        layers.push(createBlinkingLayer());
    }

    deckOverlay.value.setProps({ 
        layers,
        onHover: (info: any) => {
            if (map.value) {
                map.value.setOptions({ draggableCursor: info.object ? 'pointer' : 'default' });
            }
        }
    });
};

// --- Lightweight blinking layer (rebuilt by animation, not updateMarkers) ---

const createBlinkingLayer = () => {
    return new ScatterplotLayer({
        id: 'blinking-leads-layer',
        data: cachedBlinkingLeads,
        pickable: false, // clicks handled by the main circle layer underneath
        opacity: 1,
        stroked: true,
        filled: true,
        radiusScale: 1,
        radiusUnits: 'pixels',
        radiusMinPixels: 6,
        radiusMaxPixels: 30,
        lineWidthMinPixels: 1,
        getPosition: (d: MapPoint) => [d.lng!, d.lat!],
        getRadius: () => pulseRadius,
        getFillColor: (d: MapPoint) => {
            // Same color as the static layer, but with pulsing alpha
            const pointColors = d.colors?.length ? d.colors : ['yellow'];
            const colorKey = pointColors[0] || 'gray';
            const rgb = hexToRgb(props.colorConfig[colorKey]?.color || '#6b7280');
            return [rgb[0], rgb[1], rgb[2], pulseAlpha];
        },
        getLineColor: () => {
            // White at rest → Red at peak
            const t = (pulseAlpha - 25) / 230; // 0..1
            return [
                Math.floor(255),                    // R: stays 255
                Math.floor(255 * (1 - t)),          // G: 255 → 0
                Math.floor(255 * (1 - t)),          // B: 255 → 0
                Math.min(255, pulseAlpha + 50),
            ];
        },
        getLineWidth: 2,
        updateTriggers: {
            getFillColor: [pulseAlpha],
            getLineColor: [pulseAlpha],
            getRadius: [pulseRadius],
        },
    });
};

// Called by pulse animation — only rebuilds the tiny blinking layer
const updateBlinkingLayer = () => {
    if (!deckOverlay.value || cachedStaticLayers.length === 0 || cachedBlinkingLeads.length === 0) return;
    if (showHeatmap.value) return;

    // Reuse cached static layers + new blinking layer only
    const layers = [...cachedStaticLayers, createBlinkingLayer()];
    deckOverlay.value.setProps({ layers });
};

const updateMapMode = () => {
    if (!map.value) return;

    clearMap();

    updateMarkers(); // Now handles both modes
};

// Shallow watch — filteredPoints returns a new array ref on every filter change,
// so deep comparison of 38K objects is unnecessary and wastes 50-100ms
watch(() => props.points, () => {
    buildClusterIndex();
    if (!showHeatmap.value) updateMarkers();
});

watch(() => props.selectedColors, () => {
    buildClusterIndex();
    if (!showHeatmap.value) updateMarkers();
});

watch(() => props.heatPoints, () => {
    if (showHeatmap.value) updateMarkers();
});

watch(showHeatmap, updateMapMode);

// Watch directionsResult for route rendering
watch(() => props.directionsResult, (result) => {
    if (!directionsRenderer) return;
    if (result) {
        directionsRenderer.setDirections(result);
    } else {
        directionsRenderer.set('directions', null);
    }
});

// Show location dot for userLocation OR the route planner currentLocation
const effectiveLocation = computed(() => userLocation.value ?? props.currentLocation ?? null);

// Watch effectiveLocation for green dot marker (using custom OverlayView — no mapId required)
watch(effectiveLocation, (loc) => {
    if (currentLocationOverlay) {
        currentLocationOverlay.setMap(null);
        currentLocationOverlay = null;
    }
    if (!loc || !map.value) return;

    const position = new google.maps.LatLng(loc.lat, loc.lng);

    class LocationDotOverlay extends google.maps.OverlayView {
        private div: HTMLDivElement | null = null;
        private pos: google.maps.LatLng;

        constructor(pos: google.maps.LatLng) {
            super();
            this.pos = pos;
        }

        onAdd() {
            this.div = document.createElement('div');
            this.div.style.position = 'absolute';
            this.div.style.transform = 'translate(-50%, -50%)';
            this.div.innerHTML = `
                <div style="position:relative;width:40px;height:40px;">
                    <div style="position:absolute;inset:-10px;border-radius:50%;background:rgba(34,197,94,0.15);animation:pulse-ring 2s ease-out infinite;"></div>
                    <div style="position:absolute;inset:0;border-radius:50%;background:rgba(34,197,94,0.25);animation:pulse-ring 2s ease-out infinite 0.5s;"></div>
                    <div style="position:absolute;inset:8px;border-radius:50%;background:#22c55e;border:3px solid white;box-shadow:0 0 12px rgba(34,197,94,0.8),0 0 24px rgba(34,197,94,0.4);"></div>
                </div>
            `;
            const panes = this.getPanes();
            panes?.overlayMouseTarget.appendChild(this.div);
        }

        draw() {
            if (!this.div) return;
            const projection = this.getProjection();
            if (!projection) return;
            const point = projection.fromLatLngToDivPixel(this.pos);
            if (point) {
                this.div.style.left = point.x + 'px';
                this.div.style.top = point.y + 'px';
            }
        }

        onRemove() {
            this.div?.remove();
            this.div = null;
        }
    }

    currentLocationOverlay = new LocationDotOverlay(position);
    currentLocationOverlay.setMap(map.value);
}, { immediate: true });

// Zoom to current location
const zoomToLocation = () => {
    if (!map.value) return;

    // If we already have a location, just pan to it
    if (userLocation.value) {
        map.value.panTo(userLocation.value);
        map.value.setZoom(14);
        return;
    }

    // Otherwise request geolocation
    if (!navigator.geolocation) return;
    isLocating.value = true;
    navigator.geolocation.getCurrentPosition(
        (pos) => {
            userLocation.value = {
                lat: pos.coords.latitude,
                lng: pos.coords.longitude,
            };
            map.value?.panTo(userLocation.value);
            map.value?.setZoom(14);
            isLocating.value = false;
        },
        () => {
            isLocating.value = false;
        },
        { enableHighAccuracy: true, timeout: 10000 }
    );
};


onMounted(() => {
    initMap();
    startPulseAnimation();
});

onUnmounted(() => {
    stopPulseAnimation();
    clearMap();
    cachedStaticLayers = [];
    cachedBlinkingLeads = [];
    if (directionsRenderer) {
        directionsRenderer.setMap(null);
        directionsRenderer = null;
    }
    if (currentLocationOverlay) {
        currentLocationOverlay.setMap(null);
        currentLocationOverlay = null;
    }
    if (deckOverlay.value) {
        deckOverlay.value.setMap(null);
    }
    map.value = null;
    clusterIndex = null;
});

defineExpose({
    focusLocation: (lat: number, lng: number, zoomLevel: number = 18) => {
        console.log("focusLocation called on MapView:", lat, lng);
        if (mapContainer.value) {
            const el = mapContainer.value as HTMLElement;
            el.style.boxShadow = "0 0 0 10px rgba(59, 130, 246, 0.5)";
            setTimeout(() => { el.style.boxShadow = ""; }, 2000);
        }
        if (!map.value) {
            console.error("Map instance is null inside focusLocation!");
            return;
        }
        map.value.setZoom(zoomLevel);
        map.value.panTo({ lat, lng });
    }
});

</script>

<template>
    <Card
        class="flex-1 flex flex-col overflow-hidden h-full border border-zinc-200/50 dark:border-white/5 bg-white/50 dark:bg-zinc-900/50 backdrop-blur-xl shadow-xl">
        <CardContent class="p-0 flex-1 relative min-h-0">
            <div v-if="isLoading && points.length === 0"
                class="absolute inset-0 z-20 flex flex-col items-center justify-center bg-zinc-900/80 backdrop-blur-md">
                <div class="p-6 rounded-3xl bg-zinc-950/50 border border-white/5 shadow-2xl flex flex-col items-center">
                    <Loader2 class="h-10 w-10 animate-spin text-primary mb-4" />
                    <p class="text-lg font-bold text-white">{{ t('maps.loading_title') }}</p>
                    <p class="text-sm text-zinc-500 mt-1">{{ t('maps.loading_description') }}</p>
                </div>
            </div>

            <div ref="mapContainer" class="h-full w-full z-10"></div>

            <!-- My Location button - always visible -->
            <button
                @click="zoomToLocation"
                class="absolute bottom-6 left-4 z-20 flex items-center justify-center w-10 h-10 rounded-xl border border-white/20 bg-zinc-900/80 backdrop-blur-md text-white shadow-2xl hover:bg-zinc-800 transition-all active:scale-95 cursor-pointer"
                :class="{ 'ring-2 ring-green-400/50': effectiveLocation }"
                :title="effectiveLocation ? 'Zoom to my location' : 'Find my location'"
            >
                <Loader2 v-if="isLocating" class="h-5 w-5 animate-spin text-green-400" />
                <LocateFixed v-else class="h-5 w-5" :class="effectiveLocation ? 'text-green-400' : 'text-zinc-400'" />
            </button>

            <!-- Map Mode Toggle - Only show if heatPoints are provided -->
            <div v-if="heatPoints && heatPoints.length > 0" class="absolute bottom-6 right-14 z-20 flex flex-col gap-2">
                <button 
                    @click="showHeatmap = !showHeatmap"
                    class="flex items-center gap-2 px-4 py-2.5 rounded-2xl border border-white/20 bg-zinc-900/80 backdrop-blur-md text-white shadow-2xl hover:bg-zinc-800 transition-all active:scale-95 group font-medium"
                >
                    <component :is="showHeatmap ? MapPin : Layers" class="h-4 w-4 text-blue-400" />
                    <span>{{ showHeatmap ? t('maps.show_markers') : t('maps.show_heatmap') }}</span>
                </button>
            </div>
        </CardContent>
    </Card>
</template>

<style>
/* Force deck.gl overlay above all Google Maps internal panes (labels, etc.).
   !important beats Google's inline z-index styles, preventing flicker during
   panning/zooming without needing MutationObserver or requestAnimationFrame. */
.deck-overlay-fix {
    z-index: 2000000 !important;
}

@keyframes pulse-ring {
    0% {
        transform: scale(1);
        opacity: 1;
    }
    100% {
        transform: scale(2.5);
        opacity: 0;
    }
}
</style>
