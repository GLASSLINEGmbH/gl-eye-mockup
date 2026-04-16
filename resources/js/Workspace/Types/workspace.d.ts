export interface Currency {
    code: string;
    symbol: string;
}

export interface Country {
    id: number;
    name: string;
    code: string;
    currency: Currency;
    translations?: Record<string, string>;
}

export interface Workspace {
    id: number;
    name: string;
    slug: string;
    description: string | null;
    is_active: boolean;
    country: Country;
    translations?: Record<string, string>;
}

export interface WorkspaceContext {
    active: Workspace | null;
    available: Workspace[];
}

