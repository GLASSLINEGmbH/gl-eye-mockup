export interface CustomerAddress {
    id: number;
    customer_id: number;
    address_type: string;
    street: string | null;
    city: string | null;
    postal_code: string | null;
    state: string | null;
    country_id: number | null;
    region_id: number | null;
    region?: { name: string } | null;
    is_default: boolean;
}

export interface CustomerPreference {
    id: number;
    customer_id: number;
    payment_term_type_id: number | null;
    delivery_term_type_id: number | null;
    shipping_method_type_id: number | null;
    preferred_contact_method: string | null;
}



export interface ReferenceDataType {
    id: number;
    code: string;
    name: string;
    active: boolean;
    sort_order: number;
}

export interface Workspace {
    id: number;
    name: string;
}

export interface Customer {
    id: number;
    workspace_id: number;
    email: string;
    name: string | null;
    company: string | null;
    salutation: string | null;
    phone: string | null;
    mobile: string | null;
    fax: string | null;
    website: string | null;
    tax_number: string | null;
    vat_number: string | null;
    vat_id_number: string | null;
    revenue?: number;
    offer_volume?: number;
    total_revenue?: number;
    total_offer_volume?: number;
    map_colors?: string[];
    customer_type_id: number | null;
    industry_id: number | null;
    country_id: number | null;
    terms_package_id: number | null;
    message: string | null;
    status: 'active' | 'inactive' | 'archived';
    display_name: string;
    full_name: string;
    is_active: boolean;
    created_at: string;
    updated_at: string;
    deleted_at: string | null;

    // Flattened fields from resource for easier access
    street?: string | null;
    city?: string | null;
    postal_code?: string | null;
    state?: string | null;
    address_country_id?: number | null;
    address_country?: string | null;
    formatted_address?: string | null;
    region?: string | null;
    payment_term_type_id?: number | null;
    delivery_term_type_id?: number | null;
    shipping_method_type_id?: number | null;
    preferred_contact_method?: string | null;
    payment_term?: string | null;
    delivery_term?: string | null;
    shipping_method?: string | null;
    discounts?: number[]; // Simple array of percentage numbers

    // Relationships (when loaded)
    customer_type?: CustomerType;
    industry?: Industry;
    country?: Country;
    workspace?: Workspace;
    addresses?: CustomerAddress[];
    preference?: CustomerPreference;

}

export interface CustomerType {
    id: number;
    code: string;
    name: string;
    description: string | null;
    active: boolean;
    sort_order: number;
    created_at: string;
    updated_at: string;
}

export interface Industry {
    id: number;
    code: string;
    name: string;
    description: string | null;
    active: boolean;
    sort_order: number;
    created_at: string;
    updated_at: string;
}

export interface Country {
    id: number;
    name: string;
    code: string;
}

export interface Region {
    id: number;
    name: string;
    country_id: number;
}

export interface CustomerFilters {
    search: string;
    customer_type: string;
    industry: string;
    country_id: string;
    per_page: string;
    map_color?: string;
}

export interface CustomerStats {
    total: number;
    by_type: Record<string, number>;
    by_industry: Record<string, number>;
    by_country: Record<string, number>;
}

export interface PaginationMeta {
    total: number;
    per_page: number;
    current_page: number;
    last_page: number;
    from: number;
    to: number;
}

export interface PaginatedData<T> {
    data: T[];
    meta: PaginationMeta;
}
