<script setup lang="ts">
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuLabel,
    DropdownMenuSeparator,
    DropdownMenuTrigger,
} from '@/shared/components/ui/dropdown-menu';
import { SidebarMenuButton } from '@/shared/components/ui/sidebar';
import { useLocale } from '@/shared/composables/useLocale';
import { useI18n } from 'vue-i18n';
import { Globe, Check } from 'lucide-vue-next';
import { CoFlagDe, CoFlagRo, CoFlagFr, CoFlagAt, CoFlagIt, CoFlagGe, CoFlagBg, CoFlagPl, CoFlagRu, CoFlagBe, CoFlagCz, CoFlagGb } from '@kalimahapps/vue-icons';

const flagComponents: Record<string, any> = {
    de: CoFlagDe,
    en: CoFlagGb,
    ro: CoFlagRo,
    pl: CoFlagPl,
    bg: CoFlagBg,
    ru: CoFlagRu,
    fr: CoFlagFr,
    cs: CoFlagCz,
    it: CoFlagIt,
    ka: CoFlagGe,
};

const {
    currentLocale,
    availableLocales,
    currentLocaleOption,
    setLocale,
} = useLocale();

const { t } = useI18n();

const getFlagComponent = (code: string) => {
    return flagComponents[code] || Globe;
};
</script>

<template>
    <DropdownMenu>
        <DropdownMenuTrigger as-child>
            <SidebarMenuButton size="lg"
                class="data-[state=open]:bg-sidebar-accent data-[state=open]:text-sidebar-accent-foreground">
                <!-- Collapsed state: show only flag icon -->
                <div class="hidden group-data-[collapsible=icon]:flex mx-auto">
                    <component :is="getFlagComponent(currentLocale)" class="size-6" />
                </div>

                <!-- Expanded state: show full locale info -->
                <div class="flex items-center justify-start gap-3 flex-1 group-data-[collapsible=icon]:hidden">
                    <component :is="getFlagComponent(currentLocale)" class="size-6" />
                    <div class="flex flex-col items-start leading-none gap-1">
                        <span class="text-xs text-muted-foreground">{{ t('common.language') || 'Language' }}</span>
                        <span class="font-medium">
                            {{ currentLocaleOption.name }}
                        </span>
                    </div>
                </div>
            </SidebarMenuButton>
        </DropdownMenuTrigger>

        <DropdownMenuContent class="w-64" align="start" side="right" :side-offset="8">
            <DropdownMenuLabel class="text-xs text-muted-foreground">
                {{ t('common.select_language') || 'Select Language' }}
            </DropdownMenuLabel>
            <DropdownMenuSeparator />

            <DropdownMenuItem v-for="option in availableLocales" :key="option.code"
                :disabled="option.code === currentLocale" @click="setLocale(option.code)"
                class="cursor-pointer">
                <div class="flex items-center justify-between w-full">
                    <div class="flex items-center gap-3">
                        <component :is="getFlagComponent(option.code)" class="size-6 text-muted-foreground" />
                        <span :class="{ 'font-bold': option.code === currentLocale }">
                            {{ option.name }}
                        </span>
                    </div>
                    <Check v-if="option.code === currentLocale" class="size-4 text-primary" />
                </div>
            </DropdownMenuItem>
        </DropdownMenuContent>
    </DropdownMenu>
</template>
