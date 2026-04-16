export interface PriceList {
    id: number
    name: string
    currency: string
    workspace: {
        id: number
        name: string
        country_code: string
        country_name: string
    }
    prices_count: number
    is_default: boolean
    active: boolean
}

export interface PriceListDetailData {
    id: number
    name: string
    currency: string
    workspace: {
        id: number
        name: string
        country_code: string
        country_name: string
    }
    is_default: boolean
    active: boolean
    prices: Price[]
    customProducts: CustomProductPrice[]
    pagination?: {
        current_page: number
        total_pages: number
        total: number
        per_page: number
    }
}

export interface Price {
    id: number
    variant_id: number
    amount: string
    minimum_price?: string | null
    min_quantity: number
    active: boolean
    variant: {
        id: number
        sku: string
        name: string
        image_url?: string
        product: {
            id: number
            name: string
            category: {
                id: number
                name: string
            }
        }
    }
    uom?: {
        id: number
        code: string
        name: string
    }
}

export interface CustomProductPrice {
    id: number
    name: string
    sku: string
    unit_price: string
    minimum_price?: string | null
    image_url?: string | null
    active: boolean
    uom?: {
        id: number
        code: string
        name: string
    }
}

export interface Currency {
    id: number
    code: string
    symbol?: string
    name: string
}

export interface Workspace {
    id: number
    name: string
    country_code: string
}
