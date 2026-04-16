<script setup lang="ts">
import { ref, watch, computed } from 'vue';
import { useI18n } from 'vue-i18n';
import type { LeadFilter } from '@/Leads/Types/Lead';
import { Card, CardContent, CardHeader, CardTitle } from '@/shared/components/ui/card';
import { Input } from '@/shared/components/ui/input';
import { Label } from '@/shared/components/ui/label';
import { Button } from '@/shared/components/ui/button';
import { Checkbox } from '@/shared/components/ui/checkbox';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/shared/components/ui/select';
import { X, Filter, Search, Calendar, MapPin, Bell, TrendingUp, Ban } from 'lucide-vue-next';
import { Badge } from '@/shared/components/ui/badge';
import { type DateValue, getLocalTimeZone, today, startOfYear, endOfYear, startOfMonth, endOfMonth } from '@internationalized/date';

const { t } = useI18n();

interface Props {
    filters: LeadFilter;
    statuses: { value: string; label: string }[];
    priorities: { value: string; label: string }[];
    users?: { id: number; name: string }[];
    permissions?: {
        can_manage_leads: boolean;
        can_view_all_leads: boolean;
    };
}

const props = defineProps<Props>();

const emit = defineEmits<{
    apply: [filters: Partial<LeadFilter>];
    clear: [];
}>();

const localFilters = ref<{
    search: string;
    status?: string | string[];
    priority?: string | string[];
    country?: string;
    region?: string;
    state?: string;
    ownerIds?: number[] | string[];
    dateFrom?: string;
    dateTo?: string;
    hasReminders?: boolean;
    isBlocked?: boolean;
    minClicks?: number;
    maxClicks?: number;
    minDuration?: number;
    maxDuration?: number;
    assigned_to_user_id?: number | string | (number | string)[];
}>({
    search: props.filters?.search || '',
    status: props.filters?.status,
    priority: props.filters?.priority,
    country: Array.isArray(props.filters?.country) ? props.filters.country[0] : props.filters?.country,
    region: Array.isArray(props.filters?.region) ? props.filters.region[0] : props.filters?.region,
    state: Array.isArray(props.filters?.state) ? props.filters.state[0] : props.filters?.state,
    ownerIds: props.filters?.ownerIds || [],
    dateFrom: props.filters?.dateFrom,
    dateTo: props.filters?.dateTo,
    hasReminders: props.filters?.hasReminders,
    isBlocked: props.filters?.isBlocked,
    minClicks: props.filters?.minClicks,
    maxClicks: props.filters?.maxClicks,
    minDuration: props.filters?.minDuration,
    maxDuration: props.filters?.maxDuration,
    assigned_to_user_id: props.filters?.assigned_to_user_id,
});

watch(() => props.filters, (newFilters) => {
    if (newFilters) {
        localFilters.value = {
            ...newFilters,
            search: newFilters.search || '',
            country: Array.isArray(newFilters.country) ? newFilters.country[0] : newFilters.country,
            region: Array.isArray(newFilters.region) ? newFilters.region[0] : newFilters.region,
            state: Array.isArray(newFilters.state) ? newFilters.state[0] : newFilters.state,
        };
    }
}, { deep: true });

const hasActiveFilters = computed(() => {
    return !!(
        localFilters.value.search ||
        (localFilters.value.status && localFilters.value.status !== 'ALL') ||
        (localFilters.value.priority && localFilters.value.priority !== 'ALL') ||
        localFilters.value.country ||
        localFilters.value.region ||
        localFilters.value.state ||
        localFilters.value.dateFrom ||
        localFilters.value.dateTo ||
        localFilters.value.hasReminders !== undefined ||
        localFilters.value.isBlocked !== undefined ||
        localFilters.value.minClicks ||
        localFilters.value.maxClicks ||
        localFilters.value.minDuration ||
        localFilters.value.maxDuration ||
        (localFilters.value.assigned_to_user_id && localFilters.value.assigned_to_user_id !== 'ALL')
    );
});

const applyFilters = () => {
    const filtersToEmit = { ...localFilters.value };
    if (filtersToEmit.status === 'ALL') filtersToEmit.status = undefined;
    if (filtersToEmit.priority === 'ALL') filtersToEmit.priority = undefined;
    if (filtersToEmit.assigned_to_user_id === 'ALL') filtersToEmit.assigned_to_user_id = undefined;
    emit('apply', filtersToEmit);
};

const clearFilters = () => {
    localFilters.value = {
        search: '',
        ownerIds: []
    };
    emit('clear');
};

const setDatePreset = (preset: 'today' | 'yesterday' | 'last7Days' | 'thisWeek' | 'lastWeek' | 'thisMonth' | 'lastMonth' | 'thisYear' | 'lastYear') => {
    const now = today(getLocalTimeZone());
    let start: string;
    let end: string;

    switch (preset) {
        case 'today':
            start = end = now.toString();
            break;
        case 'yesterday':
            start = end = now.subtract({ days: 1 }).toString();
            break;
        case 'last7Days':
            start = now.subtract({ days: 6 }).toString();
            end = now.toString();
            break;
        case 'thisWeek':
            const dayOfWeek = now.toDate(getLocalTimeZone()).getDay();
            const daysToMonday = dayOfWeek === 0 ? -6 : -(dayOfWeek - 1);
            start = now.add({ days: daysToMonday }).toString();
            end = now.toString();
            break;
        case 'lastWeek':
            const lastWeekDate = now.subtract({ weeks: 1 });
            const dayOfWeekLast = lastWeekDate.toDate(getLocalTimeZone()).getDay();
            const daysToMondayLast = dayOfWeekLast === 0 ? -6 : -(dayOfWeekLast - 1);
            start = lastWeekDate.add({ days: daysToMondayLast }).toString();
            end = startOfYear(lastWeekDate).add({ days: daysToMondayLast + 6 }).toString(); // This is getting complex, let's simplify
            // Correct last week:
            const lastMonday = now.subtract({ days: (now.toDate(getLocalTimeZone()).getDay() || 7) + 6 });
            start = lastMonday.toString();
            end = lastMonday.add({ days: 6 }).toString();
            break;
        case 'thisMonth':
            start = startOfMonth(now).toString();
            end = now.toString();
            break;
        case 'lastMonth':
            const lastMonthDate = now.subtract({ months: 1 });
            start = startOfMonth(lastMonthDate).toString();
            end = endOfMonth(lastMonthDate).toString();
            break;
        case 'thisYear':
            start = startOfYear(now).toString();
            end = now.toString();
            break;
        case 'lastYear':
            const lastYearDate = now.subtract({ years: 1 });
            start = startOfYear(lastYearDate).toString();
            end = endOfYear(lastYearDate).toString();
            break;
    }

    localFilters.value.dateFrom = start;
    localFilters.value.dateTo = end;
};
</script>

<template>
    <Card
        class="bg-white/50 dark:bg-zinc-900/50 border-zinc-200 dark:border-white/5 backdrop-blur-xl shadow-sm overflow-hidden">
        <CardHeader class="border-b border-border pb-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="p-2 rounded-lg bg-muted/50 border border-border">
                        <Filter class="h-4 w-4 text-muted-foreground" />
                    </div>
                    <div>
                        <CardTitle class="text-sm font-bold uppercase tracking-widest text-foreground">{{ t('leads.filters.title', 'Filter & Suche') }}
                        </CardTitle>
                        <p class="text-[10px] font-medium text-muted-foreground mt-0.5">{{ t('leads.filters.description', 'Verfeinern Sie Ihre Lead-Ergebnisse') }}</p>
                    </div>
                    <Badge v-if="hasActiveFilters" variant="secondary"
                        class="ml-2 bg-primary/10 text-primary border-primary/20 text-[10px] font-bold uppercase tracking-wider">
                        {{ t('leads.filters.active', 'Aktiv') }}
                    </Badge>
                </div>
                <Button v-if="hasActiveFilters" variant="ghost" size="sm" @click="clearFilters"
                    class="text-muted-foreground hover:text-foreground h-8">
                    <X class="h-3.5 w-3.5 mr-1.5" />
                    <span class="text-xs font-bold">{{ t('leads.filters.reset', 'Zurücksetzen') }}</span>
                </Button>
            </div>
        </CardHeader>
        <CardContent class="pt-6">
            <div class="space-y-8">
                <!-- Search -->
                <div class="space-y-3">
                    <Label for="search"
                        class="text-[10px] font-bold uppercase tracking-widest text-muted-foreground flex items-center gap-2">
                        <Search class="h-3 w-3" />
                        {{ t('leads.filters.search_label', 'Suche') }}
                    </Label>
                    <div class="relative group">
                        <Input id="search" v-model="localFilters.search" :placeholder="t('leads.filters.search_placeholder', 'Firma, Name, E-Mail, Telefon...')"
                            class="w-full bg-background/50 border-input text-foreground placeholder:text-muted-foreground focus-visible:ring-1 focus-visible:ring-primary h-11" />
                        <div
                            class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none opacity-20 group-hover:opacity-100 transition-opacity">
                            <Search class="h-4 w-4 text-muted-foreground" />
                        </div>
                    </div>
                </div>

                <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-4">
                    <!-- Status -->
                    <div class="space-y-3">
                        <Label for="status"
                            class="text-[10px] font-bold uppercase tracking-widest text-muted-foreground">{{ t('leads.filters.status_label', 'Status') }}</Label>
                        <Select v-model="localFilters.status">
                            <SelectTrigger id="status" class="bg-background/50 border-input text-foreground h-10">
                                <SelectValue :placeholder="t('leads.filters.status_placeholder', 'Alle Status')" />
                            </SelectTrigger>
                            <SelectContent class="bg-popover border-border text-popover-foreground">
                                <SelectItem value="ALL">{{ t('leads.filters.status_placeholder', 'Alle Status') }}</SelectItem>
                                <SelectItem v-for="s in statuses" :key="s.value" :value="s.value">{{ s.label }}</SelectItem>
                            </SelectContent>
                        </Select>
                    </div>

                    <!-- Priority -->
                    <div class="space-y-3">
                        <Label for="priority"
                            class="text-[10px] font-bold uppercase tracking-widest text-muted-foreground">{{ t('leads.filters.priority_label', 'Priorität') }}</Label>
                        <Select v-model="localFilters.priority">
                            <SelectTrigger id="priority" class="bg-background/50 border-input text-foreground h-10">
                                <SelectValue :placeholder="t('leads.filters.priority_placeholder', 'Alle Prioritäten')" />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem value="ALL">{{ t('leads.filters.priority_placeholder', 'Alle Prioritäten') }}</SelectItem>
                                <SelectItem v-for="p in priorities" :key="p.value" :value="p.value">{{ p.label }}</SelectItem>
                            </SelectContent>
                        </Select>
                    </div>
                </div>

                <!-- Admin / Owner Filter -->
                <div v-if="permissions?.can_view_all_leads && users && users.length > 0" class="grid gap-8 md:grid-cols-4 mt-4">
                     <div class="space-y-3">
                        <Label for="owner"
                            class="text-[10px] font-bold uppercase tracking-widest text-muted-foreground">{{ t('leads.filters.owner_label', 'Betreuer') }}</Label>
                        <Select v-model="localFilters.assigned_to_user_id">
                            <SelectTrigger id="owner" class="bg-background/50 border-input text-foreground h-10">
                                <SelectValue :placeholder="t('leads.filters.owner_placeholder', 'Alle Betreuer')" />
                            </SelectTrigger>
                            <SelectContent class="max-h-[200px]">
                                <SelectItem value="ALL">{{ t('leads.filters.owner_placeholder', 'Alle Betreuer') }}</SelectItem>
                                <SelectItem v-for="u in users" :key="u.id" :value="String(u.id)">{{ u.name }}</SelectItem>
                            </SelectContent>
                        </Select>
                    </div>
                </div>

                <!-- Location Row -->
                <div class="grid gap-4 md:grid-cols-3">
                    <div class="space-y-2">
                        <Label for="country"
                            class="flex items-center gap-2 text-[10px] font-bold uppercase tracking-widest text-muted-foreground">
                            <MapPin class="h-3 w-3" />
                            {{ t('leads.filters.country_label', 'Land') }}
                        </Label>
                        <Input id="country" v-model="localFilters.country" :placeholder="t('leads.filters.country_placeholder', 'z.B. DE, AT, CH')" maxlength="2"
                            class="uppercase bg-background/50 border-input text-foreground placeholder:text-muted-foreground focus-visible:ring-1 focus-visible:ring-primary h-10" />
                    </div>
                    <div class="space-y-2">
                        <Label for="region"
                            class="text-[10px] font-bold uppercase tracking-widest text-muted-foreground">{{ t('leads.filters.region_label', 'Region') }}</Label>
                        <Input id="region" v-model="localFilters.region" :placeholder="t('leads.filters.region_placeholder', 'z.B. Deutschland Süd')"
                            class="bg-background/50 border-input text-foreground placeholder:text-muted-foreground focus-visible:ring-1 focus-visible:ring-primary h-10" />
                    </div>
                    <div class="space-y-2">
                        <Label for="state"
                            class="text-[10px] font-bold uppercase tracking-widest text-muted-foreground">{{ t('leads.filters.state_label', 'Bundesland') }}</Label>
                        <Input id="state" v-model="localFilters.state" :placeholder="t('leads.filters.state_placeholder', 'z.B. Bayern, Baden-Württemberg')"
                            class="bg-background/50 border-input text-foreground placeholder:text-muted-foreground focus-visible:ring-1 focus-visible:ring-primary h-10" />
                    </div>
                </div>

                <!-- Date Range -->
                <div class="space-y-4">
                    <Label
                        class="flex items-center gap-2 text-[10px] font-bold uppercase tracking-widest text-muted-foreground">
                        <Calendar class="h-3 w-3" />
                        {{ t('leads.filters.date_range_label', 'Zeitraum (Import-Datum)') }}
                    </Label>

                    <!-- Quick Presets -->
                    <div class="flex flex-wrap gap-2 mb-2">
                        <Button type="button" size="sm" variant="outline" @click="setDatePreset('today')" class="h-7 text-[10px] px-2">
                            Heute
                        </Button>
                        <Button type="button" size="sm" variant="outline" @click="setDatePreset('yesterday')" class="h-7 text-[10px] px-2">
                            Gestern
                        </Button>
                        <Button type="button" size="sm" variant="outline" @click="setDatePreset('last7Days')" class="h-7 text-[10px] px-2">
                            Letzte 7 Tage
                        </Button>
                        <Button type="button" size="sm" variant="outline" @click="setDatePreset('thisMonth')" class="h-7 text-[10px] px-2">
                            Dieser Monat
                        </Button>
                        <Button type="button" size="sm" variant="outline" @click="setDatePreset('lastMonth')" class="h-7 text-[10px] px-2">
                            Letzter Monat
                        </Button>
                        <Button type="button" size="sm" variant="outline" @click="setDatePreset('thisYear')" class="h-7 text-[10px] px-2">
                            Dieses Jahr
                        </Button>
                        <Button type="button" size="sm" variant="outline" @click="setDatePreset('lastYear')" class="h-7 text-[10px] px-2">
                            Letztes Jahr
                        </Button>
                    </div>

                    <div class="grid gap-4 md:grid-cols-2">
                        <div class="space-y-2">
                            <Label for="dateFrom" class="text-[10px] font-bold text-muted-foreground ml-1">
                                {{ t('leads.filters.date_from_label', 'Von') }}
                            </Label>
                            <Input id="dateFrom" v-model="localFilters.dateFrom" type="date"
                                class="bg-background/50 border-input text-foreground placeholder:text-muted-foreground focus-visible:ring-1 focus-visible:ring-primary h-10" />
                        </div>
                        <div class="space-y-2">
                            <Label for="dateTo" class="text-[10px] font-bold text-muted-foreground ml-1">{{ t('leads.filters.date_to_label', 'Bis') }}</Label>
                            <Input id="dateTo" v-model="localFilters.dateTo" type="date"
                                class="bg-background/50 border-input text-foreground placeholder:text-muted-foreground focus-visible:ring-1 focus-visible:ring-primary h-10" />
                        </div>
                    </div>
                </div>

                <!-- Engagement Metrics -->
                <div class="rounded-lg border border-border bg-muted/30 p-4 space-y-4">
                    <div
                        class="flex items-center gap-2 font-bold text-xs uppercase tracking-wider text-muted-foreground">
                        <TrendingUp class="h-4 w-4" />
                        {{ t('leads.filters.engagement_title', 'Engagement-Metriken') }}
                    </div>
                    <div class="grid gap-4 md:grid-cols-2">
                        <div class="space-y-2">
                            <Label for="minClicks"
                                class="text-[10px] font-bold uppercase tracking-widest text-muted-foreground">{{ t('leads.filters.min_clicks', 'Min. Klicks') }}</Label>
                            <Input id="minClicks" v-model.number="localFilters.minClicks" type="number" min="0"
                                placeholder="0"
                                class="bg-background/50 border-input text-foreground placeholder:text-muted-foreground focus-visible:ring-1 focus-visible:ring-primary h-9" />
                        </div>
                        <div class="space-y-2">
                            <Label for="maxClicks"
                                class="text-[10px] font-bold uppercase tracking-widest text-muted-foreground">{{ t('leads.filters.max_clicks', 'Max. Klicks') }}</Label>
                            <Input id="maxClicks" v-model.number="localFilters.maxClicks" type="number" min="0"
                                placeholder="∞"
                                class="bg-background/50 border-input text-foreground placeholder:text-muted-foreground focus-visible:ring-1 focus-visible:ring-primary h-9" />
                        </div>
                        <div class="space-y-2">
                            <Label for="minDuration"
                                class="text-[10px] font-bold uppercase tracking-widest text-muted-foreground">{{ t('leads.filters.min_duration', 'Min. Dauer (Sek)') }}</Label>
                            <Input id="minDuration" v-model.number="localFilters.minDuration" type="number" min="0"
                                placeholder="0"
                                class="bg-background/50 border-input text-foreground placeholder:text-muted-foreground focus-visible:ring-1 focus-visible:ring-primary h-9" />
                        </div>
                        <div class="space-y-2">
                            <Label for="maxDuration"
                                class="text-[10px] font-bold uppercase tracking-widest text-muted-foreground">{{ t('leads.filters.max_duration', 'Max. Dauer (Sek)') }}</Label>
                            <Input id="maxDuration" v-model.number="localFilters.maxDuration" type="number" min="0"
                                placeholder="∞"
                                class="bg-background/50 border-input text-foreground placeholder:text-muted-foreground focus-visible:ring-1 focus-visible:ring-primary h-9" />
                        </div>
                    </div>
                </div>

                <!-- Flags -->
                <div class="rounded-lg border border-border bg-muted/30 p-4 space-y-3">
                    <div
                        class="flex items-center gap-2 font-bold text-xs uppercase tracking-wider text-muted-foreground">
                        <Bell class="h-4 w-4" />
                        {{ t('leads.filters.flags_title', 'Flags') }}
                    </div>
                    <div class="flex flex-wrap gap-4">
                        <div class="flex items-center space-x-2">
                            <Checkbox id="hasReminders" :checked="localFilters.hasReminders === true"
                                @update:checked="localFilters.hasReminders = $event ? true : undefined"
                                class="border-input data-[state=checked]:bg-primary data-[state=checked]:text-primary-foreground" />
                            <Label for="hasReminders"
                                class="text-sm font-medium text-foreground cursor-pointer flex items-center gap-1 hover:text-primary transition-colors">
                                <Bell class="h-3.5 w-3.5" />
                                {{ t('leads.filters.has_reminders', 'Hat Erinnerungen') }}
                            </Label>
                        </div>
                        <div class="flex items-center space-x-2">
                            <Checkbox id="isBlocked" :checked="localFilters.isBlocked === true"
                                @update:checked="localFilters.isBlocked = $event ? true : undefined"
                                class="border-input data-[state=checked]:bg-destructive data-[state=checked]:text-destructive-foreground" />
                            <Label for="isBlocked"
                                class="text-sm font-medium text-foreground cursor-pointer flex items-center gap-1 hover:text-destructive transition-colors">
                                <Ban class="h-3.5 w-3.5" />
                                {{ t('leads.filters.is_blocked', 'Blockiert') }}
                            </Label>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="flex justify-end gap-2 pt-2 border-t border-border">
                    <Button variant="outline" @click="clearFilters">
                        <X class="mr-2 h-4 w-4" />
                        {{ t('leads.filters.reset', 'Zurücksetzen') }}
                    </Button>
                    <Button @click="applyFilters" class="bg-primary text-primary-foreground hover:bg-primary/90">
                        <Filter class="mr-2 h-4 w-4" />
                        {{ t('leads.filters.apply', 'Filter anwenden') }}
                    </Button>
                </div>
            </div>
        </CardContent>
    </Card>
</template>
