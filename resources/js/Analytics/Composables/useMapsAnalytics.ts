import { ref } from 'vue';
import apiClient from '@/shared/lib/apiClient';
import type { DateRange } from '../Types';

export function useMapsAnalytics(dateRange: any) {
    const kpiCards = ref<any[]>([]);
    const chartData = ref({
        visitTrends: [],
        visitTypeDistribution: [],
        industryBreakdown: [],
    });
    const leaderboard = ref<any[]>([]);
    const mapData = ref<any[]>([]);
    const loading = ref(false);
    const error = ref<Error | null>(null);

    const fetchAnalytics = async () => {
        loading.value = true;
        error.value = null;

        try {
            const response = await apiClient.get('/dashboard/maps', {
                params: {
                    start: dateRange.value.start,
                    end: dateRange.value.end,
                    preset: dateRange.value.preset,
                },
            });

            const data = response.data;
            kpiCards.value = data.kpiCards || [];
            chartData.value = data.chartData || {
                visitTrends: [],
                visitTypeDistribution: [],
                industryBreakdown: [],
            };
            leaderboard.value = data.tableData?.leaderboard || [];
            mapData.value = data.mapData || [];
        } catch (e: any) {
            error.value = e;
            console.error('Failed to fetch Maps analytics:', e);
        } finally {
            loading.value = false;
        }
    };

    const getSellerDetails = async (userId: number) => {
        try {
            const response = await apiClient.get(`/dashboard/maps/seller/${userId}`, {
                params: {
                    start: dateRange.value.start,
                    end: dateRange.value.end,
                    preset: dateRange.value.preset,
                },
            });
            return response.data;
        } catch (e) {
            console.error('Failed to fetch seller details:', e);
            throw e;
        }
    };

    const exportData = async (format: 'csv' | 'pdf') => {
        try {
            const response = await apiClient.get('/dashboard/maps/export', {
                params: {
                    format,
                    start: dateRange.value.start,
                    end: dateRange.value.end,
                    preset: dateRange.value.preset,
                },
                responseType: 'blob',
            });

            // Create download link
            const url = window.URL.createObjectURL(new Blob([response.data]));
            const link = document.createElement('a');
            link.href = url;
            link.setAttribute('download', `maps-analytics.${format}`);
            document.body.appendChild(link);
            link.click();
            link.remove();
        } catch (e) {
            console.error('Failed to export data:', e);
            throw e;
        }
    };

    // Initial fetch
    fetchAnalytics();

    return {
        kpiCards,
        chartData,
        leaderboard,
        mapData,
        loading,
        error,
        refresh: fetchAnalytics,
        getSellerDetails,
        exportData,
    };
}

