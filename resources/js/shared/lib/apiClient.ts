import axios from 'axios';
import { usePage } from '@inertiajs/vue3';

/**
 * GLOBAL AXIOS CONFIGURATION
 * These settings apply to ALL axios requests and instances in the application.
 */
axios.defaults.withCredentials = true;
axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

// Add CSRF token to ALL axios requests globally
axios.interceptors.request.use((config) => {
    const page = usePage();
    const token = page.props.csrf_token as string;
    if (token && !config.headers['X-CSRF-TOKEN']) {
        config.headers['X-CSRF-TOKEN'] = token;
    }
    return config;
});

// Set up a global interceptor on the root axios object to handle 419s anywhere
axios.interceptors.response.use(
    (response) => response,
    (error) => {
        if (error.response?.status === 419) {
            console.error('CSRF token mismatch or session expired. Reloading page...');
            window.location.reload();
        }
        return Promise.reject(error);
    }
);

// Create specialized apiClient instance for /api routes
const apiClient = axios.create({
    baseURL: '/api',
    headers: {
        'Accept': 'application/json',
    },
});

// Add instance-specific error logging
apiClient.interceptors.response.use(
    (response) => response,
    (error) => {
        console.error('API Error:', error.response?.data || error.message);
        return Promise.reject(error);
    }
);

export default apiClient;


