<script setup lang="ts">
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogHeader,
    DialogTitle,
    DialogFooter,
} from '@/shared/components/ui/dialog';
import { Button } from '@/shared/components/ui/button';
import { Label } from '@/shared/components/ui/label';
import { useI18n } from 'vue-i18n';
import type { ContactPartner } from '@/ContactPartners/Types';
import { computed } from 'vue';
import { Avatar, AvatarFallback, AvatarImage } from '@/shared/components/ui/avatar';
import { useInitials } from '@/shared/composables/useInitials';
import { Mail, Phone, X, User } from 'lucide-vue-next';

const { t } = useI18n();
const { getInitials } = useInitials();

interface Props {
    open: boolean;
    partner: ContactPartner | null;
}

const props = defineProps<Props>();

const emit = defineEmits<{
    'update:open': [value: boolean];
}>();

// Local state for dialog open/close
const localOpen = computed({
    get: () => props.open,
    set: (value: boolean) => {
        emit('update:open', value);
    },
});
</script>

<template>
    <Dialog v-model:open="localOpen">
        <DialogContent
            class="flex max-h-[90vh] w-[95vw] max-w-[600px] flex-col gap-0 p-0 bg-white/95 dark:bg-zinc-900/95 backdrop-blur-xl border border-zinc-200 dark:border-white/10 text-zinc-900 dark:text-white sm:rounded-2xl shadow-2xl">

            <DialogHeader
                class="shrink-0 border-b border-zinc-200 dark:border-white/5 bg-zinc-50/50 dark:bg-zinc-900/50 px-8 py-6 rounded-t-2xl">
                <div class="flex items-center justify-between">
                    <DialogTitle class="text-xl font-bold text-zinc-900 dark:text-white">
                        {{ t('contactPartners.details') || 'Contact Partner Details' }}
                    </DialogTitle>
                </div>
                <DialogDescription class="mt-2 text-sm text-zinc-500 dark:text-zinc-400">
                    {{ t('contactPartners.viewDescription') || 'View contact partner information.' }}
                </DialogDescription>
            </DialogHeader>

            <div class="flex-1 overflow-y-auto px-8 py-8" style="min-height: 0;">
                <div v-if="partner" class="flex flex-col gap-8">
                    <!-- Profile Header -->
                    <div class="flex flex-col items-center justify-center gap-4 text-center">
                        <Avatar
                            class="h-32 w-32 border-4 border-white dark:border-zinc-800 shadow-xl ring-1 ring-zinc-200 dark:ring-white/10">
                            <AvatarImage v-if="partner.imageUrl" :src="partner.imageUrl" :alt="partner.name"
                                class="object-cover" />
                            <AvatarFallback
                                class="bg-gradient-to-br from-zinc-100 to-zinc-200 dark:from-zinc-800 dark:to-zinc-900 text-3xl font-bold text-zinc-600 dark:text-zinc-300">
                                {{ getInitials(partner.name) }}
                            </AvatarFallback>
                        </Avatar>

                        <div class="space-y-1">
                            <h2 class="text-2xl font-bold tracking-tight text-zinc-900 dark:text-white">
                                {{ partner.name }}
                            </h2>
                            <p v-if="partner.title" class="text-base font-medium text-blue-600 dark:text-blue-400">
                                {{ partner.title }}
                            </p>
                        </div>
                    </div>

                    <!-- Details Grid -->
                    <div class="grid gap-6">
                        <!-- Contact Info Section -->
                        <div
                            class="grid gap-4 rounded-xl border border-zinc-200 dark:border-white/5 bg-zinc-50/50 dark:bg-white/5 p-5">
                            <div
                                class="flex items-start gap-4 p-2 rounded-lg transition-colors hover:bg-zinc-100 dark:hover:bg-white/5">
                                <div
                                    class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-white dark:bg-zinc-800 border border-zinc-200 dark:border-white/10 text-zinc-500">
                                    <Mail class="h-5 w-5" />
                                </div>
                                <div class="space-y-1">
                                    <Label class="text-xs font-semibold uppercase tracking-wider text-zinc-500">
                                        {{ t('auth.email') }}
                                    </Label>
                                    <p class="text-sm font-medium text-zinc-900 dark:text-white break-all">
                                        {{ partner.email || '—' }}
                                    </p>
                                </div>
                            </div>

                            <div class="w-full h-px bg-zinc-200 dark:bg-white/5 mx-auto"></div>

                            <div
                                class="flex items-start gap-4 p-2 rounded-lg transition-colors hover:bg-zinc-100 dark:hover:bg-white/5">
                                <div
                                    class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-white dark:bg-zinc-800 border border-zinc-200 dark:border-white/10 text-zinc-500">
                                    <Phone class="h-5 w-5" />
                                </div>
                                <div class="space-y-1">
                                    <Label class="text-xs font-semibold uppercase tracking-wider text-zinc-500">
                                        {{ t('accounts.phone') }}
                                    </Label>
                                    <p class="text-sm font-medium text-zinc-900 dark:text-white">
                                        {{ partner.phone || '—' }}
                                    </p>
                                </div>
                            </div>

                            <div class="w-full h-px bg-zinc-200 dark:bg-white/5 mx-auto"></div>

                            <div
                                class="flex items-start gap-4 p-2 rounded-lg transition-colors hover:bg-zinc-100 dark:hover:bg-white/5">
                                <div
                                    class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-white dark:bg-zinc-800 border border-zinc-200 dark:border-white/10 text-zinc-500">
                                    <Phone class="h-5 w-5" />
                                </div>
                                <div class="space-y-1">
                                    <Label class="text-xs font-semibold uppercase tracking-wider text-zinc-500">
                                        {{ t('accounts.fax') }}
                                    </Label>
                                    <p class="text-sm font-medium text-zinc-900 dark:text-white">
                                        {{ partner.fax || '—' }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <DialogFooter
                class="shrink-0 border-t border-zinc-200 dark:border-white/5 bg-zinc-50/50 dark:bg-zinc-900/50 px-8 py-6 rounded-b-2xl">
                <Button type="button" variant="outline" size="lg" @click="emit('update:open', false)"
                    class="w-full sm:w-auto h-11 border-zinc-200 dark:border-white/10 hover:bg-zinc-100 dark:hover:bg-white/5 text-zinc-700 dark:text-zinc-300">
                    <X class="mr-2 h-4 w-4" />
                    {{ t('common.buttons.close') }}
                </Button>
            </DialogFooter>
        </DialogContent>
    </Dialog>
</template>
