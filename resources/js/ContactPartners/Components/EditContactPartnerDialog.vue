<script setup lang="ts">
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/shared/components/ui/dialog';
import { Button } from '@/shared/components/ui/button';
import { Input } from '@/shared/components/ui/input';
import { Label } from '@/shared/components/ui/label';
import { Camera, Loader2, Save, X } from 'lucide-vue-next';
import { useI18n } from 'vue-i18n';
import { useContactPartnerForm } from '@/ContactPartners/Composables/useContactPartnerForm';
import { useImageUpload } from '@/shared/composables/useImageUpload';
import type { ContactPartner } from '@/ContactPartners/Types';
import { watch, computed } from 'vue';

const { t } = useI18n();

interface Props {
    open: boolean;
    partner: ContactPartner | null;
    processing?: boolean;
    errors?: Record<string, string>;
}

const props = withDefaults(defineProps<Props>(), {
    processing: false,
    partner: null,
    errors: () => ({}),
});

const emit = defineEmits<{
    'update:open': [value: boolean];
    submit: [data: { formData: FormData | Record<string, string | null>; imageFile: File | null }];
}>();

const {
    values: formData,
    errors: formErrors,
    resetForm,
    validate,
    setFieldValue,
} = useContactPartnerForm();

const {
    imageFile,
    imagePreview,
    imageInput,
    handleImageSelect,
    triggerImageInput,
    resetImage,
    setImagePreview,
} = useImageUpload({ maxSizeMB: 2 });

// Local state for dialog open/close
const localOpen = computed({
    get: () => props.open,
    set: (value: boolean) => {
        emit('update:open', value);
    },
});

watch(() => props.open, (isOpen) => {
    if (isOpen && props.partner) {
        setFieldValue('name', props.partner.name);
        setFieldValue('title', props.partner.title);
        setFieldValue('email', props.partner.email);
        setFieldValue('phone', props.partner.phone);
        setFieldValue('fax', props.partner.fax);
        setImagePreview(props.partner.imageUrl);
    } else if (!isOpen) {
        resetForm();
        resetImage();
    }
});

const handleSubmit = () => {
    if (!validate()) {
        return;
    }

    const hasImage = imageFile.value !== null;
    let dataToSend: FormData | Record<string, string | null>;

    if (hasImage && imageFile.value) {
        dataToSend = new FormData();
        dataToSend.append('name', formData.value.name);
        dataToSend.append('title', formData.value.title || '');
        dataToSend.append('email', formData.value.email || '');
        dataToSend.append('phone', formData.value.phone || '');
        dataToSend.append('fax', formData.value.fax || '');
        dataToSend.append('image', imageFile.value);
    } else {
        dataToSend = {
            name: formData.value.name,
            title: formData.value.title || null,
            email: formData.value.email || null,
            phone: formData.value.phone || null,
            fax: formData.value.fax || null,
        };
    }

    emit('submit', { formData: dataToSend, imageFile: imageFile.value });
};
</script>

<template>
    <Dialog v-model:open="localOpen">
        <DialogContent
            class="flex max-h-[90vh] w-[95vw] max-w-[800px] flex-col gap-0 p-0 bg-white/95 dark:bg-zinc-900/95 backdrop-blur-xl border border-zinc-200 dark:border-white/10 text-zinc-900 dark:text-white">
            <DialogHeader
                class="shrink-0 border-b border-zinc-200 dark:border-white/5 bg-zinc-50/50 dark:bg-zinc-900/50 px-8 py-6">
                <DialogTitle class="text-xl font-bold text-zinc-900 dark:text-white">{{
                    t('contactPartners.forms.editTitle')
                    }}</DialogTitle>
                <DialogDescription class="mt-2 text-sm text-zinc-500 dark:text-zinc-400">
                    {{ t('contactPartners.forms.editDescription') }}
                </DialogDescription>
            </DialogHeader>
            <div class="flex-1 overflow-y-auto px-8 py-6" style="min-height: 0;">
                <form id="edit-contact-partner-form" @submit.prevent="handleSubmit" class="flex flex-col gap-6">
                    <!-- Image Upload Section -->
                    <div class="flex flex-col items-center gap-4">
                        <div class="relative">
                            <div class="group relative flex h-32 w-32 cursor-pointer items-center justify-center overflow-hidden rounded-full border-2 border-dashed border-zinc-200 dark:border-white/20 bg-zinc-50/50 dark:bg-zinc-900/50 transition-all hover:border-zinc-400 dark:hover:border-white/50 hover:bg-zinc-100 dark:hover:bg-zinc-800 focus:outline-none focus:ring-0"
                                tabindex="-1" @click="triggerImageInput">
                                <div v-if="imagePreview" class="absolute inset-0">
                                    <img :src="imagePreview" :alt="formData.name || 'Partner'"
                                        class="h-full w-full object-cover" />
                                </div>
                                <div v-else class="flex flex-col items-center gap-2">
                                    <Camera class="h-8 w-8 text-zinc-400 dark:text-white/50" />
                                    <div class="text-center">
                                        <p class="text-xs font-medium text-zinc-700 dark:text-white">
                                            {{ t('common.buttons.uploadImage') }}
                                        </p>
                                        <p class="text-[10px] text-muted-foreground">
                                            JPG, PNG oder GIF. Max. 2MB
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <input ref="imageInput" type="file" accept="image/*" class="hidden"
                                @change="handleImageSelect" />
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div class="space-y-2">
                            <Label for="edit-name">{{
                                t('common.name')
                                }}</Label>
                            <Input id="edit-name" v-model="formData.name" :placeholder="t('common.name')" required
                                class="bg-white/50 dark:bg-zinc-900/50 border-zinc-200 dark:border-white/10 text-zinc-900 dark:text-white placeholder:text-zinc-400 dark:placeholder:text-zinc-600 focus:border-zinc-400 dark:focus:border-white/20" />
                            <p v-if="errors?.name || formErrors.name" class="text-sm text-destructive">
                                {{ errors?.name || formErrors.name }}
                            </p>
                        </div>

                        <div class="space-y-2">
                            <Label for="edit-title">{{
                                t('accounts.title')
                                }}</Label>
                            <Input id="edit-title" :model-value="formData.title ?? ''"
                                @update:model-value="(val) => formData.title = (typeof val === 'string' ? val : String(val || '')) || null"
                                :placeholder="t('accounts.title')"
                                class="bg-white/50 dark:bg-zinc-900/50 border-zinc-200 dark:border-white/10 text-zinc-900 dark:text-white placeholder:text-zinc-400 dark:placeholder:text-zinc-600 focus:border-zinc-400 dark:focus:border-white/20" />
                            <p v-if="errors?.title || formErrors.title" class="text-sm text-destructive">
                                {{ errors?.title || formErrors.title }}
                            </p>
                        </div>

                        <div class="space-y-2">
                            <Label for="edit-email">{{
                                t('auth.email')
                                }}</Label>
                            <Input id="edit-email" :model-value="formData.email ?? ''"
                                @update:model-value="(val) => formData.email = (typeof val === 'string' ? val : String(val || '')) || null"
                                type="email" :placeholder="t('auth.email')"
                                class="bg-white/50 dark:bg-zinc-900/50 border-zinc-200 dark:border-white/10 text-zinc-900 dark:text-white placeholder:text-zinc-400 dark:placeholder:text-zinc-600 focus:border-zinc-400 dark:focus:border-white/20" />
                            <p v-if="errors?.email || formErrors.email" class="text-sm text-destructive">
                                {{ errors?.email || formErrors.email }}
                            </p>
                        </div>

                        <div class="space-y-2">
                            <Label for="edit-phone">{{
                                t('accounts.phone')
                                }}</Label>
                            <Input id="edit-phone" :model-value="formData.phone ?? ''"
                                @update:model-value="(val) => formData.phone = (typeof val === 'string' ? val : String(val || '')) || null"
                                type="tel" :placeholder="t('accounts.phone')"
                                class="bg-white/50 dark:bg-zinc-900/50 border-zinc-200 dark:border-white/10 text-zinc-900 dark:text-white placeholder:text-zinc-400 dark:placeholder:text-zinc-600 focus:border-zinc-400 dark:focus:border-white/20" />
                            <p v-if="errors?.phone || formErrors.phone" class="text-sm text-destructive">
                                {{ errors?.phone || formErrors.phone }}
                            </p>
                        </div>

                        <div class="space-y-2">
                            <Label for="edit-fax">{{
                                t('accounts.fax')
                                }}</Label>
                            <Input id="edit-fax" :model-value="formData.fax ?? ''"
                                @update:model-value="(val) => formData.fax = (typeof val === 'string' ? val : String(val || '')) || null"
                                type="tel" :placeholder="t('accounts.fax')"
                                class="bg-white/50 dark:bg-zinc-900/50 border-zinc-200 dark:border-white/10 text-zinc-900 dark:text-white placeholder:text-zinc-400 dark:placeholder:text-zinc-600 focus:border-zinc-400 dark:focus:border-white/20" />
                            <p v-if="errors?.fax || formErrors.fax" class="text-sm text-destructive">
                                {{ errors?.fax || formErrors.fax }}
                            </p>
                        </div>
                    </div>
                </form>
            </div>
            <DialogFooter
                class="shrink-0 gap-3 border-t border-zinc-200 dark:border-white/5 bg-zinc-50/50 dark:bg-zinc-900/50 px-8 py-6">
                <Button type="button" variant="ghost" size="lg" @click="emit('update:open', false)"
                    :disabled="processing"
                    class="h-11 text-zinc-600 dark:text-zinc-400 hover:text-zinc-900 dark:hover:text-white hover:bg-zinc-100 dark:hover:bg-white/10">
                    <X class="mr-2 h-4 w-4" />
                    {{ t('common.buttons.cancel') }}
                </Button>
                <Button type="submit" form="edit-contact-partner-form" size="lg" :disabled="processing"
                    class="h-11 bg-zinc-900 dark:bg-white text-white dark:text-black hover:bg-zinc-800 dark:hover:bg-white/90 shadow-lg shadow-zinc-900/20 dark:shadow-white/10 transition-all hover:shadow-xl hover:shadow-zinc-900/30 dark:hover:shadow-white/20">
                    <Loader2 v-if="processing" class="mr-2 h-4 w-4 animate-spin" />
                    <Save v-else class="mr-2 h-4 w-4" />
                    {{ t('common.buttons.save') }}
                </Button>
            </DialogFooter>
        </DialogContent>
    </Dialog>
</template>

