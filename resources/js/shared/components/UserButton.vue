<script setup lang="ts">
import { computed } from 'vue';
import { usePage, router } from '@inertiajs/vue3';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuTrigger,
} from '@/shared/components/ui/dropdown-menu';
import { Avatar, AvatarFallback } from '@/shared/components/ui/avatar';
import { LogOut, MapPin } from 'lucide-vue-next';
import { AppPageProps } from '@/types';
import { useSidebar } from '@/shared/components/ui/sidebar';

const page = usePage<AppPageProps>();
const { state } = useSidebar();

const handleLogout = () => {
    router.post('/logout');
};

const canAccessTerritories = computed(() => {
    const isSales = page.props.auth.user.roles?.some(role => role.name === 'Sales Representative');
    const isSuperAdmin = page.props.auth.user.roles?.some(role => role.name === 'Super Admin') || page.props.auth.can['*'];
    return isSales || isSuperAdmin || false;
});

const getInitials = (name: string) => {
    return name
        .split(' ')
        .map(n => n[0])
        .join('')
        .toUpperCase()
        .slice(0, 2);
};
</script>

<template>
    <DropdownMenu>
        <DropdownMenuTrigger
            class="flex w-full items-center gap-3 rounded-md border border-sidebar-border px-2 py-2 text-sm shadow-sm transition-colors hover:bg-sidebar-accent hover:text-sidebar-accent-foreground hover:border-sidebar-accent data-[state=open]:bg-sidebar-accent data-[state=open]:text-sidebar-accent-foreground data-[state=open]:border-sidebar-accent">
            <Avatar class="h-8 w-8">
                <AvatarFallback class="bg-primary text-primary-foreground">
                    {{ getInitials(page.props.auth.user.name) }}
                </AvatarFallback>
            </Avatar>
            <div v-if="state === 'expanded'" class="flex flex-col items-start">
                <span class="text-xs text-muted-foreground">Hello,</span>
                <span class="font-medium">{{ page.props.auth.user.name }}</span>
            </div>
        </DropdownMenuTrigger>
        <DropdownMenuContent class="w-56" align="end" side="top" :side-offset="8">
            <DropdownMenuItem v-if="canAccessTerritories" class="cursor-pointer"
                @click="router.get('/profile/territories')">
                <MapPin class="mr-2 h-4 w-4" />
                <span>Territory Settings</span>
            </DropdownMenuItem>
            <DropdownMenuItem class="cursor-pointer" @click="handleLogout">
                <LogOut class="mr-2 h-4 w-4" />
                <span>Logout</span>
            </DropdownMenuItem>
        </DropdownMenuContent>
    </DropdownMenu>
</template>

