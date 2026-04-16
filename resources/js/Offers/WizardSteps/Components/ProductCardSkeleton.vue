<script setup lang="ts">
import { Skeleton } from '@/shared/components/ui/skeleton';
</script>

<template>
    <div
        class="border rounded-2xl overflow-hidden bg-white/50 dark:bg-zinc-900/50 backdrop-blur-sm border-zinc-200 dark:border-white/5 shadow-sm">
        <!-- Image area -->
        <div class="h-48 bg-muted/50 relative">
            <Skeleton class="h-full w-full" />
            <!-- Badges overlay -->
            <div class="absolute bottom-2 left-2 right-2 space-y-1">
                <Skeleton class="h-4 w-3/4" />
                <Skeleton class="h-3 w-1/2" />
            </div>
        </div>

        <!-- Content area -->
        <div class="p-4 space-y-4">
            <div class="space-y-2">
                <Skeleton class="h-5 w-full" />
                <Skeleton class="h-3 w-2/3" />
            </div>

            <Skeleton class="h-8 w-1/3" />

            <!-- Attributes area -->
            <div class="space-y-2 pt-2 border-t border-border/30">
                <div class="flex justify-between items-center" v-for="i in 2" :key="i">
                    <Skeleton class="h-3 w-20" />
                    <Skeleton class="h-3 w-12" />
                </div>
            </div>

            <!-- Actions area -->
            <div class="flex items-center justify-between gap-3 pt-3 border-t border-border/50">
                <div class="flex items-center gap-2">
                    <Skeleton class="h-8 w-8 rounded-lg" />
                    <Skeleton class="h-8 w-12 rounded-lg" />
                    <Skeleton class="h-8 w-8 rounded-lg" />
                </div>
                <Skeleton class="h-8 w-20 rounded-lg" />
            </div>
        </div>
    </div>
</template>

