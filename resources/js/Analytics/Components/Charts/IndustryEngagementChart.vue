<script setup lang="ts">
import { PropType, computed } from 'vue';
import { ChartConfiguration } from 'chart.js';
import BaseChart from './BaseChart.vue';
import type { IndustryEngagement } from '../../Types';
import { useI18n } from 'vue-i18n';
import { formatCurrency } from '@/shared/lib/formatters';

const { t } = useI18n();

const props = defineProps({
    data: {
        type: Array as PropType<IndustryEngagement[]>,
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
                type: 'bar',
                label: 'Besuche',
                data: props.data.map(d => d.visits),
                backgroundColor: 'rgba(34, 211, 238, 0.7)', // Cyan-400
                hoverBackgroundColor: '#22d3ee',
                borderRadius: 8,
                borderWidth: 0,
                yAxisID: 'y',
            },
            {
                type: 'line',
                label: 'Umsatz (€)',
                data: props.data.map(d => d.revenue),
                borderColor: '#c084fc', // Purple-400
                backgroundColor: 'rgba(192, 132, 252, 0.1)',
                borderWidth: 4,
                pointBackgroundColor: '#c084fc',
                pointBorderColor: '#ffffff',
                pointBorderWidth: 2,
                pointRadius: 4,
                tension: 0.4,
                fill: true,
                yAxisID: 'y1',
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
                position: 'top',
                labels: {
                    usePointStyle: true,
                    boxWidth: 6,
                },
            },
            tooltip: {
                callbacks: {
                    label: (context) => {
                        const label = context.dataset.label || '';
                        const value = context.parsed.y;
                        if (context.datasetIndex === 1) {
                            return `${label}: ${formatCurrency(value)}`;
                        }
                        return `${label}: ${value}`;
                    },
                },
            },
        },
        scales: {
            y: {
                type: 'linear',
                display: true,
                position: 'left',
                beginAtZero: true,
                grid: {
                    color: 'rgba(255, 255, 255, 0.05)',
                },
                ticks: {
                    color: 'rgba(255, 255, 255, 0.4)',
                },
            },
            y1: {
                type: 'linear',
                display: true,
                position: 'right',
                beginAtZero: true,
                grid: {
                    display: false,
                },
                ticks: {
                    color: '#c084fc',
                    callback: (value) => formatCurrency(value as number),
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
    <BaseChart title="analytics.maps.charts.industryEfficiency" :config="chartConfig" :loading="loading" />
</template>
