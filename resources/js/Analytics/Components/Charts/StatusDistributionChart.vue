<script setup lang="ts">
import { PropType, computed } from 'vue';
import { ChartConfiguration } from 'chart.js';
import BaseChart from './BaseChart.vue';
import type { StatusDistributionData } from '../../Types';

const props = defineProps({
    data: {
        type: Array as PropType<StatusDistributionData[]>,
        required: true,
    },
    loading: {
        type: Boolean,
        default: false,
    },
});

const chartConfig = computed<ChartConfiguration>(() => ({
    type: 'doughnut',
    data: {
        labels: props.data.map(d => `${d.percentage}% - ${d.label}`),
        datasets: [
            {
                data: props.data.map(d => d.count),
                backgroundColor: [
                    'rgba(59, 130, 246, 0.7)',  // blue
                    'rgba(139, 92, 246, 0.7)',  // violet
                    'rgba(34, 197, 94, 0.7)',   // green
                    'rgba(249, 115, 22, 0.7)',  // orange
                    'rgba(239, 68, 68, 0.7)',   // red
                    'rgba(107, 114, 128, 0.7)', // gray
                ],
                borderWidth: 1,
            },
        ],
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: true,
                position: 'right',
            },
        },
        cutout: '60%',
    },
}));
</script>

<template>
    <BaseChart title="analytics.offers.charts.statusDistribution" :config="chartConfig" :loading="loading" />
</template>
