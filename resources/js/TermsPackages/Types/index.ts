export interface PaymentTermType {
    id: number;
    name: string;
    code: string;
    description?: string;
    days?: number;
    active: boolean;
    sort_order: number;
}

export interface DeliveryTermType {
    id: number;
    name: string;
    code: string;
    description?: string;
    active: boolean;
    sort_order: number;
}

export interface ShippingMethodType {
    id: number;
    name: string;
    code: string;
    description?: string;
    active: boolean;
    sort_order: number;
}

export interface TermsPackage {
    id: number;
    workspace_id: number;
    name: string;
    description?: string;
    payment_term_type_id: number;
    delivery_term_type_id?: number;
    shipping_method_type_id?: number;
    is_default: boolean;
    created_at: string;
    updated_at: string;

    // Relations (when loaded)
    payment_term_type?: PaymentTermType;
    delivery_term_type?: DeliveryTermType;
    shipping_method_type?: ShippingMethodType;

    // Option arrays (when loaded with package options)
    payment_options?: Array<{ id: number; name: string; code?: string; is_default: boolean }>;
    delivery_options?: Array<{ id: number; name: string; code?: string; is_default: boolean }>;
    shipping_method_options?: Array<{ id: number; name: string; code?: string; is_default: boolean }>;
}

export interface TermsPackageFormData {
    name: string;
    description?: string;
    payment_term_type_id: number;
    delivery_term_type_id?: number;
    shipping_method_type_id?: number;
    is_default?: boolean;
}
