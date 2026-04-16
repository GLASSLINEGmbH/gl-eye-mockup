<script setup lang="ts">
import { Card, CardContent } from '@/shared/components/ui/card';
import { Separator } from '@/shared/components/ui/separator';
import { Input } from '@/shared/components/ui/input';
import { Button } from '@/shared/components/ui/button';
import { Select, SelectContent, SelectGroup, SelectItem, SelectTrigger, SelectValue } from '@/shared/components/ui/select';
import { ToggleGroup, ToggleGroupItem } from '@/shared/components/ui/toggle-group';
import { Filter, Search as LucideSearch, X, List as ListIcon, LayoutGrid as GridIcon } from 'lucide-vue-next';
import { useI18n } from 'vue-i18n';

const { t } = useI18n();

interface Props {
    search: string;
    perPage: string;
    view: 'table' | 'cards';
}

const props = defineProps<Props>();

const emit = defineEmits<{
    'update:search': [value: string];
    'update:perPage': [value: string];
    'update:view': [value: 'table' | 'cards'];
}>();
</script>

<template>
    <Card class="bg-white/50 dark:bg-zinc-900/50 border-zinc-200/50 dark:border-white/5 backdrop-blur-xl shadow-lg">
        <CardContent class="flex flex-col gap-4 py-6">
            <div class="flex items-center gap-3">
                <div
                    class="flex h-8 w-8 items-center justify-center rounded-lg bg-zinc-100 dark:bg-white/5 text-zinc-600 dark:text-zinc-400">
                    <Filter class="h-4 w-4" />
                </div>
                <h2 class="text-xs font-bold uppercase tracking-widest text-zinc-900 dark:text-white">
                    {{ t('common.filters') }}
                </h2>
            </div>

            <Separator class="bg-zinc-200 dark:bg-white/5" />

            <div class="flex flex-col gap-4 xl:flex-row xl:items-center xl:gap-6">
                <div class="flex flex-1 flex-wrap items-center gap-3">
                    <div class="group relative w-full max-w-sm flex-1">
                        <Input :model-value="search" @update:model-value="emit('update:search', String($event))"
                            type="search" :placeholder="t('contactPartners.filters.searchPlaceholder')"
                            class="h-10 pr-10 pl-10 bg-white/50 dark:bg-zinc-900/50 border-zinc-200 dark:border-white/5 text-zinc-900 dark:text-white placeholder:text-zinc-400 dark:placeholder:text-zinc-600 focus:bg-white dark:focus:bg-zinc-900 focus:border-zinc-300 dark:focus:border-white/10 transition-all font-medium text-sm shadow-sm" />
                        <LucideSearch
                            class="absolute top-1/2 left-3 h-4 w-4 -translate-y-1/2 text-zinc-500 transition-colors group-hover:text-zinc-400" />
                        <div v-if="search" class="absolute top-1/2 right-3 -translate-y-1/2">
                            <Button variant="ghost" size="icon"
                                class="h-6 w-6 text-zinc-400/70 hover:text-zinc-900 dark:hover:text-white hover:bg-zinc-100 dark:hover:bg-white/10"
                                @click="emit('update:search', '')">
                                <X class="h-3 w-3" />
                            </Button>
                        </div>
                    </div>
                </div>

                <div class="flex w-full flex-wrap items-center justify-between gap-3 xl:w-auto xl:justify-end">
                    <ToggleGroup type="single" :model-value="view"
                        @update:model-value="emit('update:view', $event as 'table' | 'cards')"
                        class="rounded-lg border border-zinc-200 dark:border-white/5 bg-zinc-100/50 dark:bg-zinc-900/50 p-1">
                        <ToggleGroupItem value="table"
                            class="data-[state=on]:bg-white dark:data-[state=on]:bg-zinc-800 data-[state=on]:text-zinc-900 dark:data-[state=on]:text-white text-zinc-600 dark:text-zinc-500 hover:text-zinc-900 dark:hover:text-zinc-300 shadow-sm">
                            <ListIcon class="h-4 w-4" />
                        </ToggleGroupItem>
                        <ToggleGroupItem value="cards"
                            class="data-[state=on]:bg-white dark:data-[state=on]:bg-zinc-800 data-[state=on]:text-zinc-900 dark:data-[state=on]:text-white text-zinc-600 dark:text-zinc-500 hover:text-zinc-900 dark:hover:text-zinc-300 shadow-sm">
                            <GridIcon class="h-4 w-4" />
                        </ToggleGroupItem>
                    </ToggleGroup>

                    <Select :model-value="perPage" @update:model-value="emit('update:perPage', String($event))">
                        <SelectTrigger
                            class="h-10 w-[140px] bg-white/50 dark:bg-zinc-900/50 border-zinc-200 dark:border-white/5 text-zinc-700 dark:text-zinc-300 font-medium">
                            <SelectValue :placeholder="`25 ${t('common.pagination.perPage')}`" />
                        </SelectTrigger>
                        <SelectContent
                            class="bg-white dark:bg-zinc-900 border-zinc-200 dark:border-white/10 text-zinc-900 dark:text-white">
                            <SelectGroup>
                                <SelectItem value="10"
                                    class="focus:bg-zinc-100 dark:focus:bg-zinc-800 focus:text-zinc-900 dark:focus:text-white text-zinc-700 dark:text-zinc-300">
                                    10 {{
                                        t('common.pagination.perPage') }}</SelectItem>
                                <SelectItem value="25"
                                    class="focus:bg-zinc-100 dark:focus:bg-zinc-800 focus:text-zinc-900 dark:focus:text-white text-zinc-700 dark:text-zinc-300">
                                    25 {{
                                        t('common.pagination.perPage') }}</SelectItem>
                                <SelectItem value="50"
                                    class="focus:bg-zinc-100 dark:focus:bg-zinc-800 focus:text-zinc-900 dark:focus:text-white text-zinc-700 dark:text-zinc-300">
                                    50 {{
                                        t('common.pagination.perPage') }}</SelectItem>
                                <SelectItem value="100"
                                    class="focus:bg-zinc-100 dark:focus:bg-zinc-800 focus:text-zinc-900 dark:focus:text-white text-zinc-700 dark:text-zinc-300">
                                    100 {{
                                        t('common.pagination.perPage') }}</SelectItem>
                            </SelectGroup>
                        </SelectContent>
                    </Select>
                </div>
            </div>
        </CardContent>
    </Card>
</template>

