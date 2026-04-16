import { ref, computed, watch, unref } from 'vue';
import { useCustomerForm, type CustomerFormData, type CustomerFormOptions } from './useCustomerForm';
import type { TermsPackage } from '@/TermsPackages/Types';
import type { CustomerType, Industry, Country, ReferenceDataType } from '../Types';

export interface UseCustomerFormStateOptions extends CustomerFormOptions {
    customer?: any | import('vue').Ref<any>;
    customerTypes?: CustomerType[];
    industries?: Industry[];
    countries?: Country[];
    paymentTerms?: ReferenceDataType[];
    deliveryTerms?: ReferenceDataType[];
    shippingMethods?: ReferenceDataType[];
    termsPackages?: TermsPackage[];
    workspaceCountryId?: number;
}

export function useCustomerFormState(
    mode: 'create' | 'edit' = 'create',
    customerId?: number,
    options: UseCustomerFormStateOptions = {}
) {
    // 1. Local State for Reference Data (Reactive Syncing)
    const localTermsPackages = ref<TermsPackage[]>(options.termsPackages || []);
    const localPaymentTerms = ref<ReferenceDataType[]>(options.paymentTerms || []);
    const localDeliveryTerms = ref<ReferenceDataType[]>(options.deliveryTerms || []);
    const localShippingMethods = ref<ReferenceDataType[]>(options.shippingMethods || []);
    const termsPackagesKey = ref(0);

    // Sync local state when props change
    watch(() => options.termsPackages, (val) => { if (val) localTermsPackages.value = [...val]; }, { deep: true });
    watch(() => options.paymentTerms, (val) => { if (val) localPaymentTerms.value = [...val]; }, { deep: true });
    watch(() => options.deliveryTerms, (val) => { if (val) localDeliveryTerms.value = [...val]; }, { deep: true });
    watch(() => options.shippingMethods, (val) => { if (val) localShippingMethods.value = [...val]; }, { deep: true });

    // 2. Form Initialization
    // 2. Form Initialization
    const initialData = computed(() => {
        const c = unref(options.customer);
        if (!c) return {};
        return {
            ...c,
            discounts: Array.isArray(c.discounts) ? c.discounts : [],
            customer_type_id: c.customer_type_id ? String(c.customer_type_id) : null,
            industry_id: c.industry_id ? String(c.industry_id) : null,
            address_country_id: c.address_country_id ? String(c.address_country_id) : null,
        };
    });

    const form = useCustomerForm(mode, customerId, initialData.value, options);

    // Watch for customer changes (critical for dialogs re-opening)
    watch(() => unref(options.customer), (newVal) => {
        if (newVal) {
            form.setCustomerId(newVal.id);
            form.resetForm({ values: initialData.value });
        }
    }, { deep: true });

    // 3. Shared Business Logic / Handlers
    const activePackage = computed(() => {
        return localTermsPackages.value && localTermsPackages.value.length > 0
            ? localTermsPackages.value[0]
            : null;
    });

    const handlePackageCreated = (pkg: TermsPackage) => {
        localTermsPackages.value.push(pkg);
        localTermsPackages.value = [...localTermsPackages.value];
        termsPackagesKey.value++;
        form.setFieldValue('terms_package_id', pkg.id);
    };

    const handlePackageUpdated = (pkg: TermsPackage) => {
        const index = localTermsPackages.value.findIndex(p => p.id === pkg.id);
        if (index !== -1) {
            localTermsPackages.value[index] = pkg;
            localTermsPackages.value = [...localTermsPackages.value];
            termsPackagesKey.value++;
        }
    };

    const handlePackageDeleted = (id: number) => {
        localTermsPackages.value = localTermsPackages.value.filter(p => p.id !== id);
        if (form.values.terms_package_id === id) {
            form.setFieldValue('terms_package_id', null);
        }
        termsPackagesKey.value++;
    };

    // Generic Term Handlers
    const handlePaymentTermCreated = (item: any) => {
        localPaymentTerms.value.push(item);
        localPaymentTerms.value = [...localPaymentTerms.value];
        termsPackagesKey.value++;
        form.setFieldValue('payment_term_type_id', item.id);
    };
    const handlePaymentTermUpdated = (item: any) => {
        const index = localPaymentTerms.value.findIndex(i => i.id === item.id);
        if (index !== -1) {
            localPaymentTerms.value[index] = item;
            localPaymentTerms.value = [...localPaymentTerms.value];
            termsPackagesKey.value++;
        }
    };
    const handlePaymentTermDeleted = (id: number) => {
        localPaymentTerms.value = localPaymentTerms.value.filter(i => i.id !== id);
        termsPackagesKey.value++;
    };

    const handleDeliveryTermCreated = (item: any) => {
        localDeliveryTerms.value.push(item);
        localDeliveryTerms.value = [...localDeliveryTerms.value];
        termsPackagesKey.value++;
        form.setFieldValue('delivery_term_type_id', item.id);
    };
    const handleDeliveryTermUpdated = (item: any) => {
        const index = localDeliveryTerms.value.findIndex(i => i.id === item.id);
        if (index !== -1) {
            localDeliveryTerms.value[index] = item;
            localDeliveryTerms.value = [...localDeliveryTerms.value];
            termsPackagesKey.value++;
        }
    };
    const handleDeliveryTermDeleted = (id: number) => {
        localDeliveryTerms.value = localDeliveryTerms.value.filter(i => i.id !== id);
        termsPackagesKey.value++;
    };

    const handleShippingMethodCreated = (item: any) => {
        localShippingMethods.value.push(item);
        localShippingMethods.value = [...localShippingMethods.value];
        termsPackagesKey.value++;
        form.setFieldValue('shipping_method_type_id', item.id);
    };
    const handleShippingMethodUpdated = (item: any) => {
        const index = localShippingMethods.value.findIndex(i => i.id === item.id);
        if (index !== -1) {
            localShippingMethods.value[index] = item;
            localShippingMethods.value = [...localShippingMethods.value];
            termsPackagesKey.value++;
        }
    };
    const handleShippingMethodDeleted = (id: number) => {
        localShippingMethods.value = localShippingMethods.value.filter(i => i.id !== id);
        termsPackagesKey.value++;
    };

    // 4. Helpers
    const hasSectionError = (fields: string[]): boolean => {
        const errorsObj = unref(form.errors);
        if (!errorsObj || typeof errorsObj !== 'object') return false;
        return fields.some(field => {
            const errorValue = errorsObj[field];
            return errorValue !== undefined && errorValue !== null && errorValue !== '';
        });
    };

    const initials = computed(() => {
        const name = form.values.name || options.customer?.name || '';
        const company = form.values.company || options.customer?.company || '';
        if (name) {
            const parts = name.split(' ');
            return parts.length > 1 ? `${parts[0][0]}${parts[1][0]}`.toUpperCase() : name.substring(0, 2).toUpperCase();
        }
        if (company) return company.substring(0, 2).toUpperCase();
        return 'CU';
    });

    return {
        ...form,
        // Local state
        localTermsPackages,
        localPaymentTerms,
        localDeliveryTerms,
        localShippingMethods,
        termsPackagesKey,
        activePackage,
        // Handlers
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
        // Helpers
        hasSectionError,
        initials,
    };
}
