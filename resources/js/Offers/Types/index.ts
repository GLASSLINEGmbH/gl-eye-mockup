export interface Customer {
    id: number;
    name: string;
    company?: string;
    company_name?: string; // Backend uses this field
    display_name: string;
    full_name: string;
    email?: string;
    phone?: string;
    mobile?: string;
    website?: string;
    street?: string;
    city?: string;
    postal_code?: string;
    state?: string;
    address_country_id?: number;
    customer_type_id?: number | string | null; // Can be number from backend, string for Select, or null
    industry_id?: number | string | null; // Can be number from backend, string for Select, or null
    terms_package_id?: number;
    payment_term_type_id?: number;
    delivery_term_type_id?: number;
    shipping_method_type_id?: number;
    preferred_contact_method?: string;
    discounts?: number[]; // Simple array of percentage numbers
    notes?: string;
    // Relationships
    customer_type?: {
        id: number;
        code: string;
        name: string;
        description?: string;
        active: boolean;
    };
    industry?: {
        id: number;
        code: string;
        name: string;
        description?: string;
        active: boolean;
    };
}

export interface ContactPartner {
    id: number;
    name: string;
    workspaceId: number;
    title: string | null;
    phone: string | null;
    email: string | null;
    fax: string | null;
    imagePath: string | null;
    imageUrl: string | null;
    userId: number | null;
    displayName: string;
    createdAt: string | null;
    updatedAt: string | null;
    // Keep these for backward compatibility if any old code uses them
    image_path?: string;
    image_url?: string;
}

export interface Offer {
    id: number;
    offer_no: string;
    title: string;
    status: string;
    status_label: string;
    status_color: string;
    sales_stage?: string | null;
    sales_stage_label?: string | null;
    sales_stage_percentage?: number | null;
    sales_stage_sort_order?: number | null;
    current_step: number;
    customer?: Customer;
    subtotal: number;
    vat: number;
    total: number;
}

export interface OfferSalesStageOption {
    value: string;
    label: string;
    percentage: number;
    sort_order: number;
    color: string;
}

export interface Category {
    id: number;
    name: Record<string, string>;
    slug: string;
    type: string;
    collections_count?: number;
    image?: string;
    image_path?: string;
    products?: any[];
    variant_count?: number;
    main_image_path?: string;
}

export interface System {
    id: number;
    category_id: number;
    name: Record<string, string>;
    slug: string;
    description?: Record<string, string> | null;
    image?: string;
    variants_count?: number;
}

export interface ProductVariant {
    id: number;
    product_id: number;
    collection_id: number;
    sku: string;
    name: Record<string, string>;
    description?: Record<string, string> | null;
    uom_id: number;
    uom?: { id: number; name: string; code: string };
    image_url?: string; // New field
    image_path?: string; // Compatibility
    product?: { id: number; image_url?: string };
    attribute_options?: any[];
    price?: number | { unit_price: number }; // Pricing compatibility
}

export interface OfferItemForm {
    product_variant_id?: number;
    custom_product_id?: number; // For custom products
    is_custom?: boolean; // Flag to identify custom products
    quantity: number;
    name?: string; // Optional override
    uom?: string; // Optional override
    discount?: number;
    temp_id?: string; // For frontend tracking
    variant?: ProductVariant | CustomProductDisplay; // For display
    // Add compatibility
    description?: string;
    unit_price?: number | string;
    line_total?: number;
    selected_options?: any[];
    delivery_length?: number | string | null;
}

export interface CustomProductDisplay {
    id: string | number;
    custom_product_id: number;
    is_custom: true;
    sku: string | null;
    name: Record<string, string>;
    description?: string;
    image_path?: string;
    unit_price: number;
    uom: { id: number; code: string; symbol: string; name: Record<string, string> } | null;
    price: { unit_price: number; amount: number };
    attribute_options: any[];
    category_attributes: any[];
}

export interface OfferTotals {
    itemsSubtotal: number;
    subtotal: number;
    totalDiscountAmount: number;
    vatRate: number;
    vatAmount: number;
    total: number;
    transport: number;
    packaging: number;
}
