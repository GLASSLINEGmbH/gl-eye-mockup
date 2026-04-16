<script setup lang="ts">
import { SidebarMenuButton, useSidebar } from '@/shared/components/ui/sidebar';
import { useI18n } from 'vue-i18n';
import { LifeBuoy } from 'lucide-vue-next';
import { usePage } from '@inertiajs/vue3';
import { AppPageProps } from '@/types';
import { computed } from 'vue';

const { state } = useSidebar();
const { t } = useI18n();
const page = usePage<AppPageProps>();

const supportMailLink = computed(() => {
    const user = page.props.auth.user;
    const currentUrl = window.location.href;
    const now = new Date().toLocaleString();
    const errors = page.props.errors;
    
    const subject = encodeURIComponent(t('common.support.subject'));
    
    let errorText = t('common.support.noError');
    if (errors && Object.keys(errors).length > 0) {
        errorText = Object.entries(errors)
            .map(([field, msg]) => `${field}: ${msg}`)
            .join('\n');
    }

    const bodyText = `${t('common.support.greeting')}

${t('common.support.body')}

${t('common.support.url')}: ${currentUrl}
${t('common.support.dateTime')}: ${now}
${t('common.support.user')}: ${user?.name} (${user?.email})

${t('common.support.error')}:
${errorText}
`;

    return `mailto:itm@glassline.de?subject=${subject}&body=${encodeURIComponent(bodyText)}`;
});
</script>

<template>
    <SidebarMenuButton size="lg" as-child
        class="data-[state=open]:bg-sidebar-accent data-[state=open]:text-sidebar-accent-foreground">
        <a :href="supportMailLink">
            <!-- Collapsed state: show only icon -->
            <div class="hidden group-data-[collapsible=icon]:flex mx-auto">
                <LifeBuoy class="size-6 text-amber-500" />
            </div>

            <!-- Expanded state: show full info -->
            <div class="flex items-center justify-start gap-3 flex-1 group-data-[collapsible=icon]:hidden">
                <LifeBuoy class="size-6 text-amber-500" />
                <div class="flex flex-col items-start leading-none gap-1">
                    <span class="text-xs text-muted-foreground">{{ t('common.support.title') }}</span>
                    <span class="font-medium">
                        {{ t('common.support.description') }}
                    </span>
                </div>
            </div>
        </a>
    </SidebarMenuButton>
</template>
