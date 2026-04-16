<script setup lang="ts">
import { ref } from 'vue'
import { Head, router, useForm } from '@inertiajs/vue3'
import AppLayout from '@/layouts/AppLayout.vue'
import { Button } from '@/shared/components/ui/button'

const form = useForm({
  name: '',
  title: '',
  phone: '',
  email: '',
  fax: '',
  image_path: '',
  image: null as File | null,
  user_id: null as number | null,
})

const submit = () => {
  form.post('/contact-partners', {
    forceFormData: true,
    preserveScroll: true,
    onSuccess: () => {
      router.visit('/contact-partners')
    },
  })
}
</script>

<template>
  <Head title="Create Contact Partner" />

  <AppLayout>
    <div class="flex h-full flex-1 flex-col gap-4 rounded-xl">
      <h1 class="text-2xl font-bold">Create Contact Partner</h1>

      <form @submit.prevent="submit" class="rounded-lg border bg-card p-6">
        <div class="grid gap-4 md:grid-cols-2">
          <div>
            <label class="block text-sm font-medium mb-1">Name *</label>
            <input
              v-model="form.name"
              type="text"
              required
              class="w-full rounded-md border px-3 py-2"
              :class="{ 'border-red-500': form.errors.name }"
            />
            <p v-if="form.errors.name" class="mt-1 text-sm text-red-500">{{ form.errors.name }}</p>
          </div>

          <div>
            <label class="block text-sm font-medium mb-1">Title</label>
            <input
              v-model="form.title"
              type="text"
              class="w-full rounded-md border px-3 py-2"
            />
          </div>

          <div>
            <label class="block text-sm font-medium mb-1">Email</label>
            <input
              v-model="form.email"
              type="email"
              class="w-full rounded-md border px-3 py-2"
              :class="{ 'border-red-500': form.errors.email }"
            />
            <p v-if="form.errors.email" class="mt-1 text-sm text-red-500">{{ form.errors.email }}</p>
          </div>

          <div>
            <label class="block text-sm font-medium mb-1">Phone</label>
            <input
              v-model="form.phone"
              type="tel"
              class="w-full rounded-md border px-3 py-2"
            />
          </div>

          <div>
            <label class="block text-sm font-medium mb-1">Fax</label>
            <input
              v-model="form.fax"
              type="tel"
              class="w-full rounded-md border px-3 py-2"
            />
          </div>

          <div>
            <label class="block text-sm font-medium mb-1">Image (Upload)</label>
            <div class="flex items-center gap-4">
               <input
                type="file"
                ref="fileInput"
                accept="image/*"
                @input="(e) => form.image = (e.target as HTMLInputElement).files?.[0] || null"
                class="w-full text-sm text-slate-500
                  file:mr-4 file:py-2 file:px-4
                  file:rounded-full file:border-0
                  file:text-sm file:font-semibold
                  file:bg-violet-50 file:text-violet-700
                  hover:file:bg-violet-100"
              />
            </div>
             <p v-if="form.errors.image" class="mt-1 text-sm text-red-500">{{ form.errors.image }}</p>
          </div>

        </div>

        <div class="mt-6 flex gap-2">
          <Button type="submit" :disabled="form.processing">
            {{ form.processing ? 'Creating...' : 'Create Contact Partner' }}
          </Button>
          <Button type="button" variant="outline" @click="router.visit('/contact-partners')">
            Cancel
          </Button>
        </div>
      </form>
    </div>
  </AppLayout>
</template>



