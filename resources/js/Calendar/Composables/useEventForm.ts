import { useForm } from 'vee-validate';
import { toTypedSchema } from '@vee-validate/zod';
import { z } from 'zod';
import { useToast } from '@/shared/composables/useToast';
import { formatDateTimeISO } from '@/shared/lib/dateUtils';

const eventValidationSchema = z.object({
    title: z.string().min(1, 'Title is required').max(255),
    description: z.string().max(5000).optional().default(''),
    location: z.string().max(255).optional().default(''),
    starts_at: z.string().min(1, 'Start date/time is required'),
    ends_at: z.string().min(1, 'End date/time is required'),
    all_day: z.boolean().default(false),
    event_type: z.enum(['visit', 'meeting', 'call', 'other']).default('meeting'),
    custom_type_label: z.string().max(100).optional().default(''),
    color: z.string().max(7).optional().nullable(),
    status: z.enum(['pending', 'confirmed', 'cancelled']).default('pending'),
    recurrence_pattern: z.enum(['none', 'daily', 'weekly', 'monthly', 'yearly']).default('none'),
    recurrence_end_date: z.string().optional().default(''),
    participants: z.object({
        users: z.array(z.number()).default([]),
        customers: z.array(z.number()).default([]),
        leads: z.array(z.number()).default([]),
    }).default({ users: [], customers: [], leads: [] }),
});

export type EventFormData = z.infer<typeof eventValidationSchema>;

export interface EventFormOptions {
    onSuccess?: (data: EventFormData) => void;
}

export function useEventForm(
    initialValues?: Partial<EventFormData>,
    options: EventFormOptions = {}
) {
    const toast = useToast();

    const { handleSubmit, resetForm, setFieldValue, setValues, setErrors, values, errors, isSubmitting, defineField } = useForm({
        validationSchema: toTypedSchema(eventValidationSchema),
        initialValues: {
            title: initialValues?.title ?? '',
            description: initialValues?.description ?? '',
            location: initialValues?.location ?? '',
            starts_at: initialValues?.starts_at ?? formatDateTimeISO(),
            ends_at: initialValues?.ends_at ?? formatDateTimeISO(),
            all_day: initialValues?.all_day ?? false,
            event_type: initialValues?.event_type ?? 'meeting',
            custom_type_label: initialValues?.custom_type_label ?? '',
            color: initialValues?.color ?? null,
            status: initialValues?.status ?? 'pending',
            recurrence_pattern: initialValues?.recurrence_pattern ?? 'none',
            recurrence_end_date: initialValues?.recurrence_end_date ?? '',
            participants: initialValues?.participants ?? { users: [], customers: [], leads: [] },
        },
    });

    const onSubmit = handleSubmit(
        async (formValues) => {
            try {
                if (options.onSuccess) {
                    options.onSuccess(formValues as EventFormData);
                }
            } catch (error: any) {
                console.error('Event form error:', error);
                toast.error(error.message || 'An unexpected error occurred');
            }
        },
        (_ctx) => {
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
        defineField,
        schema: eventValidationSchema,
    };
}
