<template>
    <div v-if="loading" class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
        <Card v-for="i in 6" :key="i"
            class="animate-pulse bg-white/50 dark:bg-zinc-900/50 backdrop-blur-xl border-zinc-200 dark:border-white/10">
            <CardContent class="pt-6">
                <div class="space-y-4">
                    <div class="h-6 bg-muted rounded"></div>
                    <div class="h-4 bg-muted rounded w-2/3"></div>
                    <div class="space-y-2">
                        <div class="h-3 bg-muted rounded"></div>
                        <div class="h-3 bg-muted rounded w-1/2"></div>
                    </div>
                </div>
            </CardContent>
        </Card>
    </div>

    <div v-else-if="customers.length === 0" class="flex flex-col items-center justify-center py-16">
        <div class="flex h-20 w-20 items-center justify-center rounded-full bg-muted">
            <Users class="h-10 w-10 text-muted-foreground" />
        </div>
        <h3 class="mt-6 text-lg font-semibold">{{ t('customers.empty.noCustomersFound') }}</h3>
        <p class="mt-2 text-sm text-muted-foreground">
            {{ t('customers.empty.getStarted') }}
        </p>
    </div>

    <div v-else class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
        <CustomerCard v-for="customer in customers" :key="customer.id" :customer="customer" @click="handleCustomerClick"
            @edit="handleEdit" @delete="handleDelete" @create-visit="$emit('create-visit', $event)" @toggle-status="$emit('toggle-status', $event)" />
    </div>
</template>

<script setup lang="ts">
import { useI18n } from 'vue-i18n';
import { Card, CardContent } from '@/shared/components/ui/card';
import { Users } from 'lucide-vue-next';
import CustomerCard from './CustomerCard.vue';
import { router } from '@inertiajs/vue3';
import { show, edit } from '@/actions/Src/Presentation/CustomersManagement/Controllers/CustomerController';
import type { Customer } from '../Types';

const { t } = useI18n();

defineProps<{
    customers: Customer[];
    loading?: boolean;
}>();

const emit = defineEmits<{
    (e: 'delete', customer: Customer): void;
    (e: 'create-visit', customer: Customer): void;
    (e: 'toggle-status', customer: Customer): void;
}>();

const handleCustomerClick = (customer: Customer) => {
    router.visit(show(customer.id).url);
};

const handleEdit = (customer: Customer) => {
    router.visit(edit(customer.id).url);
};

const handleDelete = (customer: Customer) => {
    emit('delete', customer);
};
</script>

