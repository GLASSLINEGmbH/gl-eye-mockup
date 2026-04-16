<script setup lang="ts">
import { ref, computed, watchEffect, watch, onMounted } from 'vue';
import { customerApi } from '@/shared/services/api';
import {
    Search,
    UserPlus,
    Building2,
    User,
    Mail,
    Phone,
    MapPin,
    Globe,
    CreditCard,
    Check,
    ChevronsUpDown,
    ArrowRight,
    FileText,
    AlertCircle,
    Package,
    Briefcase,
    Banknote,
    Truck,
    Settings2,
} from 'lucide-vue-next';
import { useI18n } from 'vue-i18n';
import { Button } from '@/shared/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle, CardDescription } from '@/shared/components/ui/card';
import {
    Command,
    CommandEmpty,
    CommandGroup,
    CommandInput,
    CommandItem,
    CommandList,
    CommandSeparator,
} from '@/shared/components/ui/command';
import { ScrollArea } from '@/shared/components/ui/scroll-area';
import {
    Popover,
    PopoverContent,
    PopoverTrigger,
} from '@/shared/components/ui/popover';
import { Textarea } from '@/shared/components/ui/textarea';
import { Badge } from '@/shared/components/ui/badge';
import { Label } from '@/shared/components/ui/label';
import {
    Tooltip,
    TooltipContent,
    TooltipProvider,
    TooltipTrigger,
} from '@/shared/components/ui/tooltip';
import type { Customer } from '../Types';

const { t } = useI18n();
const open = ref(false);
const isCreateDialogOpen = ref(false);
const isEditDialogOpen = ref(false);
const createDialogKey = ref(0);
const searchQuery = ref('');
const searchResults = ref<Customer[]>([]);
const suggestedCustomers = ref<Customer[]>([]);
const isSearching = ref(false);
const searchDebounceTimer = ref<ReturnType<typeof setTimeout> | null>(null);

const props = defineProps<{
    customers: Customer[];
    modelValue: number | null;
    customerTypes: any[];
    industries: any[];
    countries: any[];
    paymentTerms: any[];
    deliveryTerms: any[];
    shippingMethods: any[];
    termsPackages?: any[];
    workspaceCountryId?: number;
    termsPackageId?: number | null;
    paymentTermTypeId?: number | null;
    deliveryTermTypeId?: number | null;
    shippingMethodTypeId?: number | null;
    notes?: string | null;
}>();

import CreateCustomerDialog from '@/Customers/Components/CreateCustomerDialog.vue';
import EditCustomerDialog from '@/Customers/Components/EditCustomerDialog.vue';
import { Pencil } from 'lucide-vue-next';
import { router } from '@inertiajs/vue3';

const emit = defineEmits<{
    (e: 'update:modelValue', value: number | null): void;
    (e: 'update:termsPackageId', value: number | null): void;
    (e: 'update:paymentTermTypeId', value: number | null): void;
    (e: 'update:deliveryTermTypeId', value: number | null): void;
    (e: 'update:shippingMethodTypeId', value: number | null): void;
    (e: 'update:notes', value: string | null): void;
    (e: 'select', customer: Customer): void;
}>();

const selectedCustomer = ref<Customer | null>(null);

// Computed: Use search results if searching, otherwise use prop customers
// Computed: Use search results if searching, otherwise use suggested customers
const displayedCustomers = computed(() => {
    // If searching (>= 2 chars), show search results
    if (searchQuery.value.trim().length >= 2) {
        return searchResults.value;
    }
    // If not searching (empty), show suggestions
    if (searchQuery.value.trim().length === 0) {
        return suggestedCustomers.value;
    }
    // If 1 char, show nothing (waiting for more input)
    return [];
});

// Watch search query and perform debounced API search
watch(searchQuery, (newQuery) => {
    // Clear previous timer
    if (searchDebounceTimer.value) {
        clearTimeout(searchDebounceTimer.value);
    }

    const trimmedQuery = newQuery.trim();

    // Require minimum 2 characters
    if (trimmedQuery.length < 2) {
        searchResults.value = [];
        isSearching.value = false;
        return;
    }

    // Debounce: wait 300ms before searching
    isSearching.value = true;
    searchDebounceTimer.value = setTimeout(async () => {
        try {
            const data = await customerApi.search(trimmedQuery);
            searchResults.value = data.data || [];
        } catch (error) {
            console.error('Customer search failed:', error);
            searchResults.value = [];
        } finally {
            isSearching.value = false;
        }
    }, 300);
});

// Load suggested customers on mount
onMounted(async () => {
    try {
        // Don't set isSearching here to avoid "Searching..." flicker for suggestions
        // Sending empty query to get suggestions
        const data = await customerApi.search('');
        suggestedCustomers.value = data.data || [];
    } catch (error) {
        console.error('Failed to load suggested customers:', error);
    }
});

// Increment key when create dialog opens to force fresh instance
watch(isCreateDialogOpen, (isOpen) => {
    if (isOpen) {
        createDialogKey.value++;
    }
});

// Watch for changes in modelValue (external selection or initialization)
watch(() => props.modelValue, async (newId) => {
    if (!newId) {
        selectedCustomer.value = null;
        return;
    }

    // Only fetch from the props list if we don't already have this customer
    // or if the ID has actually changed. This prevents overwriting "fresh" 
    // data received from API calls (handleUpdated/handleCreated) with 
    // potentially stale data from the props.customers list.
    if (!selectedCustomer.value || selectedCustomer.value.id !== newId) {
        const found = props.customers.find(c => c.id === newId);
        if (found) {
            // Transform IDs to strings for Select components
            selectedCustomer.value = {
                ...found,
                customer_type_id: found.customer_type_id ? String(found.customer_type_id) : null,
                industry_id: found.industry_id ? String(found.industry_id) : null,
            };
        } else {
            // Customer not in the list - fetch from API
            try {
                const response = await customerApi.getById(newId);
                if (response) {
                    // Transform IDs to strings for Select components
                    selectedCustomer.value = {
                        ...response,
                        customer_type_id: response.customer_type_id ? String(response.customer_type_id) : null,
                        industry_id: response.industry_id ? String(response.industry_id) : null,
                    };
                }
            } catch (error) {
                console.error('Failed to fetch customer:', error);
            }
        }
    }
}, { immediate: true });

// Also sync if the customers list itself finally updates with our new data
watch(() => props.customers, (newList) => {
    if (props.modelValue && newList) {
        const updated = newList.find(c => c.id === props.modelValue);
        // We only overwrite if we don't have the data yet, or if we want to sync 
        // after an Inertia refresh, but we do it carefully.
        if (updated && !selectedCustomer.value) {
            selectedCustomer.value = {
                ...updated,
                customer_type_id: updated.customer_type_id ? String(updated.customer_type_id) : null,
                industry_id: updated.industry_id ? String(updated.industry_id) : null,
            };
        }
    }
}, { deep: true });

const selectCustomer = (customer: Customer) => {
    // Update local state immediately with the selected customer
    selectedCustomer.value = {
        ...customer,
        customer_type_id: customer.customer_type_id ? String(customer.customer_type_id) : null,
        industry_id: customer.industry_id ? String(customer.industry_id) : null,
    };
    emit('update:modelValue', customer.id);
    emit('select', customer);

    // Sync terms from customer (flattened preferences)
    // We emit even if null to ensure previous customer's data is cleared
    emit('update:paymentTermTypeId', customer.payment_term_type_id ?? null);
    emit('update:deliveryTermTypeId', customer.delivery_term_type_id ?? null);
    emit('update:shippingMethodTypeId', customer.shipping_method_type_id ?? null);

    // Inherit terms package from customer if it exists
    emit('update:termsPackageId', customer.terms_package_id ?? null);

    open.value = false;
    searchQuery.value = '';
    searchResults.value = [];
};

const handleCreated = (customer: any) => {
    isCreateDialogOpen.value = false;
    if (customer) {
        selectedCustomer.value = {
            ...customer,
            customer_type_id: customer.customer_type_id ? String(customer.customer_type_id) : null,
            industry_id: customer.industry_id ? String(customer.industry_id) : null,
        };
        emit('update:modelValue', customer.id);
        emit('select', customer);

        // Sync terms from newly created customer
        emit('update:paymentTermTypeId', customer.payment_term_type_id ?? null);
        emit('update:deliveryTermTypeId', customer.delivery_term_type_id ?? null);
        emit('update:shippingMethodTypeId', customer.shipping_method_type_id ?? null);
        emit('update:termsPackageId', customer.terms_package_id ?? null);
    }
};

const handleUpdated = (updatedCustomer: any) => {
    isEditDialogOpen.value = false;

    if (updatedCustomer) {
        // Essential: Update local state immediately with the fresh API response
        selectedCustomer.value = updatedCustomer;

        // Sync updated terms from the customer to the offer wizard
        emit('update:paymentTermTypeId', updatedCustomer.payment_term_type_id ?? null);
        emit('update:deliveryTermTypeId', updatedCustomer.delivery_term_type_id ?? null);
        emit('update:shippingMethodTypeId', updatedCustomer.shipping_method_type_id ?? null);
        emit('update:termsPackageId', updatedCustomer.terms_package_id ?? null);

        // Notify parent/offer wizard that data changed
        emit('select', updatedCustomer);
    }
};

// Name lookup helpers for reference data
const getCountryName = (id?: number) => {
    if (!id) return t('common.labels.notAvailable');
    return props.countries?.find(c => c.id === id)?.name || t('common.labels.notAvailable');
};

const getPaymentTermName = (id?: number | null) => {
    if (!id) return activePackage.value?.payment_term_type?.name || t('common.labels.notAvailable');
    return props.paymentTerms?.find(t => Number(t.id) == Number(id))?.name || activePackage.value?.payment_term_type?.name || t('common.labels.notAvailable');
};

const getDeliveryTermName = (id?: number | null) => {
    if (!id) return activePackage.value?.delivery_term_type?.name || t('common.labels.notAvailable');
    return props.deliveryTerms?.find(t => Number(t.id) == Number(id))?.name || activePackage.value?.delivery_term_type?.name || t('common.labels.notAvailable');
};

const getShippingMethodName = (id?: number | null) => {
    if (!id) return activePackage.value?.shipping_method_type?.name || t('common.labels.notAvailable');
    return props.shippingMethods?.find(t => Number(t.id) == Number(id))?.name || activePackage.value?.shipping_method_type?.name || t('common.labels.notAvailable');
};

// Fallbacks to avoid line wrapping issues in template
const stepLabel = computed(() => t('offers.steps.customer'));

const customerHasTerms = computed(() => {
    if (!selectedCustomer.value) return false;

    // Check if the customer already has flattened terms
    const hasFlattenedTerms = !!(
        selectedCustomer.value.payment_term_type_id &&
        selectedCustomer.value.delivery_term_type_id &&
        selectedCustomer.value.shipping_method_type_id
    );

    // Or if they have an active terms package (inherited or selected)
    return hasFlattenedTerms || !!props.termsPackageId || !!selectedCustomer.value.terms_package_id;
});


// Local state for terms packages to handle real-time updates
const localTermsPackages = ref([...(props.termsPackages || [])]);

// Sync with props
watch(() => props.termsPackages, (newPackages) => {
    if (newPackages) {
        localTermsPackages.value = [...newPackages];
    }
}, { deep: true, immediate: true });

// Get the default package for the workspace (first package in the list)
const activePackage = computed(() => {
    return localTermsPackages.value && localTermsPackages.value.length > 0
        ? localTermsPackages.value[0]
        : null;
});


// Handle package created from child dialogs
const handlePackageCreated = (pkg: any) => {
    localTermsPackages.value.push(pkg);
    localTermsPackages.value = [...localTermsPackages.value];

    // Auto-select the newly created package in the offer wizard
    emit('update:termsPackageId', pkg.id);
    emit('update:paymentTermTypeId', pkg.payment_term_type_id);
    emit('update:deliveryTermTypeId', pkg.delivery_term_type_id);
    emit('update:shippingMethodTypeId', pkg.shipping_method_type_id);
};

// Handle package deleted from child dialogs
const handlePackageDeleted = (id: number) => {
    localTermsPackages.value = localTermsPackages.value.filter(p => p.id !== id);

    // If the deleted package was selected, clear the selection AND all term values
    if (props.termsPackageId === id) {
        emit('update:termsPackageId', null);
        emit('update:paymentTermTypeId', null);
        emit('update:deliveryTermTypeId', null);
        emit('update:shippingMethodTypeId', null);
    }
};

// Handle package updated from child dialogs
const handlePackageUpdated = (pkg: any) => {
    const index = localTermsPackages.value.findIndex(p => p.id === pkg.id);
    if (index !== -1) {
        localTermsPackages.value[index] = pkg;
        localTermsPackages.value = [...localTermsPackages.value];

        // If this package is currently selected, update the terms
        if (props.termsPackageId === pkg.id) {
            emit('update:paymentTermTypeId', pkg.payment_term_type_id);
            emit('update:deliveryTermTypeId', pkg.delivery_term_type_id);
            emit('update:shippingMethodTypeId', pkg.shipping_method_type_id);
        }
    }
};

const stepPrompt = computed(() => t('offers.messages.selectCustomerPrompt'));
const searchPlaceholder = computed(() => t('offers.messages.searchCustomer'));
const emptyStateTitle = computed(() => t('offers.messages.noCustomerSelected'));

// Terms Editing state
const isTermsEditingOverride = ref(false);
const showTermSelections = computed(() => {
    // Force show if we are explicitly editing
    if (isTermsEditingOverride.value) return true;
    
    // Show if we are missing any critical selections
    if (!props.paymentTermTypeId || !props.deliveryTermTypeId || !props.shippingMethodTypeId) {
        return true;
    }
    
    return false;
});
</script>

<template>
    <div class="space-y-8 py-4">
        <!-- Header -->
        <div class="text-center">
            <h3 class="text-2xl font-bold tracking-tight text-foreground">{{ stepLabel }}</h3>
            <p class="mt-2 text-muted-foreground">{{ stepPrompt }}</p>
        </div>

        <!-- Customer Selector (Hybrid Legacy Style) -->
        <div class="mx-auto max-w-2xl">
            <div class="flex items-center gap-3">
                <Popover v-model:open="open">
                    <PopoverTrigger as-child>
                        <Button variant="outline" role="combobox" :aria-expanded="open"
                            class="h-14 flex-1 justify-between bg-background px-6 text-lg font-medium shadow-sm transition-all hover:bg-accent">
                            <div class="flex items-center gap-3">
                                <Search class="h-5 w-5 text-muted-foreground" />
                                <span v-if="selectedCustomer" class="truncate">
                                    {{ selectedCustomer.name }}
                                    <span v-if="selectedCustomer.company"
                                        class="text-sm font-normal text-muted-foreground">({{ selectedCustomer.company
                                        }})</span>
                                </span>
                                <span v-else class="text-muted-foreground">{{ searchPlaceholder }}</span>
                            </div>
                            <ChevronsUpDown class="ml-2 h-5 w-5 shrink-0 opacity-50" />
                        </Button>
                    </PopoverTrigger>
                    <PopoverContent class="w-[var(--radix-popover-trigger-width)] p-0" align="start">
                        <Command :should-filter="false">
                            <CommandInput v-model="searchQuery" :placeholder="t('common.search') + '...'" />
                            <CommandList>
                                <CommandEmpty>
                                    <div class="py-6 text-center text-sm">
                                        <p v-if="isSearching" class="text-muted-foreground">{{ t('offers.messages.searching') }}</p>
                                        <p v-else-if="searchQuery.trim().length > 0 && searchQuery.trim().length < 2"
                                            class="text-muted-foreground">
                                            {{ t('offers.messages.typeAtLeast2Chars') }}
                                        </p>
                                        <p v-else class="text-muted-foreground">{{ t('common.messages.noData') }}</p>
                                    </div>
                                </CommandEmpty>

                                <ScrollArea class="h-[300px]" v-if="displayedCustomers.length > 0">
                                        <CommandGroup
                                            :heading="searchQuery.trim().length === 0 ? t('offers.messages.suggestedCustomers') : t('offers.messages.searchResults')">
                                        <CommandItem v-for="customer in displayedCustomers" :key="customer.id"
                                            :value="customer.name + ' ' + (customer.company || '') + ' ' + customer.id"
                                            class="flex cursor-pointer items-center gap-3 py-3"
                                            @select="selectCustomer(customer)">
                                            <div
                                                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-primary/10 text-primary">
                                                <Building2 v-if="customer.company" class="h-5 w-5" />
                                                <User v-else class="h-5 w-5" />
                                            </div>
                                            <div class="flex flex-1 flex-col overflow-hidden">
                                                <span class="truncate font-semibold">{{ customer.name }}</span>
                                                <span v-if="customer.company"
                                                    class="truncate text-xs text-muted-foreground">{{ customer.company
                                                    }}</span>
                                            </div>
                                            <Check v-if="modelValue === customer.id" class="h-5 w-5 text-primary" />
                                        </CommandItem>
                                    </CommandGroup>
                                </ScrollArea>
                            </CommandList>
                        </Command>
                    </PopoverContent>
                </Popover>

                <Button variant="outline" class="h-14 px-6 font-bold text-primary transition-all hover:bg-primary/5"
                    @click="isCreateDialogOpen = true">
                    <UserPlus class="mr-2 h-5 w-5" />
                    {{ t('common.buttons.create') }}
                </Button>
            </div>
        </div>

        <!-- Selected Customer Details with Transition Magic -->
        <Transition name="fade-slide" mode="out-in">
            <div v-if="selectedCustomer" :key="selectedCustomer.id"
                class="grid gap-6 md:grid-cols-2 lg:grid-cols-2 gap-8 pt-4">
                <!-- Overview Card -->
                <Card class="border-primary/20 bg-primary/[0.02] shadow-sm lg:col-span-2">
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <div class="flex items-center gap-4">
                            <div
                                class="flex h-12 w-12 items-center justify-center rounded-2xl bg-primary text-primary-foreground shadow-lg shadow-primary/20">
                                <Building2 class="h-6 w-6" />
                            </div>
                            <div>
                                <CardTitle class="text-2xl font-bold">{{ selectedCustomer.name }}</CardTitle>
                                <p class="text-sm text-muted-foreground">{{ selectedCustomer.company || t('customers.private') }}</p>
                            </div>
                        </div>
                        <Button variant="outline" size="sm" class="rounded-xl border-primary/20 hover:bg-primary/5"
                            @click="isEditDialogOpen = true">
                            <Pencil class="mr-2 h-4 w-4" />
                            {{ t('common.buttons.edit') }}
                        </Button>
                    </CardHeader>
                    <CardContent class="grid gap-4 pt-6 md:grid-cols-2 lg:grid-cols-3">
                        <div class="flex items-center gap-3 rounded-xl bg-background/50 p-4 border border-border/50">
                            <Mail class="h-5 w-5 text-primary" />
                            <div class="flex flex-col overflow-hidden">
                                <span class="text-[10px] uppercase tracking-wider text-muted-foreground font-bold">{{
                                    t('customers.sections.basicInfo.email') }}</span>
                                <span class="truncate font-medium">{{ selectedCustomer.email || '—' }}</span>
                            </div>
                        </div>
                        <div class="flex items-center gap-3 rounded-xl bg-background/50 p-4 border border-border/50">
                            <Phone class="h-5 w-5 text-primary" />
                            <div class="flex flex-col overflow-hidden">
                                <span class="text-[10px] uppercase tracking-wider text-muted-foreground font-bold">{{
                                    t('customers.sections.contactInfo.phone') }}</span>
                                <span class="truncate font-medium">{{ selectedCustomer.phone || '—' }}</span>
                            </div>
                        </div>
                        <div v-if="selectedCustomer.mobile"
                            class="flex items-center gap-3 rounded-xl bg-background/50 p-4 border border-border/50">
                            <Phone class="h-5 w-5 text-primary/70" />
                            <div class="flex flex-col overflow-hidden">
                                <span class="text-[10px] uppercase tracking-wider text-muted-foreground font-bold">{{
                                    t('customers.sections.contactInfo.mobile') }}</span>
                                <span class="truncate font-medium">{{ selectedCustomer.mobile }}</span>
                            </div>
                        </div>
                        <div class="flex items-center gap-3 rounded-xl bg-background/50 p-4 border border-border/50">
                            <Globe class="h-5 w-5 text-primary" />
                            <div class="flex flex-col overflow-hidden">
                                <span class="text-[10px] uppercase tracking-wider text-muted-foreground font-bold">{{
                                    t('customers.sections.contactInfo.website') }}</span>
                                <span class="truncate font-medium">{{ selectedCustomer.website || '—' }}</span>
                            </div>
                        </div>
                        <div v-if="selectedCustomer.customer_type" class="flex items-center gap-3 rounded-xl bg-background/50 p-4 border border-border/50">
                            <Briefcase class="h-5 w-5 text-primary" />
                            <div class="flex flex-col overflow-hidden">
                                <span class="text-[10px] uppercase tracking-wider text-muted-foreground font-bold">{{ t('customers.table.type') }}</span>
                                <span class="truncate font-medium">{{ selectedCustomer.customer_type.name }}</span>
                            </div>
                        </div>
                        <div v-if="selectedCustomer.industry" class="flex items-center gap-3 rounded-xl bg-background/50 p-4 border border-border/50">
                            <Building2 class="h-5 w-5 text-primary" />
                            <div class="flex flex-col overflow-hidden">
                                <span class="text-[10px] uppercase tracking-wider text-muted-foreground font-bold">{{ t('customers.table.industry') }}</span>
                                <span class="truncate font-medium">{{ selectedCustomer.industry.name }}</span>
                            </div>
                        </div>
                    </CardContent>
                </Card>

                <!-- Terms & Logistics Section - Condensed Package Card -->
                <div class="lg:col-span-2">
                    <div v-if="selectedCustomer && activePackage"
                        class="rounded-xl border border-zinc-200 dark:border-zinc-800 overflow-hidden bg-white/50 dark:bg-zinc-900/50">
                        <!-- Header -->
                        <div class="bg-zinc-50/50 dark:bg-zinc-900 p-4 border-b border-zinc-200 dark:border-zinc-800 flex items-center gap-4">
                            <div class="h-10 w-10 shrink-0 rounded-xl bg-primary/10 flex items-center justify-center text-primary shadow-sm ring-1 ring-inset ring-primary/20">
                                <Package class="h-5 w-5" />
                            </div>
                            <div class="flex-1">
                                <h3 class="text-sm font-bold text-foreground">{{ activePackage.name || t('offers.labels.package') }}</h3>
                                <p class="text-xs text-muted-foreground">{{ showTermSelections ? t('offers.messages.selectLogisticsPayment') : t('offers.messages.currentActiveTerms') }}</p>
                            </div>
                            <Button 
                                variant="ghost" 
                                size="sm" 
                                @click="isTermsEditingOverride = !isTermsEditingOverride"
                                class="h-8 px-4 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all duration-300"
                                :class="isTermsEditingOverride ? 'bg-primary text-primary-foreground shadow-lg shadow-primary/20 scale-105' : 'text-zinc-500 hover:text-primary hover:bg-primary/5 hover:scale-105'"
                            >
                                <Settings2 class="mr-2 h-3.5 w-3.5" :class="isTermsEditingOverride ? 'animate-spin-slow' : ''" />
                                {{ isTermsEditingOverride ? t('offers.buttons.confirm') : t('offers.buttons.change') }}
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
                                    <span class="block text-[10px] font-black uppercase tracking-[0.2em] text-zinc-400 mb-0.5">{{ t('customers.sections.businessInfo.paymentTerms') }}</span>
                                    <TooltipProvider>
                                        <Tooltip>
                                            <TooltipTrigger as-child>
                                                <span class="block text-sm font-black truncate text-foreground">{{ getPaymentTermName(paymentTermTypeId) }}</span>
                                            </TooltipTrigger>
                                            <TooltipContent side="bottom" class="font-bold text-xs">{{ getPaymentTermName(paymentTermTypeId) }}</TooltipContent>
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
                                    <span class="block text-[10px] font-black uppercase tracking-[0.2em] text-zinc-400 mb-0.5">{{ t('customers.sections.businessInfo.deliveryTerms') }}</span>
                                    <TooltipProvider>
                                        <Tooltip>
                                            <TooltipTrigger as-child>
                                                <span class="block text-sm font-black truncate text-foreground">{{ getDeliveryTermName(deliveryTermTypeId) }}</span>
                                            </TooltipTrigger>
                                            <TooltipContent side="bottom" class="font-bold text-xs">{{ getDeliveryTermName(deliveryTermTypeId) }}</TooltipContent>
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
                                    <span class="block text-[10px] font-black uppercase tracking-[0.2em] text-zinc-400 mb-0.5">{{ t('customers.sections.businessInfo.shippingMethod') }}</span>
                                    <TooltipProvider>
                                        <Tooltip>
                                            <TooltipTrigger as-child>
                                                <span class="block text-sm font-black truncate text-foreground">{{ getShippingMethodName(shippingMethodTypeId) }}</span>
                                            </TooltipTrigger>
                                            <TooltipContent side="bottom" class="font-bold text-xs">{{ getShippingMethodName(shippingMethodTypeId) }}</TooltipContent>
                                        </Tooltip>
                                    </TooltipProvider>
                                </div>
                            </div>

                        </div>

                        <!-- Content Grid (Selection) -->
                        <div v-else class="p-6 grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-10">
                            <!-- Payment Terms -->
                            <div v-if="activePackage?.payment_options?.length > 0" class="space-y-3">
                                <Label class="text-xs font-bold uppercase tracking-wider text-muted-foreground flex items-center gap-2">
                                    {{ t('offers.labels.paymentTerms') }}
                                </Label>
                                <div class="grid grid-cols-[repeat(auto-fit,minmax(160px,1fr))] gap-3">
                                    <button v-for="option in activePackage.payment_options" :key="option.id"
                                        type="button"
                                        @click="$emit('update:paymentTermTypeId', option.id)"
                                        class="group/option relative flex items-center gap-3 overflow-hidden rounded-2xl border p-4 text-left transition-all duration-300 hover:scale-[1.02] hover:shadow-xl focus:outline-none focus:ring-2 focus:ring-primary/20 cursor-pointer active:scale-95"
                                        :class="paymentTermTypeId === option.id
                                            ? 'border-primary bg-primary/10 shadow-lg shadow-primary/5 ring-1 ring-primary/20'
                                            : 'border-zinc-200/50 dark:border-white/5 bg-white/40 dark:bg-white/[0.02] backdrop-blur-md hover:bg-white/60 dark:hover:bg-white/[0.04]'">
                                        <div class="relative flex h-6 w-6 shrink-0 items-center justify-center rounded-full border-2 transition-all duration-300"
                                            :class="paymentTermTypeId === option.id
                                                ? 'border-primary bg-primary text-primary-foreground scale-110'
                                                : 'border-zinc-300/50 dark:border-white/10 group-hover/option:border-primary/50'">
                                            <Check v-if="paymentTermTypeId === option.id" class="h-3.5 w-3.5 stroke-[3]" />
                                        </div>
                                        <TooltipProvider>
                                            <Tooltip>
                                                <TooltipTrigger as-child>
                                                    <span class="text-sm font-bold truncate transition-colors"
                                                        :class="paymentTermTypeId === option.id ? 'text-primary' : 'text-zinc-700 dark:text-zinc-300'">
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
                            </div>

                            <!-- Delivery Terms -->
                            <div v-if="activePackage?.delivery_options?.length > 0" class="space-y-3">
                                <Label class="text-xs font-bold uppercase tracking-wider text-muted-foreground flex items-center gap-2">
                                    {{ t('offers.labels.deliveryTerms') }}
                                </Label>
                                <div class="grid grid-cols-[repeat(auto-fit,minmax(160px,1fr))] gap-3">
                                    <button v-for="option in activePackage.delivery_options" :key="option.id"
                                        type="button"
                                        @click="$emit('update:deliveryTermTypeId', option.id)"
                                        class="group/option relative flex items-center gap-3 overflow-hidden rounded-2xl border p-4 text-left transition-all duration-300 hover:scale-[1.02] hover:shadow-xl focus:outline-none focus:ring-2 focus:ring-primary/20 cursor-pointer active:scale-95"
                                        :class="deliveryTermTypeId === option.id
                                            ? 'border-primary bg-primary/10 shadow-lg shadow-primary/5 ring-1 ring-primary/20'
                                            : 'border-zinc-200/50 dark:border-white/5 bg-white/40 dark:bg-white/[0.02] backdrop-blur-md hover:bg-white/60 dark:hover:bg-white/[0.04]'">
                                        <div class="relative flex h-6 w-6 shrink-0 items-center justify-center rounded-full border-2 transition-all duration-300"
                                            :class="deliveryTermTypeId === option.id
                                                ? 'border-primary bg-primary text-primary-foreground scale-110'
                                                : 'border-zinc-300/50 dark:border-white/10 group-hover/option:border-primary/50'">
                                            <Check v-if="deliveryTermTypeId === option.id" class="h-3.5 w-3.5 stroke-[3]" />
                                        </div>
                                        <TooltipProvider>
                                            <Tooltip>
                                                <TooltipTrigger as-child>
                                                    <span class="text-sm font-bold truncate transition-colors"
                                                        :class="deliveryTermTypeId === option.id ? 'text-primary' : 'text-zinc-700 dark:text-zinc-300'">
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
                            </div>

                            <!-- Shipping Method -->
                            <div v-if="activePackage?.shipping_method_options?.length > 0" class="space-y-3">
                                <Label class="text-xs font-bold uppercase tracking-wider text-muted-foreground flex items-center gap-2">
                                    {{ t('offers.labels.shippingMethod') }}
                                </Label>
                                <div class="grid grid-cols-[repeat(auto-fit,minmax(160px,1fr))] gap-3">
                                    <button v-for="option in activePackage.shipping_method_options" :key="option.id"
                                        type="button"
                                        @click="$emit('update:shippingMethodTypeId', option.id)"
                                        class="group/option relative flex items-center gap-3 overflow-hidden rounded-2xl border p-4 text-left transition-all duration-300 hover:scale-[1.02] hover:shadow-xl focus:outline-none focus:ring-2 focus:ring-primary/20 cursor-pointer active:scale-95"
                                        :class="shippingMethodTypeId === option.id
                                            ? 'border-primary bg-primary/10 shadow-lg shadow-primary/5 ring-1 ring-primary/20'
                                            : 'border-zinc-200/50 dark:border-white/5 bg-white/40 dark:bg-white/[0.02] backdrop-blur-md hover:bg-white/60 dark:hover:bg-white/[0.04]'">
                                        <div class="relative flex h-6 w-6 shrink-0 items-center justify-center rounded-full border-2 transition-all duration-300"
                                            :class="shippingMethodTypeId === option.id
                                                ? 'border-primary bg-primary text-primary-foreground scale-110'
                                                : 'border-zinc-300/50 dark:border-white/10 group-hover/option:border-primary/50'">
                                            <Check v-if="shippingMethodTypeId === option.id" class="h-3.5 w-3.5 stroke-[3]" />
                                        </div>
                                        <TooltipProvider>
                                            <Tooltip>
                                                <TooltipTrigger as-child>
                                                    <span class="text-sm font-bold truncate transition-colors"
                                                        :class="shippingMethodTypeId === option.id ? 'text-primary' : 'text-zinc-700 dark:text-zinc-300'">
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
                            </div>

                        </div>
                    </div>
                </div>


                <!-- Business Details -->
                <Card class="shadow-sm">
                    <CardHeader class="pb-2">
                        <div class="flex items-center gap-2 text-foreground/80">
                            <MapPin class="h-4 w-4" />
                            <span class="text-sm font-bold uppercase tracking-wider">{{
                                t('customers.sections.address.title') }}</span>
                        </div>
                    </CardHeader>
                    <CardContent class="pt-2 text-sm space-y-3">
                        <div class="flex justify-between border-b pb-2 last:border-0">
                            <span class="text-muted-foreground">{{ t('customers.sections.address.street') }}</span>
                            <span class="font-medium">{{ selectedCustomer.street || '—' }}</span>
                        </div>
                        <div class="flex justify-between border-b pb-2 last:border-0">
                            <span class="text-muted-foreground">{{ t('customers.sections.address.city') }}</span>
                            <span class="font-medium">
                                <template v-if="selectedCustomer.postal_code || selectedCustomer.city">
                                    {{ selectedCustomer.postal_code }} {{ selectedCustomer.city }}
                                </template>
                                <template v-else>—</template>
                            </span>
                        </div>
                        <div class="flex justify-between border-b pb-2 last:border-0">
                            <span class="text-muted-foreground">{{ t('customers.sections.address.country') }}</span>
                            <span class="font-medium">{{ getCountryName(selectedCustomer.address_country_id) }}</span>
                        </div>
                    </CardContent>
                </Card>

                <!-- Discounts Card -->
                <Card class="shadow-sm border-l-4 border-l-amber-500">
                    <CardHeader class="pb-2">
                        <div class="flex items-center gap-2 text-foreground/80">
                            <CreditCard class="h-4 w-4" />
                            <span class="text-sm font-bold uppercase tracking-wider">{{
                                t('customers.sections.discounts.title') }}</span>
                        </div>
                    </CardHeader>
                    <CardContent class="pt-2 text-sm">
                        <div class="flex flex-col gap-3">
                            <template v-if="selectedCustomer.discounts && selectedCustomer.discounts.length > 0">
                                <div v-for="(discount, index) in selectedCustomer.discounts" :key="index"
                                    class="flex items-center justify-between border-b pb-2 last:border-0 border-border/50">
                                    <span class="text-muted-foreground">{{ t('offers.discount') }} {{ index + 1 }}</span>
                                    <span class="font-black text-amber-600 bg-amber-500/10 px-2 py-0.5 rounded text-xs">
                                        {{ discount }}%
                                    </span>
                                </div>
                            </template>
                            <div v-else
                                class="flex items-center justify-center p-4 bg-muted/20 rounded-xl border border-dashed">
                                <span class="text-muted-foreground italic text-xs">{{
                                    t('customers.sections.discounts.noDiscounts') }}</span>
                            </div>
                        </div>
                    </CardContent>
                </Card>

                <!-- Offer Notes Section -->
                <Card class="shadow-sm border-l-4 border-l-primary lg:col-span-2">
                    <CardHeader class="pb-2">
                        <div class="flex items-center gap-2 text-foreground/80">
                            <FileText class="h-4 w-4" />
                            <span class="text-sm font-bold uppercase tracking-wider">{{
                                t('offers.labels.notes') }}</span>
                        </div>
                    </CardHeader>
                    <CardContent class="pt-2 text-sm">
                        <Textarea :model-value="notes || ''"
                            @update:model-value="$emit('update:notes', ($event as any))"
                            class="min-h-[120px] bg-background/50 border-border/50 focus:border-primary/50 transition-colors rounded-xl text-sm"
                            :placeholder="t('offers.messages.notesPlaceholder')" />
                        <p v-if="selectedCustomer && selectedCustomer.notes"
                            class="mt-2 text-[10px] text-muted-foreground flex items-center gap-1">
                            <Check class="h-3 w-3 text-emerald-500" />
                            {{ t('offers.messages.notesInherited') }}
                        </p>
                    </CardContent>
                </Card>
            </div>

            <!-- Empty State -->
            <div v-else
                class="flex flex-col items-center justify-center border-2 border-dashed rounded-3xl p-16 text-center bg-muted/20">
                <div class="h-20 w-20 rounded-full bg-muted flex items-center justify-center mb-6">
                    <User class="h-10 w-10 text-muted-foreground/40" />
                </div>
                <h4 class="text-lg font-bold text-muted-foreground">{{ emptyStateTitle }}</h4>
                <p class="max-w-xs text-sm text-muted-foreground mt-2">{{ stepPrompt }}</p>
                <div class="mt-8 flex items-center gap-2 text-primary font-semibold text-sm">
                    <span>{{ t('offers.messages.searchAbove') }}</span>
                    <ArrowRight class="h-4 w-4 animate-bounce-horizontal" />
                </div>
            </div>
        </Transition>

        <!-- Create & Edit Dialogs -->
        <CreateCustomerDialog :key="`create-${createDialogKey}`" :open="isCreateDialogOpen" @update:open="isCreateDialogOpen = $event"
            @created="handleCreated" @package-created="handlePackageCreated" @package-updated="handlePackageUpdated"
            @package-deleted="handlePackageDeleted" :customer-types="customerTypes" :industries="industries"
            :countries="countries" :payment-terms="paymentTerms" :delivery-terms="deliveryTerms"
            :shipping-methods="shippingMethods" :terms-packages="localTermsPackages" :workspace-country-id="workspaceCountryId" />

        <EditCustomerDialog v-if="selectedCustomer" :key="selectedCustomer.id" :open="isEditDialogOpen" @update:open="isEditDialogOpen = $event"
            @updated="handleUpdated" @package-created="handlePackageCreated" @package-updated="handlePackageUpdated"
            @package-deleted="handlePackageDeleted" :customer="selectedCustomer" :customer-types="customerTypes"
            :industries="industries" :countries="countries" :payment-terms="paymentTerms"
            :delivery-terms="deliveryTerms" :shipping-methods="shippingMethods"
            :terms-packages="localTermsPackages" :workspace-country-id="workspaceCountryId" />
    </div>
</template>

<style scoped>
.fade-slide-enter-active,
.fade-slide-leave-active {
    transition: all 0.4s ease;
}

.fade-slide-enter-from {
    opacity: 0;
    transform: translateY(20px);
}

.fade-slide-leave-to {
    opacity: 0;
    transform: translateY(-20px);
}

@keyframes bounce-horizontal {

    0%,
    100% {
        transform: translateX(0);
    }

    50% {
        transform: translateX(5px);
    }
}

.animate-bounce-horizontal {
    animation: bounce-horizontal 1s infinite;
}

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
