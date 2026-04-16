import { ref, watch, type Ref } from 'vue';

interface MapState {
    zoom: number;
    center: { lat: number; lng: number };
    showCustomers: boolean;
    showLeads: boolean;
    selectedShapes: string[];
    selectedColors: string[];
    selectedRegions: number[];
    searchQuery: string;
    savedAt: number;
}

const DEFAULTS: MapState = {
    zoom: 6,
    center: { lat: 51.1657, lng: 10.4515 },
    showCustomers: true,
    showLeads: true,
    selectedShapes: ['circle', 'triangle', 'square', 'hexagon'],
    selectedColors: ['red', 'green', 'blue', 'yellow', 'orange'],
    selectedRegions: [],
    searchQuery: '',
    savedAt: 0,
};

const TTL_MS = 30 * 24 * 60 * 60 * 1000; // 30 days

function getStorageKey(workspaceId: number): string {
    return `map-state-${workspaceId}`;
}

function loadState(workspaceId: number): MapState {
    try {
        const raw = localStorage.getItem(getStorageKey(workspaceId));
        if (!raw) return { ...DEFAULTS };

        const parsed = JSON.parse(raw) as MapState;

        // Check TTL
        if (Date.now() - (parsed.savedAt || 0) > TTL_MS) {
            localStorage.removeItem(getStorageKey(workspaceId));
            return { ...DEFAULTS };
        }

        return {
            zoom: parsed.zoom ?? DEFAULTS.zoom,
            center: parsed.center ?? { ...DEFAULTS.center },
            showCustomers: parsed.showCustomers ?? DEFAULTS.showCustomers,
            showLeads: parsed.showLeads ?? DEFAULTS.showLeads,
            selectedShapes: parsed.selectedShapes ?? [...DEFAULTS.selectedShapes],
            selectedColors: parsed.selectedColors ?? [...DEFAULTS.selectedColors],
            selectedRegions: parsed.selectedRegions ?? [...DEFAULTS.selectedRegions],
            searchQuery: parsed.searchQuery ?? DEFAULTS.searchQuery,
            savedAt: parsed.savedAt,
        };
    } catch {
        return { ...DEFAULTS };
    }
}

function saveState(workspaceId: number, state: MapState): void {
    try {
        localStorage.setItem(
            getStorageKey(workspaceId),
            JSON.stringify({ ...state, savedAt: Date.now() })
        );
    } catch {
        // localStorage full or unavailable — silently ignore
    }
}

export function useMapState(workspaceId: number) {
    const saved = loadState(workspaceId);

    const zoom = ref(saved.zoom);
    const center = ref(saved.center);
    const showCustomers = ref(saved.showCustomers);
    const showLeads = ref(saved.showLeads);
    const selectedShapes = ref<string[]>(saved.selectedShapes);
    const selectedColors = ref<string[]>(saved.selectedColors);
    const selectedRegions = ref<number[]>(saved.selectedRegions);
    const searchQuery = ref(saved.searchQuery);

    // Debounce timer for map movement
    let moveTimer: ReturnType<typeof setTimeout> | null = null;

    const persist = () => {
        saveState(workspaceId, {
            zoom: zoom.value,
            center: center.value,
            showCustomers: showCustomers.value,
            showLeads: showLeads.value,
            selectedShapes: selectedShapes.value,
            selectedColors: selectedColors.value,
            selectedRegions: selectedRegions.value,
            searchQuery: searchQuery.value,
            savedAt: Date.now(),
        });
    };

    // Persist immediately on filter changes
    watch(
        [showCustomers, showLeads, selectedShapes, selectedColors, selectedRegions, searchQuery],
        persist,
        { deep: true }
    );

    // Debounced persist for map movement (zoom/center)
    const updateMapPosition = (newZoom: number, newCenter: { lat: number; lng: number }) => {
        zoom.value = newZoom;
        center.value = newCenter;

        if (moveTimer) clearTimeout(moveTimer);
        moveTimer = setTimeout(persist, 300);
    };

    return {
        zoom,
        center,
        showCustomers,
        showLeads,
        selectedShapes,
        selectedColors,
        selectedRegions,
        searchQuery,
        updateMapPosition,
    };
}
