<script setup lang="ts">
import { PropType, computed } from 'vue';
import { ChartConfiguration } from 'chart.js';
import BaseChart from './BaseChart.vue';
import type { BoxRoi } from '../../Types';
import { useI18n } from 'vue-i18n';

const { t } = useI18n();

const props = defineProps({
    data: {
        type: Object as PropType<BoxRoi>,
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
        labels: [
            'Mit Box-Übergabe',
            'Ohne Box-Übergabe'
        ],
        datasets: [
            {
                label: 'Konversionsrate (%)',
                data: [props.data.conversionWithBox, props.data.conversionWithoutBox],
                backgroundColor: [
                    'rgba(99, 102, 241, 0.8)', // Indigo-500
                    'rgba(71, 85, 105, 0.4)'  // Slate-600
                ],
                borderRadius: 12,
                barThickness: 40,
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
                max: 100,
                grid: {
                    color: 'rgba(255, 255, 255, 0.05)',
                },
                ticks: {
                    color: 'rgba(255, 255, 255, 0.4)',
                    callback: (value) => `${value}%`,
                },
            },
            y: {
                grid: {
                    display: false,
                },
                ticks: {
                    color: '#ffffff',
                    font: {
                        weight: 'bold',
                        size: 14,
                    },
                },
            },
        },
    },
}));
</script>

<template>
    <BaseChart title="analytics.maps.charts.sampleRoi" :config="chartConfig" :loading="loading" />
</template>
