<script setup lang="ts">
import { ref, computed, watch } from 'vue';
import { Head, router, usePage } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import { customerApi } from '@/shared/services/api';
import StepIndicator from '@/Offers/WizardSteps/StepIndicator.vue';
import ContactPartnerSelectionStep from '@/Offers/WizardSteps/ContactPartnerSelectionStep.vue';
import CustomerSelectionStep from '@/Offers/WizardSteps/CustomerSelectionStep.vue';
import SystemGeneralCategoryStep from '@/Offers/WizardSteps/SystemGeneralCategoryStep.vue';
import SystemSelectionStep from '@/Offers/WizardSteps/SystemSelectionStep.vue';
import ItemsSelectionStep from '@/Offers/WizardSteps/ItemsSelectionStep.vue';
import SummaryStep from '@/Offers/WizardSteps/SummaryStep.vue';
import SelectionSkeleton from '@/Offers/WizardSteps/SelectionSkeleton.vue';
import { useI18n } from 'vue-i18n';
import type { Customer, ContactPartner, Category, System, ProductVariant, OfferSalesStageOption } from '@/Offers/Types';
import { useForm } from 'vee-validate';
import { toTypedSchema } from '@vee-validate/zod';
import { offerCreateSchema } from '@/Offers/Types/schema';
import { Deferred } from '@inertiajs/vue3';
import { Button } from '@/shared/components/ui/button';
import { ScrollArea } from '@/shared/components/ui/scroll-area';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/shared/components/ui/select';
import { store as storeOffer } from '@/actions/Src/Presentation/OfferManagement/Controllers/OfferController';
import {
    ChevronLeft,
    ChevronRight,
    UserCheck,
    Users,
    Box,
    ShoppingCart,
    CheckCircle
} from 'lucide-vue-next';

const props = defineProps<{
    contactPartners?: ContactPartner[];
    customers?: Customer[];
    generalCategories?: Category[];
    systems?: System[];
    customerTypes?: any[];
    industries?: any[];
    countries?: any[];
    paymentTerms?: any[];
    deliveryTerms?: any[];
    shippingMethods?: any[];
    subjectAreas?: any[];
    termsPackages?: any[];
    systemCategories?: any[];
    existingOffer?: any; // We can use 'any' for now or a proper Offer type if available
    defaultSettings?: {
        currencyId: number;
        currencyCode: string;
        currencySymbol: string;
        countryId: number;
        countryName: string;
        vatRate: number;
    };
    activeStep: number;
    salesStageOptions?: OfferSalesStageOption[];
}>();

const { t } = useI18n();
const offerId = ref<number | null>(props.existingOffer?.id ?? null);
const selectedCustomer = ref<Customer | null>(null);
// Helper to unwrap data if it's nested in a 'data' property
const unwrap = (obj: any): Customer | null => {
    if (!obj) return null;
    return (obj.data && typeof obj.data === 'object' && !Array.isArray(obj.data) && 'id' in obj.data) ? obj.data : obj;
};

const customerDiscountPercent = computed(() => {
    const customer = unwrap(selectedCustomer.value);
    if (!customer?.discounts?.length) {
        return 0;
    }
    // Combine all discounts multiplicatively: 1 - ((1 - d1) * (1 - d2)...)
    // E.g. 25% + 30% -> 0.75 * 0.70 = 0.525 factor -> 47.5% total discount
    const factors = customer.discounts.map(d => 1 - (Number(d) / 100));
    const combinedFactor = factors.reduce((acc, curr) => acc * curr, 1);
    const totalDiscountPercent = (1 - combinedFactor) * 100;

    // Round to 2 decimals
    return Math.round(totalDiscountPercent * 100) / 100;
});

watch(() => selectedCustomer.value, (val) => {
    console.log('Selected Customer Changed:', val);
});

watch(() => props.existingOffer, (newOffer) => {
    if (newOffer?.id && !offerId.value) {
        offerId.value = newOffer.id;
    }
}, { immediate: true });

const currentStep = ref(props.existingOffer?.current_step ?? props.activeStep);
const isSaving = ref(false);
const lastSavedSystemId = ref<number | null>(props.existingOffer?.system_id ?? null);

// Watch for changes to the existing offer's system_id (e.g., after reload)
watch(() => props.existingOffer?.system_id, (newSystemId) => {
    if (newSystemId !== undefined && newSystemId !== lastSavedSystemId.value) {
        lastSavedSystemId.value = newSystemId;
    }
}, { immediate: true });

const defaultsTitle = computed(() => t('offers.labels.defaults'));

const steps = [
    {
        id: 1,
        title: t('offers.steps.contactPartner'),
        description: t('offers.steps.contactPartnerDesc'),
        icon: UserCheck
    },
    {
        id: 2,
        title: t('offers.steps.customer'),
        description: t('offers.steps.customerDesc'),
        icon: Users
    },
    {
        id: 3,
        title: t('offers.steps.system'),
        description: t('offers.steps.systemDesc'),
        icon: Box
    },
    {
        id: 4,
        title: t('offers.steps.items'),
        description: t('offers.steps.itemsDesc'),
        icon: ShoppingCart
    },
    {
        id: 5,
        title: t('offers.steps.summary'),
        description: t('offers.steps.summaryDesc'),
        icon: CheckCircle
    },
];

// Form Setup with Vee-Validate and Zod
const { values, setFieldValue, validate, errors, handleSubmit, resetForm } = useForm({
    validationSchema: toTypedSchema(offerCreateSchema),
    initialValues: {
        selectedPartnerIds: props.existingOffer?.contact_partner_ids || [null, null, null],
        customerId: (props.existingOffer?.customer_id as number | null) ?? null,
        systemGeneralCategoryId: (() => {
            // Derive category from system if system is already selected
            if (props.existingOffer?.system_id && props.systems) {
                const system = props.systems.find(s => s.id === props.existingOffer.system_id);
                return system?.category_id ?? null;
            }
            return null;
        })() as number | null,
        systemId: (props.existingOffer?.system_id as number | null) ?? null,
        items: (() => {
            let items = props.existingOffer?.items;

            // If items is an object with numeric keys, convert to array
            if (items && typeof items === 'object' && !Array.isArray(items)) {
                items = Object.values(items);
            }

            // Ensure it's an array
            if (!Array.isArray(items)) {
                items = items ? [items] : [];
            }

            // Flatten if nested
            return items.flat();
        })() as any[],
        title: props.existingOffer?.title || '',
        sales_stage: props.existingOffer?.sales_stage ?? props.salesStageOptions?.[0]?.value ?? null,
        vatRate: props.existingOffer?.vat_rate ?? props.defaultSettings?.vatRate ?? 19.0,
        currencyId: props.existingOffer?.currency_id ?? props.defaultSettings?.currencyId ?? 1,
        countryId: props.existingOffer?.country_id ?? props.defaultSettings?.countryId ?? 1,
        priceListId: (props.existingOffer?.price_list_id as number | null) ?? null,
        termsPackageId: props.existingOffer?.terms_package_id ?? null,
        paymentTermTypeId: props.existingOffer?.payment_term_type_id ?? null,
        deliveryTermTypeId: props.existingOffer?.delivery_term_type_id ?? null,
        shippingMethodTypeId: props.existingOffer?.shipping_method_type_id ?? null,
        packagingCost: props.existingOffer?.packaging_cost ?? 0,
        deliveryCost: props.existingOffer?.delivery_cost ?? 0,
        notes: props.existingOffer?.notes ?? null,
        globalDiscount: props.existingOffer?.global_discount ?? 0,
    }
});

const availableSalesStageOptions = computed(() => {
    const selectedValue = values.sales_stage ?? props.existingOffer?.sales_stage ?? props.salesStageOptions?.[0]?.value ?? null;
    const selected = (props.salesStageOptions || []).find(option => option.value === selectedValue);
    const minimumSortOrder = selected?.sort_order ?? 1;

    return (props.salesStageOptions || []).filter(option => option.sort_order >= minimumSortOrder);
});

// Sync form values when existingOffer prop updates (e.g., after save)
// This ensures the UI reflects the saved state when navigating between steps
watch(() => props.existingOffer, (newOffer) => {
    if (!newOffer) return;

    // Set selected customer from existing offer
    const setCustomer = async (cust: Customer | undefined | null) => {
        if (!cust) return;
        selectedCustomer.value = unwrap(cust);
    };

    if (newOffer.customer) {
        setCustomer(newOffer.customer as unknown as Customer);
    } else if (newOffer.customer_id && props.customers) {
        const found = props.customers.find(c => c.id === newOffer.customer_id);
        if (found) setCustomer(found);
    }

    // Update form values from the saved offer
    if (newOffer.customer_id !== values.customerId) {
        setFieldValue('customerId', newOffer.customer_id ?? null);
    }

    // ... rest of the logic

    if (newOffer.system_id !== values.systemId) {
        setFieldValue('systemId', newOffer.system_id ?? null);

        // Also update the category when system changes
        if (newOffer.system_id && props.systems) {
            const system = props.systems.find(s => s.id === newOffer.system_id);
            if (system?.category_id) {
                setFieldValue('systemGeneralCategoryId', system.category_id);
            }
        }
    }

    if (newOffer.contact_partner_ids && JSON.stringify(newOffer.contact_partner_ids) !== JSON.stringify(values.selectedPartnerIds)) {
        setFieldValue('selectedPartnerIds', newOffer.contact_partner_ids);
    }

    if (newOffer.title !== values.title) {
        setFieldValue('title', newOffer.title || '');
    }

    if (newOffer.sales_stage !== values.sales_stage) {
        setFieldValue('sales_stage', newOffer.sales_stage ?? null);
    }

    if (newOffer.notes !== values.notes) {
        setFieldValue('notes', newOffer.notes ?? null);
    }

    if (newOffer.global_discount !== values.globalDiscount) {
        setFieldValue('globalDiscount', newOffer.global_discount ?? 0);
    }

    if (newOffer.items) {
        let itemsData = newOffer.items;

        // Handle object/array mismatch from backend resources if any
        if (itemsData && typeof itemsData === 'object' && !Array.isArray(itemsData)) {
            itemsData = Object.values(itemsData);
        }

        if (!Array.isArray(itemsData)) {
            itemsData = itemsData ? [itemsData] : [];
        }

        const flatItems = itemsData.flat();

        if (JSON.stringify(flatItems) !== JSON.stringify(values.items)) {
            setFieldValue('items', flatItems);
        }
    }

}, { deep: true, immediate: true });

// Auto-generate title when customer is selected
watch(() => values.customerId, (newCustomerId) => {
    if (newCustomerId) {
        // Try to find customer in props if not set
        if (!selectedCustomer.value || selectedCustomer.value.id !== newCustomerId) {
            const found = props.customers?.find(c => c.id === newCustomerId);
            if (found) selectedCustomer.value = found;
        }
    }

    if (newCustomerId && !values.title) {
        const customer = selectedCustomer.value || props.customers?.find(c => c.id === newCustomerId);
        const system = props.systems?.find(s => s.id === values.systemId);

        if (customer) {
            const parts = [
                customer.company_name || customer.name,
                new Date().toISOString().split('T')[0],
            ];

            if (system) {
                const systemName = typeof system.name === 'string'
                    ? system.name
                    : (system.name?.de || system.name?.en || '');
                if (systemName) {
                    parts.push(systemName);
                }
            }

            setFieldValue('title', parts.filter(Boolean).join(' - '));
        }
    }
});

// Clear items when system or general category changes
watch(() => values.systemId, (newSystemId, oldSystemId) => {
    if (oldSystemId !== undefined && newSystemId !== oldSystemId) {
        setFieldValue('items', []);
    }
});

watch(() => values.systemGeneralCategoryId, (newCategoryId, oldCategoryId) => {
    if (oldCategoryId !== undefined && newCategoryId !== oldCategoryId) {
        setFieldValue('items', []);
    }
});

const filteredSystems = computed(() => {
    if (!values.systemGeneralCategoryId || !props.systems) return [];
    const filtered = props.systems.filter(s => s.category_id === values.systemGeneralCategoryId);
    console.log('filteredSystems:', filtered.map(s => ({ id: s.id, name: s.name })));
    return filtered;
});

// Ensure systemId is properly reactive and typed
const selectedSystemId = computed(() => {
    const id = values.systemId ?? null;
    console.log('selectedSystemId computed:', id, 'values.systemId:', values.systemId);
    return id;
});

// Track whether to show category selection in step 3
// When navigating TO step 3, show category first (even if already selected)
// When navigating within step 3, follow normal flow
const showCategorySelection = ref(false);

// Watch for step changes to control category/system view
watch(() => currentStep.value, (newStep, oldStep) => {
    if (newStep === 3) {
        if (oldStep && oldStep < 3) {
            // Coming from step 1 or 2 - show category selection
            showCategorySelection.value = true;
        } else if (oldStep && oldStep > 3) {
            // Coming from step 4 or 5 - show system selection (if system is selected)
            showCategorySelection.value = !values.systemId;
        }
    }
});

const handleBack = () => {
    if (currentStep.value === 3 && values.systemGeneralCategoryId && !showCategorySelection.value) {
        // Go back to Category selection within Step 3
        showCategorySelection.value = true;
        return;
    }

    if (currentStep.value > 1) {
        currentStep.value--;
        saveProgress();
    }
};

const saveProgress = async (additionalOnly: string[] = []) => {
    isSaving.value = true;
    const action = storeOffer();

    return new Promise((resolve, reject) => {
        router.post(action.url, {
            ...values,
            id: offerId.value,
            current_step: currentStep.value,
        }, {
            preserveState: true,
            preserveScroll: true,
            showProgress: false, // Avoid global loading bar flicker
            only: ['existingOffer', 'errors', 'flash', ...additionalOnly],
            onSuccess: () => {
                resolve(true);
            },
            onError: (err) => {
                console.error('Save failed:', err);
                reject(false);
            },
            onFinish: () => {
                isSaving.value = false;
            }
        });
    });
};

const handleNext = async () => {
    // Validate current step fields
    const validationResult = await validate();

    let nextStep = currentStep.value;

    if (currentStep.value === 1) {
        if (values.selectedPartnerIds?.some(id => id !== null)) {
            nextStep = 2;
        }
    } else if (currentStep.value === 2) {
        if (values.customerId) {
            nextStep = 3;
        }
    } else if (currentStep.value === 3) {
        // Step 3 Sub-step navigation: Category -> System
        if (showCategorySelection.value) {
            if (values.systemGeneralCategoryId) {
                showCategorySelection.value = false;
                return;
            }
        }

        if (values.systemId) {
            nextStep = 4;
        }
    } else if (currentStep.value === 4) {
        if (values.items && values.items.length > 0) {
            nextStep = 5;
        }
    } else {
        nextStep++;
    }

    if (nextStep !== currentStep.value) {
        // Determine what data we need for the next step 
        const additionalProps = [];
        if (nextStep === 4) additionalProps.push('systemCategories');

        currentStep.value = nextStep;
        await saveProgress(additionalProps);
    }
};

const handleCustomerSelect = (customer: Customer) => {
    console.log('handleCustomerSelect called with:', customer);
    selectedCustomer.value = customer;
    setFieldValue('customerId', customer.id);

    // Auto-fill offer notes from customer master notes if offer notes are currently empty
    // OR if we are switching to a customer that HAS notes and the current notes 
    // match the PREVIOUS customer's notes (optional, stick to simple for now)
    if (customer.notes && (!values.notes || values.notes.trim() === '')) {
        setFieldValue('notes', customer.notes);
    }
};

const handleCategorySelect = (category: Category) => {
    setFieldValue('systemGeneralCategoryId', category.id);
    setFieldValue('systemId', null); // Reset system when category changes
};

const handleSystemSelect = (system: System) => {
    setFieldValue('systemId', system.id);
    handleNext(); // Trigger next (which handles data fetching)
};

const submitOffer = handleSubmit((formValues) => {
    const action = storeOffer();
    router.post(action.url, {
        ...formValues,
        id: offerId.value,
        final_submit: true
    });
});

const canGoNext = computed(() => {
    if (currentStep.value === 1) return values.selectedPartnerIds?.some(id => id !== null);
    if (currentStep.value === 2) {
        return !!values.customerId && (
            !!values.termsPackageId ||
            (!!values.paymentTermTypeId && !!values.deliveryTermTypeId && !!values.shippingMethodTypeId)
        );
    }
    if (currentStep.value === 3) {
        if (showCategorySelection.value) return !!values.systemGeneralCategoryId;
        return !!values.systemId;
    }
    if (currentStep.value === 4) return values.items && values.items.length > 0;
    return true;
});

const handleStepNavigation = (stepId: number) => {
    if (stepId === currentStep.value) return;

    // Jump immediately (Optimistic)
    currentStep.value = stepId;

    // Save in background
    saveProgress().catch(() => {
        // Silent catch for background save
    });

    // Step 3 Sub-step logic reset 
    if (stepId === 3) {
        showCategorySelection.value = !values.systemId;
    }
};

const handleOfferConfirmed = () => {
    router.reload({ only: ['existingOffer'] });
};

const supportMailLink = computed(() => {
    const page = usePage();
    const user = page.props.auth.user as any;
    const currentUrl = window.location.href;
    const now = new Date().toLocaleString('de-DE');
    
    const customer = unwrap(selectedCustomer.value);
    const customerName = customer ? (customer.display_name || customer.company_name || customer.name) : t('offers.messages.noCustomerSelected');
    
    const subject = encodeURIComponent(`${t('offers.messages.supportMail.subject')}${offerId.value ? ` [ID: ${offerId.value}]` : ''}`);
    
    const bodyText = `${t('offers.messages.supportMail.greeting')}

${t('offers.messages.supportMail.body')}

${t('offers.messages.supportMail.link')}: ${currentUrl}
${t('offers.messages.supportMail.dateTime')}: ${now}
${t('offers.messages.supportMail.user')}: ${user.name} (${user.email})

${t('offers.messages.supportMail.detailsHeader')}
${t('offers.messages.supportMail.customer')}: ${customerName}
${t('offers.messages.supportMail.offerId')}: ${offerId.value || t('common.labels.notAvailable')}
${t('offers.messages.supportMail.offerNo')}: ${props.existingOffer?.offer_no || t('common.labels.notAvailable')}
`;

    const body = encodeURIComponent(bodyText);
    
    return `mailto:itm@glassline.de?subject=${subject}&body=${body}`;
});
</script>

<template>
    <AppLayout>

        <Head :title="t('common.navigation.newOffer')" />

        <div class="min-h-[calc(100vh-64px)] bg-muted/5">
            <div class="flex flex-col lg:flex-row min-h-[calc(100vh-64px)]">
                <!-- Sidebar Stepper -->
                <aside
                    class="w-full lg:w-80 p-8 border-b lg:border-b-0 lg:border-r bg-background shadow-sm z-10 shrink-0">
                    <div class="mb-12">
                        <h1 class="text-2xl font-bold tracking-tight text-foreground flex items-center gap-2">
                            <div class="h-8 w-2 bg-primary rounded-full"></div>
                            {{ t('common.navigation.newOffer') }}
                        </h1>
                        <p class="mt-2 text-sm text-muted-foreground leading-relaxed">
                            {{ t('offers.messages.createOfferDescription') }}
                        </p>
                    </div>

                    <StepIndicator :steps="steps" :current-step="currentStep" orientation="vertical"
                        @select-step="handleStepNavigation" />

                    <!-- Default Settings Widget -->
                    <div class="mt-8 p-4 rounded-xl bg-muted/50 border border-border/50 text-sm space-y-3">
                        <h4 class="font-medium text-foreground tracking-tight">{{ defaultsTitle }}</h4>

                        <div class="flex items-center justify-between">
                            <span class="text-muted-foreground">{{ t('common.labels.location') }}</span>
                            <span class="font-medium text-right truncate ml-4">{{ defaultSettings?.countryName }}</span>
                        </div>

                        <div class="flex items-center justify-between">
                            <span class="text-muted-foreground">{{ t('offers.labels.currency') }}</span>
                            <span class="font-medium tabular-nums">{{ defaultSettings?.currencyCode }}</span>
                        </div>

                        <div class="flex items-center justify-between">
                            <span class="text-muted-foreground">{{ t('offers.labels.vat') }}</span>
                            <span class="font-medium tabular-nums">{{ defaultSettings?.vatRate }}%</span>
                        </div>
                    </div>

                    <div class="mt-4 p-4 rounded-xl bg-background border border-border/50 text-sm space-y-3 shadow-sm">
                        <div class="space-y-1">
                            <h4 class="font-medium text-foreground tracking-tight">{{ t('offers.labels.salesStage') }}</h4>
                            <p class="text-xs text-muted-foreground">{{ t('offers.messages.salesStageDescription') }}</p>
                        </div>

                        <Select
                            :model-value="values.sales_stage ?? undefined"
                            @update:model-value="setFieldValue('sales_stage', $event || null)"
                        >
                            <SelectTrigger class="w-full">
                                <SelectValue :placeholder="t('offers.placeholders.selectSalesStage')" />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem
                                    v-for="option in availableSalesStageOptions"
                                    :key="option.value"
                                    :value="option.value"
                                >
                                    {{ option.percentage }}% - {{ option.label }}
                                </SelectItem>
                            </SelectContent>
                        </Select>
                    </div>

                    <!-- Help / Support Widget -->
                    <div class="mt-auto pt-8">
                        <div class="p-4 rounded-2xl bg-primary/[0.03] border border-primary/10">
                            <h4 class="text-xs font-bold uppercase tracking-widest text-primary/80 mb-2">{{ t('offers.messages.needHelp') }}</h4>
                            <p class="text-xs text-muted-foreground leading-relaxed">
                                {{ t('offers.messages.supportDescription') }}
                            </p>
                            <Button 
                                variant="link" 
                                class="p-0 h-auto text-xs font-bold mt-2"
                                as="a"
                                :href="supportMailLink"
                            >
                                {{ t('offers.buttons.contactSupport') }}
                            </Button>
                        </div>
                    </div>
                </aside>

                <!-- Main Content Area -->
                <ScrollArea class="flex-1 min-w-0">
                    <div class="h-full p-4 lg:p-8 w-full">
                        <transition enter-active-class="transition-all duration-200 ease-out"
                            enter-from-class="opacity-0 translate-y-2" enter-to-class="opacity-100 translate-y-0"
                            leave-active-class="transition-all duration-150 ease-in"
                            leave-from-class="opacity-100 translate-y-0" leave-to-class="opacity-0 -translate-x-4"
                            mode="out-in">
                            <!-- STEP 1: CONTACT PARTNERS -->
                            <div v-if="currentStep === 1" key="step1" class="space-y-8">
                                <ContactPartnerSelectionStep :partners="contactPartners || []"
                                    :model-value="values.selectedPartnerIds || [null, null, null]"
                                    @update:model-value="setFieldValue('selectedPartnerIds', $event)" />

                                <div class="flex justify-end pt-8">
                                    <Button @click="handleNext" :disabled="!canGoNext" size="lg"
                                        class="rounded-2xl px-12 h-14 text-lg shadow-lg shadow-primary/20 transition-all hover:scale-[1.02] active:scale-[0.98]">
                                        {{ t('common.buttons.next') }}
                                        <ChevronRight class="ml-2 h-5 w-5" />
                                    </Button>
                                </div>
                            </div>

                            <!-- STEP 2: CUSTOMER SELECTION -->
                            <div v-else-if="currentStep === 2" key="step2" class="space-y-8">
                                <Deferred data="customers">
                                    <template #fallback>
                                        <SelectionSkeleton />
                                    </template>
                                    <transition enter-active-class="transition-opacity duration-150 ease-out"
                                        enter-from-class="opacity-0" enter-to-class="opacity-100">
                                        <CustomerSelectionStep :customers="customers || []"
                                            :model-value="values.customerId ?? null"
                                            :customer-types="customerTypes || []" :industries="industries || []"
                                            :countries="countries || []" :payment-terms="paymentTerms || []"
                                            :delivery-terms="deliveryTerms || []"
                                            :shipping-methods="shippingMethods || []"
                                            :terms-packages="termsPackages || []"
                                            :workspace-country-id="defaultSettings?.countryId"
                                            :terms-package-id="values.termsPackageId"
                                            :payment-term-type-id="values.paymentTermTypeId"
                                            :delivery-term-type-id="values.deliveryTermTypeId"
                                            :shipping-method-type-id="values.shippingMethodTypeId"
                                            :notes="values.notes"
                                            @update:model-value="setFieldValue('customerId', $event)"
                                            @update:terms-package-id="setFieldValue('termsPackageId', $event)"
                                            @update:payment-term-type-id="setFieldValue('paymentTermTypeId', $event)"
                                            @update:delivery-term-type-id="setFieldValue('deliveryTermTypeId', $event)"
                                            @update:shipping-method-type-id="setFieldValue('shippingMethodTypeId', $event)"
                                            @update:notes="setFieldValue('notes', $event)"
                                            @select="handleCustomerSelect" />
                                    </transition>
                                </Deferred>

                                <div class="flex items-center justify-between pt-8 border-t border-border/50">
                                    <Button variant="ghost" @click="handleBack" class="rounded-xl h-12 px-6">
                                        <ChevronLeft class="mr-2 h-4 w-4" />
                                        {{ t('common.buttons.back') }}
                                    </Button>
                                    <Button @click="handleNext" :disabled="!canGoNext" size="lg"
                                        class="rounded-2xl px-12 h-14 text-lg shadow-lg shadow-primary/20 transition-all hover:scale-[1.02] active:scale-[0.98]">
                                        {{ t('common.buttons.next') }}
                                        <ChevronRight class="ml-2 h-5 w-5" />
                                    </Button>
                                </div>
                            </div>

                            <!-- STEP 3: SYSTEM SELECTION -->
                            <div v-else-if="currentStep === 3" key="step3" class="space-y-8">
                                <!-- Sub-step 1: Category Selection -->
                                <Transition mode="out-in" name="fade-slide">
                                    <div v-if="showCategorySelection" key="cat">
                                        <SystemGeneralCategoryStep :categories="generalCategories || []"
                                            :model-value="values.systemGeneralCategoryId ?? null"
                                            @select="(cat) => { handleCategorySelect(cat); showCategorySelection = false; }" />
                                    </div>

                                    <!-- Sub-step 2: System Selection -->
                                    <div v-else key="sys">
                                        <SystemSelectionStep :key="`system-${selectedSystemId}`"
                                            :systems="filteredSystems" :model-value="selectedSystemId"
                                            @select="handleSystemSelect" />
                                    </div>
                                </Transition>

                                <div class="flex items-center justify-between pt-8 border-t border-border/50">
                                    <Button variant="ghost" @click="handleBack" class="rounded-xl h-12 px-6">
                                        <ChevronLeft class="mr-2 h-4 w-4" />
                                        {{ t('common.buttons.back') }}
                                    </Button>
                                    <Button @click="handleNext" :disabled="!canGoNext" size="lg"
                                        class="rounded-2xl px-12 h-14 text-lg shadow-lg shadow-primary/20 transition-all hover:scale-[1.02] active:scale-[0.98]">
                                        {{ t('common.buttons.next') }}
                                        <ChevronRight class="ml-2 h-5 w-5" />
                                    </Button>
                                </div>
                            </div>

                            <!-- STEP 4: ITEMS SELECTION -->
                            <div v-else-if="currentStep === 4" key="step4" class="space-y-8">
                                <Deferred data="systemCategories">
                                    <template #fallback>
                                        <SelectionSkeleton />
                                    </template>
                                    <ItemsSelectionStep :model-value="values.items || []"
                                        @update:model-value="setFieldValue('items', $event)"
                                        @update-global-discount="setFieldValue('globalDiscount', $event)"
                                        @update:packaging-cost="setFieldValue('packagingCost', $event)"
                                        @update:delivery-cost="setFieldValue('deliveryCost', $event)"
                                        :system-id="values.systemId" :country-id="defaultSettings?.countryId"
                                        :currency-code="defaultSettings?.currencyCode"
                                        :currency-symbol="defaultSettings?.currencySymbol"
                                        :customer-discount-percent="customerDiscountPercent"
                                        :packaging-cost="values.packagingCost ?? 0"
                                        :delivery-cost="values.deliveryCost ?? 0"
                                        :global-discount="values.globalDiscount ?? 0" />
                                </Deferred>

                                <div class="flex items-center justify-between pt-8 border-t border-border/50">
                                    <Button variant="ghost" @click="handleBack" class="rounded-xl h-12 px-6">
                                        <ChevronLeft class="mr-2 h-4 w-4" />
                                        {{ t('common.buttons.back') }}
                                    </Button>
                                    <Button @click="handleNext" :disabled="!canGoNext" size="lg"
                                        class="rounded-2xl px-12 h-14 text-lg shadow-lg shadow-primary/20 transition-all hover:scale-[1.02] active:scale-[0.98]">
                                        {{ t('common.buttons.next') }}
                                        <ChevronRight class="ml-2 h-5 w-5" />
                                    </Button>
                                </div>
                            </div>

                            <div v-else-if="currentStep === 5" key="step5" class="space-y-8">
                            <SummaryStep :offer-id="offerId" :customer-id="values.customerId"
                                :system-id="values.systemId" :title="values.title" :items="values.items"
                                :vat-rate="values.vatRate" :currency-code="defaultSettings?.currencyCode"
                                :currency-symbol="defaultSettings?.currencySymbol"
                                :country-id="defaultSettings?.countryId" :countries="countries"
                                :payment-terms="paymentTerms" :delivery-terms="deliveryTerms"
                                :shipping-methods="shippingMethods"
                                :terms-packages="termsPackages" :customers="customers" :systems="systems"
                                :general-categories="generalCategories"
                                :customer-discount-percent="customerDiscountPercent"
                                :global-discount="values.globalDiscount ?? 0"
                                :packaging-cost="values.packagingCost ?? 0"
                                :delivery-cost="values.deliveryCost ?? 0"
                                :terms-package-id="values.termsPackageId"
                                :payment-term-type-id="values.paymentTermTypeId"
                                :delivery-term-type-id="values.deliveryTermTypeId"
                                :shipping-method-type-id="values.shippingMethodTypeId"
                                :is-confirmed="existingOffer?.is_confirmed" @confirmed="handleOfferConfirmed"
                                @back="handleBack" />
                            </div>

                            <div v-else key="other" class="flex flex-col items-center justify-center py-24 text-center">
                                <h2 class="text-3xl font-bold mb-4 tracking-tight">Step {{ currentStep }}</h2>
                                <p class="text-muted-foreground mb-8">{{ t('offers.messages.finalizing') }}</p>
                                <Button variant="outline" @click="handleBack"
                                    class="rounded-2xl h-14 px-10 border-2 font-bold">{{
                                        t('common.buttons.back') }}</Button>
                            </div>
                        </transition>
                    </div>
                </ScrollArea>
            </div>
        </div>
    </AppLayout>
</template>

<style scoped>
.fade-slide-enter-active,
.fade-slide-leave-active {
    transition: all 0.3s ease;
}

.fade-slide-enter-from,
.fade-slide-leave-to {
    opacity: 0;
    transform: translateX(10px);
}
</style>
