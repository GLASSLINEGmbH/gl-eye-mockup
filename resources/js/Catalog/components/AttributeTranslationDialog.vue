<script setup lang="ts">
import { ref, computed, watch } from 'vue';
import { useI18n } from 'vue-i18n';
import { Dialog, DialogContent, DialogHeader, DialogTitle, DialogDescription, DialogFooter } from '@/shared/components/ui/dialog';
import { ScrollArea } from '@/shared/components/ui/scroll-area';
import { Button } from '@/shared/components/ui/button';
import { Input } from '@/shared/components/ui/input';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/shared/components/ui/select';
import { Label } from '@/shared/components/ui/label';
import { Loader2 } from 'lucide-vue-next';
import { toast } from 'vue-sonner';
import axios from 'axios';
import { router } from '@inertiajs/vue3';
import type { AttributeTranslation, AttributeTranslationUpdate, Workspace } from '../types/AttributeTranslation';
import { index as fetchAttributes, update as updateTranslations } from '@/actions/Src/Presentation/CatalogManagement/Controllers/AttributeTranslationController';

const { t } = useI18n();

const props = defineProps<{
    open: boolean;
    workspace: Workspace;
    categoryId: number | null;
    categoryName: string;
}>();

const emit = defineEmits<{
    (e: 'update:open', value: boolean): void;
    (e: 'success'): void;
}>();

const isOpen = computed({
    get: () => props.open,
    set: (value) => emit('update:open', value),
});

// All supported locales
const supportedLocales = [
    { code: 'en', label: 'English' },
    { code: 'de', label: 'German' },
    { code: 'pl', label: 'Polish' },
    { code: 'ro', label: 'Romanian' },
    { code: 'bg', label: 'Bulgarian' },
    { code: 'ru', label: 'Russian' },
    { code: 'fr', label: 'French' },
    { code: 'cs', label: 'Czech' },
    { code: 'it', label: 'Italian' },
    { code: 'ka', label: 'Georgian' },
    { code: 'sr', label: 'Serbian' },
];

// Selected locale (start with workspace locale)
const selectedLocale = ref(props.workspace?.country?.locale || 'en');
const localeLabel = computed(() => {
    const locale = supportedLocales.find(l => l.code === selectedLocale.value);
    return locale?.label || selectedLocale.value.toUpperCase();
});

// State
const attributes = ref<AttributeTranslation[]>([]);
const translations = ref<Record<number, string>>({});
const loading = ref(false);
const saving = ref(false);

// Fetch attributes when dialog opens
const fetchAttributesData = async () => {
    if (!props.categoryId) return;

    loading.value = true;
    try {
        const response = await axios.get(fetchAttributes({ query: { category_id: props.categoryId } }).url);
        attributes.value = response.data.attributes;

        // Initialize translations from existing data
        const initialTranslations: Record<number, string> = {};
        attributes.value.forEach((attribute) => {
            const existingTranslation = attribute.translations?.[selectedLocale.value]?.name || '';
            initialTranslations[attribute.id] = existingTranslation;
        });
        translations.value = initialTranslations;
    } catch (error) {
        console.error('Failed to fetch attributes:', error);
        toast.error(t('catalog.translationError'));
    } finally {
        loading.value = false;
    }
};

// Save translations
const handleSave = async () => {
    saving.value = true;
    try {
        const updates: AttributeTranslationUpdate[] = Object.entries(translations.value).map(([id, translation]) => ({
            id: parseInt(id),
            translation,
        }));

        const payload = {
            locale: selectedLocale.value,
            attributes: updates,
        };

        const response = await axios.put(updateTranslations().url, payload);
        const data = response.data;

        // Show success message from backend
        if (data.success) {
            toast.success(data.message || t('catalog.translationSuccess'));

            // Refresh the page data to show new translations in the background
            router.reload({
                only: ['generalCategories', 'systems', 'componentTypes', 'loadedProducts'],
                onSuccess: () => {
                    emit('success');
                    isOpen.value = false;
                }
            });
        } else {
            // Handle partial failures
            toast.error(data.message || t('catalog.translationError'));
            console.error('Translation update response:', data);
        }
    } catch (error) {
        console.error('Failed to save translations:', error);
        if (axios.isAxiosError(error)) {
            const data = error.response?.data;
            const message = data?.message || t('catalog.translationError');
            toast.error(message);

            // Log detailed error info for debugging
            if (data?.failed_attributes) {
                console.error('Failed attributes:', data.failed_attributes);
            }
            if (data?.error) {
                console.error('Error details:', data.error);
            }
        } else {
            toast.error(t('catalog.translationError'));
        }
    } finally {
        saving.value = false;
    }
};

// Watch dialog open state and locale changes
watch(isOpen, (newVal) => {
    if (newVal && props.categoryId) {
        // Reset to workspace locale when opening
        selectedLocale.value = props.workspace?.country?.locale || 'en';
        fetchAttributesData();
    }
});

// Refetch when locale changes
watch(selectedLocale, () => {
    if (isOpen.value && props.categoryId) {
        fetchAttributesData();
    }
});
</script>

<template>
    <Dialog v-model:open="isOpen">
        <DialogContent class="max-w-4xl max-h-[90vh]">
            <DialogHeader>
                <DialogTitle>{{ t('catalog.attributeTranslations') }}</DialogTitle>
                <DialogDescription>
                    {{ t('catalog.category') }}: {{ categoryName }}
                </DialogDescription>
            </DialogHeader>

            <!-- Locale Selector -->
            <div class="px-4 pt-4">
                <Label for="locale-select" class="text-sm font-medium">{{ t('catalog.selectLanguage') }}</Label>
                <Select v-model="selectedLocale" class="mt-2">
                    <SelectTrigger id="locale-select">
                        <SelectValue :placeholder="localeLabel">{{ localeLabel }}</SelectValue>
                    </SelectTrigger>
                    <SelectContent>
                        <SelectItem v-for="locale in supportedLocales" :key="locale.code" :value="locale.code">
                            {{ locale.label }}
                        </SelectItem>
                    </SelectContent>
                </Select>
            </div>

            <ScrollArea class="h-[60vh] px-4">
                <div v-if="loading" class="flex items-center justify-center h-full">
                    <Loader2 class="h-8 w-8 animate-spin text-muted-foreground" />
                </div>

                <div v-else-if="attributes.length === 0" class="flex items-center justify-center h-full">
                    <p class="text-muted-foreground">{{ t('catalog.noAttributesFound') }}</p>
                </div>

                <div v-else class="space-y-4">
                    <!-- Header -->
                    <div class="grid grid-cols-2 gap-4 text-xs font-semibold border-b pb-2 sticky top-0 bg-background">
                        <div>{{ t('catalog.originalName') }}</div>
                        <div>{{ localeLabel }} {{ t('catalog.translation') }}</div>
                    </div>

                    <!-- Attribute rows -->
                    <div v-for="attribute in attributes" :key="attribute.id"
                        class="grid grid-cols-2 gap-4 items-center py-2 border-b">
                        <div class="font-medium text-sm">{{ attribute.original_name }}</div>
                        <Input v-model="translations[attribute.id]"
                            :placeholder="`${t('catalog.enterTranslation')} ${localeLabel}...`" />
                    </div>
                </div>
            </ScrollArea>

            <DialogFooter class="gap-2">
                <Button variant="outline" @click="isOpen = false" :disabled="saving">
                    {{ t('common.cancel') }}
                </Button>
                <Button @click="handleSave" :disabled="saving || loading">
                    <Loader2 v-if="saving" class="h-4 w-4 animate-spin mr-2" />
                    {{ t('common.save') }}
                </Button>
            </DialogFooter>
        </DialogContent>
    </Dialog>
</template>
