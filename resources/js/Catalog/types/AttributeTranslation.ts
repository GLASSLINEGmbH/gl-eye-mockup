export interface AttributeTranslation {
    id: number;
    code: string;
    name: Record<string, string>; // Localized names
    original_name: string; // Original/canonical name (English)
    translations: Record<string, { name: string }>; // Full translation object
    type: string;
    unit: string | null;
    filterable: boolean;
    active: boolean;
}

export interface AttributeTranslationUpdate {
    id: number;
    translation: string; // Just the translated name for the workspace locale
}

export interface Workspace {
    id: number;
    name: string;
    country: {
        name: string;
        locale: string; // e.g., 'pl', 'de', 'en'
    };
}
