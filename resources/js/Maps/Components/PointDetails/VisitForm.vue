<script setup lang="ts">
import { watch, ref } from 'vue';
import { useI18n } from 'vue-i18n';
import { 
    Calendar as CalendarIcon, 
    Search, 
    Plus, 
    CheckCircle2, 
    Box, 
    BookOpen, 
    Megaphone, 
    ShoppingBag, 
    LayoutGrid 
} from 'lucide-vue-next';
import { Input } from '@/shared/components/ui/input';
import { Button } from '@/shared/components/ui/button';
import { Checkbox } from '@/shared/components/ui/checkbox';
import { Textarea } from '@/shared/components/ui/textarea';
import {
    FormControl,
    FormField,
    FormItem,
    FormLabel,
    FormMessage,
} from '@/shared/components/ui/form';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/shared/components/ui/select';
import {
    Popover,
    PopoverContent,
    PopoverTrigger,
} from '@/shared/components/ui/popover';
import {
    Command,
    CommandEmpty,
    CommandGroup,
    CommandInput,
    CommandItem,
    CommandList,
} from '@/shared/components/ui/command';
import { cn } from '@/shared/lib/utils';
import { toast } from 'vue-sonner';

const { t } = useI18n();

const props = defineProps<{
    modelValue: any; // Form values from useVisitForm
    errors: any;
    industries?: any[];
    users?: any[];
    setFieldValue: (field: any, value: any) => void;
    visit?: any; // The original visit data for edit mode
}>();

const emit = defineEmits(['submit']);

// Watch for visit changes (edit mode)
watch(() => props.visit, (newVisit) => {
    if (newVisit) {
        const protocolValue = newVisit.protocol ?? '';
        props.setFieldValue('protocol', protocolValue);
        
        // Ensure other fields are synced if needed
        props.setFieldValue('type', newVisit.type || (newVisit as any).visit_type || 'other');
        props.setFieldValue('visited_at', newVisit.visited_at ? newVisit.visited_at.slice(0, 16) : '');
        props.setFieldValue('visited_until', newVisit.visited_until ? newVisit.visited_until.slice(0, 16) : (newVisit.visited_at ? newVisit.visited_at.slice(0, 16) : ''));
        props.setFieldValue('external_participants', newVisit.external_participants || '');
        props.setFieldValue('participants', newVisit.participants || []);
        props.setFieldValue('industry_id', newVisit.industry_id || null);
        props.setFieldValue('box_given', !!newVisit.box_given);
        props.setFieldValue('box_types', newVisit.box_types || []);
    }
}, { immediate: true });

const VISIT_TYPES = ['email', 'telephone', 'on_site_visit', 'online_meeting', 'other'] as const;
const BOX_TYPES = ['sample', 'catalog', 'marketing', 'product', 'other'] as const;

const getBoxIcon = (type: string) => {
    switch (type) {
        case 'sample': return Box;
        case 'catalog': return BookOpen;
        case 'marketing': return Megaphone;
        case 'product': return ShoppingBag;
        default: return LayoutGrid;
    }
};

const handleDatePickerClick = (e: MouseEvent) => {
    const inputEl = (e.currentTarget as HTMLElement).querySelector('input');
    if (inputEl && typeof inputEl.showPicker === 'function') {
        try {
            inputEl.showPicker();
        } catch (error) {
            // Browser might not support showPicker or it's already open
        }
    }
};
</script>

<template>
    <form @submit.prevent="emit('submit')" class="space-y-8 py-10 px-10 max-w-2xl mx-auto w-full">
        <div class="grid grid-cols-2 gap-x-8 gap-y-6">
            <!-- Left Column: Core Details -->
            <div class="space-y-6">
                <!-- Visit Type -->
                <FormField v-slot="{ componentField }" name="type">
                    <FormItem class="space-y-3">
                        <FormLabel class="text-[10px] font-black uppercase tracking-[0.2em] text-zinc-500 flex items-center gap-2">
                            <div class="h-1 w-1 rounded-full bg-primary/50"></div>
                            {{ t('maps.visit.interaction_type') }}
                        </FormLabel>
                        <Select v-bind="componentField">
                            <FormControl>
                                <SelectTrigger class="h-12 rounded-xl border-white/5 bg-white/5 hover:bg-white/10 transition-all duration-300">
                                    <SelectValue :placeholder="t('maps.visit.interaction_placeholder')" />
                                </SelectTrigger>
                            </FormControl>
                            <SelectContent class="rounded-xl bg-zinc-900 border-white/10 backdrop-blur-xl">
                                <SelectItem v-for="type in VISIT_TYPES" :key="type" :value="type" class="py-2.5">
                                    {{ t(`maps.visit.types.${type}`) }}
                                </SelectItem>
                            </SelectContent>
                        </Select>
                        <FormMessage />
                    </FormItem>
                </FormField>

                <!-- Industry Selector -->
                <FormField v-slot="{ value, handleChange }" name="industry_id">
                    <FormItem class="space-y-3">
                        <FormLabel class="text-[10px] font-black uppercase tracking-[0.2em] text-zinc-500 flex items-center gap-2">
                            <div class="h-1 w-1 rounded-full bg-primary/50"></div>
                            {{ t('maps.visit.branche') }}
                        </FormLabel>
                        <Popover>
                            <PopoverTrigger as-child>
                                <FormControl>
                                    <Button variant="outline" role="combobox"
                                        class="h-12 w-full justify-between rounded-xl border-white/5 bg-white/5 text-left font-normal hover:bg-white/10 transition-all duration-300">
                                        <span class="truncate">
                                            {{ value ? (industries?.find(i => i.id === value)?.name || t('maps.visit.branche_placeholder')) : t('maps.visit.branche_placeholder') }}
                                        </span>
                                        <Search class="ml-2 h-4 w-4 shrink-0 opacity-50" />
                                    </Button>
                                </FormControl>
                            </PopoverTrigger>
                            <PopoverContent class="p-0 w-[var(--radix-popover-trigger-width)]" align="start">
                                <Command>
                                    <CommandInput :placeholder="t('maps.visit.search_branche')" />
                                    <CommandList>
                                        <CommandEmpty>{{ t('common.no_results') }}</CommandEmpty>
                                        <CommandGroup>
                                            <CommandItem v-for="industry in industries" :key="industry.id"
                                                :value="industry.name" @select="() => handleChange(industry.id)">
                                                <CheckCircle2 :class="cn('mr-2 h-4 w-4', value === industry.id ? 'opacity-100' : 'opacity-0')" />
                                                {{ industry.name }}
                                            </CommandItem>
                                        </CommandGroup>
                                    </CommandList>
                                </Command>
                            </PopoverContent>
                        </Popover>
                        <FormMessage />
                    </FormItem>
                </FormField>
            </div>

            <!-- Right Column: Temporal Details & Participants -->
            <div class="space-y-6">
                <!-- From Date & Time -->
                <FormField v-slot="{ componentField }" name="visited_at">
                    <FormItem class="space-y-3">
                        <FormLabel class="text-[10px] font-black uppercase tracking-[0.2em] text-zinc-500 flex items-center gap-2">
                            <div class="h-1 w-1 rounded-full bg-primary/50"></div>
                            {{ t('maps.visit.from') }}
                        </FormLabel>
                        <div class="relative group" @click="handleDatePickerClick">
                            <CalendarIcon class="absolute left-4 top-1/2 -translate-y-1/2 h-4 w-4 text-primary pointer-events-none transition-colors group-focus-within:text-white" />
                            <FormControl>
                                <Input 
                                    type="datetime-local" 
                                    v-bind="componentField"
                                    class="h-12 rounded-xl border-white/5 bg-white/5 pl-12 focus:ring-primary/20 cursor-pointer [color-scheme:dark] transition-all duration-300" 
                                />
                            </FormControl>
                        </div>
                        <FormMessage />
                    </FormItem>
                </FormField>

                <!-- To Date & Time -->
                <FormField v-slot="{ componentField }" name="visited_until">
                    <FormItem class="space-y-3">
                        <FormLabel class="text-[10px] font-black uppercase tracking-[0.2em] text-zinc-500 flex items-center gap-2">
                            <div class="h-1 w-1 rounded-full bg-primary/50"></div>
                            {{ t('maps.visit.to') }}
                        </FormLabel>
                        <div class="relative group" @click="handleDatePickerClick">
                            <CalendarIcon class="absolute left-4 top-1/2 -translate-y-1/2 h-4 w-4 text-primary pointer-events-none transition-colors group-focus-within:text-white" />
                            <FormControl>
                                <Input 
                                    type="datetime-local" 
                                    v-bind="componentField"
                                    class="h-12 rounded-xl border-white/5 bg-white/5 pl-12 focus:ring-primary/20 cursor-pointer [color-scheme:dark] transition-all duration-300" 
                                />
                            </FormControl>
                        </div>
                        <FormMessage />
                    </FormItem>
                </FormField>

                <!-- Internal Participants -->
                <FormField v-slot="{ value, handleChange }" name="participants">
                    <FormItem class="space-y-3">
                        <FormLabel class="text-[10px] font-black uppercase tracking-[0.2em] text-zinc-500 flex items-center gap-2">
                            <div class="h-1 w-1 rounded-full bg-primary/50"></div>
                            {{ t('maps.visit.participants') }}
                        </FormLabel>
                        <Popover>
                            <PopoverTrigger as-child>
                                <FormControl>
                                    <Button variant="outline" role="combobox"
                                        class="h-12 w-full justify-between rounded-xl border-white/5 bg-white/5 text-left font-normal hover:bg-white/10 transition-all duration-300">
                                        <span class="truncate">
                                            {{ value && value.length > 0 
                                                ? value.map((id: number) => users?.find(u => u.id === id)?.name).filter(Boolean).join(', ')
                                                : t('maps.visit.participants_placeholder') 
                                            }}
                                        </span>
                                        <Plus class="ml-2 h-4 w-4 shrink-0 opacity-50" />
                                    </Button>
                                </FormControl>
                            </PopoverTrigger>
                            <PopoverContent class="p-0 w-[400px]" align="start">
                                <Command>
                                    <CommandInput :placeholder="t('maps.visit.search_participants')" />
                                    <CommandList>
                                        <CommandEmpty>{{ t('common.no_results') }}</CommandEmpty>
                                        <CommandGroup>
                                            <CommandItem v-for="user in users" :key="user.id"
                                                :value="user.name" @select="() => {
                                                    const current = value || [];
                                                    const newValue = current.includes(user.id)
                                                        ? current.filter((id: number) => id !== user.id)
                                                        : [...current, user.id];
                                                    if (newValue.length <= 5) handleChange(newValue);
                                                    else toast.error(t('maps.visit.max_participants_reached'));
                                                }">
                                                <CheckCircle2 :class="cn('mr-2 h-4 w-4', (value || []).includes(user.id) ? 'opacity-100' : 'opacity-0')" />
                                                {{ user.name }}
                                            </CommandItem>
                                        </CommandGroup>
                                    </CommandList>
                                </Command>
                            </PopoverContent>
                        </Popover>
                        <FormMessage />
                    </FormItem>
                </FormField>
            </div>
        </div>

        <!-- Protocol -->
        <FormField v-slot="{ componentField }" name="protocol">
            <FormItem class="space-y-3">
                <FormLabel class="text-[10px] font-black uppercase tracking-[0.2em] text-zinc-500 flex items-center gap-2">
                    <div class="h-1 w-1 rounded-full bg-primary/50"></div>
                    {{ t('maps.visit.protocol') }}
                </FormLabel>
                <FormControl>
                    <Textarea 
                        v-bind="componentField"
                        :placeholder="t('maps.visit.protocol_placeholder')" 
                        rows="5"
                        class="rounded-2xl border-white/5 bg-white/5 focus:ring-primary/20 resize-none p-4 leading-relaxed transition-all duration-300 min-h-[120px]" 
                    />
                </FormControl>
                <FormMessage />
            </FormItem>
        </FormField>

        <!-- External Participants -->
        <FormField v-slot="{ componentField }" name="external_participants">
            <FormItem class="space-y-3">
                <FormLabel class="text-[10px] font-black uppercase tracking-[0.2em] text-zinc-500 flex items-center gap-2">
                    <div class="h-1 w-1 rounded-full bg-primary/50"></div>
                    {{ t('maps.visit.external_participants') }}
                </FormLabel>
                <FormControl>
                    <Input v-bind="componentField" :placeholder="t('maps.visit.external_participants_placeholder')"
                        class="h-12 rounded-xl border-white/5 bg-white/5 focus:ring-primary/20 transition-all duration-300" />
                </FormControl>
                <FormMessage />
            </FormItem>
        </FormField>

        <!-- Box Selection -->
        <div class="space-y-4 p-6 rounded-2xl bg-white/5 border border-white/5 group shadow-inner transition-colors hover:bg-white/5">
            <FormField v-slot="{ value, handleChange }" name="box_given">
                <FormItem class="flex flex-row items-center space-x-4 space-y-0">
                    <FormControl>
                        <Checkbox 
                            :model-value="value" 
                            @update:model-value="(v) => { 
                                handleChange(v); 
                                if(!v) props.setFieldValue('box_types', []); 
                            }"
                            class="h-6 w-6 rounded-lg border-white/10 data-[state=checked]:bg-primary" 
                        />
                    </FormControl>
                    <div class="flex flex-col gap-1">
                        <FormLabel class="text-base font-bold cursor-pointer text-white/90">
                            {{ t('maps.visit.asset_delivered') }}
                        </FormLabel>
                        <span class="text-[10px] font-medium uppercase tracking-wide text-zinc-500">
                            {{ t('maps.visit.asset_description') }}
                        </span>
                    </div>
                </FormItem>
            </FormField>

            <div v-if="modelValue.box_given" class="pl-0 pt-4 animate-in fade-in slide-in-from-top-2 duration-300">
                <FormField v-slot="{ value, handleChange }" name="box_types">
                    <FormItem>
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                            <div v-for="type in BOX_TYPES" 
                                 :key="type"
                                 @click="() => {
                                     const current = value || [];
                                     const newValue = current.includes(type)
                                         ? current.filter((t: string) => t !== type)
                                         : [...current, type];
                                     handleChange(newValue);
                                 }"
                                 class="cursor-pointer rounded-xl border p-3 flex flex-col items-center justify-center gap-2 transition-all duration-200 relative"
                                 :class="(value || []).includes(type)
                                    ? 'bg-primary/20 border-primary/50 text-white shadow-[0_0_15px_-5px_rgba(var(--primary),0.3)]' 
                                    : 'bg-zinc-900/50 border-white/5 text-zinc-400 hover:bg-white/5 hover:border-white/10'">
                                
                                <component :is="getBoxIcon(type)" class="h-5 w-5" :class="(value || []).includes(type) ? 'text-primary' : 'opacity-70'" />

                                <span class="text-[10px] font-bold uppercase tracking-wide text-center leading-tight">
                                    {{ t(`maps.visit.box_types.${type}`) }}
                                </span>
                                
                                <CheckCircle2 v-if="(value || []).includes(type)" class="h-4 w-4 text-primary absolute top-2 right-2" />
                            </div>
                        </div>
                        <FormMessage />
                    </FormItem>
                </FormField>
            </div>
        </div>
    </form>
</template>
