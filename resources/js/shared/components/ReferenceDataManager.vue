<script setup lang="ts">
import { ref, computed, watch } from 'vue';
import { Dialog, DialogContent, DialogHeader, DialogTitle } from '@/shared/components/ui/dialog';
import { Button } from '@/shared/components/ui/button';
import { Input } from '@/shared/components/ui/input';
import { Label } from '@/shared/components/ui/label';
import { Textarea } from '@/shared/components/ui/textarea';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/shared/components/ui/table';
import { Trash2, Edit, Plus } from 'lucide-vue-next';
import { useToast } from '@/shared/composables/useToast';
import { ScrollArea } from '@/shared/components/ui/scroll-area';
import { referenceDataApi } from '@/shared/services/api';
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

interface ReferenceDataItem {
    id: number;
    code: string;
    name: string;
    description?: string;
    days?: number;
    active: boolean;
    sort_order: number;
}

const props = defineProps<{
    open: boolean;
    title: string;
    items: ReferenceDataItem[];
    apiType: 'payment-terms' | 'delivery-terms' | 'shipping-methods' | 'subject-areas'; // API endpoint type
    showDaysField?: boolean; // For payment terms
    codeLabel?: string;
    nameLabel?: string;
}>();

const emit = defineEmits<{
    (e: 'update:open', value: boolean): void;
    (e: 'items-updated'): void;
    (e: 'item-created', item: ReferenceDataItem): void;
    (e: 'item-updated', item: ReferenceDataItem): void;
    (e: 'item-deleted', id: number): void;
}>();

const toast = useToast();
const showForm = ref(false);
const editingId = ref<number | null>(null);
const showDeleteDialog = ref(false);
const itemToDelete = ref<number | null>(null);

// Local state for items to avoid page reloads
const localItems = ref<ReferenceDataItem[]>([...props.items]);

// Keep local items in sync with props
watch(() => props.items, (newItems) => {
    localItems.value = [...newItems];
}, { deep: true });

const formData = ref<{
    code: string;
    name: string;
    description: string;
    days: number | undefined;
    active: boolean;
    sort_order: number;
}>({
    code: '',
    name: '',
    description: '',
    days: undefined,
    active: true,
    sort_order: 0,
});

const errors = ref<Record<string, string>>({});

const isEditing = computed(() => editingId.value !== null);

function startCreate() {
    formData.value = {
        code: '',
        name: '',
        description: '',
        days: undefined,
        active: true,
        sort_order: props.items.length + 1,
    };
    editingId.value = null;
    errors.value = {};
    showForm.value = true;
}

function startEdit(item: ReferenceDataItem) {
    formData.value = {
        code: item.code,
        name: item.name,
        description: item.description || '',
        days: item.days || undefined,
        active: item.active,
        sort_order: item.sort_order,
    };
    editingId.value = item.id;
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

    if (!formData.value.code.trim()) {
        errors.value.code = `${props.codeLabel || 'Code'} is required`;
    }

    if (!formData.value.name.trim()) {
        errors.value.name = `${props.nameLabel || 'Name'} is required`;
    }

    if (props.showDaysField && formData.value.days === undefined) {
        errors.value.days = 'Days is required for payment terms';
    }

    return Object.keys(errors.value).length === 0;
}

async function onSubmit() {
    if (!validate()) return;

    try {
        let data;

        if (isEditing.value && editingId.value) {
            // Update
            data = await referenceDataApi.update(props.apiType, editingId.value, formData.value);
        } else {
            // Create
            data = await referenceDataApi.create(props.apiType, formData.value);
        }

        if (data.success && data.item) {
            if (isEditing.value && editingId.value) {
                // Update item in local list
                const index = localItems.value.findIndex(i => i.id === data.item.id);
                if (index !== -1) {
                    localItems.value[index] = data.item;
                }
                toast.success(`${props.title} updated successfully`);
                emit('item-updated', data.item);
            } else {
                // Add to local list
                localItems.value.push(data.item);
                toast.success(`${props.title} created successfully`);
                emit('item-created', data.item);
            }

            emit('items-updated');

            // Reset form
            formData.value = {
                code: '',
                name: '',
                description: '',
                days: undefined,
                active: true,
                sort_order: props.items.length + 1,
            };
            editingId.value = null;
            showForm.value = false;
        }
    } catch (error: any) {
        console.error(`API Error during reference data ${isEditing.value ? 'update' : 'creation'}:`, error.response?.data || error);

        if (error.response?.data?.errors) {
            const validationErrors = error.response.data.errors;
            const formattedErrors: Record<string, string> = {};

            Object.keys(validationErrors).forEach(key => {
                formattedErrors[key] = Array.isArray(validationErrors[key])
                    ? validationErrors[key][0]
                    : validationErrors[key];
            });

            errors.value = formattedErrors;
            toast.error('Validation failed. Please check the form.');
        } else {
            const action = isEditing.value ? 'updating' : 'creating';
            toast.error(error.response?.data?.message || `Error ${action} ${props.title.toLowerCase()}`);
        }
    }
}

function confirmDelete(id: number) {
    itemToDelete.value = id;
    showDeleteDialog.value = true;
}

async function deleteItem() {
    const id = itemToDelete.value;
    if (!id) return;

    try {
        await referenceDataApi.delete(props.apiType, id);

        toast.success(`${props.title} deleted successfully`);

        // Remove from local list
        localItems.value = localItems.value.filter(item => item.id !== id);

        emit('item-deleted', id);
        emit('items-updated');

        // Close dialog
        showDeleteDialog.value = false;
        itemToDelete.value = null;
    } catch (error: any) {
        toast.error(error.response?.data?.message || `Error deleting ${props.title.toLowerCase()}`);
    }
}
</script>

<template>
    <Dialog :open="open" @update:open="emit('update:open', $event)">
        <DialogContent class="w-full sm:max-w-3xl h-[70vh] flex flex-col p-6">
            <DialogHeader>
                <DialogTitle>Manage {{ title }}</DialogTitle>
            </DialogHeader>

            <div class="flex flex-col flex-1 min-h-0 gap-4 mt-4">
                <!-- Create Button -->
                <div class="shrink-0">
                    <Button v-if="!showForm" @click="startCreate" class="w-full">
                        <Plus class="w-4 h-4 mr-2" />
                        Create New {{ title }}
                    </Button>
                </div>

                <!-- Form -->
                <div v-if="showForm" class="shrink-0">
                    <form @submit.prevent="onSubmit" class="space-y-4 border rounded-lg p-4 bg-muted/50">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <Label for="code">{{ codeLabel || 'Code' }} *</Label>
                                <Input id="code" v-model="formData.code" placeholder="e.g., NET30" />
                                <span v-if="errors.code" class="text-sm text-destructive">{{ errors.code }}</span>
                            </div>

                            <div>
                                <Label for="name">{{ nameLabel || 'Name' }} *</Label>
                                <Input id="name" v-model="formData.name" placeholder="e.g., Net 30 Days" />
                                <span v-if="errors.name" class="text-sm text-destructive">{{ errors.name }}</span>
                            </div>

                            <div v-if="showDaysField">
                                <Label for="days">Days *</Label>
                                <Input id="days" type="number" v-model="formData.days" placeholder="30" />
                                <span v-if="errors.days" class="text-sm text-destructive">{{ errors.days }}</span>
                            </div>

                            <div class="col-span-2">
                                <Label for="description">Description</Label>
                                <Textarea id="description" v-model="formData.description"
                                    placeholder="Optional description" rows="2" />
                            </div>

                            <div class="flex items-center gap-2">
                                <input type="checkbox" id="active" v-model="formData.active" class="h-4 w-4" />
                                <Label for="active">Active</Label>
                            </div>
                        </div>

                        <div class="flex gap-2">
                            <Button type="submit">{{ isEditing ? 'Update' : 'Create' }}</Button>
                            <Button type="button" variant="outline" @click="cancelForm">Cancel</Button>
                        </div>
                    </form>
                </div>

                <!-- Items List -->
                <div v-if="localItems.length > 0" class="border rounded-lg flex-1 min-h-0 relative overflow-hidden">
                    <ScrollArea class="h-full w-full">
                        <Table>
                            <TableHeader class="sticky top-0 bg-background z-10 shadow-sm">
                                <TableRow>
                                    <TableHead class="w-12">ID</TableHead>
                                    <TableHead>Code</TableHead>
                                    <TableHead>Name</TableHead>
                                    <TableHead v-if="showDaysField">Days</TableHead>
                                    <TableHead>Status</TableHead>
                                    <TableHead class="text-right">Actions</TableHead>
                                </TableRow>
                            </TableHeader>
                            <TableBody>
                                <TableRow v-for="item in localItems" :key="item.id">
                                    <TableCell class="text-muted-foreground text-xs">{{ item.id }}</TableCell>
                                    <TableCell class="font-mono text-sm">{{ item.code }}</TableCell>
                                    <TableCell class="font-medium">{{ item.name }}</TableCell>
                                    <TableCell v-if="showDaysField">{{ item.days || '-' }}</TableCell>
                                    <TableCell>
                                        <span :class="item.active ? 'text-green-600' : 'text-muted-foreground'">
                                            {{ item.active ? 'Active' : 'Inactive' }}
                                        </span>
                                    </TableCell>
                                    <TableCell class="text-right">
                                        <div class="flex gap-2 justify-end">
                                            <Button size="sm" variant="ghost" @click="startEdit(item)">
                                                <Edit class="w-4 h-4" />
                                            </Button>
                                            <Button size="sm" variant="ghost" @click="confirmDelete(item.id)">
                                                <Trash2 class="w-4 h-4 text-destructive" />
                                            </Button>
                                        </div>
                                    </TableCell>
                                </TableRow>
                            </TableBody>
                        </Table>
                    </ScrollArea>
                </div>

                <p v-else class="text-center text-muted-foreground py-8 shrink-0">
                    No {{ title.toLowerCase() }} yet. Create one to get started.
                </p>
            </div>
        </DialogContent>
    </Dialog>

    <!-- Delete Confirmation Dialog -->
    <AlertDialog v-model:open="showDeleteDialog">
        <AlertDialogContent>
            <AlertDialogHeader>
                <AlertDialogTitle>Are you sure?</AlertDialogTitle>
                <AlertDialogDescription>
                    This will permanently delete this {{ title.toLowerCase() }}. This action cannot be undone.
                </AlertDialogDescription>
            </AlertDialogHeader>
            <AlertDialogFooter>
                <AlertDialogCancel>Cancel</AlertDialogCancel>
                <AlertDialogAction @click="deleteItem"
                    class="bg-destructive text-destructive-foreground hover:bg-destructive/90">
                    Delete
                </AlertDialogAction>
            </AlertDialogFooter>
        </AlertDialogContent>
    </AlertDialog>
</template>
