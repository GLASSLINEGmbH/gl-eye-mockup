<script setup lang="ts">
/**
 * Simple 2-column layout component for catalog
 * Props control the sizing via CSS variables
 */
const props = withDefaults(
    defineProps<{
        gap?: string;
        layoutHeight?: string;
        sidebarHeight?: string;
        contentHeight?: string;
        sidebarMinWidth?: string;
    }>(),
    {
        gap: '0.5rem',
        layoutHeight: 'auto',
        sidebarHeight: '100%',
        contentHeight: '100%',
        sidebarMinWidth: '18rem',
    },
);
</script>

<template>
    <div class="catalog-layout" :style="{
        '--gap': gap,
        '--layout-height': layoutHeight,
        '--sidebar-height': sidebarHeight,
        '--content-height': contentHeight,
        '--sidebar-min-width': sidebarMinWidth,
    }">
        <aside class="catalog-sidebar">
            <slot name="sidebar" />
        </aside>
        <section class="catalog-content">
            <slot />
        </section>
    </div>
</template>

<style scoped>
.catalog-layout {
    display: flex;
    flex-wrap: nowrap;
    gap: var(--gap);
    align-items: stretch;
    min-height: 0;
    height: var(--layout-height);
    padding: 1rem 0;
    box-sizing: border-box;
    overflow: hidden;
}

.catalog-sidebar,
.catalog-content {
    min-height: 0;
    display: flex;
    flex-direction: column;
    height: 100%;
}

.catalog-sidebar {
    flex: 0 0 auto;
    height: var(--sidebar-height);
    max-height: var(--sidebar-height);
    min-width: var(--sidebar-min-width);
    border-right: 1px solid hsl(var(--border));
}

.catalog-content {
    flex: 1 1 auto;
    min-width: 0;
    height: var(--content-height);
    max-height: var(--content-height);
    overflow: hidden;
    margin-right: 0.875rem;
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
}
</style>

