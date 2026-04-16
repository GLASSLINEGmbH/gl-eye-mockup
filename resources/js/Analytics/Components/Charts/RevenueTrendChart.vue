<script setup lang="ts">
import { PropType, computed } from 'vue';
import { ChartConfiguration } from 'chart.js';
import BaseChart from './BaseChart.vue';
import type { RevenueTrendData } from '../../Types';
import { formatDate, formatCurrency } from '@/shared/lib/formatters';

const props = defineProps({
    data: {
        type: Array as PropType<RevenueTrendData[]>,
        required: true,
    },
    loading: {
        type: Boolean,
        default: false,
    },
});

const chartConfig = computed<ChartConfiguration>(() => ({
    type: 'line',
    data: {
        labels: props.data.map(d => formatDate(d.date)),
        datasets: [
            {
                label: 'Revenue',
                data: props.data.map(d => d.revenue),
                borderColor: 'rgb(34, 197, 94)',
                backgroundColor: 'rgba(34, 197, 94, 0.1)',
                tension: 0.4,
                fill: true,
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
                backgroundColor: 'rgba(15, 23, 42, 0.9)',
                titleColor: '#fff',
                MagnbodyColor: '#fff',
                borderColor: 'rgba(255, 255, 255, 0.1)',
                borderWidth: 1,
                padding: 12,
                cornerRadius: 12,
                usePointStyle: true,
                callbacks: {
                    label: (context) => {
                        return `Umsatz: ${formatCurrency(context.parsed.y as number)}`;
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
                    callback: (value) => {
                        if (typeof value === 'number') {
                            return formatCurrency(value);
                        }
                        return value;
                    },
                },
            },
            x: {
                grid: {
                    display: false,
                },
                ticks: {
                    color: 'rgba(255, 255, 255, 0.4)',
                },
            },
        },
    },
}));
</script>

<template>
    <BaseChart title="analytics.offers.charts.revenueTrend" :config="chartConfig" :loading="loading" />
</template>
