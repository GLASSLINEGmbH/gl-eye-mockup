<script setup lang="ts">
import {
    BarElement,
    CategoryScale,
    Chart as ChartJS,
    Legend,
    LinearScale,
    Title,
    Tooltip,
} from 'chart.js';
import { computed } from 'vue';
import { Bar } from 'vue-chartjs';

ChartJS.register(
    CategoryScale,
    LinearScale,
    BarElement,
    Title,
    Tooltip,
    Legend,
);

interface Props {
    data: {
        labels: string[];
        data: number[];
    };
    label?: string;
    color?: string;
}

const props = withDefaults(defineProps<Props>(), {
    label: 'Leads',
    color: 'rgba(59, 130, 246, 0.8)',
});

const chartData = computed(() => ({
    labels: props.data.labels,
    datasets: [
        {
            label: props.label,
            data: props.data.data,
            backgroundColor: props.color,
            borderColor: props.color.replace('0.8', '1'),
            borderWidth: 1,
        },
    ],
}));

const chartOptions = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: {
            display: false,
        },
    },
    scales: {
        x: {
            display: true,
        },
        y: {
            display: true,
            beginAtZero: true,
        },
    },
};
</script>

<template>
    <Bar :data="chartData" :options="chartOptions" />
</template>

