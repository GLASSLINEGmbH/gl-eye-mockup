<script setup lang="ts">
import { PropType, computed } from 'vue';
import { ChartConfiguration } from 'chart.js';
import BaseChart from './BaseChart.vue';
import type { IndustryBreakdown } from '../../Types';
import { formatPercentage } from '@/shared/lib/formatters';

const props = defineProps({
    data: {
        type: Array as PropType<IndustryBreakdown[]>,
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
        labels: props.data.map(d => d.industry),
        datasets: [
            {
                label: 'Besuche',
                data: props.data.map(d => d.count),
                backgroundColor: 'rgba(56, 189, 248, 0.7)', // Sky-400
                hoverBackgroundColor: '#38bdf8',
                borderRadius: 10,
                borderWidth: 0,
                barThickness: 24,
            },
        ],
    },
    options: {
        interaction: {
            intersect: false,
            mode: 'index',
        },
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false,
            },
            tooltip: {
                callbacks: {
                    label: (context) => {
                        const item = props.data[context.dataIndex];
                        return `${item.count} visits (${formatPercentage(item.percentage)})`;
                    },
                },
            },
        },
        scales: {
            y: {
                beginAtZero: true,
                grid: {
                    color: 'rgba(255, 255, 255, 0.05)',
                },
                ticks: {
                    color: 'rgba(255, 255, 255, 0.4)',
                    precision: 0,
                },
            },
            x: {
                grid: {
                    display: false,
                },
                ticks: {
                    color: 'rgba(255, 255, 255, 0.4)',
                    maxRotation: 45,
                    minRotation: 45,
                },
            },
        },
    },
}));
</script>

<template>
    <BaseChart title="analytics.maps.charts.industryBreakdown" :config="chartConfig" :loading="loading" />
</template>
