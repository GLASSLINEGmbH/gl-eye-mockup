<script setup lang="ts">
import { ref, watch } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';
import AppLayout from '@/layouts/AppLayout.vue';
import { useContactPartnersTable } from '@/ContactPartners/Composables/useContactPartnersTable';
import type { ContactPartner } from '@/ContactPartners/Types';
import {
    ContactPartnersTable,
    ContactPartnersCardGrid,
    ContactPartnersHeader,
    ContactPartnersFilters,
    ContactPartnersPagination,
    CreateContactPartnerDialog,
    EditContactPartnerDialog,
    ViewContactPartnerDialog,
    DeleteContactPartnerDialog,
} from '@/ContactPartners/Components';

const { t } = useI18n();

interface Props {
    contactPartners: {
        data: ContactPartner[];
        current_page: number;
        last_page: number;
        per_page: number;
        total: number;
        from: number;
        to: number;
    };
    filters: {
        search: string;
        per_page: number;
        sort_by: string;
        sort_direction: 'asc' | 'desc';
    };
    can: {
        create: boolean;
        manage: boolean;
        update?: boolean;
        delete?: boolean;
    };
}

const props = defineProps<Props>();

const {
    localFilters,
    sorting,
    loading,
    meta,
    partners,
    canGoPrev,
    canGoNext,
    handleSort,
    goToPrev,
    goToNext,
} = useContactPartnersTable(props);

// View preference
const STORAGE_KEY = 'contact-partners-view';
const storedView = localStorage.getItem(STORAGE_KEY) as 'table' | 'cards' | null;
const view = ref<'table' | 'cards'>(storedView || 'table');

watch(view, (newView) => {
    localStorage.setItem(STORAGE_KEY, newView);
});

// Breadcrumbs
const breadcrumbs = [
    { title: t('common.home'), href: '/dashboard' },
    { title: t('contactPartners.title') || 'Contact Partners', href: '/contact-partners' },
];

// Create partner dialog
const createPartnerDialogOpen = ref(false);
const isCreatingPartner = ref(false);
const createErrors = ref<Record<string, string>>({});

const onCreatePartner = (data: {
    formData: FormData | Record<string, string | null>;
    imageFile: File | null;
}) => {
    isCreatingPartner.value = true;
    createErrors.value = {};

    const routerOptions = {
        preserveState: true,
        preserveScroll: true,
        onSuccess: () => {
            createPartnerDialogOpen.value = false;
            createErrors.value = {};
            // Reload only the contactPartners and filters props
            router.reload({ only: ['contactPartners', 'filters'] });
        },
        onError: (errors: any) => {
            createErrors.value = errors as Record<string, string>;
        },
        onFinish: () => {
            isCreatingPartner.value = false;
        },
    };

    const route = '/contact-partners';

    if (data.formData instanceof FormData) {
        router.post(route, data.formData, {
            ...routerOptions,
            forceFormData: true,
        });
    } else {
        router.post(route, data.formData, routerOptions);
    }
};

// Edit partner dialog
const editPartnerDialogOpen = ref(false);
const viewPartnerDialogOpen = ref(false);
const isUpdatingPartner = ref(false);
const selectedPartner = ref<ContactPartner | null>(null);
const editErrors = ref<Record<string, string>>({});

const handlePartnerClick = (partner: ContactPartner) => {
    selectedPartner.value = partner;
    createPartnerDialogOpen.value = false;
    viewPartnerDialogOpen.value = false;
    editPartnerDialogOpen.value = true;
};

const handlePartnerView = (partner: ContactPartner) => {
    selectedPartner.value = partner;
    createPartnerDialogOpen.value = false;
    editPartnerDialogOpen.value = false;
    viewPartnerDialogOpen.value = true;
};

const onUpdatePartner = (data: {
    formData: FormData | Record<string, string | null>;
    imageFile: File | null;
}) => {
    if (!selectedPartner.value) {
        return;
    }

    isUpdatingPartner.value = true;
    editErrors.value = {};

    const routerOptions = {
        preserveState: true,
        preserveScroll: true,
        onSuccess: () => {
            editPartnerDialogOpen.value = false;
            editErrors.value = {};
            selectedPartner.value = null;
            router.reload({ only: ['contactPartners'] });
        },
        onError: (errors: any) => {
            editErrors.value = errors as Record<string, string>;
        },
        onFinish: () => {
            isUpdatingPartner.value = false;
        },
    };

    const route = `/contact-partners/${selectedPartner.value.id}`;

    if (data.formData instanceof FormData) {
        data.formData.append('_method', 'PUT');
        router.post(route, data.formData, {
            ...routerOptions,
            forceFormData: true,
        });
    } else {
        router.put(route, data.formData, routerOptions);
    }
};

// Delete partner
const deletingPartnerId = ref<number | null>(null);
const deleteDialogOpen = ref(false);
const partnerToDelete = ref<ContactPartner | null>(null);

const handleDeletePartner = (partner: ContactPartner) => {
    partnerToDelete.value = partner;
    deleteDialogOpen.value = true;
};

const onDeletePartner = () => {
    if (!partnerToDelete.value) {
        return;
    }

    deletingPartnerId.value = partnerToDelete.value.id;

    router.delete(`/contact-partners/${partnerToDelete.value.id}`, {
        preserveState: true,
        preserveScroll: true,
        onSuccess: () => {
            deleteDialogOpen.value = false;
            partnerToDelete.value = null;
            deletingPartnerId.value = null;
            router.reload({ only: ['contactPartners', 'filters'] });
        },
        onError: () => {
            deletingPartnerId.value = null;
        },
    });
};
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">

        <Head :title="t('contactPartners.title') || 'Contact Partners'" />

        <div class="flex h-full flex-1 flex-col gap-8 p-8 w-full min-w-0 max-w-full overflow-hidden">
            <ContactPartnersHeader :total="meta.total" :can-create="props.can?.create ?? false"
                @create-click="createPartnerDialogOpen = true" />

            <ContactPartnersFilters v-model:search="localFilters.search" v-model:per-page="localFilters.perPage"
                v-model:view="view" />

            <div class="flex-1 min-h-0 min-w-0 overflow-hidden flex flex-col">
                <ContactPartnersTable v-if="view === 'table'" :partners="partners" :loading="loading"
                    :sort-by="sorting.field" :sort-direction="sorting.direction" :deleting-id="deletingPartnerId"
                    :can-update="props.can?.update ?? false" :can-delete="props.can?.delete ?? false"
                    @sort-change="handleSort" @edit="handlePartnerClick" @view="handlePartnerView"
                    @delete="handleDeletePartner" />
                <ContactPartnersCardGrid v-else :partners="partners" :loading="loading" :deleting-id="deletingPartnerId"
                    :can-update="props.can?.update ?? false" :can-delete="props.can?.delete ?? false"
                    @edit="handlePartnerClick" @view="handlePartnerView" @delete="handleDeletePartner" />
            </div>

            <ContactPartnersPagination :page="meta.page" :total-pages="meta.total_pages" :from="meta.from" :to="meta.to"
                :total="meta.total" :can-go-prev="canGoPrev" :can-go-next="canGoNext" @prev="goToPrev"
                @next="goToNext" />

            <CreateContactPartnerDialog v-model:open="createPartnerDialogOpen" :processing="isCreatingPartner"
                :errors="createErrors" @submit="onCreatePartner" />

            <EditContactPartnerDialog v-model:open="editPartnerDialogOpen" :partner="selectedPartner"
                :processing="isUpdatingPartner" :errors="editErrors" @submit="onUpdatePartner" />

            <ViewContactPartnerDialog v-model:open="viewPartnerDialogOpen" :partner="selectedPartner" />

            <DeleteContactPartnerDialog v-model:open="deleteDialogOpen" :partner="partnerToDelete"
                :processing="deletingPartnerId !== null" @confirm="onDeletePartner" />
        </div>
    </AppLayout>
</template>
