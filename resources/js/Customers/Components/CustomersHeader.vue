<template>
    <header
        class="relative rounded-3xl border border-zinc-200 dark:border-white/5 bg-white/50 dark:bg-zinc-900/50 backdrop-blur-xl p-6 lg:p-8 shadow-sm">
        <!-- Internal overflow-hidden container for background glows -->
        <div class="absolute inset-0 overflow-hidden rounded-3xl pointer-events-none">
            <!-- Improved background glows -->
            <div
                class="absolute -top-24 -right-24 h-96 w-96 rounded-full bg-blue-500/10 blur-3xl transition-all duration-1000 group-hover:bg-blue-500/20">
            </div>
            <div
                class="absolute -bottom-24 -left-24 h-72 w-72 rounded-full bg-blue-500/5 blur-3xl transition-all duration-1000 group-hover:bg-blue-500/10">
            </div>
        </div>

        <div class="relative flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
            <div class="space-y-4">
                <div class="flex items-center gap-5">
                    <div
                        class="flex h-16 w-16 items-center justify-center rounded-2xl bg-blue-500/10 dark:bg-blue-500/20 text-blue-600 dark:text-blue-400 shadow-xl shadow-blue-500/10 ring-1 ring-blue-500/20 transition-transform duration-500 hover:scale-110">
                        <Users class="h-8 w-8" />
                    </div>
                    <div>
                        <div
                            class="flex items-center gap-2 text-[10px] font-bold tracking-[0.2em] text-zinc-500 dark:text-zinc-400 uppercase">
                            <span class="inline-block w-2 h-px bg-blue-500"></span>
                            {{ t('customers.title') }}
                        </div>
                        <h1 class="text-3xl font-black tracking-tight text-zinc-900 dark:text-white sm:text-5xl">
                            {{ t('customers.overview') }}
                        </h1>
                    </div>
                </div>

                <p class="max-w-2xl text-base font-medium text-zinc-500 dark:text-zinc-400 leading-relaxed">
                    {{ t('customers.description') }}
                </p>

                <div class="flex flex-wrap items-center gap-3">
                    <Badge variant="outline"
                        class="gap-1.5 rounded-xl border-zinc-200/50 dark:border-white/5 bg-white/50 dark:bg-zinc-800/50 text-zinc-600 dark:text-zinc-400 px-4 py-2 text-xs font-bold shadow-sm backdrop-blur-md">
                        <Sparkles class="h-3.5 w-3.5 text-blue-500" />
                        <span class="text-zinc-900 dark:text-white">{{ total.toLocaleString() }}</span>
                        {{ t('customers.stats.totalCustomers') }}
                    </Badge>
                    <Badge v-if="countriesCount > 0" variant="outline"
                        class="gap-1.5 rounded-xl border-zinc-200/50 dark:border-white/5 bg-white/50 dark:bg-zinc-800/50 text-zinc-600 dark:text-zinc-400 px-4 py-2 text-xs font-bold shadow-sm backdrop-blur-md">
                        <Globe class="h-3.5 w-3.5 text-blue-500" />
                        <span class="text-zinc-900 dark:text-white">{{ countriesCount }}</span>
                        {{ t('customers.stats.countries') }}
                    </Badge>

                    <Separator orientation="vertical" class="hidden sm:block h-6 bg-zinc-200 dark:bg-white/10 mx-1" />

                    <Button variant="ghost" size="sm" @click="$emit('manage-types')"
                        class="gap-2 text-xs font-bold uppercase tracking-wider text-zinc-500 hover:text-blue-600 dark:hover:text-blue-400 hover:bg-blue-50 dark:hover:bg-blue-500/10 transition-all rounded-xl">
                        <Settings class="h-4 w-4" />
                        {{ t('customers.actions.manageTypes') }}
                    </Button>
                </div>
            </div>

            <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                <Button variant="outline"
                    class="h-12 px-6 gap-2 bg-white/50 dark:bg-zinc-900/50 border-zinc-200 dark:border-white/10 text-zinc-600 dark:text-zinc-400 hover:text-zinc-900 dark:hover:text-white hover:bg-white dark:hover:bg-zinc-800 transition-all rounded-2xl font-bold shadow-sm backdrop-blur-md"
                    @click="$emit('export')">
                    <Download class="h-4 w-4" />
                    {{ t('customers.actions.export') }}
                </Button>
                <Button
                    class="h-12 px-6 gap-2 bg-zinc-900 dark:bg-white text-white dark:text-black hover:bg-zinc-800 dark:hover:bg-zinc-200 shadow-xl shadow-zinc-900/20 dark:shadow-white/10 transition-all hover:scale-[1.02] active:scale-[0.98] rounded-2xl font-bold"
                    @click="$emit('create')">
                    <UserPlus class="h-4 w-4" />
                    {{ t('customers.actions.create') }}
                </Button>
            </div>
        </div>
    </header>
</template>

<script setup lang="ts">
import { Button } from '@/shared/components/ui/button';
import { Badge } from '@/shared/components/ui/badge';
import { Separator } from '@/shared/components/ui/separator';
import { useI18n } from 'vue-i18n';
import {
    Users,
    Sparkles,
    Settings,
    Globe,
    Download,
    UserPlus,
} from 'lucide-vue-next';

const { t } = useI18n();

defineProps<{
    total: number;
    countriesCount: number;
}>();

defineEmits<{
    (e: 'create'): void;
    (e: 'export'): void;
    (e: 'manage-types'): void;
}>();
</script>
