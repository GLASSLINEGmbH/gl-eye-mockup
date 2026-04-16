<script setup lang="ts">
import { PropType, computed } from 'vue';
import { ChartConfiguration } from 'chart.js';
import BaseChart from './BaseChart.vue';
import type { FunnelStageData } from '../../Types';

const props = defineProps({
    data: {
        type: Array as PropType<FunnelStageData[]>,
        required: true,
    },
    loading: {
        type: Boolean,
        default: false,
    },
});

const chartConfig = computed<ChartConfiguration>(() => ({
    type: 'bar',
    data: {
        labels: props.data.map(d => d.stage),
        datasets: [
            {
                label: 'Offers',
                data: props.data.map(d => d.count),
                backgroundColor: 'rgba(59, 130, 246, 0.6)',
                borderColor: 'rgb(59, 130, 246)',
                borderWidth: 1,
                borderRadius: 4,
            },
        ],
    },
    options: {
        indexAxis: 'y',
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false,
            },
        },
        scales: {
            x: {
                beginAtZero: true,
                ticks: {
                    precision: 0,
                },
            },
        },
    },
}));
</script>

<template>
    <BaseChart title="analytics.offers.charts.conversionFunnel" :config="chartConfig" :loading="loading" />
</template>
