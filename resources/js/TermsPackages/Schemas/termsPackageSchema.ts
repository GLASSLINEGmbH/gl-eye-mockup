import { z } from 'zod';
import { getI18n } from '@/i18n';

const t = (key: string, params?: any) => {
    try {
        const i18n = getI18n();
        return (i18n.global.t as any)(key, params);
    } catch (e) {
        return key;
    }
};

export const termsPackageSchema = z.object({
    name: z.string().min(1, t('common.validation.required')).max(255),
    description: z.string().optional(),
    payment_term_type_id: z.number({
        required_error: t('common.validation.required'),
        invalid_type_error: t('common.validation.required'),
    }),
    delivery_term_type_id: z.number().optional().nullable(),
    shipping_method_type_id: z.number().optional().nullable(),
    is_default: z.boolean().default(false),
});

export type TermsPackageFormData = z.infer<typeof termsPackageSchema>;
