<script setup lang="ts">
import AIAssistantDock from '@/shared/components/AIAssistantDock.vue';
import AppSidebar from '@/shared/components/AppSidebar.vue';
import LanguageSelector from '@/shared/components/LanguageSelector.vue';
import ThemeSwitcher from '@/shared/components/ThemeSwitcher.vue';
import { SidebarProvider, SidebarInset, SidebarTrigger } from '@/shared/components/ui/sidebar';
import { Toaster } from '@/shared/components/ui/sonner';
import { Separator } from '@/shared/components/ui/separator';
import {
    Breadcrumb,
    BreadcrumbItem,
    BreadcrumbLink,
    BreadcrumbList,
    BreadcrumbPage,
    BreadcrumbSeparator,
} from '@/shared/components/ui/breadcrumb';
import { useFlashMessages } from '@/shared/composables/useFlashMessages';
import { Link, usePage } from '@inertiajs/vue3';
import type { AppPageProps, BreadcrumbItemType } from '@/types';

interface Props {
    breadcrumbs?: BreadcrumbItemType[];
}

withDefaults(defineProps<Props>(), {
    breadcrumbs: () => [],
});

// Initialize flash message handling
useFlashMessages();

// Get the initial sidebar state from the backend
const page = usePage<AppPageProps>();
const sidebarOpen = page.props.sidebarOpen ?? true;
</script>

<template>
    <SidebarProvider :default-open="sidebarOpen" class="min-w-0 overflow-x-hidden">
        <AppSidebar />
        <SidebarInset class="min-w-0 flex flex-col">
            <header class="sticky top-0 z-20 flex h-16 shrink-0 items-center gap-2 border-b bg-background px-4">
                <SidebarTrigger class="-ml-1" />
                <Separator orientation="vertical" class="mr-2 h-4" />
                <Breadcrumb v-if="breadcrumbs && breadcrumbs.length > 0">
                    <BreadcrumbList>
                        <template v-for="(item, index) in breadcrumbs" :key="index">
                            <BreadcrumbItem>
                                <BreadcrumbLink v-if="index < breadcrumbs.length - 1" :as="Link" :href="item.href">
                                    {{ item.title }}
                                </BreadcrumbLink>
                                <BreadcrumbPage v-else>
                                    {{ item.title }}
                                </BreadcrumbPage>
                            </BreadcrumbItem>
                            <BreadcrumbSeparator v-if="index < breadcrumbs.length - 1" />
                        </template>
                    </BreadcrumbList>
                </Breadcrumb>
                <div class="ml-auto flex items-center gap-2">
                    <ThemeSwitcher />
                    <LanguageSelector />
                </div>
            </header>
            <div class="flex flex-1 flex-col gap-4 p-4 min-w-0 max-w-full">
                <!-- Main content slot -->
                <slot />
            </div>
        </SidebarInset>
    </SidebarProvider>

    <!-- Toast notifications -->
    <Toaster position="bottom-left" :expand="true" rich-colors />
    <AIAssistantDock />
</template>
