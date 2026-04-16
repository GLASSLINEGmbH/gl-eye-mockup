import { ref, readonly } from 'vue';
import { useLocale } from '@/shared/composables/useLocale';

export interface NominatimResult {
    place_id: number;
    licence: string;
    osm_type: string;
    osm_id: number;
    boundingbox: string[];
    lat: string;
    lon: string;
    display_name: string;
    class: string;
    type: string;
    importance: number;
    address?: {
        house_number?: string;
        road?: string;
        suburb?: string;
        city?: string;
        town?: string;
        village?: string;
        municipality?: string;
        county?: string;
        state?: string;
        postcode?: string;
        country?: string;
        country_code?: string;
    };
}

export function useAddressAutocomplete() {
    const results = ref<NominatimResult[]>([]);
    const isLoading = ref(false);
    const error = ref<string | null>(null);
    let debounceTimeout: any = null;
    const { currentLocale } = useLocale();

    const search = async (query: string) => {
        if (debounceTimeout) clearTimeout(debounceTimeout);

        if (!query || query.length < 3) {
            results.value = [];
            return;
        }

        debounceTimeout = setTimeout(async () => {
            isLoading.value = true;
            error.value = null;

            try {
                // Nominatim Search API
                // Format: jsonv2 provides structured address details
                const params = new URLSearchParams({
                    q: query,
                    format: 'jsonv2',
                    addressdetails: '1',
                    limit: '10', // Increased from 5 to provide more options
                    'accept-language': currentLocale.value
                });

                const response = await fetch(`https://nominatim.openstreetmap.org/search?${params.toString()}`);

                if (!response.ok) {
                    throw new Error(`Nominatim API Error: ${response.statusText}`);
                }

                const data = await response.json();
                results.value = data;
            } catch (err: any) {
                console.error('Address Autocomplete Error:', err);
                error.value = err.message || 'Failed to fetch addresses';
                results.value = [];
            } finally {
                isLoading.value = false;
            }
        }, 500); // 500ms debounce
    };

    const clearResults = () => {
        results.value = [];
        if (debounceTimeout) clearTimeout(debounceTimeout);
    };

    const formatAddress = (result: NominatimResult) => {
        const addr = result.address || {};

        // Construct street (Road + House Number or just Road)
        let street = addr.road || '';
        if (addr.house_number) {
            street = `${addr.road} ${addr.house_number}`;
        }

        // City fallback chain: City -> Town -> Village -> Municipality -> Suburb
        const city = addr.city || addr.town || addr.village || addr.municipality || addr.suburb || '';

        return {
            street,
            postal_code: addr.postcode || '',
            city,
            state: addr.state || addr.county || '',
            country_code: addr.country_code ? addr.country_code.toUpperCase() : '',
            country_name: addr.country || ''
        };
    };

    return {
        results,
        isLoading,
        error,
        search,
        clearResults,
        formatAddress
    };
}
