<script setup lang="ts">
import { ref, computed } from 'vue';
import { Head, usePage, router } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import TerritoryMap from './Components/TerritoryMap.vue';
import {
    Card,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from '@/shared/components/ui/card';
import {
    Accordion,
    AccordionContent,
    AccordionItem,
    AccordionTrigger,
} from '@/shared/components/ui/accordion';
import { Checkbox } from '@/shared/components/ui/checkbox';
import { Button } from '@/shared/components/ui/button';
import { Input } from '@/shared/components/ui/input';
import { Badge } from '@/shared/components/ui/badge';
import { ScrollArea } from '@/shared/components/ui/scroll-area';
import { MapPin, Search, CheckCircle2, Globe, Trash2, Save } from 'lucide-vue-next';


interface PostalCode {
    id: number;
    start_code: string;
    end_code: string;
}

interface Region {
    id: number;
    name: string;
    postal_codes: PostalCode[];
}

interface Country {
    id: number;
    name: string;
    iso2: string;
    regions: Region[];
}

const props = defineProps<{
    countriesWithRegions: Country[];
    userRegionIds: number[];
    googleMapsApiKey: string;
}>();

const searchQuery = ref('');
const selectedRegionIds = ref<number[]>([...props.userRegionIds]);
const isSaving = ref(false);
const hasChanges = computed(() => {
    if (selectedRegionIds.value.length !== props.userRegionIds.length) return true;
    const sortedSelected = [...selectedRegionIds.value].sort((a, b) => a - b);
    const sortedOriginal = [...props.userRegionIds].sort((a, b) => a - b);
    return sortedSelected.some((id, index) => id !== sortedOriginal[index]);
});

const openCountries = ref<string[]>(props.countriesWithRegions.length > 0 ? ['country-' + props.countriesWithRegions[0].id] : []);

const filteredCountries = computed(() => {
    if (!searchQuery.value) return props.countriesWithRegions;

    const query = searchQuery.value.toLowerCase();

    return props.countriesWithRegions.map(country => ({
        ...country,
        regions: country.regions.filter(region =>
            region.name.toLowerCase().includes(query) ||
            region.postal_codes.some(pc =>
                pc.start_code.includes(query) ||
                pc.end_code.includes(query)
            )
        )
    })).filter(country => country.regions.length > 0 || country.name.toLowerCase().includes(query));
});

const selectedRegions = computed(() => {
    const selected: (Region & { countryName: string })[] = [];
    props.countriesWithRegions.forEach(country => {
        country.regions.forEach(region => {
            if (selectedRegionIds.value.includes(region.id)) {
                selected.push({ ...region, countryName: country.name });
            }
        });
    });
    return selected;
});

const toggleRegion = (regionId: number) => {
    const index = selectedRegionIds.value.indexOf(regionId);
    if (index === -1) {
        selectedRegionIds.value.push(regionId);
    } else {
        selectedRegionIds.value.splice(index, 1);
    }
};

const handleSave = () => {
    isSaving.value = true;
    router.put('/profile/territories', {
        region_ids: selectedRegionIds.value
    }, {
        onSuccess: () => {
            isSaving.value = false;
        },
        onError: () => {
            isSaving.value = false;
        }
    });
};

const removeRegion = (regionId: number) => {
    const index = selectedRegionIds.value.indexOf(regionId);
    if (index !== -1) {
        selectedRegionIds.value.splice(index, 1);
    }
};

const getPostalCodeRanges = (region: Region) => {
    if (!region.postal_codes.length) return 'Whole Country';
    return region.postal_codes.map(pc => `${pc.start_code}-${pc.end_code}`).join(', ');
};
</script>

<template>
    <AppLayout>

        <Head title="Territory Settings" />

        <div class="space-y-6 animate-in fade-in duration-500">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight">Territory Settings</h1>
                    <p class="text-muted-foreground">Manage the regions and countries where you are an active seller.
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                <!-- Selection Area (Left) -->
                <div class="lg:col-span-4 space-y-4">
                    <Card
                        class="bg-white/50 dark:bg-zinc-900/50 backdrop-blur-xl border-zinc-200/50 dark:border-white/5 shadow-xl flex flex-col h-[calc(100vh-220px)]">
                        <CardHeader class="pb-3 shrink-0">
                            <div class="flex flex-col gap-4">
                                <CardTitle class="text-xl font-bold">Available Regions</CardTitle>
                                <div class="relative w-full">
                                    <Search class="absolute left-2.5 top-2.5 h-4 w-4 text-muted-foreground" />
                                    <Input v-model="searchQuery" placeholder="Search territories..."
                                        class="pl-9 h-10 bg-white/50 dark:bg-zinc-950/50 border-zinc-200 dark:border-white/10" />
                                </div>
                            </div>
                        </CardHeader>
                        <CardContent class="flex-1 min-h-0 pt-0">
                            <ScrollArea class="h-full pr-4">
                                <Accordion type="multiple" v-model="openCountries" class="w-full">
                                    <AccordionItem v-for="country in filteredCountries" :key="country.id"
                                        :value="'country-' + country.id"
                                        class="border-b-zinc-200/50 dark:border-white/5 border-none">
                                        <AccordionTrigger class="hover:no-underline py-4 px-1 group">
                                            <div class="flex items-center gap-3">
                                                <div
                                                    class="p-2 rounded-lg bg-primary/10 text-primary group-data-[state=open]:bg-primary group-data-[state=open]:text-white transition-colors">
                                                    <Globe class="h-4 w-4" />
                                                </div>
                                                <div class="flex flex-col items-start">
                                                    <span class="font-bold text-sm tracking-tight">{{ country.name
                                                    }}</span>
                                                    <span
                                                        class="text-[10px] text-muted-foreground uppercase font-semibold">
                                                        {{ country.regions.length }} Available Territories
                                                    </span>
                                                </div>
                                            </div>
                                        </AccordionTrigger>
                                        <AccordionContent class="pt-0 pb-4 space-y-2">
                                            <div v-for="region in country.regions" :key="region.id"
                                                class="group relative flex items-center gap-4 px-4 py-3 rounded-xl border transition-all hover:border-primary/50 hover:bg-primary/5 cursor-pointer"
                                                :class="[
                                                    selectedRegionIds.includes(region.id)
                                                        ? 'border-primary bg-primary/5 shadow-sm ring-1 ring-primary/50'
                                                        : 'border-zinc-200 dark:border-white/5'
                                                ]" @click="toggleRegion(region.id)">
                                                <div class="flex-1 min-w-0">
                                                    <p class="text-sm font-semibold tracking-tight truncate">
                                                        {{ region.name }}
                                                    </p>
                                                    <p
                                                        class="text-[10px] text-muted-foreground font-medium truncate opacity-60">
                                                        {{ getPostalCodeRanges(region) }}
                                                    </p>
                                                </div>
                                                <div v-if="selectedRegionIds.includes(region.id)" class="shrink-0">
                                                    <div
                                                        class="bg-primary text-white rounded-full p-0.5 animate-in zoom-in duration-300">
                                                        <CheckCircle2 class="h-3 w-3" />
                                                    </div>
                                                </div>
                                            </div>
                                        </AccordionContent>
                                    </AccordionItem>
                                </Accordion>

                                <div v-if="filteredCountries.length === 0"
                                    class="flex flex-col items-center justify-center h-40 text-muted-foreground">
                                    <Search class="h-8 w-8 mb-2 opacity-20" />
                                    <p class="text-sm">No regions found matching your search.</p>
                                </div>
                            </ScrollArea>
                        </CardContent>

                        <!-- Save Bar inside the box -->
                        <div v-if="hasChanges"
                            class="p-4 border-t border-zinc-200 dark:border-white/5 bg-zinc-50 dark:bg-zinc-950/20 backdrop-blur-xl flex items-center gap-3 animate-in slide-in-from-bottom-2 duration-300 rounded-b-xl shrink-0">
                            <Button variant="outline"
                                class="flex-1 h-10 font-bold text-xs uppercase tracking-widest border-zinc-200 dark:border-white/10"
                                @click="selectedRegionIds = [...props.userRegionIds]">
                                Reset
                            </Button>
                            <Button
                                class="flex-1 h-10 font-bold text-xs uppercase tracking-widest bg-primary text-primary-foreground shadow-lg shadow-primary/20 hover:shadow-primary/40 transition-all active:scale-95"
                                @click="handleSave" :disabled="isSaving">
                                <Save v-if="!isSaving" class="mr-2 h-4 w-4" />
                                <span v-else class="mr-2 h-4 w-4 animate-spin text-xs">⏳</span>
                                Save
                            </Button>
                        </div>
                    </Card>
                </div>

                <!-- Map and Summary Area (Right) -->
                <div class="lg:col-span-8 flex flex-col h-[calc(100vh-220px)] gap-6">
                    <!-- Map Preview (Now expands to fill available space) -->
                    <div class="flex-1 min-h-0">
                        <TerritoryMap :selected-regions="selectedRegions" :api-key="googleMapsApiKey"
                            class="h-full animate-in slide-in-from-top-5 duration-700 shadow-2xl" />
                    </div>

                    <!-- Selection Summary (Takes only as much as it needs) -->
                    <Card
                        class="bg-white/50 dark:bg-zinc-900/50 border-zinc-200/50 dark:border-white/5 backdrop-blur-xl shadow-xl shrink-0">
                        <CardHeader class="pb-3 px-4">
                            <div class="flex items-center justify-between">
                                <div class="space-y-1">
                                    <CardTitle class="text-base font-bold flex items-center gap-2">
                                        <MapPin class="h-4 w-4 text-primary" />
                                        Selected Territories
                                    </CardTitle>
                                    <CardDescription class="text-xs">
                                        Your analytics and customer tracking will be filtered by these regions.
                                    </CardDescription>
                                </div>
                                <Badge
                                    class="bg-primary text-primary-foreground font-bold px-3 py-1 text-xs border-none shadow-lg">
                                    {{ selectedRegions.length }} Active
                                </Badge>
                            </div>
                        </CardHeader>
                        <CardContent class="px-4 pb-4 pt-0">
                            <div v-if="selectedRegions.length > 0">
                                <ScrollArea class="max-h-[100px] w-full">
                                    <div class="flex flex-wrap gap-2 py-1">
                                        <div v-for="region in selectedRegions" :key="region.id"
                                            class="flex items-center gap-2 pl-3 pr-1 py-1 rounded-full bg-primary/10 border border-primary/20 text-primary animate-in zoom-in duration-300">
                                            <span class="text-[11px] font-bold tracking-tight">{{ region.name }}</span>
                                            <Button variant="ghost" size="icon"
                                                class="h-5 w-5 rounded-full hover:bg-primary/20 hover:text-primary transition-colors"
                                                @click.stop="removeRegion(region.id)">
                                                <Trash2 class="h-2.5 w-2.5" />
                                            </Button>
                                        </div>
                                    </div>
                                </ScrollArea>
                            </div>
                            <div v-else
                                class="flex flex-col items-center justify-center py-6 text-center bg-zinc-50 dark:bg-zinc-950/20 rounded-xl border border-dashed border-zinc-200 dark:border-white/5">
                                <MapPin class="h-6 w-6 text-muted-foreground/30 mb-1" />
                                <p class="text-xs font-semibold text-muted-foreground">No regions selected</p>
                            </div>
                        </CardContent>
                    </Card>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<style scoped>
.line-clamp-1 {
    display: -webkit-box;
    -webkit-line-clamp: 1;
    line-clamp: 1;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
