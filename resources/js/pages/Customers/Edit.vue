<template>
    <AppLayout :breadcrumbs="breadcrumbs">

        <Head :title="`${t('common.edit')} - ${customer.display_name || t('customers.customer')}`" />

        <form @submit.prevent="onSubmit"
            class="flex flex-1 flex-col gap-8 px-6 py-10 lg:px-10 max-w-7xl mx-auto w-full">
            
            <Alert v-if="Object.keys(errors).length > 0" variant="destructive">
                <AlertTitle>{{ t('common.validationError') }}</AlertTitle>
                <AlertDescription>
                   {{ t('common.checkFormForErrors') }}
                </AlertDescription>
            </Alert>
            <!-- Header Section -->
            <div
                class="relative overflow-hidden group border-zinc-200/50 dark:border-white/5 bg-white/50 dark:bg-zinc-900/50 backdrop-blur-xl p-8 rounded-3xl shadow-xl shadow-zinc-900/5 dark:shadow-white/5 transition-all duration-500 hover:shadow-2xl">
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
                                    {{ initials }}
                                </AvatarFallback>
                            </Avatar>
                        </div>
                        <div class="space-y-1.5">
                            <h1
                                class="text-3xl font-black text-zinc-900 dark:text-white tracking-tight leading-none group-hover:text-primary transition-colors">
                                {{ customer.display_name || customer.name || customer.company }}
                            </h1>
                            <div class="flex items-center gap-4">
                                <p
                                    class="text-sm font-medium text-zinc-500 dark:text-zinc-400 uppercase tracking-widest">
                                    {{ t('customers.forms.editTitle') }}
                                </p>
                                <div v-if="customer.map_colors?.length" class="flex flex-wrap gap-2">
                                    <div v-for="color in customer.map_colors" :key="color"
                                        class="flex items-center gap-1.5 px-3 py-1 rounded-full border bg-white/40 dark:bg-zinc-950/40 backdrop-blur-sm shadow-sm transition-all hover:scale-105"
                                        :class="[color === 'red' ? 'border-red-500/20 text-red-500' :
                                            color === 'green' ? 'border-emerald-500/20 text-emerald-500' :
                                                color === 'blue' ? 'border-blue-500/20 text-blue-500' :
                                                    color === 'yellow' ? 'border-yellow-500/20 text-yellow-500' :
                                                        color === 'orange' ? 'border-orange-500/20 text-orange-500' : 'border-zinc-500/20 text-zinc-500']">
                                        <div class="h-1.5 w-1.5 rounded-full animate-pulse"
                                            :class="[color === 'red' ? 'bg-red-500 shadow-[0_0_8px_rgba(239,68,68,0.5)]' :
                                                color === 'green' ? 'bg-emerald-500 shadow-[0_0_8px_rgba(16,185,129,0.5)]' :
                                                    color === 'blue' ? 'bg-blue-500 shadow-[0_0_8px_rgba(59,130,246,0.5)]' :
                                                        color === 'yellow' ? 'bg-yellow-500 shadow-[0_0_8px_rgba(234,179,8,0.5)]' :
                                                            color === 'orange' ? 'bg-orange-500 shadow-[0_0_8px_rgba(249,115,22,0.5)]' : 'bg-zinc-500']">
                                        </div>
                                        <span class="text-[10px] font-bold uppercase tracking-wider">
                                            {{ t(`maps.revenue.${color}`) }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <Button type="button" variant="outline" @click="handleToggleStatus"
                            class="h-11 px-6 bg-white/50 dark:bg-zinc-800/50 border-zinc-200 dark:border-white/5 transition-all shadow-sm rounded-xl font-bold tracking-tight"
                            :class="customer.is_active
                                ? 'hover:bg-amber-50 dark:hover:bg-amber-500/10 hover:text-amber-600 dark:hover:text-amber-400 hover:border-amber-300 dark:hover:border-amber-500/30'
                                : 'hover:bg-emerald-50 dark:hover:bg-emerald-500/10 hover:text-emerald-600 dark:hover:text-emerald-400 hover:border-emerald-300 dark:hover:border-emerald-500/30'">
                            <Power class="mr-2.5 h-4 w-4" />
                            {{ customer.is_active ? t('customers.deactivate') : t('customers.activate') }}
                        </Button>
                        <Button type="button" variant="outline" @click="handleCancel"
                            class="h-11 px-6 bg-white/50 dark:bg-zinc-800/50 border-zinc-200 dark:border-white/5 hover:bg-zinc-100 dark:hover:bg-white/10 hover:text-destructive transition-all shadow-sm rounded-xl font-bold tracking-tight">
                            <X class="mr-2.5 h-4 w-4" />
                            {{ t('customers.forms.cancel') }}
                        </Button>
                        <Button type="submit" :disabled="isSubmitting"
                            class="h-11 px-8 rounded-xl font-black uppercase tracking-widest text-[11px] shadow-lg shadow-primary/20 hover:shadow-primary/40 transition-all">
                            <Loader2 v-if="isSubmitting" class="mr-2.5 h-4 w-4 animate-spin" />
                            <Save v-else class="mr-2.5 h-4 w-4" />
                            {{ isSubmitting ? t('common.saving') : t('customers.forms.saveButton') }}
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
                                    t('customers.forms.editDescription') }}</span>
                            </div>
                        </div>
                    </AccordionTrigger>
                    <AccordionContent class="px-8 pb-8 pt-6" force-mount>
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
                    <AccordionContent class="px-8 pb-8 pt-6" force-mount>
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
                    <AccordionContent class="px-8 pb-8 pt-6" force-mount>
                        <CustomerDiscountsForm />
                    </AccordionContent>
                </AccordionItem>
            </Accordion>

            <!-- Notes & Additional Info -->
            <div class="space-y-6 pt-8 border-t border-zinc-200/50 dark:border-white/5 mt-8">
                <div class="flex items-center gap-3 text-zinc-500 dark:text-zinc-400 mb-4 px-2">
                    <div class="flex h-10 w-10 items-center justify-center rounded-2xl bg-zinc-100 dark:bg-white/5 transition-all group-hover:scale-110">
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
                    <span class="text-xs font-bold uppercase tracking-wider">{{ t('common.status') }}: {{ t('common.editingMode') }}</span>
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
                        <Save v-else class="mr-2.5 h-4 w-5" />
                        {{ isSubmitting ? t('common.saving') : t('customers.forms.saveButton') }}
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
            @payment-term-deleted="handlePaymentTermDeleted"
            @delivery-term-created="handleDeliveryTermCreated" @delivery-term-updated="handleDeliveryTermUpdated"
            @delivery-term-deleted="handleDeliveryTermDeleted"
            @shipping-method-created="handleShippingMethodCreated"
            @shipping-method-updated="handleShippingMethodUpdated"
            @shipping-method-deleted="handleShippingMethodDeleted" />


    </AppLayout>
</template>

<script setup lang="ts">
import { computed, ref, onMounted, watch, unref, toRef } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import {
    Accordion,
    AccordionContent,
    AccordionItem,
    AccordionTrigger,
} from '@/shared/components/ui/accordion';
import { Button } from '@/shared/components/ui/button';
import { Input } from '@/shared/components/ui/input';
import { Textarea } from '@/shared/components/ui/textarea';
import { Label } from '@/shared/components/ui/label';
import { Card, CardContent, CardHeader, CardTitle } from '@/shared/components/ui/card';
import {
    FormControl,
    FormField,
    FormItem,
    FormLabel,
    FormMessage,
} from '@/shared/components/ui/form';
import { Alert, AlertDescription, AlertTitle } from '@/shared/components/ui/alert';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/shared/components/ui/select';
import { Avatar, AvatarFallback } from '@/shared/components/ui/avatar';
import {
    X,
    Save,
    Plus,
    User,
    Phone,
    MapPin,
    Briefcase,
    Percent,
    FileText,
    AlertCircle,
    Loader2,
    Power,
} from 'lucide-vue-next';
import { useCustomerFormState } from '@/Customers/Composables/useCustomerFormState';
import { index as customersIndex, toggleStatus } from '@/actions/Src/Presentation/CustomersManagement/Controllers/CustomerController';
import type { Customer, CustomerType, Industry, Country, ReferenceDataType } from '@/Customers/Types';
import TermsPackageManager from '@/TermsPackages/Components/TermsPackageManager.vue';
import type { TermsPackage } from '@/TermsPackages/Types';
import { useI18n } from 'vue-i18n';
import CustomerBasicInfoForm from '@/Customers/Components/Forms/CustomerBasicInfoForm.vue';
import CustomerAddressForm from '@/Customers/Components/Forms/CustomerAddressForm.vue';
import CustomerPreferencesForm from '@/Customers/Components/Forms/CustomerPreferencesForm.vue';
import CustomerDiscountsForm from '@/Customers/Components/Forms/CustomerDiscountsForm.vue';
import CustomerNotesForm from '@/Customers/Components/Forms/CustomerNotesForm.vue';

const { t } = useI18n();

interface Props {
    customer: Customer;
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

// Map props for generic reference data
const customerTypes = computed(() => props.availableCustomerTypes);
const industries = computed(() => props.availableIndustries);
const countries = computed(() => props.availableCountries);

// Use current consolidated form state hook
const {
    onSubmit,
    setFieldValue,
    values,
    errors,
    isSubmitting,
    localTermsPackages,
    localPaymentTerms,
    localDeliveryTerms,
    localShippingMethods,
    termsPackagesKey,
    activePackage,
    handlePackageCreated,
    handlePackageUpdated,
    handlePackageDeleted,
    handlePaymentTermCreated,
    handlePaymentTermUpdated,
    handlePaymentTermDeleted,
    handleDeliveryTermCreated,
    handleDeliveryTermUpdated,
    handleDeliveryTermDeleted,
    handleShippingMethodCreated,
    handleShippingMethodUpdated,
    handleShippingMethodDeleted,
    hasSectionError,
    initials,
} = useCustomerFormState('edit', props.customer.id, {
    customer: toRef(props, 'customer'),
    customerTypes: props.availableCustomerTypes,
    industries: props.availableIndustries,
    countries: props.availableCountries,
    paymentTerms: props.availablePaymentTerms,
    deliveryTerms: props.availableDeliveryTerms,
    shippingMethods: props.availableShippingMethods,
    termsPackages: props.termsPackages,
    workspaceCountryId: props.workspaceCountryId,
    redirect: true, // Pages should redirect on success
});

const breadcrumbs = [
    { label: t('common.home'), href: '/', title: t('common.home') },
    { label: t('customers.title'), href: customersIndex().url, title: t('customers.title') },
    { label: t('common.edit'), href: '#', title: t('common.edit') },
];

const showTermsPackageManager = ref(false);

const handleCancel = () => router.visit(customersIndex().url);

const handleToggleStatus = () => {
    const route = toggleStatus(props.customer.id);
    router.post(route.url, {}, {
        preserveScroll: true,
    });
};

onMounted(() => {
    // Initialization handled by composable
});
</script>

<style scoped>
.required::after {
    content: ' *';
    color: hsl(var(--destructive));
}
</style>
