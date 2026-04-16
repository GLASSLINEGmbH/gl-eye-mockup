<script setup lang="ts">
import {
    AlertDialog,
    AlertDialogAction,
    AlertDialogCancel,
    AlertDialogContent,
    AlertDialogDescription,
    AlertDialogFooter,
    AlertDialogHeader,
    AlertDialogTitle,
} from '@/shared/components/ui/alert-dialog';
import { Loader2, Trash2 } from 'lucide-vue-next';
import { useI18n } from 'vue-i18n';
import type { ContactPartner } from '@/ContactPartners/Types';

const { t } = useI18n();

interface Props {
    open: boolean;
    partner: ContactPartner | null;
    processing?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
    processing: false,
    partner: null,
});

const emit = defineEmits<{
    'update:open': [value: boolean];
    confirm: [];
}>();
</script>

<template>
    <AlertDialog :open="open" @update:open="emit('update:open', $event)">
        <AlertDialogContent class="bg-zinc-900/95 backdrop-blur-xl border border-white/10 text-white">
            <AlertDialogHeader>
                <AlertDialogTitle class="text-white">{{
                    t('contactPartners.delete.title')
                }}</AlertDialogTitle>
                <AlertDialogDescription class="text-zinc-400">
                    {{ t('contactPartners.delete.confirmation', { name: partner?.name }) }}
                </AlertDialogDescription>
            </AlertDialogHeader>
            <AlertDialogFooter>
                <AlertDialogCancel :disabled="processing"
                    class="text-zinc-400 hover:text-white hover:bg-white/10 border-white/10 bg-transparent">
                    {{ t('common.buttons.cancel') }}
                </AlertDialogCancel>
                <AlertDialogAction @click="emit('confirm')" :disabled="processing"
                    class="bg-red-500 text-white hover:bg-red-600 shadow-lg shadow-red-500/20 transition-all hover:shadow-xl hover:shadow-red-500/30 border-0">
                    <Loader2 v-if="processing" class="mr-2 h-4 w-4 animate-spin" />
                    <Trash2 v-else class="mr-2 h-4 w-4" />
                    {{
                        processing
                            ? t('common.buttons.deleting')
                            : t('common.buttons.delete')
                    }}
                </AlertDialogAction>
            </AlertDialogFooter>
        </AlertDialogContent>
    </AlertDialog>
</template>

