import { z } from 'zod';
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import type { ContactPartner } from '../Types';

/**
 * Zod schema for contact partner form validation
 */
export const contactPartnerSchema = z.object({
    name: z.string().min(1, 'Name is required'),
    title: z.string().nullable().optional(),
    email: z.string().email('Invalid email address').nullable().optional().or(z.literal('')),
    phone: z.string().nullable().optional(),
    fax: z.string().nullable().optional(),
});

/**
 * TypeScript type inferred from Zod schema
 */
export type ContactPartnerFormData = z.infer<typeof contactPartnerSchema>;

/**
 * Composable for managing contact partner form state
 * Uses Zod for type-safe validation
 */
export function useContactPartnerForm(defaults?: Partial<ContactPartnerFormData>) {
    const formData = ref<ContactPartnerFormData>({
        name: defaults?.name ?? '',
        title: defaults?.title ?? null,
        email: defaults?.email ?? null,
        phone: defaults?.phone ?? null,
        fax: defaults?.fax ?? null,
    });

    const errors = ref<Record<string, string>>({});
    const isSubmitting = ref(false);

    const setFieldValue = <K extends keyof ContactPartnerFormData>(
        field: K,
        value: ContactPartnerFormData[K]
    ) => {
        formData.value[field] = value;
        // Clear error for this field when user changes it
        if (errors.value[field]) {
            delete errors.value[field];
        }
    };

    const resetForm = () => {
        formData.value = {
            name: '',
            title: null,
            email: null,
            phone: null,
            fax: null,
        };
        errors.value = {};
    };

    const validate = (): boolean => {
        errors.value = {};
        const result = contactPartnerSchema.safeParse(formData.value);

        if (!result.success) {
            result.error.errors.forEach((error) => {
                const field = error.path[0] as string;
                errors.value[field] = error.message;
            });
            return false;
        }

        return true;
    };

    return {
        values: formData,
        errors,
        setFieldValue,
        resetForm,
        validate,
        isSubmitting,
    };
}



