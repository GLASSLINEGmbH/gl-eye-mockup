<script setup lang="ts">
import { ArcElement, Chart as ChartJS, Legend, Tooltip } from 'chart.js';
import { computed } from 'vue';
import { Pie } from 'vue-chartjs';

ChartJS.register(ArcElement, Tooltip, Legend);

interface Props {
    data: Array<{
        label: string;
        value: number;
    }>;
    colors?: string[];
}

const props = defineProps<Props>();

const defaultColors = [
    'rgba(59, 130, 246, 0.8)', // blue
    'rgba(168, 85, 247, 0.8)', // purple
    'rgba(251, 191, 36, 0.8)', // yellow
    'rgba(34, 197, 94, 0.8)', // green
    'rgba(239, 68, 68, 0.8)', // red
    'rgba(249, 115, 22, 0.8)', // orange
    'rgba(139, 92, 246, 0.8)', // violet
    'rgba(236, 72, 153, 0.8)', // pink
];

const chartData = computed(() => ({
    labels: props.data.map((d) => d.label),
    datasets: [
        {
            data: props.data.map((d) => d.value),
            backgroundColor:
                props.colors || defaultColors.slice(0, props.data.length),
            borderColor: '#fff',
            borderWidth: 2,
        },
    ],
}));

const chartOptions = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: {
            position: 'right' as const,
        },
        tooltip: {
            callbacks: {
                label: (context: any) => {
                    const label = context.label || '';
                    const value = context.parsed || 0;
                    const total = context.dataset.data.reduce(
                        (a: number, b: number) => a + b,
                        0,
                    );
                    const percentage = ((value / total) * 100).toFixed(1);
                    return `${label}: ${value} (${percentage}%)`;
                },
            },
        },
    },
};
</script>

<template>
    <Pie :data="chartData" :options="chartOptions" />
</template>

