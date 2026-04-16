<script setup lang="ts">
import { computed, ref } from 'vue';
import { router } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';
import {
    Calendar, Users, Filter, X
} from 'lucide-vue-next';
import { Button } from '@/shared/components/ui/button';

const props = defineProps<{
    sellers: Array<{ id: number; name: string }>;
    filters: {
        start?: string;
        end?: string;
        user_id?: number | string;
    };
}>();

const emit = defineEmits(['kpi-config']);
const { t } = useI18n();

const customStart = ref(props.filters.start || '');
const customEnd = ref(props.filters.end || '');
const selectedUserId = ref(props.filters.user_id?.toString() || 'all');

const selectedSellerName = computed(() => {
    if (selectedUserId.value === 'all') return t('analytics.filters.allSellers');
    return props.sellers.find(s => s.id.toString() === selectedUserId.value)?.name || t('analytics.filters.unknownSeller');
});

const applyFilters = () => {
    const query: any = {
        start: customStart.value || undefined,
        end: customEnd.value || undefined,
        user_id: selectedUserId.value === 'all' ? undefined : selectedUserId.value,
    };

    router.get('/dashboard', query, {
        preserveState: true,
        preserveScroll: true,
    });
};

const resetFilters = () => {
    selectedUserId.value = 'all';
    customStart.value = '';
    customEnd.value = '';
    applyFilters();
};

const hasActiveFilters = computed(() => {
    return !!customStart.value || !!customEnd.value || selectedUserId.value !== 'all';
});
</script>

<template>
    <div class="sticky top-0 z-30 mb-6 -mx-1 px-1">
        <div class="glass-container flex flex-wrap items-center gap-4 border border-white/8 p-4">
            
            <div class="flex items-center gap-2 px-3 py-1.5 rounded-xl bg-white/5 border border-white/10">
                <Calendar class="w-4 h-4 text-white/55" />
                <div class="flex items-center gap-2">
                    <input
                        v-model="customStart"
                        type="date"
                        class="bg-transparent border-0 text-xs text-white focus:ring-0 p-0 w-32"
                    />
                    <span class="text-xs opacity-40">{{ t('analytics.filters.to') }}</span>
                    <input
                        v-model="customEnd"
                        type="date"
                        class="bg-transparent border-0 text-xs text-white focus:ring-0 p-0 w-32"
                    />
                </div>
            </div>

            <!-- Seller Filter -->
            <div class="flex items-center gap-2 px-3 py-1.5 rounded-xl bg-white/5 border border-white/10">
                <Users class="w-4 h-4 text-white/55" />
                <label class="sr-only" for="dashboard-seller-filter">{{ t('analytics.maps.leaderboard.seller') }}</label>
                <select
                    id="dashboard-seller-filter"
                    v-model="selectedUserId"
                    class="h-8 min-w-[180px] rounded-lg border border-white/10 bg-transparent px-2 text-sm text-white outline-none"
                    @change="applyFilters"
                >
                    <option value="all">{{ t('analytics.filters.allSellers') }}</option>
                    <option
                        v-for="seller in sellers"
                        :key="seller.id"
                        :value="seller.id.toString()"
                    >
                        {{ seller.name }}
                    </option>
                </select>
            </div>

            <div class="flex-1"></div>

            <!-- Actions -->
            <div class="flex items-center gap-2">
                <Button 
                    v-if="hasActiveFilters"
                    variant="ghost" 
                    size="sm" 
                    class="h-9 px-3 text-white/60 hover:text-white hover:bg-white/10 rounded-xl"
                    @click="resetFilters"
                >
                    <X class="w-4 h-4 mr-2" />
                    {{ t('analytics.filters.clear') }}
                </Button>

                <div class="h-6 w-px bg-white/10 mx-1"></div>

                <Button 
                    variant="outline" 
                    size="sm" 
                    class="h-9 px-4 rounded-xl bg-white/5 border border-white/10 hover:bg-white/10 text-white font-semibold"
                    @click="applyFilters"
                >
                    {{ t('analytics.filters.apply') }}
                </Button>

                <Button 
                    variant="outline" 
                    size="sm" 
                    class="h-9 rounded-xl border border-white/10 bg-white/8 px-4 font-semibold text-white transition-all duration-300 hover:bg-white/12"
                    @click="emit('kpi-config')"
                >
                    <Filter class="w-4 h-4 mr-2" />
                    {{ t('analytics.filters.customizeKpis') }}
                </Button>
            </div>
        </div>
    </div>
</template>

<style scoped>
.glass-container {
    background: rgba(18, 18, 20, 0.92);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    border-radius: 1.25rem;
}

input[type="date"]::-webkit-calendar-picker-indicator {
    filter: invert(1);
    opacity: 0.5;
    cursor: pointer;
}

select option {
    background: #121214;
    color: #fff;
}
</style>
