<script setup lang="ts">
import type { MapPoint } from '@/Maps/Types/MapPoint';
import { computed } from 'vue';
import { BarChart3, Users, Target } from 'lucide-vue-next';
import { useI18n } from 'vue-i18n';

const { t } = useI18n();

interface Props {
    allPoints: MapPoint[];
}

const props = defineProps<Props>();

const totalCustomers = computed(() => props.allPoints.filter(p => p.type === 'customer').length);
const totalLeads = computed(() => props.allPoints.filter(p => p.type === 'lead').length);
</script>

<template>
    <div class="pt-8 border-t border-white/5 space-y-6">
        <div class="flex items-center justify-between px-1">
            <h3 class="text-[10px] font-black uppercase tracking-[0.2em] text-zinc-500 flex items-center gap-2">
                <div
                    class="h-1.5 w-1.5 rounded-full bg-primary shadow-[0_0_8px_rgba(var(--primary),0.5)] animate-pulse">
                </div>
                {{ t('maps.stats.geospatial_intel') }}
            </h3>
            <span class="text-[9px] font-bold text-zinc-600 uppercase tracking-widest">{{ t('maps.stats.real_time')
                }}</span>
        </div>

        <div class="grid gap-3">
            <!-- Total Discovery -->
            <div
                class="group relative overflow-hidden p-4 rounded-2xl bg-zinc-900 border border-white/5 hover:border-white/10 transition-all duration-500 shadow-xl">
                <div
                    class="absolute -right-6 -bottom-6 h-20 w-20 bg-primary/2 rounded-full blur-2xl group-hover:bg-primary/5 transition-colors duration-700">
                </div>
                <div class="relative flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div
                            class="p-2 rounded-xl bg-white/5 border border-white/5 text-zinc-400 group-hover:text-white transition-colors">
                            <BarChart3 class="h-3.5 w-3.5" />
                        </div>
                        <span
                            class="text-[11px] font-bold text-zinc-400 uppercase tracking-wider group-hover:text-zinc-200 transition-colors">{{
                                t('maps.stats.total_discovery') }}</span>
                    </div>
                    <span class="text-lg font-black text-white px-2">{{ allPoints.length }}</span>
                </div>
            </div>

            <!-- Active Customers -->
            <div
                class="group relative overflow-hidden p-4 rounded-2xl bg-zinc-900 border border-white/5 hover:border-emerald-500/20 transition-all duration-500 shadow-xl border-l-2 border-l-emerald-500/50">
                <div
                    class="absolute -right-6 -bottom-6 h-20 w-20 bg-emerald-500/2 rounded-full blur-2xl group-hover:bg-emerald-500/5 transition-colors duration-700">
                </div>
                <div class="relative flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div
                            class="p-2 rounded-xl bg-emerald-500/10 border border-emerald-500/10 text-emerald-500/70 group-hover:text-emerald-400 transition-colors">
                            <Users class="h-3.5 w-3.5" />
                        </div>
                        <span
                            class="text-[11px] font-bold text-zinc-400 uppercase tracking-wider group-hover:text-zinc-200 transition-colors">{{
                                t('maps.stats.active_high_yield') }}</span>
                    </div>
                    <span class="text-lg font-black text-emerald-400 px-2 tabular-nums transition-colors">{{
                        totalCustomers }}</span>
                </div>
            </div>

            <!-- Potential Leads -->
            <div
                class="group relative overflow-hidden p-4 rounded-2xl bg-zinc-900 border border-white/5 hover:border-amber-500/20 transition-all duration-500 shadow-xl border-l-2 border-l-amber-500/50">
                <div
                    class="absolute -right-6 -bottom-6 h-20 w-20 bg-amber-500/2 rounded-full blur-2xl group-hover:bg-amber-500/5 transition-colors duration-700">
                </div>
                <div class="relative flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div
                            class="p-2 rounded-xl bg-amber-500/10 border border-amber-500/10 text-amber-500/70 group-hover:text-amber-400 transition-colors">
                            <Target class="h-3.5 w-3.5" />
                        </div>
                        <span
                            class="text-[11px] font-bold text-zinc-400 uppercase tracking-wider group-hover:text-zinc-200 transition-colors">{{
                                t('maps.stats.expansion_targets') }}</span>
                    </div>
                    <span class="text-lg font-black text-amber-400 px-2 tabular-nums transition-colors">{{ totalLeads
                        }}</span>
                </div>
            </div>
        </div>
    </div>
</template>

