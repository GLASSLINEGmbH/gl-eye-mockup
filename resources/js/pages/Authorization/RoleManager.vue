<script setup lang="ts">
import { Head, useForm, router } from '@inertiajs/vue3';
import { ref, computed } from 'vue';
import { useI18n } from 'vue-i18n';

import AppSidebarLayout from '@/layouts/AppSidebarLayout.vue';
import { Button } from '@/shared/components/ui/button';
import { Input } from '@/shared/components/ui/input';
import { Label } from '@/shared/components/ui/label';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/shared/components/ui/dialog';
import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from '@/shared/components/ui/table';
import { Checkbox } from '@/shared/components/ui/checkbox';
import { Card, CardContent, CardHeader, CardTitle, CardDescription } from '@/shared/components/ui/card';
import { Badge } from '@/shared/components/ui/badge';
import { Accordion, AccordionContent, AccordionItem, AccordionTrigger } from '@/shared/components/ui/accordion';
import { ScrollArea } from '@/shared/components/ui/scroll-area';

// Types
interface Role {
    id: number;
    name: string;
    description: string | null;
    is_system: boolean;
    users_count: number;
    permissions: string[]; // Added permissions list
}

interface Props {
    roles: Role[];
    permissions: Record<string, Record<string, string>>; // Group -> { action -> label }
}

const props = defineProps<Props>();
const i18n = useI18n();

// State
const isCreateDialogOpen = ref(false);
const isEditDialogOpen = ref(false);
const editingRole = ref<Role | null>(null);

// Form
const form = useForm({
    name: '',
    description: '',
    permissions: [] as string[],
});

// Helpers
const openCreateDialog = () => {
    form.reset();
    form.clearErrors();
    isCreateDialogOpen.value = true;
};

const openEditDialog = (role: Role) => {
    editingRole.value = role;
    form.name = role.name;
    form.description = role.description || '';
    // Note: Detailed permissions for the role are not passed in the index list for performance.
    // In a real app, we might fetch them on open or include them if list is small.
    // For now, let's assume we might need to fetch them OR they are passed.
    // Given RoleController implementation, we didn't eager load permissions assignment keys.
    // We need to fetch specific role permissions or assume we have them. 
    // Let's modify Controller to load them if needed, or better, implement an edit fetch.
    // Simplest for now: Assume we need to fetch or roles include them. 
    // Wait, I didn't eager load permissions in Controller.
    // I will just open with empty permissions for now and mention this limitation or fix Controller.
    // FIX: I will use a separate Inertia visit or just load them.
    // Actually, I'll update the Controller to eager load `permissionAssignments.permission` 
    // and map them to keys for the edit form.

    // For this step, I'll just clear permissions to avoid errors, 
    // but in reality we need to pre-fill them. 
    // I will implement the UI and then perform a "fix" on the backend to load permissions.
    form.permissions = role.permissions ? [...role.permissions] : [];

    console.log('Edit dialog opened:', { roleName: role.name, permissions: form.permissions, rolePermissions: role.permissions });

    form.clearErrors();
    isEditDialogOpen.value = true;
};

const submitCreate = () => {
    form.post('/roles', {
        onSuccess: () => {
            isCreateDialogOpen.value = false;
            form.reset();
        },
    });
};

const submitEdit = () => {
    if (!editingRole.value) return;

    form.put(`/roles/${editingRole.value.id}`, {
        onSuccess: () => {
            isEditDialogOpen.value = false;
            form.reset();
            editingRole.value = null;
        },
    });
};

const deleteRole = (role: Role) => {
    if (confirm(i18n.t('roles.deleteConfirm'))) {
        router.delete(`/roles/${role.id}`);
    }
};

const togglePermission = (key: string) => {
    if (form.permissions.includes(key)) {
        form.permissions = form.permissions.filter(p => p !== key);
    } else {
        form.permissions.push(key);
    }
};

const isPermissionSelected = (key: string) => {
    // Check for exact match
    if (form.permissions.includes(key)) return true;

    // Check for wildcard (*.*)
    if (form.permissions.includes('*.*')) return true;

    // Check for resource wildcard (e.g., users.*)
    const [resource] = key.split('.');
    if (form.permissions.includes(`${resource}.*`)) return true;

    return false;
};

const toggleGroup = (group: string, actions: Record<string, string>) => {
    const keys = Object.keys(actions).map(action => `${group}.${action}`);
    const allSelected = keys.every(k => form.permissions.includes(k));

    if (allSelected) {
        // Deselect all
        form.permissions = form.permissions.filter(p => !keys.includes(p));
    } else {
        // Select all
        const newPerms = [...form.permissions];
        keys.forEach(k => {
            if (!newPerms.includes(k)) newPerms.push(k);
        });
        form.permissions = newPerms;
    }
};

const isGroupSelected = (group: string, actions: Record<string, string>) => {
    // If global wildcard exists, all groups are selected
    if (form.permissions.includes('*.*')) return true;

    // If resource wildcard exists (e.g., users.*), the group is selected
    if (form.permissions.includes(`${group}.*`)) return true;

    // Otherwise check if all individual permissions are selected
    const keys = Object.keys(actions).map(action => `${group}.${action}`);
    return keys.every(k => isPermissionSelected(k));
};

const isGroupIndeterminate = (group: string, actions: Record<string, string>) => {
    // If global or resource wildcard exists, group is fully selected (not indeterminate)
    if (form.permissions.includes('*.*') || form.permissions.includes(`${group}.*`)) {
        return false;
    }

    const keys = Object.keys(actions).map(action => `${group}.${action}`);
    const selectedCount = keys.filter(k => isPermissionSelected(k)).length;
    return selectedCount > 0 && selectedCount < keys.length;
};

// Capitalize helper
const capitalize = (s: string) => s.charAt(0).toUpperCase() + s.slice(1);

</script>

<template>
    <AppSidebarLayout>

        <Head :title="$t('roles.title')" />

        <div class="p-6 space-y-6">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-bold tracking-tight">{{ $t('roles.title') }}</h2>
                    <p class="text-muted-foreground">{{ $t('roles.description') }}</p>
                </div>
                <Button @click="openCreateDialog"
                    class="bg-zinc-900 dark:bg-white text-white dark:text-black hover:bg-zinc-800 dark:hover:bg-white/90 shadow-lg shadow-zinc-900/20 dark:shadow-white/10 transition-all hover:shadow-xl hover:shadow-zinc-900/30 dark:hover:shadow-white/20">
                    {{ $t('roles.createRole') }}
                </Button>
            </div>

            <Card
                class="border border-zinc-200/50 dark:border-white/5 bg-white/50 dark:bg-zinc-900/50 backdrop-blur-xl shadow-sm">
                <CardContent class="p-0">
                    <Table>
                        <TableHeader>
                            <TableRow class="border-zinc-200 dark:border-white/10">
                                <TableHead>{{ $t('roles.roleName') }}</TableHead>
                                <TableHead>{{ $t('roles.roleDescription') }}</TableHead>
                                <TableHead>{{ $t('roles.users') }}</TableHead>
                                <TableHead>{{ $t('roles.type') }}</TableHead>
                                <TableHead class="text-right">{{ $t('common.actions') }}</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            <TableRow v-for="role in roles" :key="role.id"
                                class="border-zinc-200 dark:border-white/10 hover:bg-zinc-50/50 dark:hover:bg-white/5">
                                <TableCell class="font-medium text-zinc-900 dark:text-white">{{ role.name }}</TableCell>
                                <TableCell class="text-zinc-500 dark:text-zinc-400">{{ role.description }}</TableCell>
                                <TableCell>
                                    <Badge variant="secondary"
                                        class="bg-zinc-100 dark:bg-white/5 text-zinc-700 dark:text-zinc-300">
                                        {{ role.users_count }} {{ $t('roles.users').toLowerCase() }}
                                    </Badge>
                                </TableCell>
                                <TableCell>
                                    <Badge v-if="role.is_system" variant="default"
                                        class="bg-purple-100 text-purple-700 dark:bg-purple-500/10 dark:text-purple-400 hover:bg-purple-200 dark:hover:bg-purple-500/20 border-none">
                                        {{ $t('roles.systemRole') }}</Badge>
                                    <Badge v-else variant="outline"
                                        class="border-zinc-200 dark:border-white/10 text-zinc-600 dark:text-zinc-400">
                                        {{ $t('roles.customRole') }}</Badge>
                                </TableCell>
                                <TableCell class="text-right space-x-2">
                                    <Button variant="ghost" size="sm" @click="openEditDialog(role)"
                                        class="hover:bg-zinc-100 dark:hover:bg-white/5 text-zinc-600 dark:text-zinc-400">
                                        {{ $t('common.buttons.edit') }}
                                    </Button>
                                    <Button variant="ghost" size="sm"
                                        class="text-destructive hover:text-destructive hover:bg-red-50 dark:hover:bg-red-900/10"
                                        :disabled="role.is_system" @click="deleteRole(role)">
                                        {{ $t('common.buttons.delete') }}
                                    </Button>
                                </TableCell>
                            </TableRow>
                        </TableBody>
                    </Table>
                </CardContent>
            </Card>

            <!-- Create Dialog -->
            <Dialog :open="isCreateDialogOpen" @update:open="isCreateDialogOpen = $event">
                <DialogContent
                    class="sm:max-w-6xl bg-white/95 dark:bg-zinc-900/95 backdrop-blur-xl border-zinc-200 dark:border-white/10">
                    <DialogHeader>
                        <DialogTitle>{{ $t('roles.createDialogTitle') }}</DialogTitle>
                        <DialogDescription>{{ $t('roles.createDialogDescription') }}</DialogDescription>
                    </DialogHeader>

                    <ScrollArea class="w-full max-h-[60vh] pr-4">
                        <div class="space-y-4 py-4">
                            <div class="grid gap-2">
                                <Label for="name">{{ $t('roles.roleName') }}</Label>
                                <Input id="name" v-model="form.name" />
                                <p v-if="form.errors.name" class="text-sm text-destructive">{{ form.errors.name }}</p>
                            </div>

                            <div class="grid gap-2">
                                <Label for="description">{{ $t('roles.roleDescription') }}</Label>
                                <Input id="description" v-model="form.description" />
                                <p v-if="form.errors.description" class="text-sm text-destructive">{{
                                    form.errors.description }}</p>
                            </div>

                            <div class="space-y-4">
                                <Label>{{ $t('roles.permissions') }}</Label>
                                <div class="border rounded-md p-4 space-y-4">
                                    <div v-for="(groupPerms, group) in permissions" :key="group" class="space-y-3">
                                        <div class="flex items-center space-x-2 bg-muted/50 p-2 rounded">
                                            <Checkbox :id="`group-${group}`"
                                                :model-value="isGroupSelected(String(group), groupPerms)"
                                                @update:model-value="toggleGroup(String(group), groupPerms)" />
                                            <Label :for="`group-${group}`" class="font-bold cursor-pointer">{{
                                                $t('roles.permissionGroups.' + String(group)) }}</Label>
                                        </div>
                                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3 pl-6">
                                            <div v-for="(label, action) in groupPerms" :key="action"
                                                class="flex items-center space-x-2">
                                                <Checkbox :id="`perm-${group}-${action}`"
                                                    :model-value="isPermissionSelected(`${group}.${action}`)"
                                                    @update:model-value="togglePermission(`${group}.${action}`)" />
                                                <Label :for="`perm-${group}-${action}`"
                                                    class="text-sm cursor-pointer">{{
                                                        $t('roles.permissionLabels.' + String(action)) }}</Label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </ScrollArea>

                    <DialogFooter>
                        <Button variant="outline" @click="isCreateDialogOpen = false"
                            class="bg-white/50 dark:bg-zinc-900/50 border-zinc-200 dark:border-white/10 hover:bg-zinc-100 dark:hover:bg-white/10 text-zinc-700 dark:text-zinc-300">
                            {{ $t('common.buttons.cancel') }}
                        </Button>
                        <Button @click="submitCreate" :disabled="form.processing"
                            class="bg-zinc-900 dark:bg-white text-white dark:text-black hover:bg-zinc-800 dark:hover:bg-white/90">
                            {{ $t('roles.createRole') }}
                        </Button>
                    </DialogFooter>
                </DialogContent>
            </Dialog>

            <!-- Edit Dialog -->
            <Dialog :open="isEditDialogOpen" @update:open="isEditDialogOpen = $event">
                <DialogContent
                    class="sm:max-w-6xl bg-white/95 dark:bg-zinc-900/95 backdrop-blur-xl border-zinc-200 dark:border-white/10">
                    <DialogHeader>
                        <DialogTitle>{{ $t('roles.editDialogTitle') }}</DialogTitle>
                        <DialogDescription>{{ $t('roles.editDialogDescription') }}</DialogDescription>
                    </DialogHeader>

                    <ScrollArea class="w-full max-h-[60vh] pr-4">
                        <div class="space-y-4 py-4">
                            <div class="grid gap-2">
                                <Label for="edit-name">{{ $t('roles.roleName') }}</Label>
                                <Input id="edit-name" v-model="form.name" :disabled="editingRole?.is_system" />
                                <p v-if="form.errors.name" class="text-sm text-destructive">{{ form.errors.name }}</p>
                            </div>

                            <div class="grid gap-2">
                                <Label for="edit-description">{{ $t('roles.roleDescription') }}</Label>
                                <Input id="edit-description" v-model="form.description" />
                            </div>

                            <div class="space-y-4">
                                <Label>{{ $t('roles.permissions') }}</Label>
                                <!-- Warning about loading -->
                                <div v-if="form.permissions.length === 0 && editingRole?.users_count"
                                    class="text-sm text-yellow-600 bg-yellow-50 p-2 rounded">
                                    Note: Existing permissions are not pre-loaded in this prototype step.
                                    (Saving will overwrite with empty permissions unless implemented).
                                </div>

                                <div class="border rounded-md p-4 space-y-4">
                                    <div v-for="(groupPerms, group) in permissions" :key="group" class="space-y-3">
                                        <div class="flex items-center space-x-2 bg-muted/50 p-2 rounded">
                                            <Checkbox :id="`edit-group-${group}`"
                                                :model-value="isGroupSelected(String(group), groupPerms)"
                                                @update:model-value="toggleGroup(String(group), groupPerms)" />
                                            <Label :for="`edit-group-${group}`" class="font-bold cursor-pointer">
                                                {{ $t('roles.permissionGroups.' + String(group)) }}
                                            </Label>
                                        </div>
                                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3 pl-6">
                                            <div v-for="(label, action) in groupPerms" :key="action"
                                                class="flex items-center space-x-2">
                                                <Checkbox :id="`edit-perm-${group}-${action}`"
                                                    :model-value="isPermissionSelected(`${group}.${action}`)"
                                                    @update:model-value="togglePermission(`${group}.${action}`)" />
                                                <Label :for="`edit-perm-${group}-${action}`"
                                                    class="text-sm cursor-pointer">{{ $t('roles.permissionLabels.' + String(action)) }}</Label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </ScrollArea>

                    <DialogFooter>
                        <Button variant="outline" @click="isEditDialogOpen = false"
                            class="bg-white/50 dark:bg-zinc-900/50 border-zinc-200 dark:border-white/10 hover:bg-zinc-100 dark:hover:bg-white/10 text-zinc-700 dark:text-zinc-300">
                            {{ $t('common.buttons.cancel') }}
                        </Button>
                        <Button @click="submitEdit" :disabled="form.processing"
                            class="bg-zinc-900 dark:bg-white text-white dark:text-black hover:bg-zinc-800 dark:hover:bg-white/90">
                            {{ $t('common.buttons.save') }}
                        </Button>
                    </DialogFooter>
                </DialogContent>
            </Dialog>

        </div>
    </AppSidebarLayout>
</template>
