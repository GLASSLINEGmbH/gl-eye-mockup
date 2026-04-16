<script setup lang="ts">
import {
    FormControl,
    FormField,
    FormItem,
    FormMessage,
} from '@/shared/components/ui/form';
import {
    Tooltip,
    TooltipContent,
    TooltipProvider,
    TooltipTrigger,
} from '@/shared/components/ui/tooltip';
import { useFormValues } from 'vee-validate';
import { ref, computed } from 'vue';
import { Button } from '@/shared/components/ui/button';
import { Label } from '@/shared/components/ui/label';
import { 
    Banknote, 
    Truck, 
    Settings2, 
    Briefcase, 
    Package, 
    Check 
} from 'lucide-vue-next';
import type { TermsPackage } from '@/TermsPackages/Types';
import type { CustomerFormData } from '../../Composables/useCustomerForm';

interface ReferenceDataType {
    id: number;
    name: string;
}

const props = defineProps<{
    activePackage?: TermsPackage | null;
    paymentTerms?: ReferenceDataType[];
    deliveryTerms?: ReferenceDataType[];
    shippingMethods?: ReferenceDataType[];
}>();

// Form values for summary check
const values = useFormValues<CustomerFormData>();

import { useI18n } from 'vue-i18n';
const { t } = useI18n();

// Get localized names for summary matrix
const getPaymentTermName = (id?: number | null) => {
    if (!id) return props.activePackage?.payment_term_type?.name || t('common.notAvailable');
    return props.paymentTerms?.find(t => Number(t.id) == Number(id))?.name || props.activePackage?.payment_term_type?.name || t('common.notAvailable');
};

const getDeliveryTermName = (id?: number | null) => {
    if (!id) return props.activePackage?.delivery_term_type?.name || t('common.notAvailable');
    return props.deliveryTerms?.find(t => Number(t.id) == Number(id))?.name || props.activePackage?.delivery_term_type?.name || t('common.notAvailable');
};

const getShippingMethodName = (id?: number | null) => {
    if (!id) return props.activePackage?.shipping_method_type?.name || t('common.notAvailable');
    return props.shippingMethods?.find(t => Number(t.id) == Number(id))?.name || props.activePackage?.shipping_method_type?.name || t('common.notAvailable');
};

// Selection editing state
const isPreferencesEditingOverride = ref(false);
const showTermSelections = computed(() => {
    // Force show if we are explicitly editing
    if (isPreferencesEditingOverride.value) return true;
    
    // Show if we are missing any critical selections
    if (!values.value.payment_term_type_id || !values.value.delivery_term_type_id || !values.value.shipping_method_type_id) {
        return true;
    }
    
    return false;
});
</script>

<template>
    <div class="space-y-6">
        <!-- Active Package Card -->
        <div v-if="activePackage" class="rounded-xl border border-zinc-200 dark:border-zinc-800 overflow-hidden bg-white/50 dark:bg-zinc-900/50">
            <!-- Header -->
            <div class="bg-zinc-50/50 dark:bg-zinc-900 p-4 border-b border-zinc-200 dark:border-zinc-800 flex items-center gap-4">
                <div class="h-10 w-10 shrink-0 rounded-xl bg-primary/10 flex items-center justify-center text-primary shadow-sm ring-1 ring-inset ring-primary/20">
                    <Package class="h-5 w-5" />
                </div>
                <div class="flex-1">
                    <h3 class="text-sm font-bold text-foreground">{{ activePackage.name || t('customers.forms.termsPackage') }}</h3>
                    <p class="text-xs text-muted-foreground">{{ showTermSelections ? t('customers.forms.termsPackageHelper') : t('offers.messages.currentActiveTerms') }}</p>
                </div>
                <Button 
                    variant="ghost" 
                    size="sm" 
                    type="button"
                    @click="isPreferencesEditingOverride = !isPreferencesEditingOverride"
                    class="h-8 px-4 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all duration-300"
                    :class="isPreferencesEditingOverride ? 'bg-primary text-primary-foreground shadow-lg shadow-primary/20 scale-105' : 'text-zinc-500 hover:text-primary hover:bg-primary/5 hover:scale-105'"
                >
                    <Settings2 class="mr-2 h-3.5 w-3.5" :class="isPreferencesEditingOverride ? 'animate-spin-slow' : ''" />
                    {{ isPreferencesEditingOverride ? t('common.buttons.confirm') : t('common.edit') }}
                </Button>
            </div>

            <!-- Summary View (2x2 Matrix) -->
            <div v-if="!showTermSelections" class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-5 bg-white/5 dark:bg-zinc-950/20">
                <!-- Payment Term -->
                <div class="flex items-center gap-4 rounded-2xl border border-zinc-200/50 dark:border-white/10 bg-white dark:bg-zinc-900/50 p-4 shadow-sm transition-all duration-300 hover:shadow-lg hover:border-primary/30 group/term">
                    <div class="h-12 w-12 rounded-xl bg-primary/10 flex items-center justify-center text-primary group-hover/term:scale-110 transition-transform duration-300 shadow-sm">
                        <Banknote class="h-6 w-6" />
                    </div>
                    <div class="min-w-0 flex-1">
                        <span class="block text-[10px] font-black uppercase tracking-[0.2em] text-zinc-400 mb-0.5">{{ t('customers.paymentTerms') }}</span>
                        <TooltipProvider>
                            <Tooltip>
                                <TooltipTrigger as-child>
                                    <span class="block text-sm font-black truncate text-foreground">{{ getPaymentTermName(values.payment_term_type_id) }}</span>
                                </TooltipTrigger>
                                <TooltipContent side="bottom" class="font-bold text-xs">{{ getPaymentTermName(values.payment_term_type_id) }}</TooltipContent>
                            </Tooltip>
                        </TooltipProvider>
                    </div>
                </div>

                <!-- Delivery Term -->
                <div class="flex items-center gap-4 rounded-2xl border border-zinc-200/50 dark:border-white/10 bg-white dark:bg-zinc-900/50 p-4 shadow-sm transition-all duration-300 hover:shadow-lg hover:border-primary/30 group/term">
                    <div class="h-12 w-12 rounded-xl bg-primary/10 flex items-center justify-center text-primary group-hover/term:scale-110 transition-transform duration-300 shadow-sm">
                        <Truck class="h-6 w-6" />
                    </div>
                    <div class="min-w-0 flex-1">
                        <span class="block text-[10px] font-black uppercase tracking-[0.2em] text-zinc-400 mb-0.5">{{ t('customers.deliveryTerms') }}</span>
                        <TooltipProvider>
                            <Tooltip>
                                <TooltipTrigger as-child>
                                    <span class="block text-sm font-black truncate text-foreground">{{ getDeliveryTermName(values.delivery_term_type_id) }}</span>
                                </TooltipTrigger>
                                <TooltipContent side="bottom" class="font-bold text-xs">{{ getDeliveryTermName(values.delivery_term_type_id) }}</TooltipContent>
                            </Tooltip>
                        </TooltipProvider>
                    </div>
                </div>

                <!-- Shipping Method -->
                <div class="flex items-center gap-4 rounded-2xl border border-zinc-200/50 dark:border-white/10 bg-white dark:bg-zinc-900/50 p-4 shadow-sm transition-all duration-300 hover:shadow-lg hover:border-primary/30 group/term">
                    <div class="h-12 w-12 rounded-xl bg-primary/10 flex items-center justify-center text-primary group-hover/term:scale-110 transition-transform duration-300 shadow-sm">
                        <Package class="h-6 w-6" />
                    </div>
                    <div class="min-w-0 flex-1">
                        <span class="block text-[10px] font-black uppercase tracking-[0.2em] text-zinc-400 mb-0.5">{{ t('customers.shippingMethod') }}</span>
                        <TooltipProvider>
                            <Tooltip>
                                <TooltipTrigger as-child>
                                    <span class="block text-sm font-black truncate text-foreground">{{ getShippingMethodName(values.shipping_method_type_id) }}</span>
                                </TooltipTrigger>
                                <TooltipContent side="bottom" class="font-bold text-xs">{{ getShippingMethodName(values.shipping_method_type_id) }}</TooltipContent>
                            </Tooltip>
                        </TooltipProvider>
                    </div>
                </div>

            </div>

            <!-- Content Grid (Selection) -->
            <div v-if="showTermSelections" class="p-6 grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-10">
                <!-- Payment Terms -->
                <div v-if="(activePackage.payment_options?.length ?? 0) > 0" class="space-y-3">
                    <Label class="text-xs font-bold uppercase tracking-wider text-muted-foreground flex items-center gap-2">
                        {{ t('customers.paymentTerms') }}
                    </Label>
                    <FormField v-slot="{ componentField }" name="payment_term_type_id">
                        <FormItem>
                            <FormControl>
                                <div class="grid grid-cols-[repeat(auto-fit,minmax(160px,1fr))] gap-3">
                                    <button v-for="option in activePackage.payment_options" :key="option.id" type="button"
                                        @click="componentField['onUpdate:modelValue']?.(option.id)"
                                        class="group/option relative flex items-center gap-3 overflow-hidden rounded-2xl border p-4 text-left transition-all duration-300 hover:scale-[1.02] hover:shadow-xl focus:outline-none focus:ring-2 focus:ring-primary/20 cursor-pointer active:scale-95"
                                        :class="componentField.modelValue === option.id
                                            ? 'border-primary bg-primary/10 shadow-lg shadow-primary/5 ring-1 ring-primary/20'
                                            : 'border-zinc-200/50 dark:border-white/5 bg-white/40 dark:bg-white/[0.02] backdrop-blur-md hover:bg-white/60 dark:hover:bg-white/[0.04]'">
                                        <div class="relative flex h-6 w-6 shrink-0 items-center justify-center rounded-full border-2 transition-all duration-300"
                                            :class="componentField.modelValue === option.id
                                                ? 'border-primary bg-primary text-primary-foreground scale-110'
                                                : 'border-zinc-300/50 dark:border-white/10 group-hover/option:border-primary/50'">
                                            <Check v-if="componentField.modelValue === option.id" class="h-3.5 w-3.5 stroke-[3]" />
                                        </div>
                                        <TooltipProvider>
                                            <Tooltip>
                                                <TooltipTrigger as-child>
                                                    <span class="text-sm font-bold truncate transition-colors"
                                                        :class="componentField.modelValue === option.id ? 'text-primary' : 'text-zinc-700 dark:text-zinc-300'">
                                                        {{ option.name }}
                                                    </span>
                                                </TooltipTrigger>
                                                <TooltipContent elevation="4">
                                                    <p class="text-xs font-bold">{{ option.name }}</p>
                                                </TooltipContent>
                                            </Tooltip>
                                        </TooltipProvider>
                                    </button>
                                </div>
                            </FormControl>
                            <FormMessage />
                        </FormItem>
                    </FormField>
                </div>

                <!-- Delivery Terms -->
                <div v-if="(activePackage.delivery_options?.length ?? 0) > 0" class="space-y-3">
                    <Label class="text-xs font-bold uppercase tracking-wider text-muted-foreground flex items-center gap-2">
                        {{ t('customers.deliveryTerms') }}
                    </Label>
                    <FormField v-slot="{ componentField }" name="delivery_term_type_id">
                        <FormItem>
                            <FormControl>
                                <div class="grid grid-cols-[repeat(auto-fit,minmax(160px,1fr))] gap-3">
                                    <button v-for="option in activePackage.delivery_options" :key="option.id" type="button"
                                        @click="componentField['onUpdate:modelValue']?.(option.id)"
                                        class="group/option relative flex items-center gap-3 overflow-hidden rounded-2xl border p-4 text-left transition-all duration-300 hover:scale-[1.02] hover:shadow-xl focus:outline-none focus:ring-2 focus:ring-primary/20 cursor-pointer active:scale-95"
                                        :class="componentField.modelValue === option.id
                                            ? 'border-primary bg-primary/10 shadow-lg shadow-primary/5 ring-1 ring-primary/20'
                                            : 'border-zinc-200/50 dark:border-white/5 bg-white/40 dark:bg-white/[0.02] backdrop-blur-md hover:bg-white/60 dark:hover:bg-white/[0.04]'">
                                        <div class="relative flex h-6 w-6 shrink-0 items-center justify-center rounded-full border-2 transition-all duration-300"
                                            :class="componentField.modelValue === option.id
                                                ? 'border-primary bg-primary text-primary-foreground scale-110'
                                                : 'border-zinc-300/50 dark:border-white/10 group-hover/option:border-primary/50'">
                                            <Check v-if="componentField.modelValue === option.id" class="h-3.5 w-3.5 stroke-[3]" />
                                        </div>
                                        <TooltipProvider>
                                            <Tooltip>
                                                <TooltipTrigger as-child>
                                                    <span class="text-sm font-bold truncate transition-colors"
                                                        :class="componentField.modelValue === option.id ? 'text-primary' : 'text-zinc-700 dark:text-zinc-300'">
                                                        {{ option.name }}
                                                    </span>
                                                </TooltipTrigger>
                                                <TooltipContent elevation="4">
                                                    <p class="text-xs font-bold">{{ option.name }}</p>
                                                </TooltipContent>
                                            </Tooltip>
                                        </TooltipProvider>
                                    </button>
                                </div>
                            </FormControl>
                            <FormMessage />
                        </FormItem>
                    </FormField>
                </div>

                <!-- Shipping Method -->
                <div v-if="(activePackage.shipping_method_options?.length ?? 0) > 0" class="space-y-3">
                    <Label class="text-xs font-bold uppercase tracking-wider text-muted-foreground flex items-center gap-2">
                        {{ t('customers.shippingMethod') }}
                    </Label>
                    <FormField v-slot="{ componentField }" name="shipping_method_type_id">
                        <FormItem>
                            <FormControl>
                                <div class="grid grid-cols-[repeat(auto-fit,minmax(160px,1fr))] gap-3">
                                    <button v-for="option in activePackage.shipping_method_options" :key="option.id"
                                        type="button" @click="componentField['onUpdate:modelValue']?.(option.id)"
                                        class="group/option relative flex items-center gap-3 overflow-hidden rounded-2xl border p-4 text-left transition-all duration-300 hover:scale-[1.02] hover:shadow-xl focus:outline-none focus:ring-2 focus:ring-primary/20 cursor-pointer active:scale-95"
                                        :class="componentField.modelValue === option.id
                                            ? 'border-primary bg-primary/10 shadow-lg shadow-primary/5 ring-1 ring-primary/20'
                                            : 'border-zinc-200/50 dark:border-white/5 bg-white/40 dark:bg-white/[0.02] backdrop-blur-md hover:bg-white/60 dark:hover:bg-white/[0.04]'">
                                        <div class="relative flex h-6 w-6 shrink-0 items-center justify-center rounded-full border-2 transition-all duration-300"
                                            :class="componentField.modelValue === option.id
                                                ? 'border-primary bg-primary text-primary-foreground scale-110'
                                                : 'border-zinc-300/50 dark:border-white/10 group-hover/option:border-primary/50'">
                                            <Check v-if="componentField.modelValue === option.id" class="h-3.5 w-3.5 stroke-[3]" />
                                        </div>
                                        <TooltipProvider>
                                            <Tooltip>
                                                <TooltipTrigger as-child>
                                                    <span class="text-sm font-bold truncate transition-colors"
                                                        :class="componentField.modelValue === option.id ? 'text-primary' : 'text-zinc-700 dark:text-zinc-300'">
                                                        {{ option.name }}
                                                    </span>
                                                </TooltipTrigger>
                                                <TooltipContent elevation="4">
                                                    <p class="text-xs font-bold">{{ option.name }}</p>
                                                </TooltipContent>
                                            </Tooltip>
                                        </TooltipProvider>
                                    </button>
                                </div>
                            </FormControl>
                            <FormMessage />
                        </FormItem>
                    </FormField>
                </div>

            </div>
        </div>
    </div>
</template>

<style scoped>
.animate-spin-slow {
    animation: spin 3s linear infinite;
}

@keyframes spin {
    from {
        transform: rotate(0deg);
    }
    to {
        transform: rotate(360deg);
    }
}
</style>
