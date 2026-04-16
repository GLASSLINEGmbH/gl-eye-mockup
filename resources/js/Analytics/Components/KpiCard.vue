<script lang="ts">
import { defineComponent, PropType, computed } from 'vue';
import { Card, CardContent } from '@/shared/components/ui/card';
import { Skeleton } from '@/shared/components/ui/skeleton';
import { TrendingUp, TrendingDown, Minus, ArrowUpRight, ArrowDownRight } from 'lucide-vue-next';
import Sparkline from './Sparkline.vue';
import type { KpiCardData } from '../Types';

export default defineComponent({
    name: 'KpiCard',
    components: {
        Card,
        CardContent,
        Skeleton,
        TrendingUp,
        TrendingDown,
        Minus,
        ArrowUpRight,
        ArrowDownRight,
        Sparkline,
    },
    props: {
        data: {
            type: Object as PropType<KpiCardData>,
            required: false,
            default: null,
        },
        loading: {
            type: Boolean,
            default: false,
        },
        index: {
            type: Number,
            default: 0,
        },
    },
    setup(props) {
        const trendIcon = computed(() => {
            if (!props.data) return Minus;

            switch (props.data.trend) {
                case 'up':
                    return TrendingUp;
                case 'down':
                    return TrendingDown;
                default:
                    return Minus;
            }
        });

        const trendColor = computed(() => {
            if (!props.data) return 'text-zinc-500';

            switch (props.data.trend) {
                case 'up':
                    return '#10b981'; // emerald-500
                case 'down':
                    return '#f43f5e'; // rose-500
                default:
                    return '#94a3b8'; // slate-400
            }
        });

        const sparklineData = computed(() => {
            // Simulated data for mockup feel
            if (props.data?.label.includes('totalVisits')) {
                return [30, 45, 32, 50, 40, 60, 55];
            }
            if (props.data?.trend === 'up') {
                return [10, 15, 12, 18, 25, 22, 30];
            }
            if (props.data?.trend === 'down') {
                return [30, 25, 28, 20, 15, 18, 10];
            }
            return [20, 22, 21, 23, 22, 24, 23];
        });

        return {
            trendIcon,
            trendColor,
            sparklineData
        };
    },
});
</script>

<template>
    <div :class="[
        'glass-card group relative h-full flex flex-col',
    ]" :style="{ animationDelay: `${index * 50}ms` }">
        
        <div class="p-5 flex flex-col h-full z-10">
            <template v-if="loading">
                <div class="space-y-4">
                    <Skeleton class="h-4 w-24 bg-white/5" />
                    <Skeleton class="h-12 w-32 bg-white/5" />
                    <Skeleton class="h-4 w-20 bg-white/5" />
                </div>
            </template>
            <template v-else-if="data">
                <div class="flex items-center justify-between mb-2">
                    <div class="flex items-center gap-2">
                        <div class="flex h-7 w-7 items-center justify-center rounded-lg border border-white/10 bg-white/[0.04]">
                            <component :is="trendIcon" class="w-3.5 h-3.5 text-white/65" />
                        </div>
                        <p class="text-[10px] font-black uppercase tracking-[0.15em] text-white/30">
                            {{ data.displayLabel ?? $t(data.label) }}
                        </p>
                    </div>
                </div>

                <div class="mt-auto">
                    <div class="flex items-start justify-between gap-3">
                        <h3 class="text-5xl font-black kpi-value-gradient tracking-tighter drop-shadow-sm">
                            {{ data.value }}
                        </h3>
                        <div
                            v-if="data.trendValue"
                            :class="['inline-flex items-center rounded-xl border bg-white/5 px-3 py-1.5 backdrop-blur-md']"
                            :style="{ color: trendColor, borderColor: `${trendColor}33` }"
                        >
                            <TrendingUp v-if="data.trend === 'up'" class="w-3 h-3 mr-1" />
                            <TrendingDown v-else-if="data.trend === 'down'" class="w-3 h-3 mr-1" />
                            <span class="text-xl font-black tracking-tight md:text-2xl">
                                {{ data.trendValue }}
                            </span>
                        </div>
                    </div>
                    
                    <p v-if="data.description" class="text-[9px] font-black uppercase tracking-widest text-white/20 mt-1">
                        {{ data.description }}
                    </p>
                    <p v-if="data.helperText" class="mt-2 text-xs text-white/45 leading-relaxed">
                        {{ data.helperText }}
                    </p>
                </div>
                
                <!-- Background Sparkline - More integrated -->
                <div class="pointer-events-none absolute bottom-0 right-0 left-0 h-14 opacity-12 transition-all duration-700 group-hover:opacity-25">
                    <Sparkline 
                        :data="sparklineData" 
                        :color="trendColor" 
                        :width="400" 
                        :height="60" 
                        :stroke-width="4"
                    />
                </div>
                
                <!-- Corner Glow -->
                <div class="absolute -top-12 -right-12 h-24 w-24 rounded-full blur-[60px] opacity-10 transition-opacity group-hover:opacity-20" :style="{ backgroundColor: trendColor }"></div>
            </template>
        </div>
    </div>
</template>
