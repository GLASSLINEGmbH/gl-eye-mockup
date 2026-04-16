<script lang="ts">
import { defineComponent, PropType, ref, watch, onMounted } from 'vue';
import { Chart, ChartConfiguration, registerables } from 'chart.js';
import { Card, CardContent, CardHeader, CardTitle } from '@/shared/components/ui/card';
import { Skeleton } from '@/shared/components/ui/skeleton';

Chart.register(...registerables);

export default defineComponent({
    name: 'BaseChart',
    components: {
        Card,
        CardContent,
        CardHeader,
        CardTitle,
        Skeleton,
    },
    props: {
        title: {
            type: String,
            required: true,
        },
        config: {
            type: Object as PropType<ChartConfiguration>,
            required: true,
        },
        loading: {
            type: Boolean,
            default: false,
        },
    },
    setup(props) {
        const canvasRef = ref<HTMLCanvasElement | null>(null);
        const chartInstance = ref<Chart | null>(null);

        const createChart = () => {
            if (!canvasRef.value) return;

            // Destroy existing chart
            if (chartInstance.value) {
                chartInstance.value.destroy();
            }

            // Create new chart
            chartInstance.value = new Chart(canvasRef.value, props.config);
        };

        watch(() => props.config, createChart, { deep: true });

        onMounted(() => {
            if (!props.loading) {
                createChart();
            }
        });

        return {
            canvasRef,
        };
    },
});
</script>

<template>
    <Card
        class="group relative overflow-hidden transition-all duration-300 glassmorphic hover:border-blue-500/30 dark:hover:border-blue-500/30 hover:shadow-xl hover:shadow-blue-500/10">
        <div
            class="absolute top-0 right-0 h-32 w-32 translate-x-8 -translate-y-8 rounded-full bg-blue-500/5 transition-all duration-500 group-hover:scale-150 group-hover:bg-blue-500/10">
        </div>
        <CardHeader class="relative">
            <CardTitle class="text-lg font-semibold text-zinc-900 dark:text-white">{{ $t(title) }}</CardTitle>
        </CardHeader>
        <CardContent class="relative">
            <div v-if="loading" class="space-y-2">
                <Skeleton class="h-[200px] w-full" />
            </div>
            <div v-else class="relative h-[300px]">
                <canvas ref="canvasRef"></canvas>
            </div>
        </CardContent>
    </Card>
</template>
