import apiClient from '@/shared/lib/apiClient';

export type ReferenceDataType = 'payment-terms' | 'delivery-terms' | 'shipping-methods' | 'subject-areas';

interface ReferenceDataItem {
    id?: number;
    code: string;
    name: string;
    description?: string;
    days?: number;
    active: boolean;
    sort_order?: number;
}

export const referenceDataApi = {
    async create(type: ReferenceDataType, data: Partial<ReferenceDataItem>) {
        const response = await apiClient.post(`/reference-data/${type}`, data);
        return response.data;
    },

    async update(type: ReferenceDataType, id: number, data: Partial<ReferenceDataItem>) {
        const response = await apiClient.put(`/reference-data/${type}/${id}`, data);
        return response.data;
    },

    async delete(type: ReferenceDataType, id: number) {
        const response = await apiClient.delete(`/reference-data/${type}/${id}`);
        return response.data;
    },
};

export const termsPackageApi = {
    async create(data: any) {
        const response = await apiClient.post('/terms-packages', data);
        return response.data;
    },

    async update(id: number, data: any) {
        const response = await apiClient.put(`/terms-packages/${id}`, data);
        return response.data;
    },

    async delete(id: number) {
        const response = await apiClient.delete(`/terms-packages/${id}`);
        return response.data;
    },
};

export const contactPartnerApi = {
    async create(data: FormData | any) {
        if (data instanceof FormData) {
            const response = await apiClient.post('/contact-partners', data);
            return response.data;
        }
        const response = await apiClient.post('/contact-partners', data);
        return response.data;
    },

    async update(id: number, data: FormData | any) {
        if (data instanceof FormData) {
            // Laravel requires POST for multipart/form-data method spoofing
            // Ensure _method is set if not already
            if (!data.has('_method')) {
                data.append('_method', 'PUT');
            }
            const response = await apiClient.post(`/contact-partners/${id}`, data);
            return response.data;
        }
        // Standard JSON PUT
        const response = await apiClient.put(`/contact-partners/${id}`, data);
        return response.data;
    },

    async delete(id: number) {
        const response = await apiClient.delete(`/contact-partners/${id}`);
        return response.data;
    },
};

export const customerApi = {
    async create(data: any) {
        const response = await apiClient.post('/customers', data);
        return response.data;
    },

    async update(id: number, data: any) {
        const response = await apiClient.put(`/customers/${id}`, data);
        return response.data;
    },

    async getById(id: number) {
        const response = await apiClient.get(`/customers/${id}`);
        return response.data;
    },

    async search(query: string = '') {
        const response = await apiClient.get('/customers/search', {
            params: { query }
        });
        return response.data;
    },
};
