import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';
import { router } from '@inertiajs/vue3';
import { getLocale, setLocale as setI18nLocale, SUPPORTED_LOCALES } from '@/i18n';
import { useI18n } from 'vue-i18n';

export interface LocaleOption {
    code: string;
    name: string;
    flag: string;
}

const LOCALE_OPTIONS: LocaleOption[] = [
    { code: 'de', name: 'Deutsch', flag: 'DE' },
    { code: 'en', name: 'English', flag: 'GB' },
    { code: 'cs', name: 'Čeština', flag: 'CZ' },
    { code: 'fr', name: 'Français', flag: 'FR' },
    { code: 'it', name: 'Italiano', flag: 'IT' },
    { code: 'ka', name: 'ქართული', flag: 'GE' },
    { code: 'ro', name: 'Română', flag: 'RO' },
    { code: 'bg', name: 'Български', flag: 'BG' },
    { code: 'pl', name: 'Polski', flag: 'PL' },
    { code: 'ru', name: 'Русский', flag: 'RU' },
    { code: 'sr', name: 'Srpski', flag: 'RS' },
];

export function useLocale() {
    const page = usePage();
    const { t } = useI18n();

    const currentLocale = computed(() => {
        // 1. Prioritize Inertia shared prop (source of truth from middleware)
        const inertiaLocale = page.props.locale as string | undefined;
        if (inertiaLocale) return inertiaLocale;

        // 2. Fallback to auth user object
        const userLocale = (page.props.auth as any)?.user?.lang || (page.props.auth as any)?.user?.locale;
        if (userLocale) return userLocale;

        // 3. Fallback to i18n instance state
        return getLocale();
    });

    const availableLocales = computed(() => LOCALE_OPTIONS);

    const currentLocaleOption = computed(() => {
        return LOCALE_OPTIONS.find((opt) => opt.code === currentLocale.value) || LOCALE_OPTIONS[0];
    });

    const setLocale = async (locale: string) => {
        if (!locale || locale === currentLocale.value) return;

        // Update i18n immediately (client-side) for better UX
        await setI18nLocale(locale);

        // Update backend via Inertia
        return new Promise<void>((resolve, reject) => {
            router.put(
                '/settings/locale',
                { locale },
                {
                    preserveState: false,
                    preserveScroll: true,
                    onSuccess: () => {
                        resolve();
                    },
                    onError: (errors) => {
                        console.error('Failed to update locale on server:', errors);
                        // Revert client-side i18n on error
                        setI18nLocale(currentLocale.value);
                        reject(errors);
                    },
                }
            );
        });
    };

    return {
        currentLocale,
        availableLocales,
        currentLocaleOption,
        setLocale,
        supportedLocales: SUPPORTED_LOCALES,
        t: (key: string) => {
            return t(key);
        },
        localize: (obj: Record<string, string> | string | undefined) => {
            if (!obj) return '';
            if (typeof obj === 'string') return obj;
            return obj[currentLocale.value] || obj['de'] || obj['en'] || Object.values(obj)[0] || '';
        },
    };
}


