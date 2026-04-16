<script setup lang="ts">
import { ref, onMounted } from 'vue';
import { Button } from '@/shared/components/ui/button';
import { Input } from '@/shared/components/ui/input';
import { Label } from '@/shared/components/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/shared/components/ui/select';
import { Textarea } from '@/shared/components/ui/textarea';
import { Card, CardContent, CardHeader, CardTitle } from '@/shared/components/ui/card';
import { Loader2, Plus, X, Upload } from 'lucide-vue-next';
import { useLocale } from '@/shared/composables/useLocale';
import { useToast } from '@/shared/composables/useToast';
import axios from 'axios';

interface UnitOfMeasure {
    id: number;
    code: string;
    symbol: string;
    name: Record<string, { name: string; symbol: string }>;
}

const emit = defineEmits<{
    (e: 'created', product: any): void;
    (e: 'cancel'): void;
}>();

const { t, currentLocale } = useLocale();
const toast = useToast();

const loading = ref(false);
const submitting = ref(false);
const unitOfMeasures = ref<UnitOfMeasure[]>([]);

const formData = ref({
    name: '',
    sku: '',
    unit_price: '',
    uom_id: '',
    description: '',
});

// Attributes handling
const attributes = ref<Array<{ name: string; value: string; unit: string }>>([]);

function addAttribute() {
    attributes.value.push({ name: '', value: '', unit: '' });
}

function removeAttribute(index: number) {
    attributes.value.splice(index, 1);
}

// Image handling
const imageFile = ref<File | null>(null);
const imagePreview = ref<string | null>(null);
const fileInputRef = ref<HTMLInputElement | null>(null);

const errors = ref<Record<string, string>>({});

onMounted(async () => {
    await fetchUnitOfMeasures();
});

async function fetchUnitOfMeasures() {
    loading.value = true;
    try {
        const response = await axios.get('/api/custom-products/unit-of-measures');
        unitOfMeasures.value = response.data.data;
    } catch (error) {
        console.error('Failed to fetch unit of measures:', error);
        toast.error(t('errors.failedToLoadData'));
    } finally {
        loading.value = false;
    }
}

function getUomName(uom: UnitOfMeasure): string {
    const locale = currentLocale.value || 'en';
    return uom.name?.[locale]?.name || uom.name?.['en']?.name || uom.code;
}

function handleImageSelect(event: Event) {
    const target = event.target as HTMLInputElement;
    const file = target.files?.[0];

    if (file) {
        // Validate file type
        if (!file.type.startsWith('image/')) {
            errors.value.image = t('common.validation.invalidImageType');
            return;
        }

        // Validate file size (max 5MB)
        if (file.size > 5 * 1024 * 1024) {
            errors.value.image = t('common.validation.fileTooLarge');
            return;
        }

        imageFile.value = file;
        errors.value.image = '';

        // Create preview
        const reader = new FileReader();
        reader.onload = (e) => {
            imagePreview.value = e.target?.result as string;
        };
        reader.readAsDataURL(file);
    }
}

function removeImage() {
    imageFile.value = null;
    imagePreview.value = null;
    if (fileInputRef.value) {
        fileInputRef.value.value = '';
    }
}

function triggerFileInput() {
    fileInputRef.value?.click();
}

function validate(): boolean {
    errors.value = {};

    if (!formData.value.name.trim()) {
        errors.value.name = t('common.validation.required');
    }

    if (!formData.value.unit_price || parseFloat(formData.value.unit_price) < 0) {
        errors.value.unit_price = t('common.validation.required');
    }

    if (!formData.value.uom_id) {
        errors.value.uom_id = t('common.validation.required');
    }

    if (!imageFile.value) {
        errors.value.image = t('common.validation.required');
    }

    return Object.keys(errors.value).length === 0;
}

async function onSubmit() {
    if (!validate()) return;

    submitting.value = true;
    try {
        // Use FormData for file upload
        const data = new FormData();
        data.append('name', formData.value.name);
        if (formData.value.sku) {
            data.append('sku', formData.value.sku);
        }
        data.append('unit_price', formData.value.unit_price);
        data.append('uom_id', formData.value.uom_id);
        if (formData.value.description) {
            data.append('description', formData.value.description);
        }
        if (imageFile.value) {
            data.append('image', imageFile.value);
        }

        // Add attributes
        attributes.value
            .filter(a => a.name.trim() && a.value.trim())
            .forEach((attr, i) => {
                data.append(`attributes[${i}][name]`, attr.name.trim());
                data.append(`attributes[${i}][value]`, attr.value.trim());
                if (attr.unit.trim()) {
                    data.append(`attributes[${i}][unit]`, attr.unit.trim());
                }
            });

        const response = await axios.post('/api/custom-products', data, {
            headers: {
                'Content-Type': 'multipart/form-data',
            },
        });

        toast.success(t('offers.customProductCreated'));
        emit('created', response.data.data);

        // Reset form
        formData.value = {
            name: '',
            sku: '',
            unit_price: '',
            uom_id: '',
            description: '',
        };
        imageFile.value = null;
        imagePreview.value = null;
        attributes.value = [];
    } catch (error: any) {
        console.error('Failed to create custom product:', error);

        if (error.response?.status === 422 && error.response?.data?.errors) {
            const serverErrors = error.response.data.errors;
            for (const field in serverErrors) {
                errors.value[field] = serverErrors[field][0];
            }
        } else {
            toast.error(error.response?.data?.message || t('errors.somethingWentWrong'));
        }
    } finally {
        submitting.value = false;
    }
}

function onCancel() {
    emit('cancel');
}
</script>

<template>
    <Card class="border-primary/20 bg-primary/5">
        <CardHeader class="pb-3">
            <CardTitle class="flex items-center gap-2 text-base">
                <Plus class="h-4 w-4" />
                {{ t('offers.addCustomProduct') }}
            </CardTitle>
        </CardHeader>
        <CardContent>
            <form @submit.prevent="onSubmit" class="space-y-4">
                <!-- Image Upload (required) -->
                <div class="space-y-2">
                    <Label>
                        {{ t('common.image') }} *
                    </Label>
                    <input
                        ref="fileInputRef"
                        type="file"
                        accept="image/*"
                        class="hidden"
                        @change="handleImageSelect"
                    />
                    <div
                        v-if="!imagePreview"
                        class="flex h-32 cursor-pointer items-center justify-center rounded-lg border-2 border-dashed border-muted-foreground/25 bg-muted/50 transition-colors hover:border-primary/50 hover:bg-muted"
                        :class="{ 'border-destructive': errors.image }"
                        @click="triggerFileInput"
                    >
                        <div class="flex flex-col items-center gap-2 text-muted-foreground">
                            <Upload class="h-8 w-8" />
                            <span class="text-sm">{{ t('common.clickToUpload') }}</span>
                        </div>
                    </div>
                    <div v-else class="relative h-32 w-32">
                        <img
                            :src="imagePreview"
                            alt="Preview"
                            class="h-full w-full rounded-lg object-cover"
                        />
                        <Button
                            type="button"
                            variant="destructive"
                            size="icon"
                            class="absolute -right-2 -top-2 h-6 w-6"
                            @click="removeImage"
                        >
                            <X class="h-4 w-4" />
                        </Button>
                    </div>
                    <p v-if="errors.image" class="text-sm text-destructive">{{ errors.image }}</p>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <!-- Name (required) -->
                    <div class="space-y-2">
                        <Label for="custom-product-name">
                            {{ t('offers.customProductName') }} *
                        </Label>
                        <Input
                            id="custom-product-name"
                            v-model="formData.name"
                            :placeholder="t('offers.customProductNamePlaceholder')"
                            :class="{ 'border-destructive': errors.name }"
                        />
                        <p v-if="errors.name" class="text-sm text-destructive">{{ errors.name }}</p>
                    </div>

                    <!-- SKU (optional) -->
                    <div class="space-y-2">
                        <Label for="custom-product-sku">
                            {{ t('catalog.sku') }}
                        </Label>
                        <Input
                            id="custom-product-sku"
                            v-model="formData.sku"
                            :placeholder="t('offers.customProductSkuPlaceholder')"
                        />
                    </div>

                    <!-- Unit Price (required) -->
                    <div class="space-y-2">
                        <Label for="custom-product-price">
                            {{ t('offers.unitPrice') }} *
                        </Label>
                        <Input
                            id="custom-product-price"
                            v-model="formData.unit_price"
                            type="number"
                            step="0.01"
                            min="0"
                            :placeholder="t('offers.unitPricePlaceholder')"
                            :class="{ 'border-destructive': errors.unit_price }"
                        />
                        <p v-if="errors.unit_price" class="text-sm text-destructive">{{ errors.unit_price }}</p>
                    </div>

                    <!-- Unit of Measure (required) -->
                    <div class="space-y-2">
                        <Label for="custom-product-uom">
                            {{ t('offers.unitOfMeasure') }} *
                        </Label>
                        <Select v-model="formData.uom_id">
                            <SelectTrigger
                                id="custom-product-uom"
                                :class="{ 'border-destructive': errors.uom_id }"
                            >
                                <SelectValue :placeholder="t('offers.selectUnitOfMeasure')" />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem
                                    v-for="uom in unitOfMeasures"
                                    :key="uom.id"
                                    :value="String(uom.id)"
                                >
                                    {{ getUomName(uom) }} ({{ uom.symbol }})
                                </SelectItem>
                            </SelectContent>
                        </Select>
                        <p v-if="errors.uom_id" class="text-sm text-destructive">{{ errors.uom_id }}</p>
                    </div>
                </div>

                <!-- Description (optional) -->
                <div class="space-y-2">
                    <Label for="custom-product-description">
                        {{ t('common.description') }}
                    </Label>
                    <Textarea
                        id="custom-product-description"
                        v-model="formData.description"
                        :placeholder="t('offers.customProductDescriptionPlaceholder')"
                        rows="2"
                    />
                </div>

                <!-- Attributes (optional) -->
                <div class="space-y-2">
                    <Label>{{ t('offers.attributes') }}</Label>
                    <div v-for="(attr, index) in attributes" :key="index" class="flex gap-2 items-center">
                        <Input
                            v-model="attr.name"
                            :placeholder="t('offers.attributeName')"
                            class="flex-1"
                        />
                        <Input
                            v-model="attr.value"
                            :placeholder="t('offers.attributeValue')"
                            class="flex-1"
                        />
                        <Input
                            v-model="attr.unit"
                            :placeholder="t('offers.attributeUnit')"
                            class="w-20"
                        />
                        <Button
                            type="button"
                            variant="ghost"
                            size="icon"
                            class="shrink-0"
                            @click="removeAttribute(index)"
                        >
                            <X class="h-4 w-4" />
                        </Button>
                    </div>
                    <Button
                        type="button"
                        variant="outline"
                        size="sm"
                        @click="addAttribute"
                    >
                        <Plus class="h-4 w-4 mr-1" />
                        {{ t('offers.addAttribute') }}
                    </Button>
                </div>

                <!-- Actions -->
                <div class="flex items-center justify-end gap-2 pt-2">
                    <Button
                        type="button"
                        variant="ghost"
                        size="sm"
                        @click="onCancel"
                        :disabled="submitting"
                    >
                        <X class="mr-1 h-4 w-4" />
                        {{ t('common.cancel') }}
                    </Button>
                    <Button
                        type="submit"
                        size="sm"
                        :disabled="submitting || loading"
                    >
                        <Loader2 v-if="submitting" class="mr-1 h-4 w-4 animate-spin" />
                        <Plus v-else class="mr-1 h-4 w-4" />
                        {{ t('common.create') }}
                    </Button>
                </div>
            </form>
        </CardContent>
    </Card>
</template>
