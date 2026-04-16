import { z } from 'zod'
import { getI18n } from '@/i18n';

const t = (key: string, params?: any) => {
    try {
        const i18n = getI18n();
        return (i18n.global.t as any)(key, params);
    } catch (e) {
        return key;
    }
};

/**
 * Schema for creating a new user invitation
 */
export const createUserSchema = z.object({
    first_name: z.string().min(1, t('common.validation.required')).max(255),
    last_name: z.string().min(1, t('common.validation.required')).max(255),
    email: z.string().email(t('common.validation.invalidEmail')).max(255),
    position: z.string().max(255).nullable().optional(),
    department_id: z.coerce.number().positive(t('common.validation.required')),
    roles: z.array(z.string()).default([]),
    workspace_ids: z.array(z.number()).min(1, t('common.validation.required')),
    expires_in_days: z.number().positive(t('common.validation.required')),
})

/**
 * Schema for updating an existing user
 */
export const updateUserSchema = z.object({
    first_name: z.string().min(1, t('common.validation.required')).max(255),
    last_name: z.string().min(1, t('common.validation.required')).max(255),
    email: z.string().email(t('common.validation.invalidEmail')).max(255),
    position: z.string().max(255).nullable().optional(),
    department_id: z.number().positive().nullable().optional(),
    roles: z.array(z.string()).default([]),
    workspace_ids: z.array(z.number()).default([]),
    is_sales_representative: z.boolean().default(false),
})

// Infer TypeScript types from Zod schemas
export type CreateUserFormData = z.infer<typeof createUserSchema>
export type UpdateUserFormData = z.infer<typeof updateUserSchema>

