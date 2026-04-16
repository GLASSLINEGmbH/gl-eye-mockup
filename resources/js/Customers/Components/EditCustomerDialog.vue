<template>
    <Dialog :open="open" @update:open="$emit('update:open', $event)">
        <DialogContent
            class="max-w-[1280px] sm:max-w-[1280px] h-[90vh] bg-zinc-50/80 dark:bg-zinc-950/80 backdrop-blur-2xl border-zinc-200 dark:border-white/10 shadow-2xl p-0 overflow-hidden rounded-[2rem] flex flex-col">
            <!-- Animated Background Blobs -->
            <div
                class="absolute -top-24 -right-24 h-96 w-96 rounded-full bg-primary/5 blur-[120px] pointer-events-none">
            </div>
            <div
                class="absolute -bottom-24 -left-24 h-96 w-96 rounded-full bg-blue-500/5 blur-[120px] pointer-events-none">
            </div>

            <DialogHeader
                class="relative px-10 py-8 border-b border-zinc-200/50 dark:border-white/5 bg-white/40 dark:bg-zinc-900/40 backdrop-blur-md">
                <div class="flex items-center gap-5">
                    <div
                        class="flex h-14 w-14 items-center justify-center rounded-2xl bg-amber-500 shadow-lg shadow-amber-500/20">
                        <User class="h-7 w-7 text-white" />
                    </div>
                    <div class="space-y-1">
                        <DialogTitle
                            class="text-3xl font-black text-zinc-900 dark:text-white tracking-tight leading-none">
                            {{ t('customers.forms.editTitle') }}
                        </DialogTitle>
                        <DialogDescription
                            class="text-sm font-medium text-zinc-500 dark:text-zinc-400 uppercase tracking-widest">
                            {{ t('customers.forms.editDescription') }}
                        </DialogDescription>
                    </div>
                </div>
            </DialogHeader>

            <ScrollArea class="flex-1 min-h-0 px-10">
                <form @submit.prevent="onSubmit" class="space-y-8 py-10">
                    <Accordion type="multiple"
                        :default-value="['basic', 'contact', 'address', 'classification', 'preferences', 'discounts']"
                        class="space-y-4">
                        
                        <!-- Basic Information -->
                        <AccordionItem value="basic"
                            class="overflow-hidden border-zinc-200/50 dark:border-white/5 bg-white/50 dark:bg-zinc-900/50 backdrop-blur-xl rounded-3xl shadow-lg transition-all border-b-0 space-y-0">
                            <AccordionTrigger
                                class="px-8 py-6 hover:no-underline cursor-pointer hover:bg-zinc-50/50 dark:hover:bg-white/[0.02] transition-colors group/trigger border-b border-zinc-200/50 dark:border-white/5">
                                <div class="flex items-center gap-4">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-primary/10 text-primary transition-all group-hover/trigger:scale-110">
                                        <User class="h-5 w-5" />
                                    </div>
                                    <div class="text-left">
                                        <span class="block text-xs font-black uppercase tracking-[0.2em]"
                                            :class="hasSectionError(['name', 'email', 'company', 'salutation', 'phone', 'mobile', 'fax', 'website', 'preferred_contact_method', 'customer_type_id', 'industry_id', 'tax_number', 'vat_number', 'vat_id_number']) ? 'text-red-500' : 'text-zinc-500'">
                                            {{ t('customers.sections.basicInfo.title') }}
                                            <AlertCircle v-if="hasSectionError(['name', 'email', 'company', 'salutation', 'phone', 'mobile', 'fax', 'website', 'preferred_contact_method', 'customer_type_id', 'industry_id', 'tax_number', 'vat_number', 'vat_id_number'])" class="w-4 h-4 ml-2 inline-block" />
                                        </span>
                                    </div>
                                </div>
                            </AccordionTrigger>
                            <AccordionContent class="px-8 pb-8 pt-6">
                                <CustomerBasicInfoForm :customer-types="customerTypes ?? []" :industries="industries ?? []" />
                            </AccordionContent>
                        </AccordionItem>

                        <!-- Address -->
                        <AccordionItem value="address"
                            class="overflow-hidden border-zinc-200/50 dark:border-white/5 bg-white/50 dark:bg-zinc-900/50 backdrop-blur-xl rounded-3xl shadow-lg transition-all border-b-0 space-y-0">
                            <AccordionTrigger
                                class="px-8 py-6 hover:no-underline cursor-pointer hover:bg-zinc-50/50 dark:hover:bg-white/[0.02] transition-colors group/trigger border-b border-zinc-200/50 dark:border-white/5">
                                <div class="flex items-center gap-4">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-primary/10 text-primary transition-all group-hover/trigger:scale-110">
                                        <MapPin class="h-5 w-5" />
                                    </div>
                                    <div class="text-left">
                                        <span class="block text-xs font-black uppercase tracking-[0.2em]"
                                            :class="hasSectionError(['street', 'city', 'postal_code', 'state', 'address_country_id']) ? 'text-red-500' : 'text-zinc-500'">
                                            {{ t('customers.sections.address.title') }}
                                            <AlertCircle v-if="hasSectionError(['street', 'city', 'postal_code', 'state', 'address_country_id'])" class="w-4 h-4 ml-2 inline-block" />
                                        </span>
                                    </div>
                                </div>
                            </AccordionTrigger>
                            <AccordionContent class="px-8 pb-8 pt-6">
                                <CustomerAddressForm :countries="countries ?? []" :workspace-country-id="workspaceCountryId" />
                            </AccordionContent>
                        </AccordionItem>

                        <!-- Preferences -->
                        <AccordionItem value="preferences"
                            class="overflow-hidden border-zinc-200/50 dark:border-white/5 bg-white/50 dark:bg-zinc-900/50 backdrop-blur-xl rounded-3xl shadow-lg transition-all border-b-0 space-y-0">
                            <AccordionTrigger
                                class="px-8 py-6 hover:no-underline cursor-pointer hover:bg-zinc-50/50 dark:hover:bg-white/[0.02] transition-colors group/trigger border-b border-zinc-200/50 dark:border-white/5">
                                <div class="flex items-center gap-4">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-primary/10 text-primary transition-all group-hover/trigger:scale-110">
                                        <Briefcase class="h-5 w-5" />
                                    </div>
                                    <div class="text-left">
                                        <span class="block text-xs font-black uppercase tracking-[0.2em]"
                                            :class="hasSectionError(['terms_package_id', 'payment_term_type_id', 'delivery_term_type_id', 'shipping_method_type_id']) ? 'text-red-500' : 'text-zinc-500'">
                                            {{ t('customers.sections.paymentTerms.title') }}
                                            <AlertCircle v-if="hasSectionError(['terms_package_id', 'payment_term_type_id', 'delivery_term_type_id', 'shipping_method_type_id'])" class="w-4 h-4 ml-2 inline-block" />
                                        </span>
                                    </div>
                                </div>
                            </AccordionTrigger>
                            <AccordionContent class="px-8 pb-8 pt-6">
                                <CustomerPreferencesForm 
                                    :active-package="activePackage"
                                    :payment-terms="paymentTerms"
                                    :delivery-terms="deliveryTerms"
                                    :shipping-methods="shippingMethods" 
                                />
                            </AccordionContent>
                        </AccordionItem>

                        <!-- Discounts -->
                        <AccordionItem value="discounts"
                            class="overflow-hidden border-zinc-200/50 dark:border-white/5 bg-white/50 dark:bg-zinc-900/50 backdrop-blur-xl rounded-3xl shadow-lg transition-all border-b-0 space-y-0">
                            <AccordionTrigger
                                class="px-8 py-6 hover:no-underline cursor-pointer hover:bg-zinc-50/50 dark:hover:bg-white/[0.02] transition-colors group/trigger border-b border-zinc-200/50 dark:border-white/5">
                                <div class="flex items-center gap-4">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-primary/10 text-primary transition-all group-hover/trigger:scale-110">
                                        <Percent class="h-5 w-5" />
                                    </div>
                                    <div class="text-left">
                                        <span class="block text-xs font-black uppercase tracking-[0.2em]"
                                            :class="errors && Object.keys(errors).some(k => k.startsWith('discounts')) ? 'text-red-500' : 'text-zinc-500'">
                                            {{ t('customers.sections.discounts.title') }}
                                            <AlertCircle v-if="errors && Object.keys(errors).some(k => k.startsWith('discounts'))" class="w-4 h-4 ml-2 inline-block" />
                                        </span>
                                    </div>
                                </div>
                            </AccordionTrigger>
                            <AccordionContent class="px-8 pb-8 pt-6">
                                <CustomerDiscountsForm />
                            </AccordionContent>
                        </AccordionItem>
                    </Accordion>

                    <!-- Notes & Additional Info - Moved Lower (Outside Accordion) -->
                    <!-- Notes & Additional Info -->
                    <!-- Notes & Additional Info -->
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
                </form>
            </ScrollArea>

            <DialogFooter
                class="relative px-10 py-8 border-t border-zinc-200/50 dark:border-white/5 bg-white/40 dark:bg-zinc-900/40 backdrop-blur-md gap-4">
                <Button type="button" variant="outline" @click="$emit('update:open', false)"
                    class="h-12 px-8 rounded-2xl bg-white/30 dark:bg-zinc-950/30 border-zinc-200 dark:border-white/10 hover:bg-zinc-100 dark:hover:bg-white/10 font-black uppercase text-xs tracking-widest text-zinc-700 dark:text-zinc-300 transition-all hover:scale-105 active:scale-95">
                    {{ t('customers.forms.cancel') }}
                </Button>
                <Button type="submit" @click="onSubmit"
                    class="h-12 px-10 rounded-2xl bg-primary text-primary-foreground hover:bg-primary/90 font-black uppercase text-xs tracking-widest shadow-lg shadow-primary/20 transition-all hover:scale-105 active:scale-95">
                    <Loader2 v-if="isSubmitting" class="mr-2 h-5 w-5 animate-spin" />
                    {{ t('common.saveChanges') }}
                </Button>
            </DialogFooter>
        </DialogContent>
    </Dialog>

    <!-- Terms Package Manager Dialog -->
    <TermsPackageManager v-model:open="showTermsPackageManager" :packages="localTermsPackages"
        :payment-term-types="(localPaymentTerms as any)" :delivery-term-types="(localDeliveryTerms as any)"
        :shipping-method-types="(localShippingMethods as any)"
        @package-created="handlePackageCreated"
        @package-updated="handlePackageUpdated" @package-deleted="handlePackageDeleted"
        @update:packages="localTermsPackages = $event" @payment-term-created="handlePaymentTermCreated"
        @payment-term-updated="handlePaymentTermUpdated" @payment-term-deleted="handlePaymentTermDeleted"
        @delivery-term-created="handleDeliveryTermCreated" @delivery-term-updated="handleDeliveryTermUpdated"
        @delivery-term-deleted="handleDeliveryTermDeleted" @shipping-method-created="handleShippingMethodCreated"
        @shipping-method-updated="handleShippingMethodUpdated" @shipping-method-deleted="handleShippingMethodDeleted" />
</template>

<script setup lang="ts">
import { ref, computed, watch, toRef } from 'vue';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/shared/components/ui/dialog';
import {
    Accordion,
    AccordionContent,
    AccordionItem,
    AccordionTrigger,
} from '@/shared/components/ui/accordion';
import { ScrollArea } from '@/shared/components/ui/scroll-area';
import { Button } from '@/shared/components/ui/button';
import { useI18n } from 'vue-i18n';
import { useCustomerFormState } from '../Composables/useCustomerFormState';
import { User, MapPin, Building2, Percent, FileText, Banknote, Briefcase, Loader2, AlertCircle } from 'lucide-vue-next';
import TermsPackageManager from '@/TermsPackages/Components/TermsPackageManager.vue';
import type { TermsPackage } from '@/TermsPackages/Types';
import type { CustomerType, Industry, Country, ReferenceDataType } from '../Types';
import CustomerBasicInfoForm from './Forms/CustomerBasicInfoForm.vue';
import CustomerAddressForm from './Forms/CustomerAddressForm.vue';
import CustomerPreferencesForm from './Forms/CustomerPreferencesForm.vue';
import CustomerDiscountsForm from './Forms/CustomerDiscountsForm.vue';
import CustomerNotesForm from './Forms/CustomerNotesForm.vue';

const { t } = useI18n();

const props = defineProps<{
    open: boolean;
    customer: any;
    customerTypes?: CustomerType[];
    industries?: Industry[];
    countries?: Country[];
    paymentTerms?: ReferenceDataType[];
    deliveryTerms?: ReferenceDataType[];
    shippingMethods?: ReferenceDataType[];
    termsPackages?: TermsPackage[];
    workspaceCountryId?: number;
}>();

const emit = defineEmits<{
    (e: 'update:open', value: boolean): void;
    (e: 'updated', customer: any): void;
    (e: 'package-created', pkg: TermsPackage): void;
    (e: 'package-updated', pkg: TermsPackage): void;
    (e: 'package-deleted', id: number): void;
}>();

// Use current consolidated form state hook
const {
    onSubmit,
    resetForm,
    setValues,
    setFieldValue,
    setCustomerId,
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
} = useCustomerFormState('edit', props.customer?.id, {

    // Use toRef to maintain reactivity
    customer: toRef(props, 'customer'),
    customerTypes: props.customerTypes,
    industries: props.industries,
    countries: props.countries,
    paymentTerms: props.paymentTerms,
    deliveryTerms: props.deliveryTerms,
    shippingMethods: props.shippingMethods,
    termsPackages: props.termsPackages,
    workspaceCountryId: props.workspaceCountryId,
    redirect: false,
    onSuccess: (response) => {
        const customer = response.props?.customer || response.customer;

        // Update form values with fresh backend data to reflect any server-side changes
        // (e.g., cleared individual terms when package is set)
        setValues({
            ...customer,
            discounts: customer.discounts || [],
            customer_type_id: customer.customer_type_id ? String(customer.customer_type_id) : null,
            industry_id: customer.industry_id ? String(customer.industry_id) : null,
            address_country_id: customer.address_country_id ? String(customer.address_country_id) : null,
        });

        emit('updated', customer);
        emit('update:open', false);
        showTermsPackageManager.value = false;
    }
});

// Selection Logic (Manual handlers that haven't been genericized yet)
const showTermsPackageManager = ref(false);
const selectedPackage = ref<TermsPackage | null>(null);

const handlePackageChange = (packageId: any) => {
    if (!packageId || typeof packageId !== 'number') {
        selectedPackage.value = null;
        return;
    }
    const pkg = localTermsPackages.value.find(p => p.id === packageId);
    selectedPackage.value = pkg || null;

    // Auto-fill individual terms from package
    if (pkg) {
        setFieldValue('payment_term_type_id', pkg.payment_term_type_id);
        setFieldValue('delivery_term_type_id', pkg.delivery_term_type_id);
        setFieldValue('shipping_method_type_id', pkg.shipping_method_type_id);
    }
};

const getPaymentTermName = (id?: number) => {
    if (!id) return null;
    return localPaymentTerms.value.find(t => t.id === id)?.name || null;
};

const getDeliveryTermName = (id?: number) => {
    if (!id) return null;
    return localDeliveryTerms.value.find(t => t.id === id)?.name || null;
};

const getShippingMethodName = (id?: number) => {
    if (!id) return null;
    return localShippingMethods.value.find(t => t.id === id)?.name || null;
};

</script>
