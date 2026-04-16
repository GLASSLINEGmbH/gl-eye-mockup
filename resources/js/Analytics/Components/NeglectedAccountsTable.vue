<script setup lang="ts">
import { PropType } from 'vue';
import { Card, CardContent, CardHeader, CardTitle, CardDescription } from '@/shared/components/ui/card';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/shared/components/ui/table';
import { Badge } from '@/shared/components/ui/badge';
import { AlertCircle, Calendar } from 'lucide-vue-next';
import { useI18n } from 'vue-i18n';
import type { NeglectedAccount } from '../Types';
import { formatCurrency, formatDate } from '@/shared/lib/formatters';

const { t } = useI18n();

defineProps({
    data: {
        type: Array as PropType<NeglectedAccount[]>,
        required: true,
    },
});

const getStatusColor = (days: number | null) => {
    if (days === null || days > 180) return 'bg-red-500/10 text-red-500 border-red-500/20';
    if (days > 120) return 'bg-orange-500/10 text-orange-500 border-orange-500/20';
    return 'bg-yellow-500/10 text-yellow-500 border-yellow-500/20';
};
</script>

<template>
    <Card class="glassmorphic border-zinc-200/50 dark:border-white/5 shadow-xl overflow-hidden">
        <CardHeader class="pb-2">
            <div class="flex items-center gap-2">
                <AlertCircle class="h-5 w-5 text-orange-500" />
                <CardTitle class="text-xl font-bold text-zinc-900 dark:text-white">
                    {{ t('analytics.maps.neglected_goldmines_title') }}
                </CardTitle>
            </div>
            <CardDescription>{{ t('analytics.maps.neglected_goldmines_description') }}</CardDescription>
        </CardHeader>
        <CardContent>
            <div class="rounded-xl border border-zinc-200/50 dark:border-white/5 overflow-hidden">
                <Table>
                    <TableHeader class="bg-zinc-50/50 dark:bg-white/5">
                        <TableRow>
                            <TableHead>{{ t('analytics.maps.table.customer') }}</TableHead>
                            <TableHead class="text-right">{{ t('analytics.maps.table.revenue') }}</TableHead>
                            <TableHead>{{ t('analytics.maps.table.last_visit') }}</TableHead>
                            <TableHead class="text-right">{{ t('analytics.maps.table.status') }}</TableHead>
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        <TableRow v-for="account in data" :key="account.id" class="group hover:bg-zinc-50/50 dark:hover:bg-white/5 transition-colors">
                            <TableCell class="font-medium text-zinc-900 dark:text-zinc-100">
                                {{ account.name }}
                            </TableCell>
                            <TableCell class="text-right text-green-600 dark:text-green-400 font-semibold">
                                {{ formatCurrency(account.total_revenue) }}
                            </TableCell>
                            <TableCell class="text-zinc-500 dark:text-zinc-400">
                                <div class="flex items-center gap-2">
                                    <Calendar class="h-3.5 w-3.5" />
                                    {{ account.last_visit_date ? formatDate(account.last_visit_date) : t('common.never') }}
                                </div>
                            </TableCell>
                            <TableCell class="text-right">
                                <Badge variant="outline" :class="getStatusColor(account.days_since_last_visit)">
                                    {{ account.days_since_last_visit ? account.days_since_last_visit + ' ' + t('common.days_ago') : t('common.never_visited') }}
                                </Badge>
                            </TableCell>
                        </TableRow>
                        <TableRow v-if="data.length === 0">
                            <TableCell colspan="4" class="h-24 text-center text-zinc-500">
                                {{ t('common.no_data_found') }}
                            </TableCell>
                        </TableRow>
                    </TableBody>
                </Table>
            </div>
        </CardContent>
    </Card>
</template>
