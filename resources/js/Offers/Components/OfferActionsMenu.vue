<template>
    <div class="flex items-center justify-end gap-1 opacity-0 transition-all duration-300 group-hover:opacity-100 group-hover:translate-x-0 translate-x-4">
        <Button
            variant="ghost"
            size="icon"
            class="h-8 w-8 text-zinc-500 hover:bg-blue-50 dark:hover:bg-blue-500/10 hover:text-blue-600 dark:hover:text-blue-400 rounded-lg transition-colors"
            :title="t('common.actions.view')"
            @click.stop="viewOffer"
        >
            <Eye class="h-4 w-4" />
        </Button>

        <Button
            v-if="isEditable"
            variant="ghost"
            size="icon"
            class="h-8 w-8 text-zinc-500 hover:bg-blue-50 dark:hover:bg-blue-500/10 hover:text-blue-600 dark:hover:text-blue-400 rounded-lg transition-colors"
            :title="t('common.actions.edit')"
            @click.stop="editOffer"
        >
            <Pencil class="h-4 w-4" />
        </Button>

        <Button
            variant="ghost"
            size="icon"
            class="h-8 w-8 text-zinc-500 hover:bg-zinc-50 dark:hover:bg-white/5 hover:text-zinc-700 dark:hover:text-zinc-300 rounded-lg transition-colors"
            :title="t('offers.downloadPdf')"
            @click.stop="downloadPdf"
        >
            <Download class="h-4 w-4" />
        </Button>

        <Button
            variant="ghost"
            size="icon"
            class="h-8 w-8 text-zinc-500 hover:bg-red-50 dark:hover:bg-red-500/10 hover:text-red-500 dark:hover:text-red-400 rounded-lg transition-colors"
            :title="t('common.actions.delete')"
            @click.stop="$emit('delete', offerId)"
        >
            <Trash2 class="h-4 w-4" />
        </Button>
    </div>
</template>

<script setup lang="ts">
import { useI18n } from 'vue-i18n';
import { router } from '@inertiajs/vue3';
import { Button } from '@/shared/components/ui/button';
import { Eye, Pencil, Download, Trash2 } from 'lucide-vue-next';
import { show as offerShow, edit as offerEdit } from '@/actions/Src/Presentation/OfferManagement/Controllers/OfferController';
import { show as pdfShow } from '@/actions/Src/Presentation/OfferManagement/Controllers/OfferPdfController';

const { t } = useI18n();

const props = defineProps<{
    offerId: number;
    isEditable: boolean;
    isConfirmed: boolean;
}>();

defineEmits<{
    (e: 'delete', id: number): void;
}>();

const viewOffer   = () => router.visit(offerShow(props.offerId).url);
const editOffer   = () => router.visit(offerEdit(props.offerId).url);
const downloadPdf = () => window.open(pdfShow(props.offerId).url, '_blank');
</script>
