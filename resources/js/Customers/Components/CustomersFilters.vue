<template>
    <Card
        class="relative bg-white/50 dark:bg-zinc-900/50 border-zinc-200/50 dark:border-white/5 backdrop-blur-xl shadow-lg ring-1 ring-zinc-200/50 dark:ring-white/5 rounded-3xl">
        <!-- Internal overflow-hidden to contain any internal elements if needed, 
             but we'll just allow the CardContent to handle its padding -->
        <CardContent class="flex flex-col gap-6 py-6 px-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <div
                        class="flex h-10 w-10 items-center justify-center rounded-xl bg-zinc-100 dark:bg-white/5 text-zinc-600 dark:text-zinc-400 ring-1 ring-zinc-200 dark:ring-white/10 shadow-sm transition-transform hover:rotate-12">
                        <Filter class="h-5 w-5" />
                    </div>
                    <div>
                        <h2 class="text-xs font-black uppercase tracking-[0.2em] text-zinc-500 dark:text-zinc-500">
                            {{ t('common.filters') }}
                        </h2>
                    </div>
                </div>

                <!-- View Toggle (Desktop) -->
                <div class="hidden md:block">
                    <ToggleGroup type="single" :model-value="view"
                        @update:model-value="(val) => $emit('update:view', Array.isArray(val) ? val[0] || 'table' : val || 'table')"
                        class="rounded-xl border border-zinc-200/50 dark:border-white/10 bg-zinc-100/50 dark:bg-zinc-900/50 p-1 backdrop-blur-md">
                        <ToggleGroupItem
                            class="h-9 w-10 transition-all rounded-lg data-[state=on]:bg-white dark:data-[state=on]:bg-zinc-800 data-[state=on]:text-zinc-900 dark:data-[state=on]:text-white text-zinc-600 dark:text-zinc-500 hover:text-zinc-900 dark:hover:text-zinc-300 shadow-none data-[state=on]:shadow-sm"
                            value="table">
                            <List class="h-4 w-4" />
                        </ToggleGroupItem>
                        <ToggleGroupItem
                            class="h-9 w-10 transition-all rounded-lg data-[state=on]:bg-white dark:data-[state=on]:bg-zinc-800 data-[state=on]:text-zinc-900 dark:data-[state=on]:text-white text-zinc-600 dark:text-zinc-500 hover:text-zinc-900 dark:hover:text-zinc-300 shadow-none data-[state=on]:shadow-sm"
                            value="cards">
                            <Grid class="h-4 w-4" />
                        </ToggleGroupItem>
                    </ToggleGroup>
                </div>
            </div>

            <Separator class="bg-zinc-200/50 dark:bg-white/5" />

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                <!-- Search Input -->
                <div class="group relative md:col-span-2 lg:col-span-1 w-full">
                    <Input v-model="filters.search" type="search"
                        :placeholder="t('customers.filters.searchPlaceholder')"
                        class="h-12 w-full pr-10 pl-12 bg-white/50 dark:bg-zinc-950/20 border-zinc-200/50 dark:border-white/5 text-zinc-900 dark:text-white placeholder:text-zinc-400 dark:placeholder:text-zinc-600 focus:bg-white dark:focus:bg-zinc-900 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500/50 transition-all font-bold text-sm shadow-sm rounded-2xl"
                        @input="debouncedVisit" />
                    <Search
                        class="absolute top-1/2 left-4 h-5 w-5 -translate-y-1/2 text-zinc-400 dark:text-zinc-600 transition-colors group-focus-within:text-blue-500" />
                    <div v-if="filters.search" class="absolute top-1/2 right-3 -translate-y-1/2">
                        <Button variant="ghost" size="icon"
                            class="h-7 w-7 text-zinc-400/70 hover:text-zinc-900 dark:hover:text-white hover:bg-zinc-100 dark:hover:bg-white/10 rounded-full"
                            @click="filters.search = ''; debouncedVisit()">
                            <X class="h-4 w-4" />
                        </Button>
                    </div>
                </div>

                <!-- Customer Type Select -->
                <Select v-model="filters.customer_type" @update:model-value="visitWithQuery({ page: 1 })">
                    <SelectTrigger
                        class="h-12 w-full bg-white/50 dark:bg-zinc-950/20 border-zinc-200/50 dark:border-white/5 text-zinc-700 dark:text-zinc-300 font-bold hover:bg-white dark:hover:bg-zinc-950/40 transition-all rounded-2xl px-5">
                        <SelectValue :placeholder="t('customers.filters.allTypes')" />
                    </SelectTrigger>
                    <SelectContent
                        class="bg-white/80 dark:bg-zinc-900/80 backdrop-blur-xl border-zinc-200 dark:border-white/10 text-zinc-900 dark:text-white rounded-2xl shadow-2xl">
                        <SelectGroup>
                            <SelectItem v-for="type in availableCustomerTypes" :key="type.id" :value="String(type.id)"
                                class="rounded-xl focus:bg-blue-50 dark:focus:bg-blue-500/10 focus:text-blue-600 dark:focus:text-blue-400 px-4 py-2.5 my-1 mx-1">
                                {{ type.name }}
                            </SelectItem>
                        </SelectGroup>
                    </SelectContent>
                </Select>

                <!-- Industry Select -->
                <Select v-model="filters.industry" @update:model-value="visitWithQuery({ page: 1 })">
                    <SelectTrigger
                        class="h-12 w-full bg-white/50 dark:bg-zinc-950/20 border-zinc-200/50 dark:border-white/5 text-zinc-700 dark:text-zinc-300 font-bold hover:bg-white dark:hover:bg-zinc-950/40 transition-all rounded-2xl px-5">
                        <SelectValue :placeholder="t('customers.filters.allIndustries')" />
                    </SelectTrigger>
                    <SelectContent
                        class="bg-white/80 dark:bg-zinc-900/80 backdrop-blur-xl border-zinc-200 dark:border-white/10 text-zinc-900 dark:text-white rounded-2xl shadow-2xl">
                        <SelectGroup>
                            <SelectItem v-for="industry in availableIndustries" :key="industry.id"
                                :value="String(industry.id)"
                                class="rounded-xl focus:bg-blue-50 dark:focus:bg-blue-500/10 focus:text-blue-600 dark:focus:text-blue-400 px-4 py-2.5 my-1 mx-1">
                                {{ industry.name }}
                            </SelectItem>
                        </SelectGroup>
                    </SelectContent>
                </Select>



                <!-- Map Color Select -->
                <Select v-model="filters.map_color" @update:model-value="visitWithQuery({ page: 1 })">
                    <SelectTrigger
                        class="h-12 w-full bg-white/50 dark:bg-zinc-950/20 border-zinc-200/50 dark:border-white/5 text-zinc-700 dark:text-zinc-300 font-bold hover:bg-white dark:hover:bg-zinc-950/40 transition-all rounded-2xl px-5">
                        <SelectValue :placeholder="t('maps.filters.colors')" />
                    </SelectTrigger>
                    <SelectContent
                        class="bg-white/80 dark:bg-zinc-900/80 backdrop-blur-xl border-zinc-200 dark:border-white/10 text-zinc-900 dark:text-white rounded-2xl shadow-2xl min-w-[280px]">
                        <SelectItem value="all" class="rounded-xl px-4 py-2.5 my-1 mx-1">
                            {{ t('maps.filters.colors') }}
                        </SelectItem>
                        <SelectItem v-for="color in ['red', 'green', 'blue', 'yellow', 'orange']" :key="color"
                            :value="color"
                            class="rounded-xl focus:bg-blue-50 dark:focus:bg-blue-500/10 focus:text-blue-600 dark:focus:text-blue-400 px-4 py-2.5 my-1 mx-1">
                            <div class="flex items-center gap-3">
                                <div class="h-3 w-3 rounded-full shrink-0 shadow-lg shadow-current/20" :class="[color === 'red' ? 'bg-red-500' :
                                    color === 'green' ? 'bg-emerald-500' :
                                        color === 'blue' ? 'bg-blue-500' :
                                            color === 'yellow' ? 'bg-yellow-500' :
                                                color === 'orange' ? 'bg-orange-500' : 'bg-zinc-500']">
                                </div>
                                <span class="text-sm font-bold">{{ t(`maps.revenue.${color}`) }}</span>
                            </div>
                        </SelectItem>
                    </SelectContent>
                </Select>

                <!-- Status Filter -->
                <Select v-model="filters.status" @update:model-value="visitWithQuery({ page: 1 })">
                    <SelectTrigger
                        class="h-12 w-full bg-white/50 dark:bg-zinc-950/20 border-zinc-200/50 dark:border-white/5 text-zinc-700 dark:text-zinc-300 font-bold hover:bg-white dark:hover:bg-zinc-950/40 transition-all rounded-2xl px-5">
                        <SelectValue :placeholder="t('common.status')" />
                    </SelectTrigger>
                    <SelectContent
                        class="bg-white/80 dark:bg-zinc-900/80 backdrop-blur-xl border-zinc-200 dark:border-white/10 text-zinc-900 dark:text-white rounded-2xl shadow-2xl">
                        <SelectGroup>
                            <SelectItem value="all"
                                class="rounded-xl px-4 py-2.5 my-1 mx-1">
                                {{ t('customers.filters.allStatuses') }}
                            </SelectItem>
                            <SelectItem value="active"
                                class="rounded-xl focus:bg-blue-50 dark:focus:bg-blue-500/10 focus:text-blue-600 dark:focus:text-blue-400 px-4 py-2.5 my-1 mx-1">
                                {{ t('customers.statusActive') }}
                            </SelectItem>
                            <SelectItem value="archived"
                                class="rounded-xl focus:bg-blue-50 dark:focus:bg-blue-500/10 focus:text-blue-600 dark:focus:text-blue-400 px-4 py-2.5 my-1 mx-1">
                                {{ t('customers.statusArchived') }}
                            </SelectItem>
                        </SelectGroup>
                    </SelectContent>
                </Select>

                <div class="flex items-center gap-3 justify-between md:justify-start">
                    <!-- Per Page Select -->
                    <Select v-model="filters.per_page" @update:model-value="visitWithQuery({ page: 1 })">
                        <SelectTrigger
                            class="h-12 w-[160px] bg-white/50 dark:bg-zinc-950/20 border-zinc-200/50 dark:border-white/5 text-zinc-700 dark:text-zinc-300 font-bold hover:bg-white dark:hover:bg-zinc-950/40 transition-all rounded-2xl px-5">
                            <SelectValue :placeholder="`25 ${t('common.pagination.perPage')}`" />
                        </SelectTrigger>
                        <SelectContent
                            class="bg-white/80 dark:bg-zinc-900/80 backdrop-blur-xl border-zinc-200 dark:border-white/10 text-zinc-900 dark:text-white rounded-2xl shadow-2xl">
                            <SelectGroup>
                                <SelectItem value="10" class="rounded-xl px-4 py-2 my-1 mx-1">10 {{
                                    t('common.pagination.perPage') }}</SelectItem>
                                <SelectItem value="25" class="rounded-xl px-4 py-2 my-1 mx-1">25 {{
                                    t('common.pagination.perPage') }}</SelectItem>
                                <SelectItem value="50" class="rounded-xl px-4 py-2 my-1 mx-1">50 {{
                                    t('common.pagination.perPage') }}</SelectItem>
                                <SelectItem value="100" class="rounded-xl px-4 py-2 my-1 mx-1">100 {{
                                    t('common.pagination.perPage') }}</SelectItem>
                            </SelectGroup>
                        </SelectContent>
                    </Select>

                </div>
            </div>
        </CardContent>
    </Card>
</template>

<script setup lang="ts">
import { useI18n } from 'vue-i18n';
import { Card, CardContent } from '@/shared/components/ui/card';
import { Input } from '@/shared/components/ui/input';
import { Button } from '@/shared/components/ui/button';
import { Separator } from '@/shared/components/ui/separator';
import {
    Select,
    SelectContent,
    SelectGroup,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/shared/components/ui/select';
import {
    ToggleGroup,
    ToggleGroupItem,
} from '@/shared/components/ui/toggle-group';
import { Filter, Search, X, List, Grid } from 'lucide-vue-next';
import type { CustomerType, Industry } from '../Types';

const { t } = useI18n();

interface ReferenceDataType {
    id: number;
    name: string;
}

defineProps<{
    filters: {
        search: string;
        customer_type: string;
        industry: string;
        per_page: string;
        map_color: string;
        status: string;
    };
    availableCustomerTypes: CustomerType[];
    availableIndustries: Industry[];
    view: string;
    debouncedVisit: () => void;
    visitWithQuery: (params: Record<string, any>) => void;
}>();

defineEmits<{
    (e: 'update:view', value: string): void;
}>();
</script>
