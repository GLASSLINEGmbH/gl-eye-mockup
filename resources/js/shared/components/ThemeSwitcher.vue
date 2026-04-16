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
import { useAppearance } from '@/shared/composables/useAppearance';
import { ChevronUp, Monitor, Moon, Sun } from 'lucide-vue-next';
import { computed, type Component } from 'vue';

const { appearance, updateAppearance } = useAppearance();

type ThemeOption = 'light' | 'dark' | 'system';

const themes: Array<{ value: ThemeOption; label: string; icon: Component }> = [
    { value: 'light', label: 'Light', icon: Sun as Component },
    { value: 'dark', label: 'Dark', icon: Moon as Component },
    { value: 'system', label: 'System', icon: Monitor as Component },
];

const currentThemeInfo = computed(
    () => themes.find((t) => t.value === appearance.value) ?? themes[2],
);

const handleThemeChange = (theme: ThemeOption) => {
    if (theme === appearance.value) {
        return;
    }

    updateAppearance(theme);
};
</script>

<template>
    <DropdownMenu v-slot="{ open }">
        <DropdownMenuTrigger as-child>
            <Button
                variant="outline"
                class="h-9 px-3 gap-2"
            >
                <component
                    :is="currentThemeInfo.icon"
                    class="size-5 shrink-0"
                />
                <span class="font-semibold text-sm">
                    {{ currentThemeInfo.label }}
                </span>
                <ChevronUp
                    class="size-4 shrink-0 opacity-70 transition-transform duration-200"
                    :class="{ 'rotate-180': open }"
                />
            </Button>
        </DropdownMenuTrigger>

        <DropdownMenuContent class="w-56" align="end" :side-offset="8">
            <DropdownMenuLabel class="text-xs text-muted-foreground">
                Select Theme
            </DropdownMenuLabel>
            <DropdownMenuSeparator />

            <DropdownMenuItem
                v-for="theme in themes"
                :key="theme.value"
                :disabled="theme.value === appearance"
                @click="handleThemeChange(theme.value)"
                class="cursor-pointer"
            >
                <div class="flex items-center gap-3">
                    <component
                        :is="theme.icon"
                        class="size-5"
                    />
                    <div class="flex flex-col">
                        <span class="font-medium">{{ theme.label }}</span>
                        <span class="text-xs text-muted-foreground">
                            {{ theme.value === 'system' ? 'Follow system preference' : `Use ${theme.label.toLowerCase()} theme` }}
                        </span>
                    </div>
                </div>
            </DropdownMenuItem>
        </DropdownMenuContent>
    </DropdownMenu>
</template>

