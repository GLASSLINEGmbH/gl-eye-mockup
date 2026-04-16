<script setup lang="ts">
import { Head } from '@inertiajs/vue3'
import AppSidebarLayout from '@/layouts/AppSidebarLayout.vue'
import { Button } from '@/shared/components/ui/button'
import { onMounted } from 'vue'

// Direct import test
import { toast } from 'vue-sonner'
import { useToast } from '@/shared/composables/useToast'

const toastComposable = useToast()

onMounted(() => {
    console.log('🔍 Debug - Component mounted')
    console.log('🔍 Direct toast import:', toast)
    console.log('🔍 useToast composable:', toastComposable)
})

const testDirectToast = () => {
    console.log('🔍 Testing direct toast call...')
    toast('Direct toast test!')
    toast.success('Direct success toast!')
}

const testComposableToast = () => {
    console.log('🔍 Testing composable toast call...')
    toastComposable.success('Composable success toast!')
}
</script>

<template>

    <Head title="Toast Debug" />

    <AppSidebarLayout>
        <div class="container mx-auto p-6 space-y-8">
            <div>
                <h1 class="text-3xl font-bold">Toast Debug Test</h1>
                <p class="text-muted-foreground mt-2">
                    Open browser console (F12) and watch for debug messages
                </p>
            </div>

            <div class="space-y-4">
                <Button @click="testDirectToast" variant="default">
                    Test Direct Toast Import
                </Button>

                <Button @click="testComposableToast" variant="secondary">
                    Test Composable Toast
                </Button>
            </div>

            <div class="bg-muted p-4 rounded-md">
                <h3 class="font-semibold mb-2">Instructions:</h3>
                <ol class="list-decimal list-inside space-y-1 text-sm">
                    <li>Open browser console (F12)</li>
                    <li>Click the buttons above</li>
                    <li>Check console for debug messages</li>
                    <li>Check if toasts appear in bottom-right corner</li>
                </ol>
            </div>
        </div>
    </AppSidebarLayout>
</template>

