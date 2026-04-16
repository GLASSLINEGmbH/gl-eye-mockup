<script setup lang="ts">
import { PropType, computed } from 'vue';
import { ChartConfiguration } from 'chart.js';
import BaseChart from './BaseChart.vue';
import type { VisitTypeDistribution } from '../../Types';
import { formatPercentage } from '@/shared/lib/formatters';

const props = defineProps({
    data: {
        type: Array as PropType<VisitTypeDistribution[]>,
        required: true,
    },
    loading: {
        type: Boolean,
        default: false,
    },
});

const colors = [
    '#2dd4bf',   // teal-400
    '#fbbf24',   // amber-400
    '#6366f1',   // indigo-500
    '#f472b6',   // pink-400
];

const chartConfig = computed<ChartConfiguration>(() => ({
    type: 'doughnut',
    data: {
        labels: props.data.map(d => d.type),
        datasets: [
            {
                data: props.data.map(d => d.count),
                backgroundColor: colors,
                borderWidth: 2,
                borderColor: 'rgba(15, 23, 42, 0.8)', // Dark background match
                hoverOffset: 15,
                borderRadius: 10,
                spacing: 5,
            },
        ],
    },
    options: {
        interaction: {
            mode: 'index',
            intersect: false,
        },
        responsive: true,
        maintainAspectRatio: false,
        cutout: '75%',
        plugins: {
            legend: {
                position: 'bottom',
                labels: {
                    color: 'rgba(255, 255, 255, 0.6)',
                    usePointStyle: true,
                    padding: 20,
                    font: {
                        size: 12,
                        weight: 'bold',
                    },
                },
            },
            tooltip: {
                backgroundColor: 'rgba(15, 23, 42, 0.9)',
                titleColor: '#fff',
                bodyColor: '#ccc',
                padding: 12,
                cornerRadius: 12,
                displayColors: true,
                callbacks: {
                    label: (context) => {
                        const item = props.data[context.dataIndex];
                        return ` ${item.type}: ${item.count} (${formatPercentage(item.percentage)})`;
                    },
                },
            },
        },
    },
}));
</script>

<template>
    <BaseChart title="analytics.maps.charts.visitTypeDistribution" :config="chartConfig" :loading="loading" />
</template>
