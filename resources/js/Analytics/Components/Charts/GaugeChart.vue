<script setup lang="ts">
import { computed } from 'vue';

const props = defineProps<{
    value: number;
    min?: number;
    max?: number;
    label?: string;
    unit?: string;
    color?: string;
    loading?: boolean;
}>();

const minValue = props.min ?? 0;
const maxValue = props.max ?? 100;
const color = props.color ?? '#6366f1';

const normalizedValue = computed(() => {
    const val = Math.min(Math.max(props.value, minValue), maxValue);
    return ((val - minValue) / (maxValue - minValue)) * 100;
});

// Calculate SVG stroke-dasharray properties
const radius = 40;
const circumference = 2 * Math.PI * radius;
const halfCircumference = circumference / 2;
const strokeDasharray = `${(normalizedValue.value / 100) * halfCircumference} ${circumference}`;

// Needle rotation (半円 180度)
const needleRotation = computed(() => {
    return -90 + (normalizedValue.value / 100) * 180;
});
</script>

<template>
    <div class="relative flex flex-col items-center">
        <div v-if="loading" class="w-full aspect-[2/1] animate-pulse bg-white/5 rounded-t-full"></div>
        <template v-else>
            <div class="relative w-full aspect-[2/1] overflow-hidden">
                <svg viewBox="0 0 100 55" class="w-full transform transition-all duration-1000">
                    <!-- Background Track -->
                    <path
                        d="M 10 50 A 40 40 0 0 1 90 50"
                        fill="none"
                        stroke="rgba(255,255,255,0.05)"
                        stroke-width="8"
                        stroke-linecap="round"
                    />
                    <!-- Progress Fill -->
                    <path
                        d="M 10 50 A 40 40 0 0 1 90 50"
                        fill="none"
                        :stroke="color"
                        stroke-width="8"
                        stroke-linecap="round"
                        :stroke-dasharray="strokeDasharray"
                        class="drop-shadow-[0_0_8px_rgba(99,102,241,0.5)] transition-all duration-1000"
                        :style="{ stroke: color }"
                    />
                    
                    <!-- Needle -->
                    <g :style="{ transform: `rotate(${needleRotation}deg)`, transformOrigin: '50px 50px' }" class="transition-transform duration-1000">
                        <line x1="50" y1="50" x2="15" y2="50" stroke="white" stroke-width="2" stroke-linecap="round" />
                        <circle cx="50" cy="50" r="3" fill="white" />
                    </g>
                </svg>
                
                <div class="absolute bottom-0 inset-x-0 flex flex-col items-center justify-end h-full pt-4">
                    <span class="text-3xl font-black text-white tracking-tighter">{{ value }}{{ unit }}</span>
                    <span v-if="label" class="text-[10px] font-black uppercase tracking-widest text-white/40">{{ label }}</span>
                </div>
            </div>
        </template>
    </div>
</template>

<style scoped>
path {
    transition: stroke-dasharray 1s ease-out;
}
</style>
