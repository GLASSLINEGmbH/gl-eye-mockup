<template>
    <Card
        class="group relative overflow-hidden transition-all duration-500 border-zinc-200/50 dark:border-white/5 bg-white/50 dark:bg-zinc-900/50 backdrop-blur-xl cursor-pointer rounded-3xl"
        :class="customer.is_active
            ? 'hover:scale-[1.02] hover:border-blue-500/30 dark:hover:border-blue-500/30 hover:shadow-2xl hover:shadow-blue-500/10 dark:hover:shadow-blue-500/20'
            : 'opacity-50 grayscale-[40%] !border-amber-500/30 dark:!border-amber-500/20 hover:opacity-70 hover:grayscale-0'"
        @click="$emit('click', customer)">

        <!-- Archived overlay banner -->
        <div v-if="!customer.is_active"
            class="absolute top-0 left-0 right-0 z-20 bg-amber-500/90 dark:bg-amber-600/90 py-1 px-4 flex items-center justify-center gap-2">
            <Archive class="h-3 w-3 text-white" />
            <span class="text-[10px] font-black uppercase tracking-[0.2em] text-white">{{ t('customers.statusArchived') }}</span>
        </div>

        <!-- Status Accent Bar (Left) -->
        <div v-if="customer.map_colors?.length"
            class="absolute left-0 top-0 bottom-0 w-1.5 flex flex-col z-10 overflow-hidden">
            <div v-for="color in customer.map_colors" :key="color" class="flex-1 opacity-80" :class="[color === 'red' ? 'bg-red-500' :
                color === 'green' ? 'bg-emerald-500' :
                    color === 'blue' ? 'bg-blue-500' :
                        color === 'yellow' ? 'bg-yellow-500' :
                            color === 'orange' ? 'bg-orange-500' : 'bg-zinc-400']">
            </div>
        </div>

        <!-- Improved Background Glow -->
        <div
            class="absolute -top-12 -right-12 h-48 w-48 rounded-full bg-blue-500/5 transition-all duration-700 group-hover:scale-150 group-hover:bg-blue-500/15 blur-3xl">
        </div>
        <div
            class="absolute -bottom-12 -left-12 h-32 w-32 rounded-full bg-blue-500/5 transition-all duration-700 group-hover:scale-150 group-hover:bg-blue-500/10 blur-3xl">
        </div>

        <CardContent class="relative p-6" :class="{ 'pt-10': !customer.is_active }">
            <div class="space-y-6">
                <!-- Header -->
                <div class="flex items-start justify-between">
                    <div class="flex-1 space-y-1.5">
                        <div class="flex flex-col">
                            <h3
                                class="text-xl font-black line-clamp-1 transition-colors tracking-tight"
                                :class="customer.is_active
                                    ? 'text-zinc-900 dark:text-white group-hover:text-blue-600 dark:group-hover:text-blue-400'
                                    : 'text-zinc-500 dark:text-zinc-400'">
                                {{ customer.display_name }}
                            </h3>
                            <div class="flex items-center gap-2">
                                <p v-if="customer.company"
                                    class="text-[11px] text-zinc-500 font-bold uppercase tracking-widest line-clamp-1">
                                    {{ customer.company }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Status Legend / Map Colors -->
                <div v-if="customer.map_colors?.length" class="flex flex-wrap gap-2">
                    <div v-for="color in customer.map_colors" :key="color"
                        class="flex items-center gap-2 px-3 py-1.5 rounded-xl border border-zinc-200/50 dark:border-white/5 bg-white/40 dark:bg-zinc-950/40 backdrop-blur-md shadow-sm transition-all hover:scale-105 group/color"
                        :class="[color === 'red' ? 'text-red-600 dark:text-red-400' :
                            color === 'green' ? 'text-emerald-600 dark:text-emerald-400' :
                                color === 'blue' ? 'text-blue-600 dark:text-blue-400' :
                                    color === 'yellow' ? 'text-yellow-600 dark:text-yellow-400' :
                                        color === 'orange' ? 'text-orange-600 dark:text-orange-400' : 'text-zinc-500']">
                        <div class="h-2 w-2 rounded-full animate-pulse shadow-lg"
                            :class="[color === 'red' ? 'bg-red-500 shadow-red-500/50' :
                                color === 'green' ? 'bg-emerald-500 shadow-emerald-500/50' :
                                    color === 'blue' ? 'bg-blue-500 shadow-blue-500/50' :
                                        color === 'yellow' ? 'bg-yellow-500 shadow-yellow-500/50' :
                                            color === 'orange' ? 'bg-orange-500 shadow-orange-500/50' : 'bg-zinc-500']"></div>
                        <span class="text-[10px] font-bold uppercase tracking-wider">
                            {{ t(`maps.revenue.${color}`) }}
                        </span>
                    </div>
                </div>

                <!-- Contact Info -->
                <div class="grid grid-cols-1 gap-3">
                    <div v-if="customer.email"
                        class="flex items-center gap-3 text-sm font-medium text-zinc-500 dark:text-zinc-400 group-hover:text-zinc-800 dark:group-hover:text-zinc-200 transition-colors">
                        <div
                            class="flex h-8 w-8 items-center justify-center rounded-xl bg-zinc-100 dark:bg-white/5 ring-1 ring-zinc-200 dark:ring-white/10 group-hover:bg-blue-500/10 group-hover:text-blue-500 transition-colors">
                            <Mail class="h-4 w-4" />
                        </div>
                        <span class="truncate">{{ customer.email }}</span>
                    </div>
                    <div v-if="customer.phone"
                        class="flex items-center gap-3 text-sm font-medium text-zinc-500 dark:text-zinc-400 group-hover:text-zinc-800 dark:group-hover:text-zinc-200 transition-colors">
                        <div
                            class="flex h-8 w-8 items-center justify-center rounded-xl bg-zinc-100 dark:bg-white/5 ring-1 ring-zinc-200 dark:ring-white/10 group-hover:bg-blue-500/10 group-hover:text-blue-500 transition-colors">
                            <Phone class="h-4 w-4" />
                        </div>
                        <span class="truncate">{{ customer.phone }}</span>
                    </div>
                    <div v-if="customer.formatted_address || customer.postal_code || customer.city || customer.region"
                        class="flex items-center gap-3 text-sm font-medium text-zinc-500 dark:text-zinc-400 group-hover:text-zinc-800 dark:group-hover:text-zinc-200 transition-colors">
                        <div
                            class="flex h-8 w-8 items-center justify-center rounded-xl bg-zinc-100 dark:bg-white/5 ring-1 ring-zinc-200 dark:ring-white/10 group-hover:bg-blue-500/10 group-hover:text-blue-500 transition-colors flex-shrink-0">
                            <MapPin class="h-4 w-4" />
                        </div>
                        <span class="truncate">{{ customer.formatted_address || [customer.postal_code, customer.city, customer.region].filter(Boolean).join(' · ') }}</span>
                    </div>
                </div>

                <!-- Financial Metrics -->
                <div class="grid grid-cols-2 gap-3">
                    <!-- Revenue CY -->
                    <div
                        class="p-3.5 rounded-2xl bg-zinc-50/50 dark:bg-white/[0.02] border border-zinc-200/50 dark:border-white/5 transition-all group-hover:border-blue-500/20 group/metric relative overflow-hidden">
                        <div
                            class="absolute inset-x-0 bottom-0 h-1 bg-blue-500/10 group-hover/metric:bg-blue-500/20 transition-colors">
                        </div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[9px] font-black uppercase tracking-[0.15em] text-zinc-400">Umsatz {{ new
                                Date().getFullYear() }}</span>
                            <TrendingUp class="h-3.5 w-3.5 text-blue-500/40" />
                        </div>
                        <p class="text-sm font-black text-zinc-900 dark:text-white">
                            {{ formatCurrency(customer.revenue ?? 0) }}
                        </p>
                    </div>

                    <!-- Revenue Total -->
                    <div
                        class="p-3.5 rounded-2xl bg-zinc-50/50 dark:bg-white/[0.02] border border-zinc-200/50 dark:border-white/5 transition-all group-hover:border-blue-500/20 group/metric relative overflow-hidden">
                        <div
                            class="absolute inset-x-0 bottom-0 h-1 bg-zinc-500/10 group-hover/metric:bg-zinc-500/20 transition-colors">
                        </div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[9px] font-black uppercase tracking-[0.15em] text-zinc-400">Umsatz
                                Gesamt</span>
                            <TrendingUp class="h-3.5 w-3.5 text-zinc-500/40" />
                        </div>
                        <p class="text-sm font-black text-zinc-900 dark:text-white">
                            {{ formatCurrency(customer.total_revenue ?? 0) }}
                        </p>
                    </div>

                    <!-- Offers CY -->
                    <div
                        class="p-3.5 rounded-2xl bg-zinc-50/50 dark:bg-white/[0.02] border border-zinc-200/50 dark:border-white/5 transition-all group-hover:border-blue-500/20 group/metric relative overflow-hidden">
                        <div
                            class="absolute inset-x-0 bottom-0 h-1 bg-blue-500/10 group-hover/metric:bg-blue-500/20 transition-colors">
                        </div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[9px] font-black uppercase tracking-[0.15em] text-zinc-400">Angebote {{
                                new Date().getFullYear() }}</span>
                            <Activity class="h-3.5 w-3.5 text-blue-500/40" />
                        </div>
                        <p class="text-sm font-black text-zinc-900 dark:text-white">
                            {{ formatCurrency(customer.offer_volume ?? 0) }}
                        </p>
                    </div>

                    <!-- Offers Total -->
                    <div
                        class="p-3.5 rounded-2xl bg-zinc-50/50 dark:bg-white/[0.02] border border-zinc-200/50 dark:border-white/5 transition-all group-hover:border-blue-500/20 group/metric relative overflow-hidden">
                        <div
                            class="absolute inset-x-0 bottom-0 h-1 bg-zinc-500/10 group-hover/metric:bg-zinc-500/20 transition-colors">
                        </div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[9px] font-black uppercase tracking-[0.15em] text-zinc-400">Angebote
                                Gesamt</span>
                            <Activity class="h-3.5 w-3.5 text-zinc-500/40" />
                        </div>
                        <p class="text-sm font-black text-zinc-900 dark:text-white">
                            {{ formatCurrency(customer.total_offer_volume ?? 0) }}
                        </p>
                    </div>
                </div>

                <!-- Meta/Tags -->
                <div class="flex flex-wrap gap-2">
                    <Badge v-if="customer.customer_type" variant="outline"
                        class="text-[9px] font-bold uppercase tracking-wider border-zinc-200/50 dark:border-white/10 bg-white/50 dark:bg-zinc-800/50 text-zinc-600 dark:text-zinc-400 rounded-lg">
                        {{ customer.customer_type.name }}
                    </Badge>
                    <Badge v-if="customer.address_country" variant="outline"
                        class="text-[9px] font-bold uppercase tracking-wider border-zinc-200/50 dark:border-white/10 bg-white/50 dark:bg-zinc-800/50 text-zinc-600 dark:text-zinc-400 rounded-lg">
                        <Globe class="h-3 w-3 mr-1.5" />
                        {{ customer.address_country }}
                    </Badge>
                    <Badge v-if="customer.region" variant="outline"
                        class="text-[9px] font-bold uppercase tracking-wider border-zinc-200/50 dark:border-white/10 bg-white/50 dark:bg-zinc-800/50 text-zinc-600 dark:text-zinc-400 rounded-lg">
                        <MapPin class="h-3 w-3 mr-1.5" />
                        {{ customer.region }}
                    </Badge>
                    <Badge v-if="customer.workspace" variant="outline"
                        class="text-[9px] font-bold uppercase tracking-wider border-blue-200/50 dark:border-blue-500/20 bg-blue-50 dark:bg-blue-500/10 text-blue-700 dark:text-blue-400 rounded-lg">
                        <Building2 class="h-3 w-3 mr-1.5" />
                        {{ customer.workspace.name }}
                    </Badge>
                </div>

                <!-- Footer Actions -->
                <div
                    class="flex items-center justify-between pt-4 border-t border-zinc-200/50 dark:border-white/5 mt-auto">
                    <span class="text-[10px] font-bold text-zinc-400 uppercase tracking-widest">
                        Gelistet {{ formatDate(customer.created_at) }}
                    </span>
                    <div
                        class="flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-all duration-300 translate-y-2 group-hover:translate-y-0">
                        <Button variant="ghost" size="icon"
                            class="h-9 w-9 text-zinc-500 hover:bg-zinc-100/50 dark:hover:bg-white/10 hover:text-zinc-900 dark:hover:text-white rounded-xl transition-colors"
                            @click.stop="$emit('create-visit', customer)">
                            <Plus class="h-4 w-4" />
                        </Button>
                        <Button variant="ghost" size="icon"
                            class="h-9 w-9 text-zinc-500 hover:bg-zinc-100/50 dark:hover:bg-white/10 hover:text-zinc-900 dark:hover:text-white rounded-xl transition-colors"
                            @click.stop="handleShowOnMap">
                            <Map class="h-4 w-4" />
                        </Button>
                        <Button variant="ghost" size="icon"
                            class="h-9 w-9 text-zinc-500 hover:bg-blue-50 dark:hover:bg-blue-500/10 hover:text-blue-600 dark:hover:text-blue-400 rounded-xl transition-colors"
                            @click.stop="$emit('edit', customer)">
                            <Pencil class="h-4 w-4" />
                        </Button>
                        <Button variant="ghost" size="icon"
                            class="h-9 w-9 rounded-xl transition-colors"
                            :class="customer.is_active
                                ? 'text-zinc-500 hover:bg-amber-50 dark:hover:bg-amber-500/10 hover:text-amber-600 dark:hover:text-amber-400'
                                : 'text-emerald-500 hover:bg-emerald-50 dark:hover:bg-emerald-500/10 hover:text-emerald-600 dark:hover:text-emerald-400'"
                            :title="customer.is_active ? t('customers.deactivate') : t('customers.activate')"
                            @click.stop="$emit('toggle-status', customer)">
                            <Power class="h-4 w-4" />
                        </Button>
                        <Button variant="ghost" size="icon"
                            class="h-9 w-9 text-zinc-500 hover:bg-red-50 dark:hover:bg-red-500/10 hover:text-red-500 dark:hover:text-red-400 rounded-xl transition-colors"
                            @click.stop="$emit('delete', customer)">
                            <Trash2 class="h-4 w-4" />
                        </Button>
                    </div>
                </div>
            </div>
        </CardContent>
    </Card>
</template>

<script setup lang="ts">
import { Card, CardContent } from '@/shared/components/ui/card';
import { Badge } from '@/shared/components/ui/badge';
import { Button } from '@/shared/components/ui/button';
import { Separator } from '@/shared/components/ui/separator';
import { Mail, Phone, Globe, Pencil, Trash2, Building2, TrendingUp, Activity, MapPin, Map, Plus, Power, Archive } from 'lucide-vue-next';
import { index as mapsIndex } from '@/actions/Src/Presentation/MapsManagement/Controllers/MapController';
import { formatDate, formatCurrency } from '@/shared/lib/formatters';
import { useI18n } from 'vue-i18n';
import type { Customer } from '../Types';

const { t } = useI18n();

const props = defineProps<{
    customer: Customer;
}>();

const handleShowOnMap = () => {
    const searchTerm = props.customer.name || props.customer.company || '';
    if (searchTerm) {
        window.open(`${mapsIndex().url}?search=${encodeURIComponent(searchTerm)}`, '_blank');
    }
};

defineEmits<{
    (e: 'click', customer: Customer): void;
    (e: 'edit', customer: Customer): void;
    (e: 'delete', customer: Customer): void;
    (e: 'create-visit', customer: Customer): void;
    (e: 'toggle-status', customer: Customer): void;
}>();
</script>
