<template>
    <AlertDialog :open="open" @update:open="$emit('update:open', $event)">
        <AlertDialogContent
            class="bg-white/50 dark:bg-zinc-900/50 backdrop-blur-xl border-zinc-200 dark:border-white/10 shadow-2xl">
            <AlertDialogHeader>
                <AlertDialogTitle>{{ t('customers.delete.title') }}</AlertDialogTitle>
                <AlertDialogDescription>
                    {{ t('customers.delete.confirmation') }}
                    <span class="font-semibold text-foreground">{{ customerName }}</span>?
                    {{ t('customers.delete.cannotUndo') }}
                </AlertDialogDescription>
            </AlertDialogHeader>
            <AlertDialogFooter>
                <AlertDialogCancel
                    class="bg-white/50 dark:bg-zinc-900/50 border-zinc-200 dark:border-white/10 hover:bg-zinc-100 dark:hover:bg-white/10 text-zinc-700 dark:text-zinc-300">
                    {{ t('common.buttons.cancel') }}
                </AlertDialogCancel>
                <AlertDialogAction class="bg-destructive text-destructive-foreground hover:bg-destructive/90"
                    @click="handleConfirm">
                    {{ t('common.buttons.delete') }}
                </AlertDialogAction>
            </AlertDialogFooter>
        </AlertDialogContent>
    </AlertDialog>
</template>

<script setup lang="ts">
import { useI18n } from 'vue-i18n';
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

const { t } = useI18n();

interface Props {
    open: boolean;
    customerName: string;
}

defineProps<Props>();

const emit = defineEmits<{
    (e: 'update:open', value: boolean): void;
    (e: 'confirm'): void;
}>();

const handleConfirm = () => {
    emit('confirm');
    emit('update:open', false);
};
</script>

