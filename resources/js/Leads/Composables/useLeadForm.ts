import { toTypedSchema } from '@vee-validate/zod';
import { useForm } from 'vee-validate';
import { z } from 'zod';
import { router } from '@inertiajs/vue3';
import { toast } from 'vue-sonner';
import { store } from '@/actions/Src/Presentation/LeadsManagement/Controllers/LeadsController';

const leadSchema = z.object({
    company_name: z.string().min(1, 'Company name is required'),
    contact_name: z.string().optional(),
    email: z.string().email('Invalid email address').optional().or(z.literal('')),
    phone: z.string().optional(),
    website: z.string().url('Invalid URL').optional().or(z.literal('')),
    notes: z.string().optional(),
});

export type LeadFormData = z.infer<typeof leadSchema>;

export function useLeadForm(onSuccess?: () => void) {
    // const { toast } = useToast();

    const form = useForm({
        validationSchema: toTypedSchema(leadSchema),
        initialValues: {
            company_name: '',
            contact_name: '',
            email: '',
            phone: '',
            website: '',
            notes: '',
        },
    });

    const onSubmit = form.handleSubmit((values) => {
        // @ts-ignore
        router.post(store().url, values, {
            preserveScroll: true,
            onSuccess: () => {
                form.resetForm();
                toast.success('Lead created successfully');
                if (onSuccess) onSuccess();
            },
            onError: (errors) => {
                toast.error('Please check the form for errors');
            },
        });
    });

    return {
        form,
        onSubmit,
        isSubmitting: form.isSubmitting, // VeeValidate v4 'isSubmitting' is a ref
    };
}

