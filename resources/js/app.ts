import '../css/app.css';
import 'vue-sonner/style.css'; // Required for toast styling

import { createInertiaApp } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import type { DefineComponent } from 'vue';
import { createApp, h } from 'vue';
import { initializeTheme } from '@/shared/composables/useAppearance';
import { setupI18n } from './i18n';
import { Ziggy } from './ziggy';
import { ZiggyVue } from 'ziggy-js';

const appName = import.meta.env.VITE_APP_NAME || 'Laravel';

// ...



createInertiaApp({
    title: (title) => (title ? `${title} - ${appName}` : appName),
    resolve: (name) =>
        resolvePageComponent(
            `./pages/${name}.vue`,
            import.meta.glob<DefineComponent>('./pages/**/*.vue'),
        ),
    setup({ el, App, props, plugin }) {
        // Get locale from Inertia props (user preference)
        const userLocale = (props.initialPage.props.locale as string) || (props.initialPage.props.auth as any)?.user?.locale || 'de';

        // Initialize i18n and create app
        setupI18n(userLocale).then((i18n) => {
            const app = createApp({ render: () => h(App, props) });
            app.use(plugin);
            app.use(ZiggyVue, (window as any).Ziggy ?? Ziggy);
            app.use(i18n);
            app.mount(el);
        });
    },
    progress: {
        color: '#4B5563',
    },
});

// This will set light / dark mode on page load...
initializeTheme();

