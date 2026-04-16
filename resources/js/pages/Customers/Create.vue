<template>
    <AppLayout :breadcrumbs="breadcrumbs">

        <Head :title="t('customers.forms.createTitle')" />

        <form @submit.prevent="onSubmit"
            class="flex flex-1 flex-col gap-8 px-6 py-10 lg:px-10 max-w-7xl mx-auto w-full">
            
            <Alert v-if="Object.keys(errors).length > 0" variant="destructive">
                <AlertTitle>Validation Error</AlertTitle>
                <AlertDescription>
                   Please check the form for errors.
                </AlertDescription>
            </Alert>
            <!-- Header Section -->
            <div
                class="relative overflow-hidden group border-zinc-200/50 dark:border-white/5 bg-white/50 dark:bg-zinc-900/50 backdrop-blur-xl p-8 rounded-3xl shadow-xl shadow-zinc-900/5 dark:shadow-white/5 transition-all duration-500 hover:shadow-2xl">
                
                <div
                    class="absolute -top-12 -right-12 h-64 w-64 rounded-full bg-primary/5 blur-3xl transition-all duration-1000 group-hover:bg-primary/10">
                </div>

                <div class="relative flex flex-col md:flex-row md:items-center justify-between gap-8">
                    <div class="flex items-center gap-6">
                        <div class="relative group/avatar">
                            <div
                                class="absolute inset-0 bg-primary/20 rounded-2xl blur-xl group-hover/avatar:blur-2xl transition-all duration-500 opacity-0 group-hover/avatar:opacity-100">
                            </div>
                            <Avatar class="h-20 w-20 rounded-2xl border-2 border-white dark:border-zinc-800 shadow-xl">
                                <AvatarFallback
                                    class="bg-zinc-100 dark:bg-zinc-800 text-2xl font-bold text-zinc-900 dark:text-white">
                                    <User class="h-10 w-10 text-zinc-400" />
                                </AvatarFallback>
                            </Avatar>
                        </div>
                        <div class="space-y-1.5">
                            <h1
                                class="text-3xl font-black text-zinc-900 dark:text-white tracking-tight leading-none group-hover:text-primary transition-colors">
                                {{ values.name || values.company || t('customers.forms.createTitle') }}
                            </h1>
                            <div class="flex items-center gap-4">
                                <p
                                    class="text-sm font-medium text-zinc-500 dark:text-zinc-400 uppercase tracking-widest">
                                    {{ t('customers.forms.createDescription') }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <Button type="button" variant="outline" @click="handleCancel"
                            class="h-11 px-6 bg-white/50 dark:bg-zinc-800/50 border-zinc-200 dark:border-white/5 hover:bg-zinc-100 dark:hover:bg-white/10 hover:text-destructive transition-all shadow-sm rounded-xl font-bold tracking-tight">
                            <X class="mr-2.5 h-4 w-4" />
                            {{ t('customers.forms.cancel') }}
                        </Button>
                        <Button type="submit" :disabled="isSubmitting"
                            class="h-11 px-8 rounded-xl font-black uppercase tracking-widest text-[11px] shadow-lg shadow-primary/20 hover:shadow-primary/40 transition-all">
                            <Loader2 v-if="isSubmitting" class="mr-2.5 h-4 w-4 animate-spin" />
                            <Plus v-else class="mr-2.5 h-4 w-4" />
                            {{ isSubmitting ? t('common.saving') : t('customers.forms.createButton') }}
                        </Button>
                    </div>
                </div>
            </div>

            <!-- Form Body with Glassmorphic Accordions -->
            <Accordion type="multiple"
                :default-value="['basic', 'contact', 'address', 'classification', 'preferences', 'discounts']"
                class="space-y-6">

                <!-- Basic Information Section -->
                <AccordionItem value="basic"
                    class="overflow-hidden border-zinc-200/50 dark:border-white/5 bg-white/50 dark:bg-zinc-900/50 backdrop-blur-xl rounded-3xl shadow-lg transition-all border-b-0">
                    <AccordionTrigger
                        class="px-8 py-6 hover:no-underline cursor-pointer hover:bg-zinc-50/50 dark:hover:bg-white/[0.02] transition-colors group/trigger border-b border-zinc-200/50 dark:border-white/5">
                        <div class="flex items-center gap-4">
                            <div
                                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-primary/10 text-primary transition-all group-hover/trigger:scale-110">
                                <User class="h-5 w-5" />
                            </div>
                            <div class="text-left">
                                <span class="block text-xs font-black uppercase tracking-[0.2em]"
                                    :class="hasSectionError(['name', 'email', 'company', 'salutation', 'phone', 'mobile', 'fax', 'website', 'preferred_contact_method', 'customer_type_id', 'industry_id', 'tax_number', 'vat_number', 'vat_id_number']) ? 'text-red-500' : 'text-zinc-500'">
                                    {{ t('customers.sections.basicInfo.title') }}
                                    <AlertCircle v-if="hasSectionError(['name', 'email', 'company', 'salutation', 'phone', 'mobile', 'fax', 'website', 'preferred_contact_method', 'customer_type_id', 'industry_id', 'tax_number', 'vat_number', 'vat_id_number'])" class="w-4 h-4 ml-2 inline-block" />
                                </span>
                                <span class="text-[10px] font-bold text-zinc-400">{{
                                    t('customers.forms.createDescription') }}</span>
                            </div>
                        </div>
                    </AccordionTrigger>
                    <AccordionContent class="px-8 py-8" force-mount>
                        <CustomerBasicInfoForm :customer-types="customerTypes" :industries="industries" />
                    </AccordionContent>
                </AccordionItem>


                <!-- Address Section -->
                <AccordionItem value="address"
                    class="overflow-hidden border-zinc-200/50 dark:border-white/5 bg-white/50 dark:bg-zinc-900/50 backdrop-blur-xl rounded-3xl shadow-lg transition-all border-b-0">
                    <AccordionTrigger
                        class="px-8 py-6 hover:no-underline cursor-pointer hover:bg-zinc-50/50 dark:hover:bg-white/[0.02] transition-colors group/trigger border-b border-zinc-200/50 dark:border-white/5">
                        <div class="flex items-center gap-4">
                            <div
                                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-primary/10 text-primary transition-all group-hover/trigger:scale-110">
                                <MapPin class="h-5 w-5" />
                            </div>
                            <div class="text-left">
                                <span class="block text-xs font-black uppercase tracking-[0.2em]"
                                    :class="hasSectionError(['street', 'city', 'postal_code', 'state', 'address_country_id']) ? 'text-red-500' : 'text-zinc-500'">
                                    {{ t('customers.sections.address.title') }}
                                    <AlertCircle v-if="hasSectionError(['street', 'city', 'postal_code', 'state', 'address_country_id'])" class="w-4 h-4 ml-2 inline-block" />
                                </span>
                                <span class="text-[10px] font-bold text-zinc-400">{{
                                    t('customers.sections.address.title') }}</span>
                            </div>
                        </div>
                    </AccordionTrigger>
                    <AccordionContent class="px-8 py-8" force-mount>
                        <CustomerAddressForm :countries="countries" :workspace-country-id="workspaceCountryId" />
                    </AccordionContent>
                </AccordionItem>


                <!-- Business Preference Section -->
                <AccordionItem value="preferences"
                    class="overflow-hidden border-zinc-200/50 dark:border-white/5 bg-white/50 dark:bg-zinc-900/50 backdrop-blur-xl rounded-3xl shadow-lg transition-all border-b-0">
                    <AccordionTrigger
                        class="px-8 py-6 hover:no-underline cursor-pointer hover:bg-zinc-50/50 dark:hover:bg-white/[0.02] transition-colors group/trigger border-b border-zinc-200/50 dark:border-white/5">
                        <div class="flex items-center gap-4">
                            <div
                                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-primary/10 text-primary transition-all group-hover/trigger:scale-110">
                                <Briefcase class="h-5 w-5" />
                            </div>
                            <div class="text-left">
                                <span class="block text-xs font-black uppercase tracking-[0.2em]"
                                    :class="hasSectionError(['terms_package_id', 'payment_term_type_id', 'delivery_term_type_id', 'shipping_method_type_id']) ? 'text-red-500' : 'text-zinc-500'">
                                    {{ t('customers.sections.paymentTerms.title') }}
                                    <AlertCircle v-if="hasSectionError(['terms_package_id', 'payment_term_type_id', 'delivery_term_type_id', 'shipping_method_type_id'])" class="w-4 h-4 ml-2 inline-block" />
                                </span>
                                <span class="text-[10px] font-bold text-zinc-400">{{
                                    t('customers.sections.paymentTerms.title') }}</span>
                            </div>
                        </div>
                    </AccordionTrigger>
                    <AccordionContent class="px-8 pb-8 pt-6" force-mount>
                        <CustomerPreferencesForm 
                            :active-package="activePackage"
                            :payment-terms="localPaymentTerms"
                            :delivery-terms="localDeliveryTerms"
                            :shipping-methods="localShippingMethods" 
                        />
                    </AccordionContent>
                </AccordionItem>

                <!-- Discounts Section -->
                <AccordionItem value="discounts"
                    class="overflow-hidden border-zinc-200/50 dark:border-white/5 bg-white/50 dark:bg-zinc-900/50 backdrop-blur-xl rounded-3xl shadow-lg transition-all border-b-0">
                    <AccordionTrigger
                        class="px-8 py-6 hover:no-underline cursor-pointer hover:bg-zinc-50/50 dark:hover:bg-white/[0.02] transition-colors group/trigger border-b border-zinc-200/50 dark:border-white/5">
                        <div class="flex items-center gap-4">
                            <div
                                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-primary/10 text-primary transition-all group-hover/trigger:scale-110">
                                <Percent class="h-5 w-5" />
                            </div>
                            <div class="text-left">
                                <span class="block text-xs font-black uppercase tracking-[0.2em]"
                                    :class="errors && Object.keys(errors).some(k => k.startsWith('discounts')) ? 'text-red-500' : 'text-zinc-500'">
                                    {{ t('customers.sections.discounts.title') }}
                                    <AlertCircle v-if="errors && Object.keys(errors).some(k => k.startsWith('discounts'))" class="w-4 h-4 ml-2 inline-block" />
                                </span>
                                <span class="text-[10px] font-bold text-zinc-400">{{
                                    t('customers.sections.discounts.discountInPercent') }}</span>
                            </div>
                        </div>
                    </AccordionTrigger>
                    <AccordionContent force-mount class="px-8 py-8">
                        <CustomerDiscountsForm />
                    </AccordionContent>
                </AccordionItem>
            </Accordion>

            <!-- Bottom Sections -->
            <div class="space-y-6 pt-8 border-t border-zinc-200/50 dark:border-white/5 mt-8">
                <div class="flex items-center gap-3 text-zinc-500 dark:text-zinc-400 mb-4 px-2">
                   <div class="flex h-10 w-10 items-center justify-center rounded-2xl bg-zinc-100 dark:bg-white/5">
                       <FileText class="h-5 w-5" />
                   </div>
                   <div class="text-left">
                       <span class="block text-xs font-black uppercase tracking-[0.2em] text-zinc-500">
                           {{ t('customers.sections.additionalInfo.title') }}
                       </span>
                   </div>
               </div>
               <CustomerNotesForm />
            </div>

            <!-- Action Buttons Footer -->
            <div
                class="flex flex-col md:flex-row items-center justify-between gap-6 p-8 rounded-3xl border border-zinc-200/50 dark:border-white/5 bg-zinc-50/50 dark:bg-zinc-900/50 backdrop-blur-xl mt-4">
                <div class="flex items-center gap-3 text-zinc-400">
                    <div class="h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></div>
                    <span class="text-xs font-bold uppercase tracking-wider">{{ t('common.status') }}: Creation
                        Mode</span>
                </div>
                <div class="flex items-center gap-4 w-full md:w-auto">
                    <Button type="button" variant="outline" size="lg" @click="handleCancel"
                        class="flex-1 md:flex-none h-14 px-8 bg-white/50 dark:bg-zinc-800/50 border-zinc-200 dark:border-white/5 hover:bg-zinc-100 dark:hover:bg-white/10 transition-all shadow-sm rounded-2xl font-black uppercase tracking-widest text-[11px]">
                        <X class="mr-2.5 h-4 w-4" />
                        {{ t('customers.forms.cancel') }}
                    </Button>
                    <Button type="submit" size="lg" :disabled="isSubmitting"
                        class="flex-1 md:flex-none h-14 px-12 rounded-2xl font-black uppercase tracking-widest text-[11px] shadow-xl shadow-primary/20 hover:shadow-primary/40 transition-all">
                        <Loader2 v-if="isSubmitting" class="mr-2.5 h-4 w-4 animate-spin" />
                        <Plus v-else class="mr-2.5 h-4 w-4" />
                        {{ isSubmitting ? t('common.saving') : t('customers.forms.createButton') }}
                    </Button>
                </div>
            </div>
        </form>

        <!-- Terms Package Manager Dialog -->
        <TermsPackageManager v-model:open="showTermsPackageManager" :packages="localTermsPackages"
            :payment-term-types="(localPaymentTerms as any) || []"
            :delivery-term-types="(localDeliveryTerms as any) || []"
            :shipping-method-types="(localShippingMethods as any) || []"
            @package-created="handlePackageCreated" @package-updated="handlePackageUpdated"
            @package-deleted="handlePackageDeleted" @update:packages="localTermsPackages = $event"
            @payment-term-created="handlePaymentTermCreated" @payment-term-updated="handlePaymentTermUpdated"
            @delivery-term-created="handleDeliveryTermCreated" @delivery-term-updated="handleDeliveryTermUpdated"
            @shipping-method-created="handleShippingMethodCreated"
            @shipping-method-updated="handleShippingMethodUpdated" />


    </AppLayout>
</template>

<script setup lang="ts">
import { computed, ref, watch, unref } from 'vue';
import { Head } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import {
    Accordion,
    AccordionContent,
    AccordionItem,
    AccordionTrigger,
} from '@/shared/components/ui/accordion';
import { Button } from '@/shared/components/ui/button';
import { Avatar, AvatarFallback } from '@/shared/components/ui/avatar';
import { Alert, AlertDescription, AlertTitle } from '@/shared/components/ui/alert';
import {
    X,
    Plus,
    User,
    MapPin,
    Building2,
    Percent,
    FileText,
    Briefcase,
    AlertCircle,
    Loader2,
} from 'lucide-vue-next';
import CustomerBasicInfoForm from '@/Customers/Components/Forms/CustomerBasicInfoForm.vue';
import CustomerAddressForm from '@/Customers/Components/Forms/CustomerAddressForm.vue';
import CustomerPreferencesForm from '@/Customers/Components/Forms/CustomerPreferencesForm.vue';
import CustomerDiscountsForm from '@/Customers/Components/Forms/CustomerDiscountsForm.vue';
import CustomerNotesForm from '@/Customers/Components/Forms/CustomerNotesForm.vue';
import { useCustomerForm } from '@/Customers/Composables/useCustomerForm';
import { index as customersIndex } from '@/actions/Src/Presentation/CustomersManagement/Controllers/CustomerController';
import type { CustomerType, Industry, Country, ReferenceDataType } from '@/Customers/Types';
import TermsPackageManager from '@/TermsPackages/Components/TermsPackageManager.vue';
import type { TermsPackage } from '@/TermsPackages/Types';
import { useI18n } from 'vue-i18n';

const { t } = useI18n();

interface Props {
    availableCustomerTypes: CustomerType[];
    availableIndustries: Industry[];
    availableCountries: Country[];
    availablePaymentTerms: ReferenceDataType[];
    availableDeliveryTerms: ReferenceDataType[];
    availableShippingMethods: ReferenceDataType[];
    termsPackages: TermsPackage[];
    workspaceCountryId?: number;
}

const props = defineProps<Props>();

// Local state for updates without page reload
const localTermsPackages = ref<TermsPackage[]>([]);
const localPaymentTerms = ref<ReferenceDataType[]>([]);
const localDeliveryTerms = ref<ReferenceDataType[]>([]);
const localShippingMethods = ref<ReferenceDataType[]>([]);
const termsPackagesKey = ref(0);

// Initialize state
watch(() => props.termsPackages, (val) => { if (val) localTermsPackages.value = [...val]; }, { immediate: true, deep: true });
watch(() => props.availablePaymentTerms, (val) => { if (val) localPaymentTerms.value = [...val]; }, { immediate: true, deep: true });
watch(() => props.availableDeliveryTerms, (val) => { if (val) localDeliveryTerms.value = [...val]; }, { immediate: true, deep: true });
watch(() => props.availableShippingMethods, (val) => { if (val) localShippingMethods.value = [...val]; }, { immediate: true, deep: true });
// Map props
const customerTypes = computed(() => props.availableCustomerTypes);
const industries = computed(() => props.availableIndustries);
const countries = computed(() => props.availableCountries);

const breadcrumbs = [
    { label: t('common.home'), href: '/', title: 'Home' },
    { label: t('customers.title'), href: customersIndex().url, title: 'Customers' },
    { label: t('common.create'), href: '#', title: 'Create Customer' },
];

// Initialize form
const { onSubmit, setFieldValue, values, errors, isSubmitting } = useCustomerForm('create', undefined, {
    discounts: [],
    address_country_id: props.workspaceCountryId || undefined
});

const hasSectionError = (fields: string[]): boolean => {
    const errorsObj = unref(errors);
    if (!errorsObj || typeof errorsObj !== 'object') return false;
    return fields.some(field => {
        const errorValue = errorsObj[field];
        return errorValue !== undefined && errorValue !== null && errorValue !== '';
    });
};

const activePackage = computed(() => {
    return localTermsPackages.value && localTermsPackages.value.length > 0
        ? localTermsPackages.value[0]
        : null;
});

const showTermsPackageManager = ref(false);

const handleCancel = () => customersIndex().visit();

const handlePackageCreated = (pkg: TermsPackage) => {
    // No-op for customer create except maybe auto-select if we wanted to
};

const handlePackageUpdated = (pkg: TermsPackage) => { };
const handlePackageDeleted = (id: number) => { };

const handlePaymentTermCreated = (item: any) => { localPaymentTerms.value.push(item); localPaymentTerms.value = [...localPaymentTerms.value]; termsPackagesKey.value++; setFieldValue('payment_term_type_id', item.id); };
const handlePaymentTermUpdated = (item: any) => { const index = localPaymentTerms.value.findIndex(i => i.id === item.id); if (index !== -1) { localPaymentTerms.value[index] = item; localPaymentTerms.value = [...localPaymentTerms.value]; termsPackagesKey.value++; } };
const handleDeliveryTermCreated = (item: any) => { localDeliveryTerms.value.push(item); localDeliveryTerms.value = [...localDeliveryTerms.value]; termsPackagesKey.value++; setFieldValue('delivery_term_type_id', item.id); };
const handleDeliveryTermUpdated = (item: any) => { const index = localDeliveryTerms.value.findIndex(i => i.id === item.id); if (index !== -1) { localDeliveryTerms.value[index] = item; localDeliveryTerms.value = [...localDeliveryTerms.value]; termsPackagesKey.value++; } };
const handleShippingMethodCreated = (item: any) => { localShippingMethods.value.push(item); localShippingMethods.value = [...localShippingMethods.value]; termsPackagesKey.value++; setFieldValue('shipping_method_type_id', item.id); };
const handleShippingMethodUpdated = (item: any) => { const index = localShippingMethods.value.findIndex(i => i.id === item.id); if (index !== -1) { localShippingMethods.value[index] = item; localShippingMethods.value = [...localShippingMethods.value]; termsPackagesKey.value++; } };
</script>

<style scoped>
.required::after {
    content: ' *';
    color: hsl(var(--destructive));
}
</style>
