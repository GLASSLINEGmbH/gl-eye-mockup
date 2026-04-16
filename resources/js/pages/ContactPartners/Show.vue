<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3'
import AppLayout from '@/layouts/AppLayout.vue'
import { Button } from '@/shared/components/ui/button'
import { EditIcon, TrashIcon } from 'lucide-vue-next'
import type { ContactPartner } from '@/ContactPartners/Types'

interface Props {
  contactPartner: ContactPartner
  canEdit: boolean
  canManage: boolean
}

const props = defineProps<Props>()

const handleDelete = () => {
  if (confirm('Are you sure you want to delete this contact partner?')) {
    router.delete(`/contact-partners/${props.contactPartner.id}`)
  }
}
</script>

<template>
  <Head :title="`Contact Partner: ${contactPartner.name}`" />

  <AppLayout>
    <div class="flex h-full flex-1 flex-col gap-4 rounded-xl">
      <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold">{{ contactPartner.displayName }}</h1>
        <div class="flex gap-2">
          <Button
            v-if="canEdit"
            variant="outline"
            @click="router.visit(`/contact-partners/${contactPartner.id}/edit`)"
          >
            <EditIcon class="mr-2 h-4 w-4" />
            Edit
          </Button>
          <Button
            v-if="canManage"
            variant="destructive"
            @click="handleDelete"
          >
            <TrashIcon class="mr-2 h-4 w-4" />
            Delete
          </Button>
        </div>
      </div>

      <div class="rounded-lg border bg-card p-6">
        <div class="grid gap-4 md:grid-cols-2">
          <div>
            <label class="text-sm font-medium text-muted-foreground">Name</label>
            <p class="text-lg">{{ contactPartner.name }}</p>
          </div>
          <div v-if="contactPartner.title">
            <label class="text-sm font-medium text-muted-foreground">Title</label>
            <p class="text-lg">{{ contactPartner.title }}</p>
          </div>
          <div v-if="contactPartner.email">
            <label class="text-sm font-medium text-muted-foreground">Email</label>
            <p class="text-lg">
              <a :href="`mailto:${contactPartner.email}`" class="text-primary hover:underline">
                {{ contactPartner.email }}
              </a>
            </p>
          </div>
          <div v-if="contactPartner.phone">
            <label class="text-sm font-medium text-muted-foreground">Phone</label>
            <p class="text-lg">
              <a :href="`tel:${contactPartner.phone}`" class="text-primary hover:underline">
                {{ contactPartner.phone }}
              </a>
            </p>
          </div>
          <div v-if="contactPartner.fax">
            <label class="text-sm font-medium text-muted-foreground">Fax</label>
            <p class="text-lg">{{ contactPartner.fax }}</p>
          </div>
          <div v-if="contactPartner.imageUrl">
            <label class="text-sm font-medium text-muted-foreground">Image</label>
            <img :src="contactPartner.imageUrl" :alt="contactPartner.name" class="mt-2 h-32 w-32 rounded-lg object-cover" />
          </div>
        </div>
      </div>
    </div>
  </AppLayout>
</template>



