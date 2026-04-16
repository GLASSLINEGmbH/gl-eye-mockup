<script setup lang="ts">
import { nextTick, ref, watch, computed } from 'vue';
import { Head, router, usePage } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';
import AppLayout from '@/layouts/AppLayout.vue';
import { Tabs, TabsList, TabsTrigger, TabsContent } from '@/shared/components/ui/tabs';
import { ScrollArea } from '@/shared/components/ui/scroll-area';
import MapsAnalyticsTab from '@/Analytics/Components/MapsAnalyticsTab.vue';
import OffersAnalyticsTab from '@/Analytics/Components/OffersAnalyticsTab.vue';
import DashboardFilterBar from '@/Analytics/Components/DashboardFilterBar.vue';
import { RefreshCcw, TrendingUp, Map as MapIcon } from 'lucide-vue-next';
import type { DateRange as DateRangeType, MapsAnalyticsData, OffersAnalyticsData } from '@/Analytics/Types';
import { getDateRange } from '@/shared/lib/dateUtils';

const { t } = useI18n();
const page = usePage();

interface Props {
  mapsData: MapsAnalyticsData;
  offersData: OffersAnalyticsData;
  dateRange?: DateRangeType;
  googleMapsApiKey: string;
  sellers: Array<{ id: number; name: string }>;
  filters: any;
}

const props = withDefaults(defineProps<Props>(), {
  dateRange: () => {
    const { start, end } = getDateRange('30');
    return {
      start,
      end,
      preset: '30' as const,
    };
  },
});

const showKpiSelector = ref(false);

// Permissions
const canViewOffers = computed(() => {
  const can = page.props?.auth?.can;
  if (!can) return false;
  return !!(can['offers.view-any'] || can['*.*']);
});

const mapsTabRef = ref<any>(null);
const offersTabRef = ref<any>(null);

const openConfigurator = async () => {
  if (activeTab.value !== 'maps') {
    activeTab.value = 'maps';
    await nextTick();
  }

  mapsTabRef.value?.openConfigurator();
};

// Breadcrumbs
const breadcrumbs = [
  { title: t('common.navigation.dashboard'), href: '/dashboard' },
];

const activeTab = ref('maps');
const currentDateRange = ref(props.dateRange);

// Watch for date range changes and reload with Inertia
watch(currentDateRange, (newRange) => {
  router.reload({
    data: {
      start: newRange.start,
      end: newRange.end,
      preset: newRange.preset,
    },
    only: ['mapsData', 'offersData', 'dateRange'],
  });
}, { deep: true });
</script>

<template>
  <AppLayout :breadcrumbs="breadcrumbs">
    <Head :title="t('common.navigation.dashboard')" />

    <div class="flex flex-col h-full w-full">
      <Tabs v-model="activeTab" class="flex h-full flex-col">
        <div class="px-4 sm:px-6 lg:px-8 py-6 space-y-6">
          <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
              <h1 class="text-4xl font-black tracking-tight text-white">
                Dashboard
              </h1>
              <p class="mt-1 flex items-center gap-2 font-medium text-white/45">
                <RefreshCcw class="w-3 h-3" />
                {{ t('analytics.dashboardSubtitle') }}
              </p>
            </div>
          </div>

          <TabsList class="premium-tabs w-full sm:w-auto self-start">
            <TabsTrigger value="overview" class="premium-tabs-trigger px-8 py-2.5">
              <TrendingUp class="w-4 h-4 mr-2" />
              {{ $t('analytics.offers.title') }}
            </TabsTrigger>
            <TabsTrigger value="maps" class="premium-tabs-trigger px-8 py-2.5">
              <MapIcon class="w-4 h-4 mr-2" />
              {{ $t('analytics.mapsTab') }}
            </TabsTrigger>
          </TabsList>

          <DashboardFilterBar
            v-if="activeTab === 'maps'"
            :sellers="sellers"
            :filters="filters"
            @kpi-config="openConfigurator"
          />
        </div>

        <ScrollArea class="flex-1">
          <div class="w-full px-4 sm:px-6 lg:px-8 pb-12">
            <TabsContent value="maps" class="mt-6">
              <MapsAnalyticsTab 
                ref="mapsTabRef"
                :data="mapsData" 
                :date-range="currentDateRange" 
                :google-maps-api-key="googleMapsApiKey" 
              />
            </TabsContent>

            <TabsContent value="overview" class="mt-6">
              <OffersAnalyticsTab 
                ref="offersTabRef"
                :data="offersData" 
                :date-range="currentDateRange" 
              />
            </TabsContent>
          </div>
        </ScrollArea>
      </Tabs>
    </div>
  </AppLayout>
</template>
