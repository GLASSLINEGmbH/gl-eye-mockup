import { z } from 'zod';
import { getI18n } from '@/i18n';

const t = (key: string, params?: any) => {
    try {
        const i18n = getI18n();
        // Use type assertion to avoid "not callable" union type error
        return (i18n.global.t as any)(key, params);
    } catch (e) {
        return key;
    }
};

export const contactPartnerSchema = z.object({
    selectedPartnerIds: z.array(z.number().nullable())
        .min(1, t('offers.validation.selectAtLeastOnePartner'))
        .max(3, t('offers.validation.selectUpTo3Partners')),
});

export const customerSelectionSchema = z.object({
    customerId: z.number({ required_error: t('offers.validation.selectCustomer') }).nullable(),
});

export const offerContextSchema = z.object({
    title: z.string()
        .min(3, t('offers.validation.titleMinLength'))
        .max(255)
        .optional(),
    sales_stage: z.string().nullable().optional(),
    notes: z.string().nullable().optional(),
    priceListId: z.number().nullable(),
    countryId: z.number().optional(),
    systemGeneralCategoryId: z.number().nullable(),
    systemId: z.number().nullable(),
    items: z.array(z.object({
        id: z.number().optional(), // Allow ID for existing items
        product_variant_id: z.number(),
        quantity: z.number().min(0.01), // Allow decimals
        name: z.string().optional(),
        uom: z.string().optional(),
        unit_price: z.number().optional().or(z.string()), // Allow number or string
        discount: z.number().optional(),
        delivery_length: z.union([z.string(), z.number()]).nullish(),
        variant_attributes: z.array(z.any()).optional(),
        temp_id: z.string().optional(),
        variant: z.any().optional(), // For display purposes
    })).optional().default([]),
    currencyId: z.number().optional(),
    vatRate: z.number().min(0).max(100).optional(),
    globalDiscount: z.number().min(0).max(99).optional().nullable(),
    termsPackageId: z.number().nullable().optional(),
    paymentTermTypeId: z.number().nullable().optional(),
    deliveryTermTypeId: z.number().nullable().optional(),
    shippingMethodTypeId: z.number().nullable().optional(),
    packagingCost: z.number().min(0).max(999999.99).optional().nullable(),
    deliveryCost: z.number().min(0).max(999999.99).optional().nullable(),
});

export const systemSelectionSchema = z.object({
    systemGeneralCategoryId: z.number({ required_error: t('offers.validation.selectCategory') }).nullable(),
    systemId: z.number({ required_error: t('offers.validation.selectSystem') }).nullable(),
});

export const offerCreateSchema = z.object({
    ...contactPartnerSchema.shape,
    ...customerSelectionSchema.shape,
    ...systemSelectionSchema.shape,
    ...offerContextSchema.shape,
});

export type ContactPartnerForm = z.infer<typeof contactPartnerSchema>;
export type CustomerSelectionForm = z.infer<typeof customerSelectionSchema>;
export type SystemSelectionForm = z.infer<typeof systemSelectionSchema>;
export type OfferContextForm = z.infer<typeof offerContextSchema>;
export type OfferCreateForm = z.infer<typeof offerCreateSchema>;

