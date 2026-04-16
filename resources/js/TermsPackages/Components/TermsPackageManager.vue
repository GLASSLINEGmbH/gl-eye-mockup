<script setup lang="ts">
import { ref, computed, watch } from 'vue';
import { Dialog, DialogContent, DialogHeader, DialogTitle } from '@/shared/components/ui/dialog';
import { Button } from '@/shared/components/ui/button';
import { Input } from '@/shared/components/ui/input';
import { Label } from '@/shared/components/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/shared/components/ui/select';
import { Textarea } from '@/shared/components/ui/textarea';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/shared/components/ui/table';
import { AlertDialog, AlertDialogAction, AlertDialogCancel, AlertDialogContent, AlertDialogDescription, AlertDialogFooter, AlertDialogHeader, AlertDialogTitle } from '@/shared/components/ui/alert-dialog';
import { Trash2, Edit, Plus } from 'lucide-vue-next';
import { useToast } from '@/shared/composables/useToast';
import type { TermsPackage, TermsPackageFormData, PaymentTermType, DeliveryTermType, ShippingMethodType } from '@/TermsPackages/Types';
import ReferenceDataManager from '@/shared/components/ReferenceDataManager.vue';
import { termsPackageApi } from '@/shared/services/api';

const props = defineProps<{
    open: boolean;
    packages: TermsPackage[];
    paymentTermTypes: PaymentTermType[];
    deliveryTermTypes: DeliveryTermType[];
    shippingMethodTypes: ShippingMethodType[];
}>();

const emit = defineEmits<{
    'update:open': [value: boolean];
    'package-created': [pkg: TermsPackage];
    'package-updated': [pkg: TermsPackage];
    'package-deleted': [id: number];
    'update:packages': [packages: TermsPackage[]];
    'payment-term-created': [item: any];
    'payment-term-updated': [item: any];
    'payment-term-deleted': [id: number];
    'delivery-term-created': [item: any];
    'delivery-term-updated': [item: any];
    'delivery-term-deleted': [id: number];
    'shipping-method-created': [item: any];
    'shipping-method-updated': [item: any];
    'shipping-method-deleted': [id: number];
}>();

const toast = useToast();
const showForm = ref(false);
const editingId = ref<number | null>(null);

// Simple reactive form data instead of vee-validate
const formData = ref({
    name: '',
    description: '',
    payment_term_type_id: undefined as number | undefined,
    delivery_term_type_id: undefined as number | undefined,
    shipping_method_type_id: undefined as number | undefined,
});

const errors = ref<Record<string, string>>({});

// Local state for packages
const localPackages = ref([...props.packages]);

// Sync local packages with props
watch(() => props.packages, (newPackages) => {
    localPackages.value = [...newPackages];
}, { deep: true });

// Local state for reference data to enable immediate updates
const localPaymentTerms = ref([...props.paymentTermTypes]);
const localDeliveryTerms = ref([...props.deliveryTermTypes]);
const localShippingMethods = ref([...props.shippingMethodTypes]);
// Sync local state with props
watch(() => props.paymentTermTypes, (newTerms) => {
    localPaymentTerms.value = [...newTerms];
}, { deep: true });

watch(() => props.deliveryTermTypes, (newTerms) => {
    localDeliveryTerms.value = [...newTerms];
}, { deep: true });

watch(() => props.shippingMethodTypes, (newMethods) => {
    localShippingMethods.value = [...newMethods];
}, { deep: true });

const isEditing = computed(() => editingId.value !== null);

function startCreate() {
    formData.value = {
        name: '',
        description: '',
        payment_term_type_id: undefined,
        delivery_term_type_id: undefined,
        shipping_method_type_id: undefined,
    };
    editingId.value = null;
    errors.value = {};
    showForm.value = true;
}

function startEdit(pkg: TermsPackage) {
    formData.value = {
        name: pkg.name,
        description: pkg.description || '',
        payment_term_type_id: pkg.payment_term_type_id,
        delivery_term_type_id: pkg.delivery_term_type_id,
        shipping_method_type_id: pkg.shipping_method_type_id,
    };
    editingId.value = pkg.id;
    errors.value = {};
    showForm.value = true;
}

function cancelForm() {
    showForm.value = false;
    editingId.value = null;
    errors.value = {};
}

function validate(): boolean {
    errors.value = {};

    if (!formData.value.name.trim()) {
        errors.value.name = 'Name is required';
    }

    if (!formData.value.payment_term_type_id) {
        errors.value.payment_term_type_id = 'Payment term is required';
    }

    return Object.keys(errors.value).length === 0;
}

async function onSubmit() {
    if (!validate()) return;

    try {
        let resData;

        if (isEditing.value && editingId.value) {
            // Update
            resData = await termsPackageApi.update(editingId.value, formData.value);
        } else {
            // Create
            resData = await termsPackageApi.create(formData.value);
        }

        if (resData.success && resData.item) {
            if (isEditing.value && editingId.value) {
                // Update in local list
                const index = localPackages.value.findIndex(p => p.id === resData.item.id);
                if (index !== -1) {
                    localPackages.value[index] = resData.item;
                    emit('package-updated', resData.item);
                }
                toast.success('Terms package updated successfully');
            } else {
                // Add to local list
                localPackages.value.push(resData.item);
                emit('package-created', resData.item);
                toast.success('Terms package created successfully');
            }
            emit('update:packages', [...localPackages.value]);
            cancelForm();
        }
    } catch (error: any) {
        if (error.response?.data?.errors) {
            errors.value = error.response.data.errors;
        } else {
            const action = isEditing.value ? 'updating' : 'creating';
            toast.error(error.response?.data?.message || `Error ${action} package`);
        }
    }
}

const deleteConfirmOpen = ref(false);
const packageToDelete = ref<number | null>(null);

function deletePackage(id: number) {
    packageToDelete.value = id;
    deleteConfirmOpen.value = true;
}

async function confirmDelete() {
    const id = packageToDelete.value;
    if (!id) return;

    try {
        await termsPackageApi.delete(id);

        // Remove from local list
        localPackages.value = localPackages.value.filter(p => p.id !== id);
        emit('package-deleted', id);
        emit('update:packages', [...localPackages.value]);
        toast.success('Terms package deleted successfully');
    } catch (error: any) {
        toast.error(error.response?.data?.message || 'Error deleting package');
    } finally {
        deleteConfirmOpen.value = false;
        packageToDelete.value = null;
    }
}

// Reference data managers
const showPaymentTermsManager = ref(false);
const showDeliveryTermsManager = ref(false);
const showShippingMethodsManager = ref(false);
// Keys to force select remount on data changes
const paymentSelectKey = ref(0);
const deliverySelectKey = ref(0);
const shippingMethodSelectKey = ref(0);

// Event handlers for reference data updates
function onPaymentTermCreated(item: any) {
    localPaymentTerms.value.push(item);
    formData.value.payment_term_type_id = item.id;
    emit('payment-term-created', item);
}

function onPaymentTermUpdated(item: any) {
    const index = localPaymentTerms.value.findIndex(t => t.id === item.id);
    if (index !== -1) {
        localPaymentTerms.value[index] = item;
        localPaymentTerms.value = [...localPaymentTerms.value];
        paymentSelectKey.value++;
        updatePackagesRelation('payment_term_type', item);
        emit('payment-term-updated', item);
    }
}

function onPaymentTermDeleted(id: number) {
    localPaymentTerms.value = localPaymentTerms.value.filter(t => t.id !== id);
    updatePackagesRelation('payment_term_type', { id, name: null });
    emit('payment-term-deleted', id);
}

function onDeliveryTermCreated(item: any) {
    localDeliveryTerms.value.push(item);
    formData.value.delivery_term_type_id = item.id;
    emit('delivery-term-created', item);
}

function onDeliveryTermUpdated(item: any) {
    const index = localDeliveryTerms.value.findIndex(t => t.id === item.id);
    if (index !== -1) {
        localDeliveryTerms.value[index] = item;
        localDeliveryTerms.value = [...localDeliveryTerms.value];
        deliverySelectKey.value++;
        updatePackagesRelation('delivery_term_type', item);
        emit('delivery-term-updated', item);
    }
}

function onDeliveryTermDeleted(id: number) {
    localDeliveryTerms.value = localDeliveryTerms.value.filter(t => t.id !== id);
    updatePackagesRelation('delivery_term_type', { id, name: null });
    emit('delivery-term-deleted', id);
}

function onShippingMethodCreated(item: any) {
    localShippingMethods.value.push(item);
    formData.value.shipping_method_type_id = item.id;
    emit('shipping-method-created', item);
}

function onShippingMethodUpdated(item: any) {
    const index = localShippingMethods.value.findIndex(m => m.id === item.id);
    if (index !== -1) {
        localShippingMethods.value[index] = item;
        localShippingMethods.value = [...localShippingMethods.value];
        shippingMethodSelectKey.value++;
        updatePackagesRelation('shipping_method_type', item);
        emit('shipping-method-updated', item);
    }
}

function onShippingMethodDeleted(id: number) {
    localShippingMethods.value = localShippingMethods.value.filter(m => m.id !== id);
    updatePackagesRelation('shipping_method_type', { id, name: null });
    emit('shipping-method-deleted', id);
}

function updatePackagesRelation(relation: string, item: any) {
    localPackages.value = localPackages.value.map(pkg => {
        if (pkg[`${relation}_id` as keyof TermsPackage] === item.id) {
            return {
                ...pkg,
                [relation]: item.name === null ? null : { ...item }
            };
        }
        return pkg;
    });
    emit('update:packages', [...localPackages.value]);
}

</script>

<template>
    <Dialog :open="open" @update:open="emit('update:open', $event)">
        <DialogContent class="max-h-[90vh] overflow-y-auto" :style="{ width: '75vw', maxWidth: '1100px' }">
            <DialogHeader>
                <DialogTitle>Manage Terms Packages</DialogTitle>
            </DialogHeader>

            <div class="space-y-4">
                <!-- Create Button -->
                <Button v-if="!showForm" @click="startCreate" class="w-full">
                    <Plus class="w-4 h-4 mr-2" />
                    Create New Package
                </Button>

                <!-- Form -->
                <form v-if="showForm" @submit.prevent="onSubmit" class="space-y-4 border rounded-lg p-4 bg-muted/50">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="col-span-2">
                            <Label for="name">Package Name *</Label>
                            <Input id="name" v-model="formData.name" placeholder="e.g., Standard, Premium" />
                            <span v-if="errors.name" class="text-sm text-destructive">{{ errors.name }}</span>
                        </div>

                        <div class="col-span-2">
                            <Label for="description">Description</Label>
                            <Textarea id="description" v-model="formData.description" placeholder="Optional description"
                                rows="2" />
                        </div>

                        <div>
                            <div class="flex items-center justify-between mb-1">
                                <Label for="payment_term">Payment Terms *</Label>
                                <Button type="button" variant="outline" size="icon"
                                    @click="showPaymentTermsManager = true">
                                    <Plus class="w-4 h-4" />
                                </Button>
                            </div>
                            <Select v-model="formData.payment_term_type_id" :key="paymentSelectKey">
                                <SelectTrigger>
                                    <SelectValue placeholder="Select payment term" />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem v-for="term in localPaymentTerms" :key="term.id" :value="term.id">
                                        {{ term.name }}
                                    </SelectItem>
                                </SelectContent>
                            </Select>
                            <span v-if="errors.payment_term_type_id" class="text-sm text-destructive">{{
                                errors.payment_term_type_id }}</span>
                        </div>

                        <div>
                            <div class="flex items-center justify-between mb-1">
                                <Label for="delivery_term">Delivery Terms</Label>
                                <Button type="button" variant="outline" size="icon"
                                    @click="showDeliveryTermsManager = true">
                                    <Plus class="w-4 h-4" />
                                </Button>
                            </div>
                            <Select v-model="formData.delivery_term_type_id" :key="deliverySelectKey">
                                <SelectTrigger>
                                    <SelectValue placeholder="Select delivery term" />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem v-for="term in localDeliveryTerms" :key="term.id" :value="term.id">
                                        {{ term.name }}
                                    </SelectItem>
                                </SelectContent>
                            </Select>
                        </div>

                        <div>
                            <div class="flex items-center justify-between mb-1">
                                <Label for="shipping_method">Shipping Method</Label>
                                <Button type="button" variant="outline" size="icon"
                                    @click="showShippingMethodsManager = true">
                                    <Plus class="w-4 h-4" />
                                </Button>
                            </div>
                            <Select v-model="formData.shipping_method_type_id" :key="shippingMethodSelectKey">
                                <SelectTrigger>
                                    <SelectValue placeholder="Select shipping method" />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem v-for="method in localShippingMethods" :key="method.id"
                                        :value="method.id">
                                        {{ method.name }}
                                    </SelectItem>
                                </SelectContent>
                            </Select>
                        </div>

                    </div>

                    <div class="flex gap-2">
                        <Button type="submit">{{ isEditing ? 'Update' : 'Create' }}</Button>
                        <Button type="button" variant="outline" @click="cancelForm">Cancel</Button>
                    </div>
                </form>

                <!-- Packages List -->
                <div v-if="localPackages.length > 0" class="border rounded-lg">
                    <Table>
                        <TableHeader>
                            <TableRow>
                                <TableHead>Name</TableHead>
                                <TableHead>Payment</TableHead>
                                <TableHead>Delivery</TableHead>
                                <TableHead>Shipping</TableHead>
                                <TableHead class="text-right">Actions</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            <TableRow v-for="pkg in localPackages" :key="pkg.id">
                                <TableCell class="font-medium">{{ pkg.name }}</TableCell>
                                <TableCell>{{ pkg.payment_term_type?.name || '-' }}</TableCell>
                                <TableCell>{{ pkg.delivery_term_type?.name || '-' }}</TableCell>
                                <TableCell>{{ pkg.shipping_method_type?.name || '-' }}</TableCell>
                                <TableCell class="text-right">
                                    <div class="flex gap-2 justify-end">
                                        <Button size="sm" variant="ghost" @click="startEdit(pkg)">
                                            <Edit class="w-4 h-4" />
                                        </Button>
                                        <Button size="sm" variant="ghost" @click="deletePackage(pkg.id)">
                                            <Trash2 class="w-4 h-4 text-destructive" />
                                        </Button>
                                    </div>
                                </TableCell>
                            </TableRow>
                        </TableBody>
                    </Table>
                </div>

                <p v-else class="text-center text-muted-foreground py-8">
                    No packages yet. Create one to get started.
                </p>
            </div>
        </DialogContent>
    </Dialog>

    <!-- Reference Data Managers -->
    <ReferenceDataManager v-model:open="showPaymentTermsManager" title="Payment Terms" :items="localPaymentTerms"
        api-type="payment-terms" :show-days-field="true" code-label="Code" name-label="Payment Term"
        @item-created="onPaymentTermCreated" @item-updated="onPaymentTermUpdated"
        @item-deleted="onPaymentTermDeleted" />

    <ReferenceDataManager v-model:open="showDeliveryTermsManager" title="Delivery Terms" :items="localDeliveryTerms"
        api-type="delivery-terms" code-label="Code" name-label="Delivery Term" @item-created="onDeliveryTermCreated"
        @item-updated="onDeliveryTermUpdated" @item-deleted="onDeliveryTermDeleted" />

    <ReferenceDataManager v-model:open="showShippingMethodsManager" title="Shipping Methods"
        :items="localShippingMethods" api-type="shipping-methods" code-label="Code" name-label="Shipping Method"
        @item-created="onShippingMethodCreated" @item-updated="onShippingMethodUpdated"
        @item-deleted="onShippingMethodDeleted" />
    <AlertDialog :open="deleteConfirmOpen" @update:open="deleteConfirmOpen = $event">
        <AlertDialogContent>
            <AlertDialogHeader>
                <AlertDialogTitle>Are you absolutely sure?</AlertDialogTitle>
                <AlertDialogDescription>
                    This action cannot be undone. This will permanently delete the terms package.
                </AlertDialogDescription>
            </AlertDialogHeader>
            <AlertDialogFooter>
                <AlertDialogCancel>Cancel</AlertDialogCancel>
                <AlertDialogAction class="bg-destructive text-destructive-foreground hover:bg-destructive/90"
                    @click="confirmDelete">
                    Delete
                </AlertDialogAction>
            </AlertDialogFooter>
        </AlertDialogContent>
    </AlertDialog>
</template>
