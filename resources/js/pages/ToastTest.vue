<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3'
import { useToast } from '@/shared/composables/useToast'
import AppSidebarLayout from '@/layouts/AppSidebarLayout.vue'
import { Button } from '@/shared/components/ui/button'
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/shared/components/ui/card'
import { Separator } from '@/shared/components/ui/separator'

const toast = useToast()

// Programmatic toast examples
const showSuccess = () => {
    toast.success('Success! Operation completed.')
}

const showError = () => {
    toast.error('Error! Something went wrong.')
}

const showWarning = () => {
    toast.warning('Warning! Please review this.')
}

const showInfo = () => {
    toast.info('Info: Did you know?')
}

const showWithDescription = () => {
    toast.success('Profile updated', {
        description: 'Your changes have been saved successfully',
        duration: 6000,
    })
}

const showWithAction = () => {
    toast.success('Email sent', {
        description: 'Your message was delivered',
        action: {
            label: 'View',
            onClick: () => toast.info('Action clicked!'),
        },
    })
}

const showPromise = () => {
    const promise = new Promise((resolve) => {
        setTimeout(() => resolve({ name: 'Test User' }), 2000)
    })

    toast.promise(promise, {
        loading: 'Saving user...',
        success: 'User saved successfully!',
        error: 'Failed to save user',
    })
}

const showMultiple = () => {
    toast.success('First notification')
    setTimeout(() => toast.info('Second notification'), 500)
    setTimeout(() => toast.warning('Third notification'), 1000)
}
</script>

<template>

    <Head title="Toast System Test" />

    <AppSidebarLayout>
        <div class="container mx-auto p-6 space-y-8">
            <div>
                <h1 class="text-3xl font-bold">Toast Notification System Test</h1>
                <p class="text-muted-foreground mt-2">
                    Test the toast notification system with programmatic calls and backend flash messages.
                </p>
            </div>

            <div class="grid gap-6 md:grid-cols-2">
                <!-- Programmatic Toasts -->
                <Card>
                    <CardHeader>
                        <CardTitle>Programmatic Toasts</CardTitle>
                        <CardDescription>
                            Test toasts triggered directly from Vue components
                        </CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-3">
                        <div class="grid grid-cols-2 gap-2">
                            <Button @click="showSuccess" variant="default">
                                Success Toast
                            </Button>
                            <Button @click="showError" variant="destructive">
                                Error Toast
                            </Button>
                            <Button @click="showWarning" variant="outline">
                                Warning Toast
                            </Button>
                            <Button @click="showInfo" variant="secondary">
                                Info Toast
                            </Button>
                        </div>

                        <Separator />

                        <div class="space-y-2">
                            <Button @click="showWithDescription" variant="outline" class="w-full">
                                With Description
                            </Button>
                            <Button @click="showWithAction" variant="outline" class="w-full">
                                With Action Button
                            </Button>
                            <Button @click="showPromise" variant="outline" class="w-full">
                                Promise Toast (Loading)
                            </Button>
                            <Button @click="showMultiple" variant="outline" class="w-full">
                                Multiple Toasts
                            </Button>
                        </div>
                    </CardContent>
                </Card>

                <!-- Backend Flash Messages -->
                <Card>
                    <CardHeader>
                        <CardTitle>Backend Flash Messages</CardTitle>
                        <CardDescription>
                            Test toasts from Laravel controller redirects
                        </CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-3">
                        <div class="grid grid-cols-2 gap-2">
                            <Link :href="'/toast-test/success'" method="post" as="button"
                                class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 [&_svg]:pointer-events-none [&_svg]:size-4 [&_svg]:shrink-0 bg-primary text-primary-foreground hover:bg-primary/90 h-10 px-4 py-2">
                                Success
                            </Link>
                            <Link :href="'/toast-test/error'" method="post" as="button"
                                class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 [&_svg]:pointer-events-none [&_svg]:size-4 [&_svg]:shrink-0 bg-destructive text-destructive-foreground hover:bg-destructive/90 h-10 px-4 py-2">
                                Error
                            </Link>
                            <Link :href="'/toast-test/warning'" method="post" as="button"
                                class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 [&_svg]:pointer-events-none [&_svg]:size-4 [&_svg]:shrink-0 border border-input bg-background hover:bg-accent hover:text-accent-foreground h-10 px-4 py-2">
                                Warning
                            </Link>
                            <Link :href="'/toast-test/info'" method="post" as="button"
                                class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 [&_svg]:pointer-events-none [&_svg]:size-4 [&_svg]:shrink-0 bg-secondary text-secondary-foreground hover:bg-secondary/80 h-10 px-4 py-2">
                                Info
                            </Link>
                        </div>

                        <Separator />

                        <Link :href="'/toast-test/multiple'" method="post" as="button"
                            class="w-full inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 [&_svg]:pointer-events-none [&_svg]:size-4 [&_svg]:shrink-0 border border-input bg-background hover:bg-accent hover:text-accent-foreground h-10 px-4 py-2">
                            Multiple Flash Messages
                        </Link>
                    </CardContent>
                </Card>
            </div>

            <!-- API Reference -->
            <Card>
                <CardHeader>
                    <CardTitle>Quick API Reference</CardTitle>
                </CardHeader>
                <CardContent>
                    <div class="space-y-4 text-sm">
                        <div>
                            <h4 class="font-semibold mb-1">Frontend (Vue)</h4>
                            <pre class="bg-muted p-3 rounded-md overflow-x-auto"><code>import { useToast } from '@/shared/composables/useToast'

const toast = useToast()
toast.success('Message')
toast.error('Message')
toast.warning('Message')
toast.info('Message')</code></pre>
                        </div>
                        <div>
                            <h4 class="font-semibold mb-1">Backend (Laravel)</h4>
                            <pre class="bg-muted p-3 rounded-md overflow-x-auto"><code>return redirect()->route('home')
    ->with('success', 'User created!')
    ->with('error', 'Failed to save')
    ->with('warning', 'Data incomplete')
    ->with('info', 'Trial ends soon')</code></pre>
                        </div>
                    </div>
                </CardContent>
            </Card>
        </div>
    </AppSidebarLayout>
</template>

