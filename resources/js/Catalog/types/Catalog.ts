// Translatable string (JSON with locales)
export interface Translatable {
    [locale: string]: string;
}

// Unit of Measure
export interface UnitOfMeasure {
    id: number;
    code: string;
    symbol: string;
    name: Translatable;
}

// General Category (Glasgeländer, Aluminiumgeländer, etc.)
export interface GeneralCategory {
    id: number;
    name: Translatable;
    slug: string;
    collections_count: number;
    image?: string;
    is_virtual?: boolean;
    variants_count?: number;
}

// System (BAL-HYBRID, CORE, etc.)
export interface System {
    id: number;
    name: Translatable;
    slug: string;
    description?: Translatable;
    image?: string;
    products_count: number;
    categories_count: number;
    variants_count: number;
    is_virtual?: boolean;
}

// Component Type (Support Profile, Handrail, etc.)
export interface ComponentType {
    id: number;
    name: Translatable;
    slug: string;
    variants_count?: number;
    is_virtual?: boolean;
}

// Variant Attribute
export interface VariantAttribute {
    attribute_code: string;
    attribute_name: Translatable;
    label: string;
    value: string;
    filterable: boolean;
}

export interface Price {
    amount: number;
    currency: string;
    min_quantity: number;
}

// Product Variant
export interface ProductVariant {
    id: number;
    sku: string;
    name?: Translatable;
    image_path?: string;
    uom: UnitOfMeasure;
    price: Price | null;
    selected_options?: VariantAttribute[];
}

// Product
export interface Product {
    id: number;
    name: Translatable;
    slug: string;
    description?: Translatable;
    main_image?: string;
    image_path?: string;
    category_id: number;
    variants: ProductVariant[];
}

// Attribute (for filtering)
export interface Attribute {
    id: number;
    code: string;
    name: Translatable;
    type: string;
    filterable: boolean;
}

// Selected Node (navigation state)
export interface SelectedNode {
    type: 'general_category' | 'system' | 'category';
    id: number;
    general_category_id?: number;
    system_id?: number;
}

// Main Page Props
export interface CatalogPageProps {
    generalCategories: GeneralCategory[];
    selectedGeneralCategory?: GeneralCategory;
    systems?: System[];
    selectedSystem?: System;
    componentTypes?: ComponentType[];
    selectedCategory?: ComponentType;
    loadedProducts?: Product[];
    availableAttributes?: Attribute[];
    selectedNode?: SelectedNode;
    tree?: {
        generalCategories: GeneralCategory[];
    };
}

// Filter option for display
export interface FilterOption {
    canonical: string;
    display: string;
}

// Attribute filter group
export interface AttributeFilterGroup {
    key: string;
    name: string;
    values: FilterOption[];
}

