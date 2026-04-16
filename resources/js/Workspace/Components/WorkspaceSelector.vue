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
import { useWorkspace } from '../Composables/useWorkspace';
import { useLocale } from '@/shared/composables/useLocale';
import { ChevronDown } from 'lucide-vue-next';
import { useI18n } from 'vue-i18n';
import { CoFlagDe, CoFlagRo, CoFlagFr, CoFlagAt, CoFlagIt, CoFlagCz, CoFlagSk, CoFlagLu, CoFlagGe, CoFlagSr, CoFlagBg, CoFlagPl, CoFlagRu, CoFlagBe, CoFlagCh } from '@kalimahapps/vue-icons';

const flagComponents: Record<string, any> = {
    DE: CoFlagDe,
    RO: CoFlagRo,
    FR: CoFlagFr,
    AT: CoFlagAt,
    IT: CoFlagIt,
    CZ: CoFlagCz,
    SK: CoFlagSk,
    LU: CoFlagLu,
    GE: CoFlagGe,
    RS: CoFlagSr, // Serbia uses CoFlagSr (not CoFlagRs)
    BG: CoFlagBg,
    PL: CoFlagPl,
    RU: CoFlagRu,
    BE: CoFlagBe,
    CH: CoFlagCh,
};

const {
    activeWorkspace,
    availableWorkspaces,
    switching,
    switchWorkspace,
} = useWorkspace();

const { localize } = useLocale();
const { t } = useI18n();

const getFlagComponent = (countryCode: string) => {
    return flagComponents[countryCode] || null;
};
</script>

<template>
    <DropdownMenu>
        <DropdownMenuTrigger as-child>
            <SidebarMenuButton size="lg" :disabled="switching"
                class="data-[state=open]:bg-sidebar-accent data-[state=open]:text-sidebar-accent-foreground">
                <!-- Collapsed state: show only flag icon -->
                <div class="hidden group-data-[collapsible=icon]:flex mx-auto">
                    <component v-if="activeWorkspace?.country?.code && getFlagComponent(activeWorkspace.country.code)"
                        :is="getFlagComponent(activeWorkspace.country.code)" class="size-6" />
                    <span v-else class="text-xl">🌍</span>
                </div>

                <!-- Expanded state: show full workspace info -->
                <div class="flex items-center justify-center gap-2 flex-1 group-data-[collapsible=icon]:hidden">
                    <component v-if="activeWorkspace?.country?.code && getFlagComponent(activeWorkspace.country.code)"
                        :is="getFlagComponent(activeWorkspace.country.code)" class="size-6" />
                    <span v-else class="text-xl">🌍</span>
                    <span class="truncate font-semibold">
                        {{ localize(activeWorkspace?.translations) || activeWorkspace?.name || t('workspace.select') }}
                    </span>
                </div>
                <ChevronDown class="ml-auto size-4 shrink-0 group-data-[collapsible=icon]:hidden" />
            </SidebarMenuButton>
        </DropdownMenuTrigger>

        <DropdownMenuContent class="w-64" align="start" side="right" :side-offset="8">
            <DropdownMenuLabel class="text-xs text-muted-foreground">
                {{ t('workspace.switch') }}
            </DropdownMenuLabel>
            <DropdownMenuSeparator />

            <DropdownMenuItem v-for="workspace in availableWorkspaces" :key="workspace.id"
                :disabled="workspace.id === activeWorkspace?.id || switching" @click="switchWorkspace(workspace)"
                class="cursor-pointer">
                <div class="flex items-center gap-3">
                    <component v-if="workspace?.country?.code && getFlagComponent(workspace.country.code)"
                        :is="getFlagComponent(workspace.country.code)" class="size-6" />
                    <span v-else class="text-xl">🌍</span>
                    <div class="flex flex-col">
                        <span class="font-medium">
                            {{ localize(workspace.translations) || workspace.name }}
                        </span>
                        <span class="text-xs text-muted-foreground">
                            {{ localize(workspace.country?.translations) || workspace.country?.name || 'Unknown' }} · {{
                                workspace.country?.currency?.code || '' }}
                        </span>
                    </div>
                </div>
            </DropdownMenuItem>
        </DropdownMenuContent>
    </DropdownMenu>
</template>

