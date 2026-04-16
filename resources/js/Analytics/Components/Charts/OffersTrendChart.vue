<script setup lang="ts">
import { PropType, computed } from 'vue';
import { ChartConfiguration } from 'chart.js';
import BaseChart from './BaseChart.vue';
import type { OfferTrendData } from '../../Types';
import { formatDate } from '@/shared/lib/formatters';

const props = defineProps({
    data: {
        type: Array as PropType<OfferTrendData[]>,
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
                label: 'Created',
                data: props.data.map(d => d.created),
                borderColor: 'rgb(59, 130, 246)',
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                tension: 0.4,
                fill: true,
            },
            {
                label: 'Sent',
                data: props.data.map(d => d.sent),
                borderColor: 'rgb(139, 92, 246)',
                backgroundColor: 'rgba(139, 92, 246, 0.1)',
                tension: 0.4,
                fill: true,
            },
            {
                label: 'Written order received',
                data: props.data.map(d => d.writtenOrderReceived),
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
                display: true,
                position: 'top',
                labels: {
                    color: 'rgba(255, 255, 255, 0.4)',
                    boxWidth: 10,
                    usePointStyle: true,
                    pointStyle: 'circle',
                    font: {
                        size: 10,
                        weight: 'bold',
                    },
                },
            },
            tooltip: {
                backgroundColor: 'rgba(15, 23, 42, 0.9)',
                titleColor: '#fff',
                bodyColor: '#fff',
                borderColor: 'rgba(255, 255, 255, 0.1)',
                borderWidth: 1,
                padding: 12,
                cornerRadius: 12,
                usePointStyle: true,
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
                },
            },
        },
    },
}));
</script>

<template>
    <BaseChart title="analytics.offers.charts.offersTrend" :config="chartConfig" :loading="loading" />
</template>
