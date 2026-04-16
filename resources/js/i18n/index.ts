import { createI18n } from 'vue-i18n';
import type { I18n, I18nOptions } from 'vue-i18n';
import type { Ref } from 'vue';

// Lazy load translation files
const loadLocaleMessages = async (locale: string) => {
    const messages = await import(`../locales/${locale}/index.ts`);
    return messages.default;
};

// Supported locales
const SUPPORTED_LOCALES = ['de', 'en', 'ro', 'pl', 'bg', 'ru', 'fr', 'cs', 'it', 'ka', 'sr'] as const;
const DEFAULT_LOCALE = 'de';
const FALLBACK_LOCALE = 'de';

// Create i18n instance
let i18n: I18n | null = null;

export async function setupI18n(locale: string = DEFAULT_LOCALE): Promise<I18n> {
    // Normalize locale (handle variants like 'de-DE' -> 'de')
    const normalizedLocale = normalizeLocale(locale);

    // Load messages for the locale
    const messages = await loadLocaleMessages(normalizedLocale);

    const i18nOptions: I18nOptions = {
        legacy: false,
        locale: normalizedLocale,
        fallbackLocale: FALLBACK_LOCALE,
        messages: {
            [normalizedLocale]: messages,
        },
        missingWarn: import.meta.env.DEV,
        fallbackWarn: import.meta.env.DEV,
    };

    i18n = createI18n(i18nOptions);

    return i18n;
}

export function getI18n(): I18n {
    if (!i18n) {
        throw new Error('i18n not initialized. Call setupI18n() first.');
    }
    return i18n;
}



export async function setLocale(locale: string): Promise<void> {
    if (!i18n) {
        return;
    }

    const normalizedLocale = normalizeLocale(locale);
    const currentLocale = getLocale();

    // If locale hasn't changed, do nothing
    if (currentLocale === normalizedLocale) {
        return;
    }

    // Load messages if not already present
    if (!i18n.global.availableLocales.includes(normalizedLocale)) {
        const messages = await loadLocaleMessages(normalizedLocale);
        i18n.global.setLocaleMessage(normalizedLocale, messages);
    }

    // Update locale state
    if (i18n.mode === 'legacy') {
        (i18n.global.locale as any) = normalizedLocale;
    } else {
        (i18n.global.locale as Ref<string>).value = normalizedLocale;
    }

    // Update HTML lang attribute
    if (typeof document !== 'undefined') {
        document.querySelector('html')?.setAttribute('lang', normalizedLocale);
    }
}

export function getLocale(): string {
    if (!i18n) {
        return DEFAULT_LOCALE;
    }
    const localeRef = i18n.global.locale as Ref<string>;
    return localeRef.value;
}

function normalizeLocale(locale: string): string {
    let normalized = locale.toLowerCase().trim();

    // Handle variants like 'de-DE' or 'en_GB' -> extract primary code
    if (normalized.includes('-')) {
        normalized = normalized.split('-')[0];
    }

    if (normalized.includes('_')) {
        normalized = normalized.split('_')[0];
    }

    // Validate against supported locales
    if (!SUPPORTED_LOCALES.includes(normalized as typeof SUPPORTED_LOCALES[number])) {
        normalized = DEFAULT_LOCALE;
    }

    return normalized;
}

export { SUPPORTED_LOCALES, DEFAULT_LOCALE, FALLBACK_LOCALE };

// Hot Module Replacement for locale files during development
if (import.meta.hot) {
    // Watch for changes in locale files - must use static string literals
    import.meta.hot.accept('../locales/de/index.ts', async () => {
        if (!i18n) return;
        console.log('🔄 Reloading de translations...');
        const messages = await loadLocaleMessages('de');
        i18n.global.setLocaleMessage('de', messages);
        console.log('✅ de translations reloaded');
    });

    import.meta.hot.accept('../locales/en/index.ts', async () => {
        if (!i18n) return;
        console.log('🔄 Reloading en translations...');
        const messages = await loadLocaleMessages('en');
        i18n.global.setLocaleMessage('en', messages);
        console.log('✅ en translations reloaded');
    });

    import.meta.hot.accept('../locales/ro/index.ts', async () => {
        if (!i18n) return;
        const messages = await loadLocaleMessages('ro');
        i18n.global.setLocaleMessage('ro', messages);
    });

    import.meta.hot.accept('../locales/pl/index.ts', async () => {
        if (!i18n) return;
        const messages = await loadLocaleMessages('pl');
        i18n.global.setLocaleMessage('pl', messages);
    });

    import.meta.hot.accept('../locales/bg/index.ts', async () => {
        if (!i18n) return;
        const messages = await loadLocaleMessages('bg');
        i18n.global.setLocaleMessage('bg', messages);
    });

    import.meta.hot.accept('../locales/ru/index.ts', async () => {
        if (!i18n) return;
        const messages = await loadLocaleMessages('ru');
        i18n.global.setLocaleMessage('ru', messages);
    });

    import.meta.hot.accept('../locales/fr/index.ts', async () => {
        if (!i18n) return;
        const messages = await loadLocaleMessages('fr');
        i18n.global.setLocaleMessage('fr', messages);
    });

    import.meta.hot.accept('../locales/cs/index.ts', async () => {
        if (!i18n) return;
        const messages = await loadLocaleMessages('cs');
        i18n.global.setLocaleMessage('cs', messages);
    });

    import.meta.hot.accept('../locales/it/index.ts', async () => {
        if (!i18n) return;
        const messages = await loadLocaleMessages('it');
        i18n.global.setLocaleMessage('it', messages);
    });

    import.meta.hot.accept('../locales/ka/index.ts', async () => {
        if (!i18n) return;
        const messages = await loadLocaleMessages('ka');
        i18n.global.setLocaleMessage('ka', messages);
    });

    import.meta.hot.accept('../locales/sr/index.ts', async () => {
        if (!i18n) return;
        const messages = await loadLocaleMessages('sr');
        i18n.global.setLocaleMessage('sr', messages);
    });
}

