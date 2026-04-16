export interface MapPoint {
    id: number;
    type: 'customer' | 'lead';
    name?: string;
    company?: string;
    email?: string;
    phone?: string;
    street?: string;
    city?: string;
    postalCode?: string;
    state?: string;
    countryId?: number;
    countryName?: string;
    lat?: number;
    lng?: number;
    totalOrders?: number;
    totalValue?: number;
    revenueByYear?: Record<string | number, number>;
    offerVolumeByYear?: Record<string | number, number>;
    colors?: string[];
    isExistingCustomer?: boolean;
    mapVisited?: boolean;
    mapLastVisitedAt?: string;
    mapShape?: 'circle' | 'triangle' | 'square' | 'hexagon';
    mapNotes?: string;
    priority_color?: string;
    industry?: string;
    industryId?: number;
    boxGiven?: boolean;
    assignedUser?: string;
    regionId?: number;
}

export interface MapData {
    customers: MapPoint[];
    leads: MapPoint[];
    total_customers?: number;
    total_leads?: number;
    loaded_customers?: number;
    loaded_leads?: number;
}

export interface MapFilters {
    countries: Array<{ id?: number; code?: string; name: string }>;
    cities: string[];
    regions: Region[];
}

export interface Region {
    id: number;
    name: string;
}

export interface Industry {
    id: number;
    name: string;
}

// ---- Route Planning ----

export interface RouteStop {
    point: MapPoint;
    order: number;
}

export interface RouteLeg {
    distance: string;
    duration: string;
    distanceMeters: number;
    durationSeconds: number;
}

export interface RouteResult {
    legs: RouteLeg[];
    totalDistance: string;
    totalDuration: string;
    totalDistanceMeters: number;
    totalDurationSeconds: number;
    directionsResult: google.maps.DirectionsResult | null;
    optimizedOrder: number[] | null;
}

export interface StartingPoint {
    type: 'address' | 'current_location';
    address?: string;
    lat?: number;
    lng?: number;
}

export interface SavedRoute {
    id: number;
    name: string | null;
    starting_address: string | null;
    starting_lat: number | null;
    starting_lng: number | null;
    total_distance_meters: number | null;
    total_duration_seconds: number | null;
    optimized: boolean;
    stops_count?: number;
    stops?: SavedRouteStop[];
    created_at: string;
    updated_at: string;
}

export interface SavedRouteStop {
    id: number;
    stoppable_type: string;
    stoppable_id: number;
    order: number;
    name: string | null;
    address: string | null;
    lat: number | null;
    lng: number | null;
    leg_distance_meters: number | null;
    leg_duration_seconds: number | null;
}
