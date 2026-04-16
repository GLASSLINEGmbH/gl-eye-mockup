import { useForm } from 'vee-validate';
import { toTypedSchema } from '@vee-validate/zod';
import { z } from 'zod';
import { useToast } from '@/shared/composables/useToast';
import { formatDateTimeISO } from '@/shared/lib/dateUtils';

const visitValidationSchema = z.object({
    type: z.enum([
        'email',
        'telephone',
        'on_site_visit',
        'online_meeting',
        'other'
    ], {
        errorMap: () => ({ message: 'Please select a valid visit type' }),
    }),
    visited_at: z.string().min(1, 'Please select a starting date and time'),
    visited_until: z.string().min(1, 'Please select an ending date and time'),
    protocol: z.string().optional(),
    external_participants: z.string().max(500).optional(),
    participants: z.array(z.number()).max(5).default([]),
    industry_id: z.number().nullable().optional(),
    box_given: z.boolean().default(false),
    box_types: z.array(z.enum(['sample', 'catalog', 'marketing', 'product', 'other'])).default([]),
});

export type VisitFormData = z.infer<typeof visitValidationSchema>;

export interface VisitFormOptions {
    onSuccess?: (data: any) => void;
}

export function useVisitForm(
    initialValues?: Partial<VisitFormData>,
    options: VisitFormOptions = {}
) {
    const toast = useToast();
    const { handleSubmit, resetForm, setFieldValue, setValues, setErrors, values, errors, isSubmitting } = useForm({
        validationSchema: toTypedSchema(visitValidationSchema),
        initialValues: {
            type: initialValues?.type ?? 'on_site_visit',
            visited_at: initialValues?.visited_at ?? formatDateTimeISO(),
            visited_until: initialValues?.visited_until ?? initialValues?.visited_at ?? formatDateTimeISO(),
            protocol: initialValues?.protocol ?? '', // Correctly apply protocol key
            external_participants: initialValues?.external_participants ?? '',
            participants: initialValues?.participants ?? [],
            industry_id: initialValues?.industry_id ?? null,
            box_given: initialValues?.box_given ?? false,
            box_types: initialValues?.box_types ?? [],
        },
    });

    const onSubmit = handleSubmit(
        async (formValues) => {
            try {
                // Form submission is handled externally via the submit callback
                if (options.onSuccess) {
                    options.onSuccess(formValues);
                }
            } catch (error: any) {
                console.error('Visit form error:', error);
                toast.error(error.message || 'An unexpected error occurred');
            }
        },
        (ctx) => {
            // Validation failed
        }
    );

    return {
        onSubmit,
        resetForm,
        setFieldValue,
        setValues,
        setErrors,
        values,
        errors,
        isSubmitting,
        schema: visitValidationSchema,
    };
}

