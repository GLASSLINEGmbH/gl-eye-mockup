export interface CategoryTranslation {
    id: number;
    name: Record<string, string>; // Localized names
    original_name: string; // Original/canonical name
    translations: Record<string, { name: string }>; // Full translation object
    type: string;
}

export interface TranslationUpdate {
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
