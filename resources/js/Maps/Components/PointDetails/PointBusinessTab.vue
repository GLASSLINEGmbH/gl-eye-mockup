<script setup lang="ts">
import { computed } from 'vue';
import { Plus, Activity, TrendingUp, BarChart3 } from 'lucide-vue-next';
import { ScrollArea } from '@/shared/components/ui/scroll-area';
import { useI18n } from 'vue-i18n';

const { t } = useI18n();

const props = defineProps<{
    point: any;
}>();

const totalRevenue = computed(() => {
    return Object.values(props.point?.revenueByYear || {}).reduce((acc: number, val) => acc + Number(val), 0);
});

const totalOfferVolume = computed(() => {
    return Object.values(props.point?.offerVolumeByYear || {}).reduce((acc: number, val) => acc + Number(val), 0);
});

const sortedYears = computed(() => {
    const point = props.point;
    const revenueYears = Object.keys(point?.revenueByYear || {});
    const volumeYears = Object.keys(point?.offerVolumeByYear || {});
    const allYears = Array.from(new Set([...revenueYears, ...volumeYears]));
    return allYears.sort((a, b) => Number(b) - Number(a));
});
</script>

<template>
    <div v-if="point?.type === 'customer'" class="space-y-8">
        <div class="grid grid-cols-2 gap-6">
            <div
                class="group relative p-8 rounded-3xl bg-zinc-900 border border-white/5 hover:border-primary/20 transition-all duration-500 shadow-2xl overflow-hidden">
                <div
                    class="absolute inset-0 bg-gradient-to-br from-primary/5 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity" />
                <h5 class="text-[10px] font-black uppercase tracking-[0.2em] text-zinc-500 mb-2 relative">
                    {{ t('maps.business.lifetime_orders') }}</h5>
                <p class="text-4xl font-black text-white/95 tracking-tight relative">{{
                    totalRevenue.toLocaleString('de-DE', {
                        style: 'currency',
                        currency: 'EUR',
                        maximumFractionDigits: 0
                    }) }}</p>
                <div
                    class="mt-4 flex items-center text-[10px] text-emerald-400 font-bold uppercase tracking-widest relative">
                    <Plus class="h-3 w-3 mr-1" /> {{ t('maps.business.active_account') }}
                </div>
            </div>
            <div
                class="group relative p-8 rounded-3xl bg-zinc-900 border border-white/5 hover:border-primary/20 transition-all duration-500 shadow-2xl overflow-hidden">
                <div
                    class="absolute inset-0 bg-gradient-to-br from-emerald-500/5 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity" />
                <h5 class="text-[10px] font-black uppercase tracking-[0.2em] text-zinc-500 mb-2 relative">
                    {{ t('maps.business.total_transaction_value') }}</h5>
                <p class="text-4xl font-black text-white/95 tracking-tight relative">{{
                    totalOfferVolume.toLocaleString('de-DE', {
                        style: 'currency',
                        currency: 'EUR',
                        maximumFractionDigits: 0
                    }) }}</p>
                <div
                    class="mt-4 flex items-center text-[10px] text-zinc-500 font-bold uppercase tracking-widest relative">
                    {{ t('maps.business.exclusive_pricing') }}
                </div>
            </div>
        </div>

        <!-- Enhanced Performance Matrix -->
        <div
            class="relative rounded-[2rem] border border-white/10 bg-zinc-950/40 backdrop-blur-xl shadow-2xl overflow-hidden">
            <!-- Header Section -->
            <div
                class="px-8 py-6 border-b border-white/5 bg-gradient-to-r from-zinc-900/50 to-transparent flex items-center justify-between">
                <div>
                    <h4 class="text-xs font-black uppercase tracking-[0.3em] text-zinc-300 mb-1">
                        {{ t('maps.business.performance_matrix') }}
                    </h4>
                    <p class="text-[10px] text-zinc-500 font-medium italic">Finanzielle Entwicklung über die
                        Geschäftsjahre</p>
                </div>
                <BarChart3 class="h-4 w-4 text-primary/40" />
            </div>

            <ScrollArea class="h-[400px] w-full">
                <table class="w-full text-xs border-collapse">
                    <thead class="sticky top-0 z-20 bg-zinc-900/95 backdrop-blur-md shadow-sm">
                        <tr class="text-xs text-zinc-400 font-black uppercase tracking-wider">
                            <th class="px-8 py-5 text-left font-black">{{ t('maps.business.fiscal_year') }}</th>
                            <th class="px-8 py-5 text-right font-black">
                                <span class="flex items-center justify-end gap-2 text-zinc-300">
                                    <TrendingUp class="h-3.5 w-3.5 text-emerald-500/60" />
                                    {{ t('maps.business.revenue_yield') }}
                                </span>
                            </th>
                            <th class="px-8 py-5 text-right font-black">
                                <span class="flex items-center justify-end gap-2 text-zinc-300">
                                    <Activity class="h-3.5 w-3.5 text-blue-500/60" />
                                    {{ t('maps.business.opportunity_volume') }}
                                </span>
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5 font-medium">
                        <tr v-for="year in sortedYears" :key="year"
                            class="group hover:bg-white/[0.03] transition-all duration-300">
                            <td class="px-8 py-5">
                                <span
                                    class="text-sm font-black text-white/40 tracking-tighter group-hover:text-primary transition-colors duration-300">
                                    {{ year }}
                                </span>
                            </td>
                            <td class="px-8 py-5 text-right">
                                <div class="flex flex-col items-end gap-0.5">
                                    <span
                                        class="text-sm font-bold text-white group-hover:text-emerald-400 transition-colors">
                                        {{ (point?.revenueByYear?.[year] || 0).toLocaleString('de-DE', {
                                            style: 'currency',
                                            currency: 'EUR'
                                        }) }}
                                    </span>
                                    <div v-if="point?.revenueByYear?.[year] > 0"
                                        class="h-1 w-12 rounded-full bg-emerald-500/10 overflow-hidden">
                                        <div class="h-full bg-emerald-500/40" :style="{ width: '100%' }"></div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-8 py-5 text-right">
                                <div class="flex flex-col items-end gap-0.5">
                                    <span
                                        class="text-sm font-bold text-zinc-400 group-hover:text-blue-400 transition-colors">
                                        {{ (point?.offerVolumeByYear?.[year] || 0).toLocaleString('de-DE', {
                                            style: 'currency',
                                            currency: 'EUR'
                                        }) }}
                                    </span>
                                    <div v-if="point?.offerVolumeByYear?.[year] > 0"
                                        class="h-1 w-12 rounded-full bg-blue-500/10 overflow-hidden">
                                        <div class="h-full bg-blue-500/40" :style="{ width: '100%' }"></div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="sortedYears.length === 0">
                            <td colspan="3" class="px-8 py-20 text-center">
                                <div class="flex flex-col items-center gap-3">
                                    <div
                                        class="h-12 w-12 rounded-full bg-zinc-900 flex items-center justify-center border border-white/5">
                                        <BarChart3 class="h-5 w-5 text-zinc-700" />
                                    </div>
                                    <p class="text-zinc-500 italic font-medium tracking-tight">
                                        {{ t('maps.business.no_records') }}
                                    </p>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </ScrollArea>
        </div>
    </div>
</template>
