<script setup lang="ts">
import { computed } from 'vue';
import { useI18n } from 'vue-i18n';
import { Button } from '@/shared/components/ui/button';
import { Badge } from '@/shared/components/ui/badge';
import { Textarea } from '@/shared/components/ui/textarea';
import { Skeleton } from '@/shared/components/ui/skeleton';
import { CheckCircle2, Clock, User, Phone, Mail, MapPin, ClipboardList, Save, Globe } from 'lucide-vue-next';
import { formatDateTime } from '@/shared/lib/formatters';

const { t } = useI18n();

const props = defineProps<{
    point: any;
    isLoading: boolean;
    isSaving: boolean;
    notes: string;
}>();

const emit = defineEmits(['update:notes', 'save']);

const localNotes = computed({
    get: () => props.notes,
    set: (val) => emit('update:notes', val)
});

const hasContactInfo = computed(() => {
    const p = props.point;
    return !!(p?.name || p?.email || p?.phone || p?.website);
});

const hasAddress = computed(() => {
    const p = props.point;
    return !!(p?.street || p?.city || p?.postalCode || p?.countryName);
});

const formatDate = (dateString: string | undefined) => {
    if (!dateString) return t('maps.status.never') || 'Never';
    return formatDateTime(dateString);
};
</script>

<template>
    <div v-if="isLoading && !point?.name && !point?.company" class="grid grid-cols-2 gap-6">
        <Skeleton class="h-40 w-full rounded-2xl bg-white/5" />
        <Skeleton class="h-40 w-full rounded-2xl bg-white/5" />
        <Skeleton class="h-32 col-span-2 w-full rounded-2xl bg-white/5" />
    </div>
    <div v-else class="space-y-5">
        <!-- Revenue Status Badges -->
        <div v-if="point?.colors && point.colors.length > 0"
            class="flex flex-wrap gap-2 animate-in fade-in duration-700 mt-1">
            <template v-for="color in point.colors" :key="color">
                <Badge variant="outline" :class="[
                    'rounded-full px-3 py-0.5 text-[9px] font-black uppercase tracking-widest border border-white/10 transition-all duration-300 hover:scale-105',
                    color === 'red' ? 'bg-red-500/10 text-red-500 border-red-500/20 shadow-[0_0_15px_-5px_rgba(239,68,68,0.3)]' : '',
                    color === 'blue' ? 'bg-blue-500/10 text-blue-500 border-blue-500/20 shadow-[0_0_15px_-5px_rgba(59,130,246,0.3)]' : '',
                    color === 'green' ? 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20 shadow-[0_0_15px_-5px_rgba(52,211,153,0.3)]' : '',
                    color === 'yellow' ? 'bg-yellow-500/10 text-yellow-400 border-yellow-500/20 shadow-[0_0_15px_-5px_rgba(250,204,21,0.3)]' : '',
                    color === 'orange' ? 'bg-orange-500/10 text-orange-400 border-orange-500/20 shadow-[0_0_15px_-5px_rgba(251,146,60,0.3)]' : '',
                ]">
                    {{ t(`maps.revenue.${color}`) }}
                </Badge>
            </template>
        </div>
        <!-- Visit Status Banner Card -->
        <div v-if="point?.mapVisited"
            class="group p-5 rounded-2xl bg-emerald-500/5 border border-emerald-500/10 hover:border-emerald-500/30 transition-all duration-500 shadow-xl overflow-hidden relative">
            <div class="absolute -right-12 -top-12 h-40 w-40 bg-emerald-500/5 blur-3xl rounded-full" />
            <div class="relative flex items-center justify-between">
                <div class="flex items-center gap-5">
                    <div
                        class="h-12 w-12 rounded-2xl bg-emerald-500/10 border border-emerald-500/20 flex items-center justify-center shadow-inner group-hover:scale-110 transition-transform duration-500">
                        <CheckCircle2 class="h-6 w-6 text-emerald-400" />
                    </div>
                    <div>
                        <h4 class="text-[10px] font-black uppercase tracking-[0.2em] text-emerald-500 mb-1">
                            {{ t('maps.status.visit_intel_verified') }}</h4>
                        <p class="text-sm font-bold text-white/90">{{ t('maps.status.formally_visited') }}</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="text-[9px] font-black uppercase tracking-widest text-zinc-500 mb-1">
                        {{ t('maps.status.last_visit') }}</p>
                    <p class="text-sm font-black text-white/95 tabular-nums">
                        {{ formatDate(point.mapLastVisitedAt) }}</p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Contact Card -->
            <div
                class="group h-full p-5 rounded-2xl bg-gradient-to-br from-white/10 to-transparent border border-white/10 hover:border-primary/30 transition-all duration-500 shadow-xl">
                <h4
                    class="text-[10px] font-black uppercase tracking-[0.2em] text-zinc-500 flex items-center gap-2 mb-5">
                    <div class="h-1.5 w-1.5 rounded-full bg-primary shadow-[0_0_8px_rgba(var(--primary),0.5)]">
                    </div>
                    {{ t('maps.contact.primary_contact') }}
                </h4>
                <div class="space-y-4">
                    <template v-if="hasContactInfo">
                        <div v-if="point?.name" class="flex items-center gap-3">
                            <div
                                class="h-9 w-9 shrink-0 rounded-xl bg-zinc-900 border border-white/5 flex items-center justify-center text-zinc-400">
                                <User class="h-4 w-4" />
                            </div>
                            <div class="flex flex-col">
                                <span class="text-[10px] uppercase tracking-wider text-zinc-600 font-bold mb-0.5">{{
                                    t('maps.contact.name') }}</span>
                                <span class="text-sm font-semibold text-white/90">{{ point.name
                                }}</span>
                            </div>
                        </div>
                        <div v-if="point?.phone" class="flex items-center gap-3">
                            <div
                                class="h-9 w-9 shrink-0 rounded-xl bg-zinc-900 border border-white/5 flex items-center justify-center text-zinc-400">
                                <Phone class="h-4 w-4" />
                            </div>
                            <div class="flex flex-col">
                                <span class="text-[10px] uppercase tracking-wider text-zinc-600 font-bold mb-0.5">{{
                                    t('maps.contact.phone') }}</span>
                                <span class="text-sm font-semibold text-white/90">{{
                                    point.phone }}</span>
                            </div>
                        </div>
                        <div v-if="point?.email" class="flex items-center gap-3">
                            <div
                                class="h-9 w-9 shrink-0 rounded-xl bg-zinc-900 border border-white/5 flex items-center justify-center text-zinc-400">
                                <Mail class="h-4 w-4" />
                            </div>
                            <div class="flex flex-col min-w-0">
                                <span class="text-[10px] uppercase tracking-wider text-zinc-600 font-bold mb-0.5">{{
                                    t('maps.contact.email') }}</span>
                                <a :href="`mailto:${point.email}`"
                                    class="text-sm font-semibold text-white/90 hover:text-primary transition-colors truncate">
                                    {{ point.email }}
                                </a>
                            </div>
                        </div>
                        <div v-if="point?.website" class="flex items-center gap-3">
                            <div
                                class="h-9 w-9 shrink-0 rounded-xl bg-zinc-900 border border-white/5 flex items-center justify-center text-zinc-400">
                                <Globe class="h-4 w-4" />
                            </div>
                            <div class="flex flex-col min-w-0">
                                <span class="text-[10px] uppercase tracking-wider text-zinc-600 font-bold mb-0.5">Webseite</span>
                                <a :href="point.website" target="_blank" rel="noopener noreferrer"
                                    class="text-sm font-semibold text-white/90 hover:text-primary transition-colors truncate">
                                    {{ point.website.replace(/^https?:\/\//, '').replace(/\/$/, '') }}
                                </a>
                            </div>
                        </div>
                    </template>
                    <div v-else class="py-4 text-center">
                        <p class="text-xs text-zinc-500 italic">{{ t('maps.contact.no_contact_details') }}</p>
                    </div>
                </div>
            </div>

            <!-- Location Card -->
            <div
                class="group h-full p-5 rounded-2xl bg-gradient-to-br from-white/10 to-transparent border border-white/10 hover:border-primary/30 transition-all duration-500 shadow-xl">
                <h4
                    class="text-[10px] font-black uppercase tracking-[0.2em] text-zinc-500 flex items-center gap-2 mb-5">
                    <div class="h-1.5 w-1.5 rounded-full bg-primary shadow-[0_0_8px_rgba(var(--primary),0.5)]">
                    </div>
                    {{ t('maps.address.office_address') }}
                </h4>
                <div class="space-y-5">
                    <template v-if="hasAddress">
                        <div class="flex gap-5">
                            <div
                                class="h-12 w-12 shrink-0 rounded-2xl bg-zinc-900 border border-white/5 flex items-center justify-center shadow-inner group-hover:scale-110 transition-transform duration-500">
                                <MapPin class="h-5 w-5 text-primary" />
                            </div>
                            <div class="space-y-1.5">
                                <p v-if="point?.street" class="text-sm font-bold text-white/90 leading-tight">{{
                                    point.street }}</p>
                                <p v-if="point?.postalCode || point?.city" class="text-xs text-zinc-400 font-medium">
                                    {{ point?.postalCode }} {{ point?.city }}
                                </p>
                                <div v-if="point?.countryName"
                                    class="inline-flex mt-2 px-2 py-0.5 rounded bg-white/5 border border-white/5 text-[9px] font-black uppercase tracking-widest text-zinc-500">
                                    {{ point.countryName }}
                                </div>
                            </div>
                        </div>
                    </template>
                    <div v-else class="py-4 text-center">
                        <p class="text-xs text-zinc-500 italic">{{ t('maps.address.no_address_details') }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Notes Section -->
        <div class="relative overflow-hidden p-6 rounded-3xl bg-zinc-900/50 border border-white/5 group shadow-2xl">
            <div
                class="absolute -right-12 -top-12 h-40 w-40 bg-primary/5 blur-3xl rounded-full group-hover:bg-primary/10 transition-colors duration-700" />
            <div class="relative space-y-4">
                <div class="flex items-center justify-between">
                    <h4 class="text-[10px] font-black uppercase tracking-[0.2em] text-zinc-500 flex items-center gap-2">
                        <ClipboardList class="h-3.5 w-3.5 mr-1" />
                        {{ t('maps.notes.internal_map_notes') }}
                    </h4>
                    <div class="flex items-center gap-2">
                        <!-- Manual save only -->
                    </div>
                </div>
                <div class="relative">
                    <Textarea id="map-notes" v-model="localNotes" :placeholder="t('maps.notes.placeholder')"
                        class="min-h-[120px] bg-transparent border-0 ring-0 focus-visible:ring-0 p-2 text-sm leading-relaxed text-zinc-300 placeholder:text-zinc-700 resize-none transition-all" />
                    <div class="flex justify-end mt-4">
                        <Button size="sm"
                            class="h-8 px-4 rounded-xl bg-primary/20 text-primary border border-primary/20 hover:bg-primary hover:text-primary-foreground shadow-lg shadow-primary/5 transition-all duration-300"
                            @click="emit('save')" :disabled="isSaving || isLoading">
                            <Save class="h-3.5 w-3.5 mr-2" />
                            <span class="text-[10px] uppercase font-black tracking-widest">{{
                                isSaving ? t('maps.notes.saving') : t('maps.notes.save_notes') }}</span>
                        </Button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
