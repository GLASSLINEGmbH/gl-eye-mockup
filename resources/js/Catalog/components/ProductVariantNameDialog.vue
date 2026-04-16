<script setup lang="ts">
import { ref, computed, watch } from 'vue';
import { useI18n } from 'vue-i18n';
import { Dialog, DialogContent, DialogHeader, DialogTitle, DialogDescription, DialogFooter } from '@/shared/components/ui/dialog';
import { ScrollArea } from '@/shared/components/ui/scroll-area';
import { Button } from '@/shared/components/ui/button';
import { Input } from '@/shared/components/ui/input';
import { Label } from '@/shared/components/ui/label';
import { Loader2 } from 'lucide-vue-next';
import { toast } from 'vue-sonner';
import axios from 'axios';
import { router } from '@inertiajs/vue3';
import type { ProductVariant } from '../types/Catalog';
import { update as updateVariantName } from '@/actions/Src/Presentation/CatalogManagement/Controllers/ProductVariantNameController';
import { update as updateCustomProductName } from '@/actions/Src/Presentation/CatalogManagement/Controllers/CustomProductNameController';

const { t } = useI18n();

interface Workspace {
    id: number;
    name: string;
    country: {
        name: string;
        locale: string;
    };
}

// Extended ProductVariant to include custom product fields
interface ExtendedProductVariant extends ProductVariant {
    is_custom?: boolean;
    custom_product_id?: number;
    translations?: Record<string, { name?: string }>;
}

const props = defineProps<{
    open: boolean;
    workspace: Workspace;
    variant: ExtendedProductVariant | null;
    variantSku?: string;
}>();

const emit = defineEmits<{
    (e: 'update:open', value: boolean): void;
    (e: 'success'): void;
}>();

const isOpen = computed({
    get: () => props.open,
    set: (value) => emit('update:open', value),
});

// Check if this is a custom product
const isCustomProduct = computed(() => props.variant?.is_custom === true);

// All supported locales with labels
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

// State - translations for all locales
const translations = ref<Record<string, string>>({});
const saving = ref(false);

// Initialize translations when variant changes or dialog opens
watch([() => props.variant, isOpen], ([newVariant, open]) => {
    if (newVariant && open) {
        // Handle different translation structures
        let variantTranslations: Record<string, string> = {};

        if (newVariant.is_custom && newVariant.translations) {
            // Custom products store translations in { locale: { name: '...' } } format
            for (const [locale, data] of Object.entries(newVariant.translations)) {
                if (typeof data === 'object' && data !== null && 'name' in data) {
                    variantTranslations[locale] = (data as { name?: string }).name || '';
                }
            }
        } else if (newVariant.name && typeof newVariant.name === 'object') {
            // Regular variants store name as { locale: 'translation' }
            variantTranslations = newVariant.name as Record<string, string>;
        }

        // Initialize all locales
        const initialTranslations: Record<string, string> = {};
        supportedLocales.forEach(locale => {
            initialTranslations[locale.code] = variantTranslations[locale.code] || '';
        });
        translations.value = initialTranslations;
    }
}, { immediate: true });

// Save all translations
const handleSave = async () => {
    if (!props.variant) return;

    saving.value = true;
    let hasError = false;
    let errorMessage = '';

    try {
        // Save each locale that has a value
        const savePromises = [];
        for (const [locale, name] of Object.entries(translations.value)) {
            if (name.trim()) {
                // Use the correct endpoint based on whether it's a custom product
                const url = isCustomProduct.value
                    ? updateCustomProductName(props.variant.custom_product_id!).url
                    : updateVariantName(props.variant.id).url;

                savePromises.push(
                    axios.patch(url, {
                        locale,
                        name: name.trim(),
                    })
                );
            }
        }

        const responses = await Promise.all(savePromises);

        // Check if any response indicates failure
        for (const response of responses) {
            if (response.data && response.data.success === false) {
                hasError = true;
                errorMessage = response.data.message || t('catalog.translationError');
                break;
            }
        }

        if (hasError) {
            toast.error(errorMessage);
            return;
        }

        toast.success(t('catalog.translationSuccess'));

        // Refresh the page data to show new translations
        router.reload({
            only: ['loadedProducts'],
            onSuccess: () => {
                emit('success');
                isOpen.value = false;
            }
        });
    } catch (error) {
        console.error('Failed to save translations:', error);
        if (axios.isAxiosError(error)) {
            const data = error.response?.data;
            const message = data?.message || t('catalog.translationError');
            toast.error(message);

            // Log detailed error info for debugging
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
</script>

<template>
    <Dialog v-model:open="isOpen">
        <DialogContent class="max-w-2xl max-h-[90vh]">
            <DialogHeader>
                <DialogTitle>{{ t('catalog.editVariantName') }}</DialogTitle>
                <DialogDescription>
                    {{ t('catalog.sku') }}: <span class="font-mono">{{ variantSku || variant?.sku }}</span>
                </DialogDescription>
            </DialogHeader>

            <ScrollArea class="max-h-[60vh] px-1">
                <div class="space-y-4 py-4">
                    <!-- Translation inputs for each locale -->
                    <div v-for="locale in supportedLocales" :key="locale.code" class="space-y-2">
                        <Label :for="`name-${locale.code}`" class="text-sm font-medium">
                            {{ locale.label }}
                        </Label>
                        <Input
                            :id="`name-${locale.code}`"
                            v-model="translations[locale.code]"
                            :placeholder="`${t('catalog.enterTranslation')} ${locale.label}...`"
                            @keyup.enter="handleSave"
                        />
                    </div>
                </div>
            </ScrollArea>

            <DialogFooter class="gap-2">
                <Button variant="outline" @click="isOpen = false" :disabled="saving">
                    {{ t('common.cancel') }}
                </Button>
                <Button @click="handleSave" :disabled="saving">
                    <Loader2 v-if="saving" class="h-4 w-4 animate-spin mr-2" />
                    {{ t('common.save') }}
                </Button>
            </DialogFooter>
        </DialogContent>
    </Dialog>
</template>
