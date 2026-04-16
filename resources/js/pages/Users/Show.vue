<script setup lang="ts">
import { Head, Link, useForm, router } from '@inertiajs/vue3'
import { useI18n } from 'vue-i18n'
import { ref } from 'vue'
import AppLayout from '@/layouts/AppLayout.vue'
import { Button } from '@/shared/components/ui/button'
import { Badge } from '@/shared/components/ui/badge'
import { Card, CardHeader, CardTitle, CardContent, CardDescription } from '@/shared/components/ui/card'
import { Tabs, TabsContent, TabsList, TabsTrigger } from '@/shared/components/ui/tabs'
import { Avatar, AvatarFallback, AvatarImage } from '@/shared/components/ui/avatar'
import { Switch } from '@/shared/components/ui/switch'
import { Label } from '@/shared/components/ui/label'
import { Input } from '@/shared/components/ui/input'
import { Select, SelectContent, SelectGroup, SelectItem, SelectTrigger, SelectValue } from '@/shared/components/ui/select'
import MultiSelect from '@/shared/components/ui/multi-select/MultiSelect.vue'
import { 
    ArrowLeft, Mail, Briefcase, Phone, Smartphone, Hash, Globe, Calendar, 
    Clock, Lock, Shield, User as UserIcon, Bell, Activity, Key, TrendingUp,
    Save, X, Pencil, MapPin
} from 'lucide-vue-next'
import { computed } from 'vue'
import InviteFormLeadsAccess from '@/Users/Components/InviteFormLeadsAccess.vue'
import type { User, UserWorkspace, UserDepartment, Region, Country } from '@/Users/Types'
import { toast } from 'vue-sonner'

const { t } = useI18n()

// Props definition
const props = defineProps<{
    user: User
    canEdit: boolean
    canManage: boolean
    availableRoles: string[]
    availablePositions: string[]
    availableWorkspaces: UserWorkspace[]
    availableDepartments: UserDepartment[]
    availableLocales: string[]
    availableRegions: Region[]
    availableCountries: Country[]
}>()

const isEditing = ref(false)

const form = useForm({
    first_name: props.user.first_name,
    last_name: props.user.last_name,
    email: props.user.email,
    roles: props.user.roles,
    workspace_ids: props.user.workspace_ids || [], // Ensure array
    department_id: props.user.department_id?.toString() || '', // Select uses string often
    position: props.user.position || '',
    locale: props.user.locale,
    receive_notifications: props.user.receive_notifications,
    territory_ids: props.user.territories?.map(t => t.id) || []
})

const leadsAccessData = computed({
    get: () => ({
        accessToLeads: true, // Implicitly true when sales role is selected
        territoryIds: form.territory_ids
    }),
    set: (val) => {
        form.territory_ids = val.territoryIds
    }
})

const formatRole = (role: string) => {
    return role
        .replace(/_/g, ' ')
        .replace(/\b\w/g, (char) => char.toUpperCase())
}

const getInitials = (name: string) => {
    return name
        .split(' ')
        .map(n => n[0])
        .join('')
        .toUpperCase()
        .substring(0, 2)
}

const toggleEdit = () => {
    if (isEditing.value) {
        // Cancel logic: reset form
        form.reset()
        isEditing.value = false
    } else {
        isEditing.value = true
    }
}

const submit = () => {
    form.put(`/users/${props.user.id}`, {
        onSuccess: () => {
            isEditing.value = false
        },
        onError: () => {
            toast.error(t('common.messages.error'))
        }
    })
}

// Helper to format workspaces for MultiSelect
const workspaceOptions = props.availableWorkspaces.map(ws => ({
    label: `${ws.code} - ${ws.name}`,
    value: ws.id
}))

// Helper for roles (MultiSelect usually expects objects)
const roleOptions = props.availableRoles.map(role => ({
    label: formatRole(role),
    value: role
}))

const regionOptions = props.availableRegions?.map(r => ({
    label: r.name,
    value: r.id
})) || []

</script>

<template>
    <AppLayout :breadcrumbs="[
        { title: t('common.home'), href: '/dashboard' },
        { title: t('accounts.users'), href: '/users' },
        { title: user.full_name, href: `/users/${user.id}` },
    ]">
        <Head :title="user.full_name" />

        <div class="flex flex-1 flex-col gap-6 px-6 py-8 lg:px-10">
            <!-- Header Section -->
            <div class="flex items-start justify-between">
                <div class="flex items-center gap-6">
                    <Avatar class="h-20 w-20 border-2 border-white shadow-lg dark:border-zinc-800">
                        <AvatarImage :src="user.avatar_url || ''" :alt="user.full_name" />
                        <AvatarFallback class="text-xl font-bold bg-primary/10 text-primary">
                            {{ getInitials(user.full_name) }}
                        </AvatarFallback>
                    </Avatar>
                    <div class="space-y-1">
                        <h1 class="text-3xl font-bold tracking-tight text-foreground">
                            {{ user.full_name }}
                        </h1>
                        <div class="flex items-center gap-3 text-muted-foreground">
                            <div class="flex items-center gap-1">
                                <Mail class="h-4 w-4" />
                                {{ user.email }}
                            </div>
                            <span class="text-zinc-300 dark:text-zinc-700">•</span>
                            <Badge :variant="user.status === 'active' ? 'default' : 'secondary'">
                                {{ t('accounts.' + user.status) }}
                            </Badge>
                        </div>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <Button variant="outline" as-child v-if="!isEditing">
                        <Link href="/users">
                            <ArrowLeft class="mr-2 h-4 w-4" />
                            {{ t('common.back') }}
                        </Link>
                    </Button>
                    
                    <div v-if="canEdit" class="flex gap-2">
                        <Button v-if="!isEditing" @click="toggleEdit">
                           <Pencil class="mr-2 h-4 w-4" />
                           {{ t('common.edit') }}
                        </Button>
                        <template v-else>
                            <Button variant="ghost" @click="toggleEdit">
                                <X class="mr-2 h-4 w-4" />
                                {{ t('common.buttons.cancel') }}
                            </Button>
                            <Button @click="submit" :disabled="form.processing">
                                <Save class="mr-2 h-4 w-4" />
                                {{ t('common.buttons.save') }}
                            </Button>
                        </template>
                    </div>
                </div>
            </div>

            <!-- Tabs Navigation -->
            <Tabs default-value="profile" class="w-full space-y-6">
                <!-- Same list list as before -->
                 <TabsList class="bg-zinc-100 dark:bg-zinc-800/50 p-1 rounded-lg inline-flex">
                    <TabsTrigger value="profile" class="gap-2">
                        <UserIcon class="h-4 w-4" />
                        {{ t('accounts.profile') }}
                    </TabsTrigger>
                    <TabsTrigger value="sales" class="gap-2">
                        <TrendingUp class="h-4 w-4" />
                        {{ t('accounts.sales') }}
                    </TabsTrigger>
                    <TabsTrigger value="notifications" class="gap-2">
                        <Bell class="h-4 w-4" />
                        {{ t('accounts.notifications') }}
                    </TabsTrigger>
                    <TabsTrigger value="memberships" class="gap-2">
                        <Shield class="h-4 w-4" />
                        {{ t('accounts.memberships') }}
                    </TabsTrigger>
                    <TabsTrigger value="security" class="gap-2">
                        <Lock class="h-4 w-4" />
                        {{ t('accounts.security') }}
                    </TabsTrigger>
                </TabsList>

                <!-- Profile Tab -->
                <TabsContent value="profile" class="space-y-6">
                    <div class="grid gap-6 md:grid-cols-2">
                        <Card>
                            <CardHeader>
                                <CardTitle>{{ t('accounts.generalInfo') }}</CardTitle>
                                <CardDescription>{{ t('accounts.basicUserInformation') }}</CardDescription>
                            </CardHeader>
                            <CardContent class="grid gap-6">
                                <div class="grid grid-cols-2 gap-4">
                                    <div class="space-y-1">
                                        <Label>{{ t('accounts.firstName') }}</Label>
                                        <div v-if="!isEditing" class="font-medium">{{ user.first_name }}</div>
                                        <Input v-else v-model="form.first_name" />
                                        <div v-if="form.errors.first_name" class="text-xs text-red-500">{{ form.errors.first_name }}</div>
                                    </div>
                                    <div class="space-y-1">
                                        <Label>{{ t('accounts.lastName') }}</Label>
                                        <div v-if="!isEditing" class="font-medium">{{ user.last_name }}</div>
                                         <Input v-else v-model="form.last_name" />
                                         <div v-if="form.errors.last_name" class="text-xs text-red-500">{{ form.errors.last_name }}</div>
                                    </div>
                                    <div class="space-y-1">
                                        <Label>{{ t('accounts.email') }}</Label>
                                        <div v-if="!isEditing" class="font-medium">{{ user.email }}</div>
                                        <Input v-else v-model="form.email" type="email" />
                                        <div v-if="form.errors.email" class="text-xs text-red-500">{{ form.errors.email }}</div>
                                    </div>
                                    <div class="space-y-1">
                                        <Label>{{ t('accounts.locale') }}</Label>
                                        <div v-if="!isEditing" class="font-medium uppercase">{{ user.locale }}</div>
                                        <Select v-else v-model="form.locale">
                                            <SelectTrigger><SelectValue /></SelectTrigger>
                                            <SelectContent>
                                                <SelectItem v-for="loc in availableLocales" :key="loc" :value="loc">
                                                    {{ loc.toUpperCase() }}
                                                </SelectItem>
                                            </SelectContent>
                                        </Select>
                                    </div>
                                </div>
                            </CardContent>
                        </Card>
                        
                        <Card>
                            <CardHeader>
                                <CardTitle>{{ t('accounts.organization') }}</CardTitle>
                                <CardDescription>{{ t('accounts.roleAndPosition') }}</CardDescription>
                            </CardHeader>
                            <CardContent class="grid gap-6">
                                <div class="space-y-1">
                                    <Label>{{ t('accounts.position') }}</Label>
                                    <div v-if="!isEditing" class="flex items-center gap-2">
                                        <Briefcase class="h-4 w-4 text-muted-foreground" />
                                        <span class="font-medium">{{ user.position || '-' }}</span>
                                    </div>
                                    <Input v-else v-model="form.position" />
                                </div>
                                <div class="space-y-1">
                                    <Label>{{ t('accounts.department') }}</Label>
                                    <div v-if="!isEditing" class="font-medium">{{ user.department?.name || '-' }}</div>
                                     <Select v-else v-model="form.department_id">
                                        <SelectTrigger><SelectValue placeholder="Select Department" /></SelectTrigger>
                                        <SelectContent>
                                            <SelectItem v-for="dept in availableDepartments" :key="dept.id" :value="dept.id.toString()">
                                                {{ dept.name }}
                                            </SelectItem>
                                        </SelectContent>
                                    </Select>
                                </div>
                            </CardContent>
                        </Card>
                    </div>
                </TabsContent>

                <!-- Sales Tab -->
                <TabsContent value="sales" class="space-y-6">
                    <Card>
                        <CardHeader>
                            <CardTitle>{{ t('accounts.salesProfile') }}</CardTitle>
                            <CardDescription>{{ t('accounts.salesMetricsAndInfo') }}</CardDescription>
                        </CardHeader>
                        <CardContent>
                             <div class="flex items-center justify-between p-4 border rounded-lg bg-zinc-50 dark:bg-zinc-900/50">
                                <div class="flex items-center gap-4">
                                    <div class="h-10 w-10 rounded-full bg-blue-100 dark:bg-blue-900/20 flex items-center justify-center text-blue-600 dark:text-blue-400">
                                        <TrendingUp class="h-5 w-5" />
                                    </div>
                                    <div>
                                        <div class="font-medium">{{ t('accounts.salesRepresentative') }}</div>
                                        <div class="text-sm text-muted-foreground">
                                            {{ user.is_sales_representative ? t('common.yes') : t('common.no') }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                             <!-- If we want to make Sales Rep editable, it's done via ROLES, so we just inform user here -->
                             <div v-if="isEditing" class="mt-4 text-sm text-muted-foreground">
                                 {{ t('accounts.manageSalesRepStatusInRoles') }}
                             </div>
                            
                            <div class="mt-6 space-y-6">
                                <template v-if="!isEditing">


                                    <div class="space-y-3">
                                        <div class="flex items-center justify-between">
                                             <Label>{{ t('accounts.territories') }}</Label>
                                             <Badge variant="outline" class="ml-2">{{ user.territories?.length || 0 }} {{ t('accounts.assigned') }}</Badge>
                                        </div>
                                        
                                        <div v-if="user.territories && user.territories.length > 0" class="flex flex-wrap gap-2">
                                            <Badge v-for="t in user.territories" :key="t.id" variant="secondary" class="flex gap-1 items-center">
                                                <MapPin class="h-3 w-3 text-muted-foreground" />
                                                {{ t.name }}
                                            </Badge>
                                        </div>
                                        <div v-else class="text-sm text-muted-foreground italic">
                                            {{ t('accounts.noTerritoriesAssigned') }}
                                        </div>
                                    </div>
                                </template>

                                <template v-else>
                                    <InviteFormLeadsAccess
                                        v-model="leadsAccessData"
                                        :available-regions="availableRegions"
                                        :available-workspaces="availableWorkspaces"
                                        :selected-roles="form.roles"
                                        :selected-workspace-ids="form.workspace_ids"
                                        :errors="form.errors"
                                    />
                                </template>
                            </div>

                        </CardContent>
                    </Card>
                </TabsContent>

                <!-- Notifications Tab -->
                <TabsContent value="notifications" class="space-y-6">
                    <Card>
                        <CardHeader>
                            <CardTitle>{{ t('accounts.notifications') }}</CardTitle>
                            <CardDescription>{{ t('accounts.manageNotificationPreferences') }}</CardDescription>
                        </CardHeader>
                        <CardContent class="space-y-6">
                            <div class="flex items-center justify-between space-x-2">
                                <Label for="notifications" class="flex flex-col space-y-1">
                                    <span>{{ t('accounts.receiveEmailNotifications') }}</span>
                                    <span class="font-normal text-muted-foreground">{{ t('accounts.receiveEmailNotificationsDesc') }}</span>
                                </Label>
                                <Switch 
                                    id="notifications" 
                                    :checked="form.receive_notifications"
                                    @update:checked="(val: boolean) => form.receive_notifications = val"
                                    :disabled="!isEditing" 
                                />
                            </div>
                        </CardContent>
                    </Card>
                </TabsContent>

                <!-- Memberships Tab -->
                <TabsContent value="memberships" class="space-y-6">
                    <div class="grid gap-6 md:grid-cols-2">
                        <Card>
                            <CardHeader>
                                <CardTitle>{{ t('accounts.workspaces') }}</CardTitle>
                                <CardDescription>{{ t('accounts.assignedWorkspaces') }}</CardDescription>
                            </CardHeader>
                            <CardContent>
                                <div v-if="!isEditing">
                                    <div v-if="user.workspaces && user.workspaces.length > 0" class="flex flex-wrap gap-2">
                                        <Badge v-for="ws in user.workspaces" :key="ws.id" variant="outline" class="flex gap-2 items-center py-1 px-3">
                                            <Globe class="h-3 w-3" />
                                            <span class="font-bold text-muted-foreground border-r pr-2 mr-1">{{ ws.code }}</span>
                                            {{ ws.name }}
                                            <span class="text-xs text-muted-foreground ml-1">({{ ws.country.iso2 }})</span>
                                        </Badge>
                                    </div>
                                    <div v-else class="text-sm text-muted-foreground py-4 text-center">
                                        {{ t('accounts.noWorkspacesAssigned') }}
                                    </div>
                                </div>
                                <div v-else>
                                    <MultiSelect 
                                        v-model="form.workspace_ids" 
                                        :options="workspaceOptions" 
                                        placeholder="Select Workspaces" 
                                    />
                                </div>
                            </CardContent>
                        </Card>

                        <Card>
                            <CardHeader>
                                <CardTitle>{{ t('accounts.roles') }}</CardTitle>
                                <CardDescription>{{ t('accounts.assignedSystemRoles') }}</CardDescription>
                            </CardHeader>
                            <CardContent>
                                <div v-if="!isEditing">
                                    <div class="flex flex-wrap gap-2">
                                        <Badge v-for="role in user.roles" :key="role" variant="secondary" class="py-1 px-3">
                                            {{ formatRole(role) }}
                                        </Badge>
                                    </div>
                                </div>
                                <div v-else>
                                     <MultiSelect 
                                        v-model="form.roles" 
                                        :options="roleOptions" 
                                        placeholder="Select Roles" 
                                    />
                                </div>
                            </CardContent>
                        </Card>
                    </div>
                </TabsContent>

                <!-- Security Tab (Read Only for now mostly) -->
                <TabsContent value="security" class="space-y-6">
                    <Card>
                         <CardHeader>
                            <CardTitle>{{ t('accounts.accountActivity') }}</CardTitle>
                        </CardHeader>
                        <CardContent class="space-y-4">
                            <!-- Same activity fields -->
                             <div class="grid grid-cols-2 gap-4">
                                <div class="space-y-1">
                                    <Label class="text-muted-foreground">{{ t('accounts.lastLogin') }}</Label>
                                    <div class="flex items-center gap-2">
                                        <Clock class="h-4 w-4 text-muted-foreground" />
                                        <span>{{ user.last_login_at || t('common.never') }}</span>
                                    </div>
                                </div>
                                 <div class="space-y-1">
                                    <Label class="text-muted-foreground">{{ t('accounts.totalLogins') }}</Label>
                                    <div class="flex items-center gap-2">
                                        <Activity class="h-4 w-4 text-muted-foreground" />
                                        <span>{{ user.login_count }}</span>
                                    </div>
                                </div>
                             </div>
                        </CardContent>
                    </Card>

                    <!-- Password & Authentication -->
                    <Card>
                        <CardHeader>
                            <CardTitle>{{ t('accounts.passwordAndAuth') }}</CardTitle>
                            <CardDescription>{{ t('accounts.managePasswordSettings') }}</CardDescription>
                        </CardHeader>
                        <CardContent>
                            <div class="flex items-center justify-between p-4 border rounded-lg bg-zinc-50 dark:bg-zinc-900/50">
                                <div class="flex items-center gap-4">
                                    <div class="h-10 w-10 rounded-full bg-yellow-100 dark:bg-yellow-900/20 flex items-center justify-center text-yellow-600 dark:text-yellow-400">
                                        <Key class="h-5 w-5" />
                                    </div>
                                    <div>
                                        <div class="font-medium">{{ t('accounts.sendPasswordResetEmail') }}</div>
                                        <div class="text-sm text-muted-foreground">
                                            {{ t('accounts.sendPasswordResetEmailDesc') }}
                                        </div>
                                    </div>
                                </div>
                                <Button 
                                    variant="outline" 
                                    @click="router.post(`/users/${user.id}/password-reset`, {}, { preserveScroll: true })"
                                >
                                    {{ t('accounts.sendInvitation') }}
                                </Button>
                            </div>
                        </CardContent>
                    </Card>
                </TabsContent>
            </Tabs>
        </div>
    </AppLayout>
</template>
