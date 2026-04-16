import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import { destroy as destroyCustomer } from '@/actions/Src/Presentation/CustomersManagement/Controllers/CustomerController';

export function useCustomers() {
    const deleteDialogOpen = ref(false);
    const customerToDelete = ref<{ id: number; name: string } | null>(null);

    const openDeleteDialog = (id: number, name: string) => {
        customerToDelete.value = { id, name };
        deleteDialogOpen.value = true;
    };

    const confirmDelete = () => {
        if (!customerToDelete.value) return;

        router.delete(destroyCustomer(customerToDelete.value.id).url, {
            preserveScroll: true,
            onSuccess: () => {
                customerToDelete.value = null;
            },
        });
    };

    return {
        deleteDialogOpen,
        customerToDelete,
        openDeleteDialog,
        confirmDelete,
    };
}

