<script setup lang="ts">
import { Skeleton } from '@/shared/components/ui/skeleton';
</script>

<template>
    <div class="space-y-6">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div class="space-y-2">
                <Skeleton class="h-8 w-48" />
                <Skeleton class="h-4 w-72" />
            </div>
        </div>

        <Skeleton class="h-12 w-full" />

        <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
            <div v-for="i in 6" :key="i" class="border rounded-xl p-4 space-y-4">
                <div class="flex flex-col items-center space-y-3">
                    <Skeleton class="h-20 w-20 rounded-full" />
                    <Skeleton class="h-6 w-32" />
                    <Skeleton class="h-4 w-24" />
                    <div class="w-full space-y-2">
                        <Skeleton class="h-4 w-full" />
                        <Skeleton class="h-4 w-full" />
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

