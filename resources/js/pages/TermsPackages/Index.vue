<script setup lang="ts">
import { ref, reactive } from 'vue';
import { Head } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';
import AppLayout from '@/layouts/AppLayout.vue';
import { Card, CardContent, CardHeader, CardTitle, CardDescription } from '@/shared/components/ui/card';
import { Tabs, TabsContent, TabsList, TabsTrigger } from '@/shared/components/ui/tabs';
import { Button } from '@/shared/components/ui/button';
import { Input } from '@/shared/components/ui/input';
import { PackageCheck, Plus, Save, X, Edit, Trash2, Check } from 'lucide-vue-next';
import { useToast } from '@/shared/composables/useToast';
import { referenceDataApi } from '@/shared/services/api';

const { t } = useI18n();
const toast = useToast();

interface ReferenceData {
    id: number;
    name: string;
    code?: string;
    days?: number;
}

interface EditableRow {
    id?: number;
    name: string;
    code: string;
    days?: number;
    isEditing: boolean;
    isNew: boolean;
}

interface Props {
    paymentTerms: ReferenceData[];
    deliveryTerms: ReferenceData[];
    shippingMethods: ReferenceData[];
}

const props = defineProps<Props>();

const breadcrumbs = [
    { label: t('common.home'), href: '/', title: t('common.home') },
    { label: 'Terms Settings', href: '/terms-packages', title: 'Terms Settings' },
];

// Convert to editable rows
const paymentRows = ref<EditableRow[]>(
    props.paymentTerms.map(t => ({ ...t, code: t.code || '', isEditing: false, isNew: false }))
);
const deliveryRows = ref<EditableRow[]>(
    props.deliveryTerms.map(t => ({ ...t, code: t.code || '', isEditing: false, isNew: false }))
);
const shippingRows = ref<EditableRow[]>(
    props.shippingMethods.map(t => ({ ...t, code: t.code || '', isEditing: false, isNew: false }))
);

// Add new row
function addPaymentRow() {
    paymentRows.value.unshift({ name: '', code: '', days: 30, isEditing: true, isNew: true });
}

function addDeliveryRow() {
    deliveryRows.value.unshift({ name: '', code: '', isEditing: true, isNew: true });
}

function addShippingRow() {
    shippingRows.value.unshift({ name: '', code: '', isEditing: true, isNew: true });
}

// Edit existing row
function editRow(rows: EditableRow[], index: number) {
    rows[index].isEditing = true;
}

// Cancel editing
function cancelRow(rows: EditableRow[], index: number) {
    if (rows[index].isNew) {
        rows.splice(index, 1);
    } else {
        rows[index].isEditing = false;
        // Restore original values
        const original = rows[index].id
            ? props.paymentTerms.find(t => t.id === rows[index].id) ||
              props.deliveryTerms.find(t => t.id === rows[index].id) ||
              props.shippingMethods.find(t => t.id === rows[index].id)
            : null;
        if (original) {
            rows[index].name = original.name;
            rows[index].code = original.code || '';
            rows[index].days = original.days;
        }
    }
}

// Save row
async function savePaymentRow(index: number) {
    const row = paymentRows.value[index];
    if (!row.name.trim()) {
        toast.error('Name is required');
        return;
    }

    try {
        const data = { name: row.name, code: row.code || undefined, days: row.days || undefined };
        
        if (row.isNew) {
            const result = await referenceDataApi.create('payment-terms', data);
            if (result.success && result.item) {
                paymentRows.value[index] = { ...result.item, code: result.item.code || '', isEditing: false, isNew: false };
                toast.success('Payment term created');
            }
        } else {
            const result = await referenceDataApi.update('payment-terms', row.id!, data);
            if (result.success && result.item) {
                paymentRows.value[index] = { ...result.item, code: result.item.code || '', isEditing: false, isNew: false };
                toast.success('Payment term updated');
            }
        }
    } catch (error: any) {
        toast.error(error.response?.data?.message || 'Failed to save');
    }
}

async function saveDeliveryRow(index: number) {
    const row = deliveryRows.value[index];
    if (!row.name.trim()) {
        toast.error('Name is required');
        return;
    }

    try {
        const data = { name: row.name, code: row.code || undefined };
        
        if (row.isNew) {
            const result = await referenceDataApi.create('delivery-terms', data);
            if (result.success && result.item) {
                deliveryRows.value[index] = { ...result.item, code: result.item.code || '', isEditing: false, isNew: false };
                toast.success('Delivery term created');
            }
        } else {
            const result = await referenceDataApi.update('delivery-terms', row.id!, data);
            if (result.success && result.item) {
                deliveryRows.value[index] = { ...result.item, code: result.item.code || '', isEditing: false, isNew: false };
                toast.success('Delivery term updated');
            }
        }
    } catch (error: any) {
        toast.error(error.response?.data?.message || 'Failed to save');
    }
}

async function saveShippingRow(index: number) {
    const row = shippingRows.value[index];
    if (!row.name.trim()) {
        toast.error('Name is required');
        return;
    }

    try {
        const data = { name: row.name, code: row.code || undefined };
        
        if (row.isNew) {
            const result = await referenceDataApi.create('shipping-methods', data);
            if (result.success && result.item) {
                shippingRows.value[index] = { ...result.item, code: result.item.code || '', isEditing: false, isNew: false };
                toast.success('Shipping method created');
            }
        } else {
            const result = await referenceDataApi.update('shipping-methods', row.id!, data);
            if (result.success && result.item) {
                shippingRows.value[index] = { ...result.item, code: result.item.code || '', isEditing: false, isNew: false };
                toast.success('Shipping method updated');
            }
        }
    } catch (error: any) {
        toast.error(error.response?.data?.message || 'Failed to save');
    }
}

// Delete row
async function deleteRow(apiType: string, rows: EditableRow[], index: number) {
    const row = rows[index];
    if (!row.id) return;

    if (!confirm('Are you sure you want to delete this item?')) return;

    try {
        await referenceDataApi.delete(apiType as any, row.id);
        rows.splice(index, 1);
        toast.success('Item deleted');
    } catch (error: any) {
        toast.error(error.response?.data?.message || 'Failed to delete');
    }
}
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <Head title="Terms Settings" />

        <div class="flex flex-1 flex-col gap-6">
            <!-- Header -->
            <div class="flex flex-col gap-6">
                <div class="space-y-3">
                    <div class="flex items-center gap-3">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-purple-500/10 text-purple-600 dark:text-purple-400">
                            <PackageCheck class="h-6 w-6" />
                        </div>
                        <div>
                            <h1 class="text-3xl font-bold tracking-tight text-zinc-900 dark:text-white">
                                Terms Settings
                            </h1>
                            <p class="text-base text-zinc-500 dark:text-zinc-400">
                                Manage payment terms, delivery terms, and shipping options for this workspace
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabs for Reference Data -->
            <Card class="border border-zinc-200/50 dark:border-white/5 bg-white/50 dark:bg-zinc-900/50 backdrop-blur-xl shadow-sm">
                <CardHeader>
                    <CardTitle>Workspace Terms Configuration</CardTitle>
                    <CardDescription>
                        Configure the available options for payment terms, delivery terms, and shipping methods.
                        Click the row to edit inline, or use the add button to create new entries.
                    </CardDescription>
                </CardHeader>
                <CardContent>
                    <Tabs default-value="payment" class="w-full">
                        <TabsList class="grid w-full grid-cols-3">
                            <TabsTrigger value="payment">Payment Terms ({{ paymentRows.length }})</TabsTrigger>
                            <TabsTrigger value="delivery">Delivery Terms ({{ deliveryRows.length }})</TabsTrigger>
                            <TabsTrigger value="shipping">Shipping Methods ({{ shippingRows.length }})</TabsTrigger>
                        </TabsList>

                        <!-- Payment Terms -->
                        <TabsContent value="payment" class="mt-6">
                            <div class="space-y-4">
                                <div class="flex items-center justify-end">
                                    <Button @click="addPaymentRow" size="sm" variant="default">
                                        <Plus class="h-4 w-4 mr-2" />
                                        Add Payment Term
                                    </Button>
                                </div>
                                
                                <div class="rounded-md border border-zinc-200 dark:border-zinc-800">
                                    <table class="w-full">
                                        <thead class="bg-zinc-50 dark:bg-zinc-900">
                                            <tr>
                                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-zinc-500 w-32">Code</th>
                                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-zinc-500">Name</th>
                                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-zinc-500 w-32">Days</th>
                                                <th class="px-4 py-3 text-right text-xs font-medium uppercase tracking-wider text-zinc-500 w-32">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800">
                                            <tr v-for="(row, index) in paymentRows" :key="row.id || `new-${index}`" 
                                                :class="row.isEditing ? 'bg-blue-50 dark:bg-blue-950/20' : 'hover:bg-zinc-50 dark:hover:bg-zinc-900/50'">
                                                <td class="px-4 py-3">
                                                    <Input v-if="row.isEditing" v-model="row.code" class="h-8" placeholder="NET30" />
                                                    <span v-else class="text-sm text-zinc-900 dark:text-zinc-100">{{ row.code || '—' }}</span>
                                                </td>
                                                <td class="px-4 py-3">
                                                    <Input v-if="row.isEditing" v-model="row.name" class="h-8" placeholder="Net 30 days" required />
                                                    <span v-else class="text-sm font-medium text-zinc-900 dark:text-zinc-100">{{ row.name }}</span>
                                                </td>
                                                <td class="px-4 py-3">
                                                    <Input v-if="row.isEditing" v-model.number="row.days" type="number" class="h-8" placeholder="30" />
                                                    <span v-else class="text-sm text-zinc-600 dark:text-zinc-400">{{ row.days || '—' }}</span>
                                                </td>
                                                <td class="px-4 py-3 text-right">
                                                    <div v-if="row.isEditing" class="flex gap-2 justify-end">
                                                        <Button size="sm" variant="ghost" @click="savePaymentRow(index)" class="h-8 w-8 p-0">
                                                            <Check class="h-4 w-4 text-green-600" />
                                                        </Button>
                                                        <Button size="sm" variant="ghost" @click="cancelRow(paymentRows, index)" class="h-8 w-8 p-0">
                                                            <X class="h-4 w-4 text-red-600" />
                                                        </Button>
                                                    </div>
                                                    <div v-else class="flex gap-2 justify-end">
                                                        <Button size="sm" variant="ghost" @click="editRow(paymentRows, index)" class="h-8 w-8 p-0">
                                                            <Edit class="h-4 w-4" />
                                                        </Button>
                                                        <Button size="sm" variant="ghost" @click="deleteRow('payment-terms', paymentRows, index)" class="h-8 w-8 p-0">
                                                            <Trash2 class="h-4 w-4 text-destructive" />
                                                        </Button>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr v-if="paymentRows.length === 0">
                                                <td colspan="4" class="px-4 py-8 text-center text-sm text-zinc-500 dark:text-zinc-400">
                                                    No payment terms configured yet. Click "Add Payment Term" to get started.
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </TabsContent>

                        <!-- Delivery Terms -->
                        <TabsContent value="delivery" class="mt-6">
                            <div class="space-y-4">
                                <div class="flex items-center justify-end">
                                    <Button @click="addDeliveryRow" size="sm" variant="default">
                                        <Plus class="h-4 w-4 mr-2" />
                                        Add Delivery Term
                                    </Button>
                                </div>
                                
                                <div class="rounded-md border border-zinc-200 dark:border-zinc-800">
                                    <table class="w-full">
                                        <thead class="bg-zinc-50 dark:bg-zinc-900">
                                            <tr>
                                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-zinc-500 w-32">Code</th>
                                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-zinc-500">Name</th>
                                                <th class="px-4 py-3 text-right text-xs font-medium uppercase tracking-wider text-zinc-500 w-32">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800">
                                            <tr v-for="(row, index) in deliveryRows" :key="row.id || `new-${index}`" 
                                                :class="row.isEditing ? 'bg-blue-50 dark:bg-blue-950/20' : 'hover:bg-zinc-50 dark:hover:bg-zinc-900/50'">
                                                <td class="px-4 py-3">
                                                    <Input v-if="row.isEditing" v-model="row.code" class="h-8" placeholder="FOB" />
                                                    <span v-else class="text-sm text-zinc-900 dark:text-zinc-100">{{ row.code || '—' }}</span>
                                                </td>
                                                <td class="px-4 py-3">
                                                    <Input v-if="row.isEditing" v-model="row.name" class="h-8" placeholder="Free on Board" required />
                                                    <span v-else class="text-sm font-medium text-zinc-900 dark:text-zinc-100">{{ row.name }}</span>
                                                </td>
                                                <td class="px-4 py-3 text-right">
                                                    <div v-if="row.isEditing" class="flex gap-2 justify-end">
                                                        <Button size="sm" variant="ghost" @click="saveDeliveryRow(index)" class="h-8 w-8 p-0">
                                                            <Check class="h-4 w-4 text-green-600" />
                                                        </Button>
                                                        <Button size="sm" variant="ghost" @click="cancelRow(deliveryRows, index)" class="h-8 w-8 p-0">
                                                            <X class="h-4 w-4 text-red-600" />
                                                        </Button>
                                                    </div>
                                                    <div v-else class="flex gap-2 justify-end">
                                                        <Button size="sm" variant="ghost" @click="editRow(deliveryRows, index)" class="h-8 w-8 p-0">
                                                            <Edit class="h-4 w-4" />
                                                        </Button>
                                                        <Button size="sm" variant="ghost" @click="deleteRow('delivery-terms', deliveryRows, index)" class="h-8 w-8 p-0">
                                                            <Trash2 class="h-4 w-4 text-destructive" />
                                                        </Button>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr v-if="deliveryRows.length === 0">
                                                <td colspan="3" class="px-4 py-8 text-center text-sm text-zinc-500 dark:text-zinc-400">
                                                    No delivery terms configured yet. Click "Add Delivery Term" to get started.
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </TabsContent>

                        <!-- Shipping Methods -->
                        <TabsContent value="shipping" class="mt-6">
                            <div class="space-y-4">
                                <div class="flex items-center justify-end">
                                    <Button @click="addShippingRow" size="sm" variant="default">
                                        <Plus class="h-4 w-4 mr-2" />
                                        Add Shipping Method
                                    </Button>
                                </div>
                                
                                <div class="rounded-md border border-zinc-200 dark:border-zinc-800">
                                    <table class="w-full">
                                        <thead class="bg-zinc-50 dark:bg-zinc-900">
                                            <tr>
                                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-zinc-500 w-32">Code</th>
                                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-zinc-500">Name</th>
                                                <th class="px-4 py-3 text-right text-xs font-medium uppercase tracking-wider text-zinc-500 w-32">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800">
                                            <tr v-for="(row, index) in shippingRows" :key="row.id || `new-${index}`" 
                                                :class="row.isEditing ? 'bg-blue-50 dark:bg-blue-950/20' : 'hover:bg-zinc-50 dark:hover:bg-zinc-900/50'">
                                                <td class="px-4 py-3">
                                                    <Input v-if="row.isEditing" v-model="row.code" class="h-8" placeholder="DHL" />
                                                    <span v-else class="text-sm text-zinc-900 dark:text-zinc-100">{{ row.code || '—' }}</span>
                                                </td>
                                                <td class="px-4 py-3">
                                                    <Input v-if="row.isEditing" v-model="row.name" class="h-8" placeholder="DHL Express" required />
                                                    <span v-else class="text-sm font-medium text-zinc-900 dark:text-zinc-100">{{ row.name }}</span>
                                                </td>
                                                <td class="px-4 py-3 text-right">
                                                    <div v-if="row.isEditing" class="flex gap-2 justify-end">
                                                        <Button size="sm" variant="ghost" @click="saveShippingRow(index)" class="h-8 w-8 p-0">
                                                            <Check class="h-4 w-4 text-green-600" />
                                                        </Button>
                                                        <Button size="sm" variant="ghost" @click="cancelRow(shippingRows, index)" class="h-8 w-8 p-0">
                                                            <X class="h-4 w-4 text-red-600" />
                                                        </Button>
                                                    </div>
                                                    <div v-else class="flex gap-2 justify-end">
                                                        <Button size="sm" variant="ghost" @click="editRow(shippingRows, index)" class="h-8 w-8 p-0">
                                                            <Edit class="h-4 w-4" />
                                                        </Button>
                                                        <Button size="sm" variant="ghost" @click="deleteRow('shipping-methods', shippingRows, index)" class="h-8 w-8 p-0">
                                                            <Trash2 class="h-4 w-4 text-destructive" />
                                                        </Button>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr v-if="shippingRows.length === 0">
                                                <td colspan="3" class="px-4 py-8 text-center text-sm text-zinc-500 dark:text-zinc-400">
                                                    No shipping methods configured yet. Click "Add Shipping Method" to get started.
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </TabsContent>

                    </Tabs>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
