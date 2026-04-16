<script setup lang="ts">
import { computed } from 'vue';

const props = defineProps<{
    data: number[];
    color?: string;
    width?: number;
    height?: number;
    strokeWidth?: number;
}>();

const normalizedPoints = computed(() => {
    if (!props.data || props.data.length < 2) return '';
    
    const min = Math.min(...props.data);
    const max = Math.max(...props.data);
    const range = max - min || 1;
    
    const w = props.width || 100;
    const h = props.height || 30;
    
    return props.data.map((val, i) => {
        const x = (i / (props.data.length - 1)) * w;
        const y = h - ((val - min) / range) * h;
        return `${x},${y}`;
    }).join(' ');
});

const pathData = computed(() => {
    if (!normalizedPoints.value) return '';
    return `M ${normalizedPoints.value}`;
});

const areaData = computed(() => {
    if (!normalizedPoints.value) return '';
    const w = props.width || 100;
    const h = props.height || 30;
    return `M 0,${h} L ${normalizedPoints.value} L ${w},${h} Z`;
});
</script>

<template>
    <div class="sparkline-container" :style="{ width: (width || 100) + 'px', height: (height || 30) + 'px' }">
        <svg :width="width || 100" :height="height || 30" class="overflow-visible">
            <defs>
                <linearGradient :id="'gradient-' + color" x1="0" y1="0" x2="0" y2="1">
                    <stop offset="0%" :stop-color="color" stop-opacity="0.4" />
                    <stop offset="100%" :stop-color="color" stop-opacity="0" />
                </linearGradient>
            </defs>
            <path
                :d="areaData"
                :fill="'url(#gradient-' + color + ')'"
            />
            <path
                :d="pathData"
                fill="none"
                :stroke="color || '#6366f1'"
                :stroke-width="strokeWidth || 2"
                stroke-linecap="round"
                stroke-linejoin="round"
            />
        </svg>
    </div>
</template>

<style scoped>
.sparkline-container {
    display: inline-block;
}
</style>
