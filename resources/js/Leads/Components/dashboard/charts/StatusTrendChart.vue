<script setup lang="ts">
import {
    CategoryScale,
    Chart as ChartJS,
    Filler,
    Legend,
    LinearScale,
    LineElement,
    PointElement,
    Title,
    Tooltip,
} from 'chart.js';
import { computed } from 'vue';
import { Line } from 'vue-chartjs';

ChartJS.register(
    CategoryScale,
    LinearScale,
    PointElement,
    LineElement,
    Title,
    Tooltip,
    Legend,
    Filler,
);

interface Props {
    data: {
        labels: string[];
        datasets: Array<{
            label: string;
            data: number[];
        }>;
    };
}

const props = defineProps<Props>();

const chartData = computed(() => ({
    labels: props.data.labels,
    datasets: props.data.datasets.map((dataset) => ({
        ...dataset,
        borderColor: getStatusColor(dataset.label),
        backgroundColor: getStatusColor(dataset.label, 0.1),
        fill: false,
        tension: 0.4,
        pointRadius: 2,
        pointHoverRadius: 4,
    })),
}));

const chartOptions = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: {
            position: 'top' as const,
        },
        tooltip: {
            mode: 'index' as const,
            intersect: false,
        },
    },
    scales: {
        x: {
            display: true,
            title: {
                display: true,
                text: 'Datum',
            },
        },
        y: {
            display: true,
            title: {
                display: true,
                text: 'Anzahl Leads',
            },
            beginAtZero: true,
        },
    },
};

function getStatusColor(status: string, alpha: number = 1): string {
    const colors: Record<string, string> = {
        Neu: `rgba(59, 130, 246, ${alpha})`, // blue
        'In Bearbeitung': `rgba(168, 85, 247, ${alpha})`, // purple
        Interesse: `rgba(251, 191, 36, ${alpha})`, // yellow
        Konvertiert: `rgba(34, 197, 94, ${alpha})`, // green
        'Kein Interesse': `rgba(239, 68, 68, ${alpha})`, // red
        'Gesamt Leads': `rgba(59, 130, 246, ${alpha})`, // blue for total
        'Neue Leads': `rgba(34, 197, 94, ${alpha})`, // green for new
    };
    return colors[status] || `rgba(100, 100, 100, ${alpha})`;
}
</script>

<template>
    <Line :data="chartData" :options="chartOptions" />
</template>

