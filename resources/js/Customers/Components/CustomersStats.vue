<template>
    <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-4">
        <Card v-for="(card, index) in statsCards" :key="card.label" :class="[
            'group relative transition-all duration-500 hover:scale-[1.03] border-zinc-200/50 dark:border-white/5 bg-white/50 dark:bg-zinc-900/50 backdrop-blur-xl hover:border-blue-500/30 dark:hover:border-blue-500/30 hover:shadow-2xl hover:shadow-blue-500/10 rounded-3xl',
            card.isClickable ? 'cursor-pointer' : '',
        ]" :style="{ animationDelay: `${index * 100}ms` }"
            @click="card.isClickable ? $emit('click-unbekannt') : undefined">

            <!-- Internal overflow-hidden container for background glows and accents -->
            <div class="absolute inset-0 overflow-hidden rounded-3xl pointer-events-none">
                <!-- Left Accent Bar -->
                <div
                    class="absolute left-0 top-0 bottom-0 w-1.5 bg-blue-500/50 z-10 opacity-0 group-hover:opacity-100 transition-opacity">
                </div>

                <!-- Vibrant Background Glows -->
                <div
                    class="absolute -top-12 -right-12 h-44 w-44 rounded-full bg-blue-500/5 blur-3xl transition-all duration-700 group-hover:bg-blue-500/15 group-hover:scale-125">
                </div>
                <div
                    class="absolute -bottom-8 -left-8 h-32 w-32 rounded-full bg-blue-500/5 blur-2xl transition-all duration-700 group-hover:bg-blue-500/10 group-hover:scale-110">
                </div>
            </div>

            <CardContent class="relative pt-8 px-7 pb-7">
                <div class="space-y-6">
                    <div class="flex items-center justify-between">
                        <p
                            class="text-[10px] font-black uppercase tracking-[0.25em] text-zinc-500 group-hover:text-blue-500 transition-colors">
                            {{ card.label }}
                        </p>
                        <div
                            class="flex h-10 w-10 items-center justify-center rounded-2xl bg-blue-500/10 text-blue-600 dark:text-blue-400 ring-1 ring-blue-500/20 shadow-lg shadow-blue-500/5 transition-all duration-500 group-hover:scale-110 group-hover:rotate-6">
                            <component :is="card.icon" class="h-5 w-5" />
                        </div>
                    </div>
                    <div class="space-y-1.5">
                        <div class="flex items-baseline gap-2">
                            <p class="text-4xl font-black tracking-tighter text-zinc-900 dark:text-white leading-none">
                                {{ card.value }}
                            </p>
                        </div>
                        <p
                            class="text-[11px] font-bold text-zinc-400 dark:text-zinc-500 uppercase tracking-widest line-clamp-1">
                            {{ card.helper }}
                        </p>
                    </div>
                </div>
            </CardContent>
        </Card>
    </div>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import { useI18n } from 'vue-i18n';
import { Card, CardContent } from '@/shared/components/ui/card';
import { Users, Sparkles, Building2, Globe } from 'lucide-vue-next';
import type { CustomerStats } from '../Types';

const { t } = useI18n();

const props = defineProps<{
    stats: CustomerStats;
}>();

defineEmits<{
    (e: 'click-unbekannt'): void;
}>();

const statsCards = computed(() => {
    const unbekanntCount = props.stats.by_type[''] || 0;

    return [
        {
            label: t('customers.stats.totalCustomers'),
            value: props.stats.total.toLocaleString(),
            helper: t('customers.stats.totalCustomersHelper'),
            isClickable: false,
            icon: Users,
        },
        {
            label: t('customers.stats.unassignedType'),
            value: unbekanntCount.toLocaleString(),
            helper: t('customers.stats.unassignedTypeHelper'),
            isClickable: true,
            icon: Sparkles,
        },
        {
            label: t('customers.stats.industries'),
            value: Object.keys(props.stats.by_industry).length.toLocaleString(),
            helper: t('customers.stats.industriesHelper'),
            isClickable: false,
            icon: Building2,
        },
        {
            label: t('customers.stats.countries'),
            value: Object.keys(props.stats.by_country).length.toLocaleString(),
            helper: t('customers.stats.countriesHelper'),
            isClickable: false,
            icon: Globe,
        },
    ];
});
</script>
