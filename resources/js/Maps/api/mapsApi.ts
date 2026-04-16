import axios from 'axios';
import { usePage } from '@inertiajs/vue3';

const getCsrfToken = () => {
    const page = usePage();
    return (page.props.csrf_token as string) || '';
};

// Create a specialized instance for maps that handles CSRF
const mapsClient = axios.create();

mapsClient.interceptors.request.use((config) => {
    const token = getCsrfToken();
    if (token) {
        config.headers['X-CSRF-TOKEN'] = token;
    }
    return config;
});

const mapsApi = {
    async createVisit(pointId: number, pointType: 'customer' | 'lead', payload: any) {
        return mapsClient.post(`/maps/${pointType === 'customer' ? 'customers' : 'leads'}/${pointId}/visit`, payload);
    },

    async getHistory(pointId: number, pointType: 'customer' | 'lead') {
        return mapsClient.get(`/maps/${pointType === 'customer' ? 'customers' : 'leads'}/${pointId}/history`);
    },

    async updateVisit(visitId: number, payload: any) {
        return mapsClient.patch(`/maps/visits/${visitId}`, payload);
    },

    async getPointDetails(pointId: number, pointType: 'customer' | 'lead') {
        return mapsClient.get(`/maps/point-details/${pointId}/${pointType}`);
    },

    async updateFields(pointId: number, pointType: 'customer' | 'lead', payload: any) {
        // Matches the routes: PATCH /maps/customers/{id} or PATCH /maps/leads/{id}
        return mapsClient.patch(`/maps/${pointType === 'customer' ? 'customers' : 'leads'}/${pointId}`, payload);
    },

    async getVisitDetails(visitId: number) {
        return mapsClient.get(`/maps/visits/${visitId}`);
    },

    async deleteVisit(visitId: number) {
        return mapsClient.delete(`/maps/visits/${visitId}`);
    }
};

export default mapsApi;

