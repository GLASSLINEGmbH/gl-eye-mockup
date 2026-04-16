<script setup lang="ts">
import { computed, watch } from 'vue'
import { useI18n } from 'vue-i18n'
import {
    Card,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from '@/shared/components/ui/card'
import { Badge } from '@/shared/components/ui/badge'
import { MapPin } from 'lucide-vue-next'

const { t } = useI18n()

const SALES_ROLES = ['Sales Representative', 'External Sales Representative', 'Sales Team Leader']

interface Region {
    id: number
    name: string
    country_id: number
}

interface Workspace {
    id: number
    name: string
    code: string
    country_id: number
    country: {
        name: string
        iso2: string
    }
}

interface Props {
    modelValue: {
        accessToLeads: boolean
        territoryIds: number[]
    }
    availableRegions: Region[]
    availableWorkspaces: Workspace[]
    selectedRoles: string[]
    selectedWorkspaceIds: number[]
    errors?: Record<string, string>
}

const props = defineProps<Props>()
const emit = defineEmits(['update:modelValue'])

/** True when user has at least one sales role selected */
const isSalesRole = computed(() =>
    props.selectedRoles.some(role => SALES_ROLES.includes(role))
)

/** Country IDs from selected workspaces */
const selectedCountryIds = computed(() => {
    const ids = new Set<number>()
    for (const wsId of props.selectedWorkspaceIds) {
        const ws = props.availableWorkspaces.find(w => w.id === wsId)
        if (ws) ids.add(ws.country_id)
    }
    return ids
})

/** Workspace lookup by country_id for display info */
const workspaceByCountryId = computed(() => {
    const map = new Map<number, Workspace>()
    for (const ws of props.availableWorkspaces) {
        map.set(ws.country_id, ws)
    }
    return map
})

interface RegionGroup {
    countryId: number
    countryName: string
    countryCode: string
    regions: Region[]
}

/** Regions filtered by selected workspaces, grouped by country */
const filteredRegionsByCountry = computed<RegionGroup[]>(() => {
    if (!isSalesRole.value || props.selectedWorkspaceIds.length === 0) return []

    const grouped = new Map<number, RegionGroup>()

    for (const region of props.availableRegions) {
        if (!selectedCountryIds.value.has(region.country_id)) continue

        if (!grouped.has(region.country_id)) {
            const ws = workspaceByCountryId.value.get(region.country_id)
            grouped.set(region.country_id, {
                countryId: region.country_id,
                countryName: ws?.country.name || ws?.name || '',
                countryCode: ws?.country.iso2 || '',
                regions: [],
            })
        }
        grouped.get(region.country_id)!.regions.push(region)
    }

    return Array.from(grouped.values()).sort((a, b) => a.countryName.localeCompare(b.countryName))
})

const toggleRegion = (regionId: number) => {
    const current = [...props.modelValue.territoryIds]
    const index = current.indexOf(regionId)

    if (index === -1) {
        current.push(regionId)
    } else {
        current.splice(index, 1)
    }

    emit('update:modelValue', {
        ...props.modelValue,
        territoryIds: current,
    })
}

const toggleAllRegionsForCountry = (countryId: number) => {
    const countryRegionIds = props.availableRegions
        .filter(r => r.country_id === countryId)
        .map(r => r.id)
    const allSelected = countryRegionIds.every(id => props.modelValue.territoryIds.includes(id))

    let current = [...props.modelValue.territoryIds]

    if (allSelected) {
        current = current.filter(id => !countryRegionIds.includes(id))
    } else {
        const missing = countryRegionIds.filter(id => !current.includes(id))
        current.push(...missing)
    }

    emit('update:modelValue', {
        ...props.modelValue,
        territoryIds: current,
    })
}

const getCountrySelectionState = (countryId: number): 'all' | 'partial' | 'none' => {
    const countryRegions = props.availableRegions.filter(r => r.country_id === countryId)
    if (countryRegions.length === 0) return 'none'

    const selectedCount = countryRegions.filter(r => props.modelValue.territoryIds.includes(r.id)).length
    if (selectedCount === countryRegions.length) return 'all'
    if (selectedCount > 0) return 'partial'
    return 'none'
}

/** Clean up territory IDs when workspaces are deselected */
watch(
    () => [...props.selectedWorkspaceIds],
    () => {
        const allowedRegionIds = new Set(
            filteredRegionsByCountry.value.flatMap(g => g.regions.map(r => r.id))
        )
        const cleaned = props.modelValue.territoryIds.filter(id => allowedRegionIds.has(id))
        if (cleaned.length !== props.modelValue.territoryIds.length) {
            emit('update:modelValue', {
                ...props.modelValue,
                territoryIds: cleaned,
            })
        }
    },
    { deep: true }
)

const selectedTerritoryCount = computed(() => props.modelValue.territoryIds.length)
</script>

<template>
    <!-- Only render when a sales role is selected and workspaces are chosen -->
    <Card
        v-if="isSalesRole && selectedWorkspaceIds.length > 0"
        class="border-zinc-200/50 dark:border-white/5 bg-white/50 dark:bg-zinc-900/50 backdrop-blur-xl shadow-sm"
    >
        <CardHeader>
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-violet-100 dark:bg-violet-900/20 text-violet-600 dark:text-violet-400">
                    <MapPin class="h-5 w-5" />
                </div>
                <div class="flex-1">
                    <CardTitle class="text-base font-medium text-zinc-900 dark:text-white">
                        {{ t('accounts.leadsAndTerritories') }}
                    </CardTitle>
                    <CardDescription class="text-zinc-500 dark:text-zinc-400">
                        {{ t('accounts.manageAccess') }}
                    </CardDescription>
                </div>
                <Badge
                    variant="outline"
                    class="rounded-full text-xs font-medium border-zinc-200 dark:border-white/10 text-zinc-600 dark:text-zinc-400"
                >
                    {{ selectedTerritoryCount }} {{ t('accounts.assigned') }}
                </Badge>
            </div>
        </CardHeader>

        <CardContent class="space-y-4">
            <!-- Regions grouped by country -->
            <div v-for="group in filteredRegionsByCountry" :key="group.countryId" class="space-y-2">
                <!-- Multi-region country (e.g., Germany) — country header + sub-region toggles -->
                <template v-if="group.regions.length > 1">
                    <div
                        class="flex items-center gap-2 cursor-pointer select-none rounded-lg border p-3 transition-all"
                        :class="[
                            getCountrySelectionState(group.countryId) === 'all'
                                ? 'border-violet-500 bg-violet-50 dark:bg-violet-900/10'
                                : getCountrySelectionState(group.countryId) === 'partial'
                                    ? 'border-violet-300 bg-violet-50/50 dark:bg-violet-900/5'
                                    : 'border-zinc-200 dark:border-white/10 hover:border-zinc-300 dark:hover:border-white/20',
                        ]"
                        @click="toggleAllRegionsForCountry(group.countryId)"
                    >
                        <div
                            class="flex h-5 w-5 items-center justify-center rounded border"
                            :class="[
                                getCountrySelectionState(group.countryId) === 'all'
                                    ? 'border-violet-600 bg-violet-600 text-white'
                                    : getCountrySelectionState(group.countryId) === 'partial'
                                        ? 'border-violet-600 bg-white text-violet-600'
                                        : 'border-zinc-300 bg-white dark:border-zinc-600 dark:bg-zinc-900',
                            ]"
                        >
                            <svg
                                v-if="getCountrySelectionState(group.countryId) === 'all'"
                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"
                                class="h-3.5 w-3.5"
                            >
                                <polyline points="20 6 9 17 4 12"></polyline>
                            </svg>
                            <div
                                v-else-if="getCountrySelectionState(group.countryId) === 'partial'"
                                class="h-2 w-2 rounded-sm bg-violet-600"
                            ></div>
                        </div>
                        <span class="text-sm font-semibold text-zinc-900 dark:text-white">{{ group.countryName }}</span>
                        <Badge variant="outline" class="ml-auto text-xs">{{ group.countryCode }}</Badge>
                    </div>

                    <!-- Sub-regions -->
                    <div class="ml-6 grid grid-cols-2 sm:grid-cols-3 gap-2">
                        <div
                            v-for="region in group.regions"
                            :key="region.id"
                            class="flex items-center gap-2 rounded-md border p-2.5 cursor-pointer transition-all select-none"
                            :class="[
                                modelValue.territoryIds.includes(region.id)
                                    ? 'border-violet-500 bg-violet-50 dark:bg-violet-900/10'
                                    : 'border-zinc-200 dark:border-white/10 hover:border-zinc-300 dark:hover:border-white/20',
                            ]"
                            @click="toggleRegion(region.id)"
                        >
                            <div
                                class="flex h-4 w-4 items-center justify-center rounded border"
                                :class="[
                                    modelValue.territoryIds.includes(region.id)
                                        ? 'border-violet-600 bg-violet-600 text-white'
                                        : 'border-zinc-300 bg-white dark:border-zinc-600 dark:bg-zinc-900',
                                ]"
                            >
                                <svg
                                    v-if="modelValue.territoryIds.includes(region.id)"
                                    xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="3" stroke-linecap="round"
                                    stroke-linejoin="round" class="h-3 w-3"
                                >
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>
                            </div>
                            <span class="text-xs font-medium">{{ region.name }}</span>
                        </div>
                    </div>
                </template>

                <!-- Single-region country — simple toggle row -->
                <div
                    v-else
                    class="flex items-center gap-2 rounded-lg border p-3 cursor-pointer transition-all select-none"
                    :class="[
                        modelValue.territoryIds.includes(group.regions[0].id)
                            ? 'border-violet-500 bg-violet-50 dark:bg-violet-900/10'
                            : 'border-zinc-200 dark:border-white/10 hover:border-zinc-300 dark:hover:border-white/20',
                    ]"
                    @click="toggleRegion(group.regions[0].id)"
                >
                    <div
                        class="flex h-5 w-5 items-center justify-center rounded border"
                        :class="[
                            modelValue.territoryIds.includes(group.regions[0].id)
                                ? 'border-violet-600 bg-violet-600 text-white'
                                : 'border-zinc-300 bg-white dark:border-zinc-600 dark:bg-zinc-900',
                        ]"
                    >
                        <svg
                            v-if="modelValue.territoryIds.includes(group.regions[0].id)"
                            xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"
                            class="h-3.5 w-3.5"
                        >
                            <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                    </div>
                    <span class="text-sm font-medium text-zinc-900 dark:text-white">{{ group.countryName }}</span>
                    <Badge variant="outline" class="ml-auto text-xs">{{ group.countryCode }}</Badge>
                </div>
            </div>

            <p v-if="errors?.territoryIds" class="text-sm text-red-500 mt-1">
                {{ errors.territoryIds }}
            </p>
        </CardContent>
    </Card>
</template>
