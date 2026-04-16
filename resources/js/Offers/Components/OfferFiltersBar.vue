<template>
    <Card class="relative bg-white/50 dark:bg-zinc-900/50 border-zinc-200/50 dark:border-white/5 backdrop-blur-xl shadow-lg ring-1 ring-zinc-200/50 dark:ring-white/5 rounded-3xl">
        <CardContent class="flex flex-col gap-6 py-6 px-6">
            <!-- Header row -->
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-zinc-100 dark:bg-white/5 text-zinc-600 dark:text-zinc-400 ring-1 ring-zinc-200 dark:ring-white/10 shadow-sm transition-transform hover:rotate-12">
                        <Filter class="h-5 w-5" />
                    </div>
                    <h2 class="text-xs font-black uppercase tracking-[0.2em] text-zinc-500 dark:text-zinc-500">
                        {{ t('common.filters') }}
                    </h2>
                </div>

                <Button
                    v-if="hasActiveFilters"
                    variant="ghost"
                    size="sm"
                    class="gap-2 text-xs font-bold uppercase tracking-wider text-zinc-500 hover:text-red-500 dark:hover:text-red-400 hover:bg-red-50 dark:hover:bg-red-500/10 transition-all rounded-xl"
                    @click="onReset"
                >
                    <X class="h-3.5 w-3.5" />
                    {{ t('offers.resetFilters') }}
                </Button>
            </div>

            <Separator class="bg-zinc-200/50 dark:bg-white/5" />

            <!-- Filter controls -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <!-- Status -->
                <Select v-model="localFilters.status" @update:model-value="onChange">
                    <SelectTrigger class="h-12 w-full bg-white/50 dark:bg-zinc-950/20 border-zinc-200/50 dark:border-white/5 text-zinc-700 dark:text-zinc-300 font-bold hover:bg-white dark:hover:bg-zinc-950/40 transition-all rounded-2xl px-5">
                        <SelectValue :placeholder="t('offers.labels.status')" />
                    </SelectTrigger>
                    <SelectContent class="bg-white/80 dark:bg-zinc-900/80 backdrop-blur-xl border-zinc-200 dark:border-white/10 text-zinc-900 dark:text-white rounded-2xl shadow-2xl">
                        <SelectGroup>
                            <SelectItem value="all" class="rounded-xl px-4 py-2.5 my-1 mx-1">{{ t('offers.labels.allStatuses') }}</SelectItem>
                            <SelectItem value="draft" class="rounded-xl focus:bg-blue-50 dark:focus:bg-blue-500/10 focus:text-blue-600 dark:focus:text-blue-400 px-4 py-2.5 my-1 mx-1">{{ t('offers.statuses.draft') }}</SelectItem>
                            <SelectItem value="sent" class="rounded-xl focus:bg-blue-50 dark:focus:bg-blue-500/10 focus:text-blue-600 dark:focus:text-blue-400 px-4 py-2.5 my-1 mx-1">{{ t('offers.statuses.sent') }}</SelectItem>
                        </SelectGroup>
                    </SelectContent>
                </Select>

                <!-- Sales Stage -->
                <Select v-model="localFilters.sales_stage" @update:model-value="onChange">
                    <SelectTrigger class="h-12 w-full bg-white/50 dark:bg-zinc-950/20 border-zinc-200/50 dark:border-white/5 text-zinc-700 dark:text-zinc-300 font-bold hover:bg-white dark:hover:bg-zinc-950/40 transition-all rounded-2xl px-5">
                        <SelectValue :placeholder="t('offers.labels.salesStage')" />
                    </SelectTrigger>
                    <SelectContent class="bg-white/80 dark:bg-zinc-900/80 backdrop-blur-xl border-zinc-200 dark:border-white/10 text-zinc-900 dark:text-white rounded-2xl shadow-2xl">
                        <SelectGroup>
                            <SelectItem value="all" class="rounded-xl px-4 py-2.5 my-1 mx-1">{{ t('offers.labels.allStages') }}</SelectItem>
                            <SelectItem
                                v-for="opt in salesStageOptions"
                                :key="opt.value"
                                :value="opt.value"
                                class="rounded-xl focus:bg-blue-50 dark:focus:bg-blue-500/10 focus:text-blue-600 dark:focus:text-blue-400 px-4 py-2.5 my-1 mx-1"
                            >
                                {{ opt.label }}
                            </SelectItem>
                        </SelectGroup>
                    </SelectContent>
                </Select>

                <!-- Sort -->
                <Select v-model="localFilters.sort" @update:model-value="onChange">
                    <SelectTrigger class="h-12 w-full bg-white/50 dark:bg-zinc-950/20 border-zinc-200/50 dark:border-white/5 text-zinc-700 dark:text-zinc-300 font-bold hover:bg-white dark:hover:bg-zinc-950/40 transition-all rounded-2xl px-5">
                        <SelectValue :placeholder="t('offers.labels.sortBy')" />
                    </SelectTrigger>
                    <SelectContent class="bg-white/80 dark:bg-zinc-900/80 backdrop-blur-xl border-zinc-200 dark:border-white/10 text-zinc-900 dark:text-white rounded-2xl shadow-2xl">
                        <SelectGroup>
                            <SelectItem v-for="opt in sortOptions" :key="opt.value" :value="opt.value" class="rounded-xl focus:bg-blue-50 dark:focus:bg-blue-500/10 focus:text-blue-600 dark:focus:text-blue-400 px-4 py-2.5 my-1 mx-1">
                                {{ opt.label }}
                            </SelectItem>
                        </SelectGroup>
                    </SelectContent>
                </Select>
            </div>
        </CardContent>
    </Card>
</template>

<script setup lang="ts">
import { computed, reactive, watch } from 'vue';
import { useI18n } from 'vue-i18n';
import { Card, CardContent } from '@/shared/components/ui/card';
import { Button } from '@/shared/components/ui/button';
import { Separator } from '@/shared/components/ui/separator';
import {
    Select, SelectContent, SelectGroup, SelectItem, SelectTrigger, SelectValue,
} from '@/shared/components/ui/select';
import { Filter, X } from 'lucide-vue-next';

const { t } = useI18n();

const props = defineProps<{
    filters: { status: string | null; sales_stage: string | null; sort: string | null };
    salesStageOptions: Array<{ value: string; label: string }>;
}>();

const emit = defineEmits<{
    (e: 'change', filters: { status: string | null; sales_stage: string | null; sort: string | null }): void;
    (e: 'reset'): void;
}>();

const localFilters = reactive({
    status:      props.filters.status      || 'all',
    sales_stage: props.filters.sales_stage || 'all',
    sort:        props.filters.sort        || 'newest',
});

watch(() => props.filters, (val) => {
    localFilters.status      = val.status      || 'all';
    localFilters.sales_stage = val.sales_stage || 'all';
    localFilters.sort        = val.sort        || 'newest';
}, { deep: true });

const hasActiveFilters = computed(
    () => (localFilters.status !== 'all') || (localFilters.sales_stage !== 'all') || (localFilters.sort !== 'newest')
);

// Convert 'all' sentinel back to null before emitting
const toNullable = (v: string) => (v === 'all' ? null : v);
const onChange = () => emit('change', {
    status:      toNullable(localFilters.status),
    sales_stage: toNullable(localFilters.sales_stage),
    sort:        localFilters.sort,
});

const onReset = () => {
    Object.assign(localFilters, { status: 'all', sales_stage: 'all', sort: 'newest' });
    emit('reset');
};

const sortOptions = [
    { value: 'newest',     label: t('offers.sort.newest') },
    { value: 'oldest',     label: t('offers.sort.oldest') },
    { value: 'total_desc', label: t('offers.sort.totalDesc') },
    { value: 'total_asc',  label: t('offers.sort.totalAsc') },
];
</script>
