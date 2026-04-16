<script setup lang="ts">
import { Avatar, AvatarFallback, AvatarImage } from '@/shared/components/ui/avatar';
import { Button } from '@/shared/components/ui/button';
import {
    Card,
    CardContent,
    CardFooter,
    CardHeader,
    CardTitle,
} from '@/shared/components/ui/card';
import { ScrollArea, ScrollBar } from '@/shared/components/ui/scroll-area';
import { Skeleton } from '@/shared/components/ui/skeleton';
import { useInitials } from '@/shared/composables/useInitials';
import { useI18n } from 'vue-i18n';
import type { ContactPartner } from '@/ContactPartners/Types';
import { Loader2, Mail, Phone, Trash2, User, Pencil, Users } from 'lucide-vue-next';
import { computed } from 'vue';

const { t } = useI18n();
const { getInitials } = useInitials();

const hasPartners = computed(() => props.partners.length > 0);

const emit = defineEmits<{
    'edit': [partner: ContactPartner];
    'delete': [partner: ContactPartner];
    'view': [partner: ContactPartner];
}>();

interface Props {
    partners: ContactPartner[];
    loading?: boolean;
    deletingId?: number | null;
    canUpdate?: boolean;
    canDelete?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
    loading: false,
    deletingId: null,
    canUpdate: false,
    canDelete: false,
});

const handleEdit = (event: Event, partner: ContactPartner) => {
    event.stopPropagation();
    emit('edit', partner);
};

const handleClick = (partner: ContactPartner) => {
    emit('view', partner);
};

const handleDelete = (event: Event, partner: ContactPartner) => {
    event.stopPropagation();
    event.preventDefault(); // Prevent link navigation
    emit('delete', partner);
};
</script>

<template>
    <div class="h-full w-full min-h-0 min-w-0 overflow-hidden">
        <ScrollArea class="h-full w-full">
            <div class="p-4">
                <div v-if="loading && !hasPartners" class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-4">
                    <Card v-for="index in 6" :key="index" class="border border-white/5 bg-zinc-900/50">
                        <CardHeader class="space-y-3">
                            <Skeleton class="h-4 w-24 bg-zinc-800" />
                            <div class="flex items-center gap-3">
                                <Skeleton class="h-11 w-11 rounded-full bg-zinc-800" />
                                <div class="space-y-2">
                                    <Skeleton class="h-4 w-40 bg-zinc-800" />
                                    <Skeleton class="h-3 w-28 bg-zinc-800" />
                                </div>
                            </div>
                        </CardHeader>
                        <CardContent class="space-y-3">
                            <Skeleton class="h-3.5 w-32 bg-zinc-800" />
                            <Skeleton class="h-3.5 w-24 bg-zinc-800" />
                        </CardContent>
                        <CardFooter class="flex justify-end">
                            <Skeleton class="h-8 w-8 rounded-full bg-zinc-800" />
                        </CardFooter>
                    </Card>
                </div>

                <div v-else-if="hasPartners" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6 p-1 pb-20">
                    <Card v-for="(partner, index) in partners" :key="partner.id"
                        class="group relative overflow-hidden bg-white/50 dark:bg-zinc-900/50 border-zinc-200/50 dark:border-white/5 hover:border-blue-500/30 dark:hover:border-blue-500/30 backdrop-blur-xl transition-all duration-300 hover:shadow-2xl hover:shadow-blue-500/10 hover:-translate-y-1 cursor-pointer"
                        :style="{ animationDelay: `${index * 50}ms` }" @click="handleClick(partner)">
                        <!-- Animated Background Gradient -->
                        <div
                            class="absolute inset-0 bg-gradient-to-br from-blue-500/5 to-purple-500/5 opacity-0 group-hover:opacity-100 transition-opacity duration-500">
                        </div>

                        <CardHeader class="relative space-y-4 pb-4">
                            <div class="flex items-center justify-between">
                                <CardTitle
                                    class="text-[10px] font-bold tracking-widest text-zinc-500 uppercase transition-colors group-hover:text-blue-400">
                                    {{ t('contactPartners.labels.contactPartner') }}
                                </CardTitle>
                            </div>
                            <div class="flex items-center gap-3">
                                <div class="relative">
                                    <Avatar
                                        class="h-14 w-14 border-2 border-zinc-200 dark:border-white/10 shadow-lg group-hover:border-blue-500/50 group-hover:scale-110 transition-all duration-300">
                                        <AvatarImage v-if="partner.imageUrl" :src="partner.imageUrl"
                                            :alt="partner.name" />
                                        <AvatarFallback
                                            class="bg-zinc-100 dark:bg-zinc-800 text-lg font-bold text-zinc-600 dark:text-zinc-300">
                                            {{ getInitials(partner.name) }}
                                        </AvatarFallback>
                                    </Avatar>
                                </div>
                                <div class="flex-1 min-w-0 space-y-1.5 z-10">
                                    <h3
                                        class="font-bold text-lg text-zinc-900 dark:text-white truncate group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors">
                                        {{ partner.name }}
                                    </h3>
                                    <p v-if="partner.title" class="text-xs font-medium text-zinc-500">
                                        {{ partner.title }}
                                    </p>
                                </div>
                            </div>
                        </CardHeader>

                        <CardContent class="p-6 pt-2 space-y-4 relative z-10">
                            <div v-if="partner.email"
                                class="flex items-center gap-3 p-2.5 rounded-lg bg-zinc-50/50 dark:bg-white/5 hover:bg-zinc-100 dark:hover:bg-white/10 transition-colors group/item">
                                <div
                                    class="flex h-8 w-8 shrink-0 items-center justify-center rounded-md bg-zinc-200 dark:bg-black/20 text-zinc-500 group-hover/item:text-blue-500 dark:group-hover/item:text-blue-400 transition-colors">
                                    <Mail class="h-4 w-4" />
                                </div>
                                <span class="text-sm text-zinc-600 dark:text-zinc-300 truncate font-medium">{{
                                    partner.email
                                }}</span>
                            </div>

                            <div v-if="partner.phone"
                                class="flex items-center gap-3 p-2.5 rounded-lg bg-zinc-50/50 dark:bg-white/5 hover:bg-zinc-100 dark:hover:bg-white/10 transition-colors group/item">
                                <div
                                    class="flex h-8 w-8 shrink-0 items-center justify-center rounded-md bg-zinc-200 dark:bg-black/20 text-zinc-500 group-hover/item:text-blue-500 dark:group-hover/item:text-blue-400 transition-colors">
                                    <Phone class="h-4 w-4" />
                                </div>
                                <span class="text-sm text-zinc-600 dark:text-zinc-300 truncate font-medium">{{
                                    partner.phone
                                }}</span>
                            </div>
                            <div v-if="partner.fax"
                                class="flex items-center gap-2 text-sm text-zinc-400 transition-all group-hover:translate-x-1 group-hover:text-zinc-300">
                                <div
                                    class="flex h-7 w-7 items-center justify-center rounded-lg bg-white/5 text-zinc-500 transition-all group-hover:bg-blue-500/10 group-hover:text-blue-400">
                                    <Phone class="h-3.5 w-3.5" />
                                </div>
                                <span>{{ t('accounts.fax') }}: {{ partner.fax }}</span>
                            </div>
                        </CardContent>

                        <CardFooter v-if="canUpdate || canDelete"
                            class="px-6 py-4 border-t border-zinc-200/50 dark:border-white/5 flex items-center justify-between gap-2 relative z-10 bg-zinc-50/30 dark:bg-black/10">
                            <Button v-if="canUpdate" variant="ghost" size="sm"
                                class="flex-1 text-zinc-600 dark:text-zinc-400 hover:text-zinc-900 dark:hover:text-white hover:bg-zinc-200 dark:hover:bg-white/10 group/edit"
                                @click="handleEdit($event, partner)">
                                <Pencil
                                    class="h-4 w-4 mr-2 text-zinc-500 dark:text-zinc-500 group-hover/edit:text-blue-500 dark:group-hover/edit:text-blue-400 transition-colors" />
                                {{ t('common.buttons.edit') }}
                            </Button>
                            <div v-if="canUpdate && canDelete" class="w-px h-4 bg-zinc-200 dark:bg-white/10"></div>
                            <Button v-if="canDelete" variant="ghost" size="sm"
                                class="flex-1 text-zinc-600 dark:text-zinc-400 hover:text-red-600 dark:hover:text-red-400 hover:bg-red-50 dark:hover:bg-red-500/10 group/delete"
                                :disabled="deletingId !== null" @click="handleDelete($event, partner)">
                                <Loader2 v-if="deletingId === partner.id" class="h-4 w-4 mr-2 animate-spin" />
                                <Trash2 v-else
                                    class="h-4 w-4 mr-2 text-zinc-500 dark:text-zinc-500 group-hover/delete:text-red-500 dark:group-hover/delete:text-red-400 transition-colors" />
                                {{ t('common.buttons.delete') }}
                            </Button>
                        </CardFooter>
                    </Card>
                </div>

                <div v-else
                    class="flex min-h-[220px] flex-col items-center justify-center gap-3 rounded-xl border border-dashed border-white/10 bg-white/5 p-10 text-center">
                    <div
                        class="flex h-20 w-20 items-center justify-center rounded-3xl bg-zinc-100 dark:bg-white/5 text-zinc-300 dark:text-zinc-600 mb-6">
                        <Users class="h-10 w-10" />
                    </div>
                    <h3 class="text-xl font-bold text-zinc-900 dark:text-white mb-2">
                        {{ t('contactPartners.empty.noContactPartners') }}
                    </h3>
                    <p class="text-sm text-zinc-500">
                        {{ t('contactPartners.empty.getStarted') }}
                    </p>
                </div>
            </div>
            <ScrollBar orientation="vertical" />
        </ScrollArea>
    </div>
</template>
