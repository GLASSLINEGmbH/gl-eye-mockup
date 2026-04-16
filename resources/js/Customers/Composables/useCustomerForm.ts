import { useForm } from 'vee-validate';
import { toTypedSchema } from '@vee-validate/zod';
import { ref, watch } from 'vue';
import { z } from 'zod';
import { router } from '@inertiajs/vue3';
import { index, show } from '@/actions/Src/Presentation/CustomersManagement/Controllers/CustomerController';
import { customerApi } from '@/shared/services/api';
import { useToast } from '@/shared/composables/useToast';

const baseSchema = z.object({
    salutation: z.string().nullish(),
    phone: z.string().max(50).nullish(),
    mobile: z.string().max(50).nullish(),
    fax: z.string().max(50).nullish(),
    website: z.string().max(255).url('Please enter a valid URL').optional().or(z.literal('')).or(z.literal(null)),
    tax_number: z.string().max(100).nullish(),
    vat_number: z.string().max(100).nullish(),
    vat_id_number: z.string().max(100).nullish(),
    customer_type_id: z.union([z.string(), z.number()]).nullable().optional().transform(val => val ? String(val) : val),
    industry_id: z.union([z.string(), z.number()]).nullable().optional().transform(val => val ? String(val) : val),
    country_id: z.coerce.number().nullable().optional(),
    message: z.string().nullish(),
    payment_term_type_id: z.coerce.number().nullable().optional(),
    delivery_term_type_id: z.coerce.number().nullable().optional(),
    shipping_method_type_id: z.coerce.number().nullable().optional(),
    preferred_contact_method: z.string().max(20).nullish(),
    discounts: z.array(z.coerce.number().min(0).max(100)).optional().default([]),
});

const emailSchema = z.object({
    email: z.string().min(1, 'Required').email('Invalid email address').max(255),
});

const identifierSchema = z.object({
    name: z.string().optional().nullable().default(''),
    company: z.string().optional().nullable().default(''),
}).superRefine((data, ctx) => {
    const hasName = data.name && data.name.trim().length > 0;
    const hasCompany = data.company && data.company.trim().length > 0;

    if (!hasName && !hasCompany) {
        ctx.addIssue({
            code: z.ZodIssueCode.custom,
            message: 'Required',
            path: ['name'],
        });
        ctx.addIssue({
            code: z.ZodIssueCode.custom,
            message: 'Required',
            path: ['company'],
        });
    }
});

const addressSchema = z.object({
    street: z.string().min(1, 'Required').max(255),
    city: z.string().min(1, 'Required').max(255),
    postal_code: z.string().min(1, 'Required').max(20),
    state: z.string().max(255).nullish(), // Optional - not all countries have states/regions
    address_country_id: z.union([z.number(), z.string(), z.null(), z.undefined()])
        .transform(val => val ? Number(val) : null)
        .refine(val => !!val, { message: 'Required' }),
});

const customerValidationSchema = baseSchema
    .and(emailSchema)
    .and(identifierSchema)
    .and(addressSchema);

export type CustomerFormData = z.infer<typeof customerValidationSchema>;

export interface CustomerFormOptions {
    redirect?: boolean;
    onSuccess?: (data: any) => void;
}

export function useCustomerForm(
    mode: 'create' | 'edit' = 'create',
    customerId?: number,
    initialValues?: Partial<CustomerFormData>,
    options: CustomerFormOptions = { redirect: true }
) {
    const toast = useToast();
    const { handleSubmit, resetForm, setFieldValue, setValues, setErrors, values, errors, isSubmitting, meta } = useForm({
        validationSchema: toTypedSchema(customerValidationSchema),
        initialValues: initialValues ? JSON.parse(JSON.stringify(initialValues)) : {},
        keepValuesOnUnmount: true, // Essential for accordions/tabs to persist data when hidden
        validateOnMount: false,
    });

    // We need to allow the customerId to be updated dynamically if we are in a dialog/modal context
    // because the hook is initialized once but used for multiple customers.
    const currentCustomerId = ref(customerId);

    // Watch for external ID changes if provided
    if (typeof customerId !== 'undefined') {
        watch(() => customerId, (newId) => {
            currentCustomerId.value = newId;
        });
    }

    const onSubmit = handleSubmit(async (formValues) => {
        // If redirect is false, use API service (Modal mode)
        if (!options.redirect) {
            try {
                const apiData = {
                    ...formValues,
                    customer_type_id: formValues.customer_type_id ? Number(formValues.customer_type_id) : formValues.customer_type_id,
                    industry_id: formValues.industry_id ? Number(formValues.industry_id) : formValues.industry_id,
                };

                console.log('CustomerForm Submit - formValues:', formValues);
                console.log('CustomerForm Submit - apiData:', apiData);
                console.log('CustomerForm Submit - address_country_id type:', typeof formValues.address_country_id, formValues.address_country_id);

                let data;
                if (mode === 'create') {
                    data = await customerApi.create(apiData);
                } else {
                    // Use the potentially updated ID
                    data = await customerApi.update(currentCustomerId.value!, apiData);
                }

                if (options.onSuccess) {
                    options.onSuccess(data);
                }

                toast.success(mode === 'create' ? 'Customer created successfully' : 'Customer updated successfully');
            } catch (error: any) {
                console.error('Request failed:', error);

                const errorMessage = error.response?.data?.message || error.message || 'An unexpected error occurred';

                if (error.response?.status === 422 && error.response?.data?.errors) {
                    toast.error('Validation failed. Please check the form.');
                    const validationErrors = error.response.data.errors;
                    const formattedErrors: Record<string, string> = {};

                    Object.keys(validationErrors).forEach(key => {
                        formattedErrors[key] = Array.isArray(validationErrors[key])
                            ? validationErrors[key][0]
                            : validationErrors[key];
                    });

                    setErrors(formattedErrors);
                } else {
                    toast.error(errorMessage);
                }
            }
        } else {
            // Use router for traditional redirect flow (Web/Inertia mode)
            const webEndpoint = mode === 'create' ? '/customers' : `/customers/${currentCustomerId.value}`;
            const method = mode === 'create' ? 'post' : 'put';

            router[method](webEndpoint, formValues, {
                preserveScroll: true,
                onSuccess: (page) => {
                    if (options.onSuccess) {
                        options.onSuccess(page);
                    }
                },
                onError: (errors: any) => {
                    toast.error('Failed to save customer. Please check the form.');
                    setErrors(errors);
                }
            });
        }
    });

    // Wrapper to show toast on validation failure
    const onSubmitWithValidation = async (e?: Event) => {
        if (e) {
            e.preventDefault();
        }

        // Trigger validation by calling onSubmit
        // VeeValidate's handleSubmit will only execute the callback if validation passes
        await onSubmit();

        // Check if there are validation errors after submit attempt
        if (!meta.value.valid && Object.keys(errors.value).length > 0) {
            toast.error('Validation failed. Please check the form for errors.');
        }
    };


    return {
        onSubmit: onSubmitWithValidation,
        resetForm,
        setFieldValue,
        setValues,
        setCustomerId: (id: number) => { currentCustomerId.value = id; }, // Expose setter
        values,
        errors,
        isSubmitting,
        schema: customerValidationSchema,
    };
}
