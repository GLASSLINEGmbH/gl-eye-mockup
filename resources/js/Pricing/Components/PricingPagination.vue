<script setup lang="ts">
import { Button } from '@/shared/components/ui/button'
import { useI18n } from 'vue-i18n'

interface Props {
    currentPage: number
    totalPages: number
    total: number
}

interface Emits {
    (e: 'page-change', page: number): void
}

const props = defineProps<Props>()
const emit = defineEmits<Emits>()
const { t } = useI18n()

const goToPage = (page: number) => {
    if (page >= 1 && page <= props.totalPages) {
        emit('page-change', page)
    }
}
</script>

<template>
    <div v-if="totalPages > 1"
        class="border-t border-zinc-200 dark:border-white/10 px-6 py-4 bg-white/50 dark:bg-zinc-900/50 backdrop-blur-xl">
        <div class="flex items-center justify-between">
            <div class="text-sm text-zinc-500 dark:text-zinc-400">
                {{ t('common.page') }} {{ currentPage }} {{ t('common.of') }} {{ totalPages }}
            </div>
            <div class="flex items-center gap-2">
                <Button variant="outline" size="sm" :disabled="currentPage === 1" @click="goToPage(currentPage - 1)"
                    class="bg-white/50 dark:bg-zinc-900/50 border-zinc-200 dark:border-white/10 hover:bg-zinc-100 dark:hover:bg-white/10 text-zinc-700 dark:text-zinc-300">
                    {{ t('common.previous') }}
                </Button>
                <Button variant="outline" size="sm" :disabled="currentPage >= totalPages"
                    @click="goToPage(currentPage + 1)"
                    class="bg-white/50 dark:bg-zinc-900/50 border-zinc-200 dark:border-white/10 hover:bg-zinc-100 dark:hover:bg-white/10 text-zinc-700 dark:text-zinc-300">
                    {{ t('common.next') }}
                </Button>
            </div>
        </div>
    </div>
</template>

