<script setup lang="ts">
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuLabel,
    DropdownMenuSeparator,
    DropdownMenuTrigger,
} from '@/shared/components/ui/dropdown-menu';
import { Button } from '@/shared/components/ui/button';
import { useLocale } from '@/shared/composables/useLocale';
import { useI18n } from 'vue-i18n';
import {
    CoFlagDe,
    CoFlagGb,
    CoFlagCz,
    CoFlagFr,
    CoFlagIt,
    CoFlagGe,
    CoFlagRo,
    CoFlagBg,
    CoFlagPl,
    CoFlagRu,
    CoFlagSr,
} from '@kalimahapps/vue-icons';
import { ChevronUp } from 'lucide-vue-next';
import { ref } from 'vue';

const { currentLocale, availableLocales, currentLocaleOption, setLocale } = useLocale();
const { t } = useI18n();
const switching = ref(false);

const flagComponents: Record<string, any> = {
    DE: CoFlagDe,
    GB: CoFlagGb,
    CZ: CoFlagCz,
    FR: CoFlagFr,
    IT: CoFlagIt,
    GE: CoFlagGe,
    RO: CoFlagRo,
    BG: CoFlagBg,
    PL: CoFlagPl,
    RU: CoFlagRu,
    RS: CoFlagSr,
};

const getFlagComponent = (flagCode: string) => {
    return flagComponents[flagCode] || null;
};

const handleLocaleChange = async (localeCode: string) => {
    if (switching.value || localeCode === currentLocale.value) {
        return;
    }

    switching.value = true;
    await setLocale(localeCode);
    switching.value = false;
};
</script>

<template>
    <DropdownMenu v-slot="{ open }">
        <DropdownMenuTrigger as-child>
            <Button variant="outline" class="h-9 px-3 gap-2" :disabled="switching">
                <component v-if="currentLocaleOption && getFlagComponent(currentLocaleOption.flag)"
                    :is="getFlagComponent(currentLocaleOption.flag)" class="size-5 shrink-0" />
                <span v-else class="text-lg">🌍</span>
                <span class="font-semibold text-sm">
                    {{ currentLocaleOption?.code.toUpperCase() || 'DE' }}
                </span>
                <ChevronUp class="size-4 shrink-0 opacity-70 transition-transform duration-200"
                    :class="{ 'rotate-180': open }" />
            </Button>
        </DropdownMenuTrigger>

        <DropdownMenuContent class="w-56" align="end" :side-offset="8">
            <DropdownMenuLabel class="text-xs text-muted-foreground">
                {{ t('common.labels.language') }}
            </DropdownMenuLabel>
            <DropdownMenuSeparator />

            <DropdownMenuItem v-for="locale in availableLocales" :key="locale.code"
                :disabled="locale.code === currentLocale || switching" @click="handleLocaleChange(locale.code)"
                class="cursor-pointer">
                <div class="flex items-center gap-3">
                    <component v-if="getFlagComponent(locale.flag)" :is="getFlagComponent(locale.flag)"
                        class="size-5" />
                    <span v-else class="text-lg">🌍</span>
                    <div class="flex flex-col">
                        <span class="font-medium">{{ locale.name }}</span>
                        <span class="text-xs text-muted-foreground">{{ locale.code.toUpperCase() }}</span>
                    </div>
                </div>
            </DropdownMenuItem>
        </DropdownMenuContent>
    </DropdownMenu>
</template>

