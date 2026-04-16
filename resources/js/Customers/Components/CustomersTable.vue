<template>
    <Card
        class="bg-white/50 dark:bg-zinc-900/50 border-zinc-200/50 dark:border-white/5 backdrop-blur-xl shadow-lg ring-1 ring-zinc-200/50 dark:ring-white/5 rounded-3xl h-full flex flex-col overflow-hidden">
        <CardContent class="p-0">
            <div class="overflow-x-auto">
                <Table>
                    <TableHeader>
                        <TableRow
                            class="bg-zinc-50/50 dark:bg-white/5 border-b border-zinc-200/50 dark:border-white/5 hover:bg-zinc-50/50 dark:hover:bg-white/5">
                            <TableHead class="w-[300px] py-4 px-6">
                                <button
                                    class="flex items-center gap-2 text-[10px] font-black uppercase tracking-[0.2em] text-zinc-400 hover:text-blue-600 dark:hover:text-blue-400 transition-colors group/header"
                                    @click="handleSort('name')">
                                    {{ t('customers.table.customer') }}
                                    <ArrowUpDown class="h-3 w-3 transition-transform group-hover/header:scale-110"
                                        :class="{ 'text-zinc-400/50': sortBy !== 'name', 'text-blue-500': sortBy === 'name' }" />
                                </button>
                            </TableHead>
                            <TableHead
                                class="text-[10px] font-black uppercase tracking-[0.2em] text-zinc-400 py-4 px-6">
                                {{ t('customers.table.contact') }}
                            </TableHead>
                            <TableHead class="py-4 px-6">
                                <button
                                    class="flex items-center gap-2 text-[10px] font-black uppercase tracking-[0.2em] text-zinc-400 hover:text-blue-600 dark:hover:text-blue-400 transition-colors group/header"
                                    @click="handleSort('customer_type_id')">
                                    {{ t('customers.table.type') }}
                                    <ArrowUpDown class="h-3 w-3 transition-transform group-hover/header:scale-110"
                                        :class="{ 'text-zinc-400/50': sortBy !== 'customer_type_id', 'text-blue-500': sortBy === 'customer_type_id' }" />
                                </button>
                            </TableHead>
                            <TableHead
                                class="text-[10px] font-black uppercase tracking-[0.2em] text-zinc-400 py-4 px-6">
                                {{ t('customers.table.industry') }}
                            </TableHead>
                            <TableHead
                                class="text-[10px] font-black uppercase tracking-[0.2em] text-zinc-400 py-4 px-6">
                                {{ t('customers.table.country') }}
                            </TableHead>
                            <TableHead
                                class="text-[10px] font-black uppercase tracking-[0.2em] text-zinc-400 py-4 px-6">
                                Workspace
                            </TableHead>
                            <TableHead
                                class="text-right text-[10px] font-black uppercase tracking-[0.2em] text-zinc-400 py-4 px-6">
                                {{ t('customers.table.revenue') }} ({{ new Date().getFullYear() }})
                            </TableHead>
                            <TableHead
                                class="text-right text-[10px] font-black uppercase tracking-[0.2em] text-zinc-400 py-4 px-6">
                                {{ t('customers.table.totalRevenue') || 'Total Revenue' }}
                            </TableHead>
                            <TableHead
                                class="text-right text-[10px] font-black uppercase tracking-[0.2em] text-zinc-400 py-4 px-6">
                                {{ t('customers.table.offers') }} ({{ new Date().getFullYear() }})
                            </TableHead>
                            <TableHead
                                class="text-right text-[10px] font-black uppercase tracking-[0.2em] text-zinc-400 py-4 px-6">
                                {{ t('customers.table.totalOffers') || 'Total Offers' }}
                            </TableHead>
                            <TableHead class="py-4 px-6">
                                <button
                                    class="flex items-center gap-2 text-[10px] font-black uppercase tracking-[0.2em] text-zinc-400 hover:text-blue-600 dark:hover:text-blue-400 transition-colors group/header"
                                    @click="handleSort('status')">
                                    {{ t('customers.table.status') }}
                                    <ArrowUpDown class="h-3 w-3 transition-transform group-hover/header:scale-110"
                                        :class="{ 'text-zinc-400/50': sortBy !== 'status', 'text-blue-500': sortBy === 'status' }" />
                                </button>
                            </TableHead>
                            <TableHead
                                class="text-right text-[10px] font-black uppercase tracking-[0.2em] text-zinc-400 py-4 px-6">
                                {{ t('customers.table.actions') }}
                            </TableHead>
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        <TableRow v-if="loading">
                            <TableCell colspan="12" class="h-32 text-center">
                                <div class="flex items-center justify-center">
                                    <div
                                        class="h-10 w-10 animate-spin rounded-full border-4 border-blue-500 border-t-transparent shadow-lg shadow-blue-500/20">
                                    </div>
                                </div>
                            </TableCell>
                        </TableRow>
                        <TableRow v-else-if="customers.length === 0">
                            <TableCell colspan="12" class="h-32 text-center">
                                <div class="flex flex-col items-center justify-center gap-4 py-12">
                                    <div
                                        class="flex h-16 w-16 items-center justify-center rounded-2xl bg-zinc-100 dark:bg-zinc-900/50 ring-1 ring-zinc-200 dark:ring-white/10 shadow-sm">
                                        <Users class="h-8 w-8 text-zinc-400 dark:text-zinc-500" />
                                    </div>
                                    <div class="space-y-1">
                                        <p class="text-lg font-black text-zinc-900 dark:text-white">
                                            {{ t('customers.empty.noCustomersFound') }}
                                        </p>
                                        <p class="text-sm font-medium text-zinc-500">
                                            {{ t('customers.empty.getStarted') }}
                                        </p>
                                    </div>
                                </div>
                            </TableCell>
                        </TableRow>
                        <TableRow v-else v-for="customer in customers" :key="customer.id"
                            class="group cursor-pointer transition-all hover:bg-white/50 dark:hover:bg-white/[0.03] border-b border-zinc-100 dark:border-white/5 active:bg-zinc-50 dark:active:bg-zinc-900/50"
                            :class="{ 'opacity-50': !customer.is_active }"
                            @click="handleRowClick(customer)">
                            <TableCell class="py-4 px-6">
                                <div class="space-y-1.5">
                                    <p
                                        class="text-sm font-black text-zinc-900 dark:text-white group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors">
                                        {{ customer.display_name }}
                                    </p>
                                    <p v-if="customer.company"
                                        class="text-[11px] text-zinc-500 font-bold uppercase tracking-wider">
                                        {{ customer.company }}
                                    </p>
                                </div>
                            </TableCell>
                            <TableCell class="py-4 px-6">
                                <div class="space-y-2">
                                    <div v-if="customer.email"
                                        class="flex items-center gap-2.5 text-[13px] font-medium text-zinc-500 dark:text-zinc-400 group-hover:text-zinc-800 dark:group-hover:text-zinc-200 transition-colors">
                                        <div
                                            class="flex h-6 w-6 items-center justify-center rounded-lg bg-zinc-100 dark:bg-white/5 text-zinc-400 ring-1 ring-zinc-200 dark:ring-white/10">
                                            <Mail class="h-3.5 w-3.5" />
                                        </div>
                                        <span class="truncate max-w-[180px]">{{ customer.email }}</span>
                                    </div>
                                    <div v-if="customer.phone"
                                        class="flex items-center gap-2.5 text-[13px] font-medium text-zinc-500 dark:text-zinc-400 group-hover:text-zinc-800 dark:group-hover:text-zinc-200 transition-colors">
                                        <div
                                            class="flex h-6 w-6 items-center justify-center rounded-lg bg-zinc-100 dark:bg-white/5 text-zinc-400 ring-1 ring-zinc-200 dark:ring-white/10">
                                            <Phone class="h-3.5 w-3.5" />
                                        </div>
                                        <span>{{ customer.phone }}</span>
                                    </div>
                                </div>
                            </TableCell>
                            <TableCell class="py-4 px-6">
                                <Badge v-if="customer.customer_type" variant="outline"
                                    class="text-[10px] font-bold border-zinc-200/50 dark:border-white/10 bg-white/50 dark:bg-zinc-800/50 text-zinc-600 dark:text-zinc-400 rounded-lg px-2.5 py-1">
                                    {{ customer.customer_type.name }}
                                </Badge>
                                <span v-else class="text-xs text-zinc-400">-</span>
                            </TableCell>
                            <TableCell class="py-4 px-6">
                                <Badge v-if="customer.industry" variant="outline"
                                    class="text-[10px] font-bold border-zinc-200/50 dark:border-white/10 bg-white/50 dark:bg-zinc-800/50 text-zinc-600 dark:text-zinc-400 rounded-lg px-2.5 py-1">
                                    {{ customer.industry.name }}
                                </Badge>
                                <span v-else class="text-xs text-zinc-400">-</span>
                            </TableCell>
                            <TableCell class="py-4 px-6">
                                <Badge v-if="customer.country" variant="outline"
                                    class="text-[10px] font-bold border-zinc-200/50 dark:border-white/10 bg-white/50 dark:bg-zinc-800/50 text-zinc-600 dark:text-zinc-400 rounded-lg px-2.5 py-1">
                                    {{ customer.country.name }}
                                </Badge>
                                <span v-else class="text-xs text-zinc-400">-</span>
                            </TableCell>
                            <TableCell class="py-4 px-6">
                                <Badge v-if="customer.workspace" variant="outline"
                                    class="text-[10px] font-bold border-blue-200/50 dark:border-blue-500/20 bg-blue-50 dark:bg-blue-500/10 text-blue-700 dark:text-blue-400 rounded-lg px-2.5 py-1">
                                    {{ customer.workspace.name }}
                                </Badge>
                                <span v-else class="text-xs text-zinc-400">-</span>
                            </TableCell>
                            <!-- Financial Metrics -->
                            <TableCell class="py-4 px-6 text-right">
                                <span class="text-sm font-black text-zinc-900 dark:text-white whitespace-nowrap">
                                    {{ formatCurrency(customer.revenue ?? 0) }}
                                </span>
                            </TableCell>
                            <TableCell class="py-4 px-6 text-right">
                                <span class="text-[11px] font-bold text-zinc-500 dark:text-zinc-400 whitespace-nowrap">
                                    {{ formatCurrency(customer.total_revenue ?? 0) }}
                                </span>
                            </TableCell>
                            <TableCell class="py-4 px-6 text-right">
                                <span class="text-sm font-black text-zinc-900 dark:text-white whitespace-nowrap">
                                    {{ formatCurrency(customer.offer_volume ?? 0) }}
                                </span>
                            </TableCell>
                            <TableCell class="py-4 px-6 text-right">
                                <span class="text-[11px] font-bold text-zinc-500 dark:text-zinc-400 whitespace-nowrap">
                                    {{ formatCurrency(customer.total_offer_volume ?? 0) }}
                                </span>
                            </TableCell>
                            <TableCell class="py-4 px-6">
                                <Badge :variant="customer.is_active ? 'default' : 'secondary'"
                                    class="text-[10px] font-black uppercase tracking-wider rounded-lg px-2.5 shadow-none">
                                    {{ customer.status }}
                                </Badge>
                            </TableCell>
                            <TableCell class="py-4 px-6 text-right">
                                <div
                                    class="flex items-center justify-end gap-1 opacity-0 transition-all duration-300 group-hover:opacity-100 group-hover:translate-x-0 translate-x-4">
                                    <template v-if="!customer.deleted_at">
                                        <Button variant="ghost" size="icon"
                                            class="h-8 w-8 text-zinc-500 hover:bg-blue-50 dark:hover:bg-blue-500/10 hover:text-blue-600 dark:hover:text-blue-400 rounded-lg transition-colors"
                                            @click.stop="handleEdit(customer)">
                                            <Pencil class="h-4 w-4" />
                                        </Button>
                                        <Button variant="ghost" size="icon"
                                            class="h-8 w-8 rounded-lg transition-colors"
                                            :class="customer.is_active
                                                ? 'text-zinc-500 hover:bg-amber-50 dark:hover:bg-amber-500/10 hover:text-amber-600 dark:hover:text-amber-400'
                                                : 'text-emerald-500 hover:bg-emerald-50 dark:hover:bg-emerald-500/10 hover:text-emerald-600 dark:hover:text-emerald-400'"
                                            :title="customer.is_active ? t('customers.deactivate') : t('customers.activate')"
                                            @click.stop="handleToggleStatus(customer)">
                                            <Power class="h-4 w-4" />
                                        </Button>
                                        <Button variant="ghost" size="icon"
                                            class="h-8 w-8 text-zinc-500 hover:bg-red-50 dark:hover:bg-red-500/10 hover:text-red-500 dark:hover:text-red-400 rounded-lg transition-colors"
                                            @click.stop="handleDelete(customer)">
                                            <Trash2 class="h-4 w-4" />
                                        </Button>
                                    </template>
                                    <template v-else>
                                        <Button variant="ghost" size="icon" class="h-8 w-8 rounded-lg"
                                            :title="t('common.restore') || 'Restore'"
                                            @click.stop="handleRestore(customer)">
                                            <RotateCcw class="h-4 w-4 text-emerald-600" />
                                        </Button>
                                    </template>
                                </div>
                            </TableCell>
                        </TableRow>
                    </TableBody>
                </Table>
            </div>
        </CardContent>
    </Card>
</template>

<script setup lang="ts">
import { useI18n } from 'vue-i18n';
import { Card, CardContent } from '@/shared/components/ui/card';
import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from '@/shared/components/ui/table';
import { Badge } from '@/shared/components/ui/badge';
import { Button } from '@/shared/components/ui/button';
import {
    Mail,
    Phone,
    Users,
    ArrowUpDown,
    Pencil,
    Trash2,
    RotateCcw,
    Power,
} from 'lucide-vue-next';
import { router } from '@inertiajs/vue3';
import { show, edit, restore, toggleStatus } from '@/actions/Src/Presentation/CustomersManagement/Controllers/CustomerController';
import { formatCurrency } from '@/shared/lib/formatters';
import type { Customer } from '../Types';

const { t } = useI18n();

defineProps<{
    customers: Customer[];
    loading?: boolean;
    sortBy?: string;
    sortDirection?: 'asc' | 'desc';
}>();

const emit = defineEmits<{
    (e: 'sort-change', field: string): void;
    (e: 'delete', customer: Customer): void;
}>();



const handleSort = (field: string) => {
    emit('sort-change', field);
};

const handleRowClick = (customer: Customer) => {
    router.visit(show(customer.id).url);
};

const handleEdit = (customer: Customer) => {
    router.visit(edit(customer.id).url);
};

const handleDelete = (customer: Customer) => {
    emit('delete', customer);
};

const handleRestore = (customer: Customer) => {
    if (confirm(t('customers.confirmRestore') || 'Are you sure you want to restore this customer?')) {
        const route = restore(customer.id);
        router.post(route.url);
    }
};

const handleToggleStatus = (customer: Customer) => {
    const route = toggleStatus(customer.id);
    router.post(route.url, {}, {
        preserveScroll: true,
    });
};
</script>
