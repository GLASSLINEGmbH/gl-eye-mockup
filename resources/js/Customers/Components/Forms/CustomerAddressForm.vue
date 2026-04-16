<script setup lang="ts">
import {
    FormControl,
    FormField,
    FormItem,
    FormLabel,
    FormMessage,
    FormDescription,
} from '@/shared/components/ui/form';
import { Input } from '@/shared/components/ui/input';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/shared/components/ui/select';
import { Alert, AlertDescription } from '@/shared/components/ui/alert';
import {
    Command,
    CommandEmpty,
    CommandGroup,
    CommandInput,
    CommandItem,
    CommandList,
} from '@/shared/components/ui/command';
import {
    Popover,
    PopoverContent,
    PopoverTrigger,
} from '@/shared/components/ui/popover';
import { Button } from '@/shared/components/ui/button';
import { MapPin, Info, Search, Loader2, Check, CheckCircle2 } from 'lucide-vue-next';
import { useFormContext } from 'vee-validate';
import { watch, onMounted, ref, computed } from 'vue';
import { useAddressAutocomplete, type NominatimResult } from '@/Composables/useAddressAutocomplete';
import { useI18n } from 'vue-i18n';
import { usePage } from '@inertiajs/vue3';

interface Country {
    id: number;
    name: string;
    code: string;
}

const props = defineProps<{
    countries?: Country[];
    workspaceCountryId?: number;
}>();

const { setFieldValue, values } = useFormContext();
const { t } = useI18n();
const page = usePage();
const { search, results, isLoading, formatAddress } = useAddressAutocomplete();

const workspaceCountry = computed(() => {
    return (page.props.workspace as any)?.active?.country;
});

const effectiveWorkspaceCountryId = computed(() => {
    return props.workspaceCountryId || workspaceCountry.value?.id;
});

const workspaceCountryName = computed(() => {
    return workspaceCountry.value?.name || 'Unknown';
});

const open = ref(false);
const isAddressVerified = ref(false);

// Address field watcher to reset verification status on manual edit
const addressFields = computed(() => {
    const v = values as any;
    return [v.street, v.city, v.postal_code, v.state, v.address_country_id].join('|');
});

watch(addressFields, (newVal, oldVal) => {
    // If the change wasn't triggered by our auto-fill (which we can't easily distinguish here without a flag, 
    // but typically user edits happen after), we might want to reset verification. 
    // For simplicity, any change resets it unless we just set it.
    // A better approach is to set it to true explicitly in handleSelect, then false here 
    // but the watcher triggers on the update itself. 
    // We'll leave strict verification logic for later or accept that manual edits un-verify.
    if (isAddressVerified.value && oldVal !== undefined) { 
        // Simple heuristic: if it was verified, and now it changed (and it wasn't just the initial set), mark unverified.
        // However, this watcher fires correctly. We'll set isAddressVerified = true inside handleSelectAddress,
        // and if the user types something else, we set it to false. 
        // To avoid self-triggering, we can use a timestamp or lock, but for now let's just show "Verified" when explicitly selected.
         isAddressVerified.value = false;
    }
});

const handleSelectAddress = (result: NominatimResult) => {
    const formatted = formatAddress(result);
    
    setFieldValue('street', formatted.street);
    setFieldValue('postal_code', formatted.postal_code);
    setFieldValue('city', formatted.city);
    setFieldValue('state', formatted.state);

    // Try to find country by code
    if (formatted.country_code && props.countries) {
        const country = props.countries.find(c => c.code.toLowerCase() === formatted.country_code.toLowerCase());
        if (country) {
            setFieldValue('address_country_id', String(country.id));
            console.log(`[Address Autocomplete] Found country by code '${formatted.country_code}': ${country.name} (ID: ${country.id})`);
        } else {
            setFieldValue('address_country_id', null); // Clear if not found to prevent persistence of old value
            console.warn(`[Address Autocomplete] Country with code '${formatted.country_code}' not found in provided list. Clearing address_country_id.`);
        }
    } else if (formatted.country_code && !props.countries) {
        console.warn(`[Address Autocomplete] Country code '${formatted.country_code}' found, but no countries list provided to match against.`);
        setFieldValue('address_country_id', null); // Clear if no countries list
    } else {
        console.log(`[Address Autocomplete] No country code found in result for address: ${result.display_name}. Clearing address_country_id.`);
        setFieldValue('address_country_id', null); // Clear if no country code
    }
    
    open.value = false;
    
    // Use a timeout to bypass the immediate watcher trigger from these updates
    setTimeout(() => {
        isAddressVerified.value = true;
    }, 100);
};

// onMounted/watch for workspace country enforcement removed
</script>

<template>
    <div class="space-y-4">
        <!-- Address Search -->
        <div class="flex flex-col gap-2">
            <span class="text-xs font-bold uppercase tracking-wider text-muted-foreground">
                {{ t('customers.sections.address.lookup') }}
            </span>
            <Popover v-model:open="open">
                <PopoverTrigger as-child>
                    <Button variant="outline" role="combobox" :aria-expanded="open" class="w-full justify-between h-10 px-3 font-normal text-muted-foreground hover:text-foreground">
                        <span class="flex items-center gap-2">
                           <Search class="h-4 w-4 opacity-50" />
                           {{ isAddressVerified ? t('customers.sections.address.verified') : t('customers.sections.address.searchToAutofill') }}
                        </span>
                        <CheckCircle2 v-if="isAddressVerified" class="ml-2 h-4 w-4 text-emerald-500" />
                        <span v-else class="text-xs text-muted-foreground ml-auto">{{ t('customers.sections.address.nominatim') }}</span>
                    </Button>
                </PopoverTrigger>
                <PopoverContent class="p-0 w-[400px] md:w-[500px]" align="start">
                    <Command :should-filter="false">
                        <CommandInput :placeholder="t('customers.sections.address.searchPlaceholder')" @update:modelValue="(val: string) => search(val)" />
                        <CommandList class="max-h-[400px] overflow-y-auto">
                            <div v-if="isLoading" class="p-4 flex items-center justify-center text-sm text-muted-foreground">
                                <Loader2 class="h-4 w-4 animate-spin mr-2" />
                                {{ t('customers.sections.address.searching') }}
                            </div>
                            <CommandEmpty v-else-if="!isLoading && results.length === 0">{{ t('customers.sections.address.noResults') }}</CommandEmpty>
                            <CommandGroup v-else :heading="t('customers.sections.address.suggestions')" class="p-2">
                                <CommandItem
                                    v-for="result in results"
                                    :key="result.place_id"
                                    :value="result.display_name"
                                    @select="() => handleSelectAddress(result)"
                                    class="cursor-pointer px-3 py-3 rounded-md hover:bg-accent/50 transition-colors"
                                >
                                    <div class="flex items-start gap-3 w-full">
                                        <MapPin class="h-5 w-5 text-primary mt-0.5 shrink-0" />
                                        <div class="flex-1 min-w-0 space-y-1">
                                            <p class="text-sm font-medium leading-relaxed line-clamp-2">
                                                {{ result.display_name }}
                                            </p>
                                            <p v-if="result.address" class="text-xs text-muted-foreground">
                                                {{ [result.address.postcode, result.address.city, result.address.country].filter(Boolean).join(' • ') }}
                                            </p>
                                        </div>
                                    </div>
                                </CommandItem>
                            </CommandGroup>
                        </CommandList>
                    </Command>
                </PopoverContent>
            </Popover>
        </div>

        <div class="relative">
             <div class="absolute inset-0 flex items-center">
                 <span class="w-full border-t border-dashed" />
             </div>
             <div class="relative flex justify-center text-xs uppercase">
                 <span class="bg-background px-2 text-muted-foreground">{{ t('customers.sections.address.orVerifyManually') }}</span>
             </div>
         </div>

        <!-- Info Alert -->
        <Alert>
            <Info class="h-4 w-4" />
            <AlertDescription>
                {{ t('customers.sections.address.helpText') }}
            </AlertDescription>
        </Alert>

        <FormField v-slot="{ componentField }" name="street">
            <FormItem>
                <FormLabel>
                    {{ t('customers.sections.address.street') }}
                    <span class="text-destructive ml-1">*</span>
                </FormLabel>
                <FormControl>
                    <div class="relative">
                        <MapPin class="absolute left-3 top-2.5 h-4 w-4 text-muted-foreground" />
                        <Input :placeholder="t('customers.sections.address.street')" v-bind="componentField" class="pl-9" />
                    </div>
                </FormControl>
                <FormMessage />
            </FormItem>
        </FormField>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <FormField v-slot="{ componentField }" name="postal_code">
                <FormItem>
                    <FormLabel>
                        {{ t('customers.sections.address.postalCode') }}
                        <span class="text-destructive ml-1">*</span>
                    </FormLabel>
                    <FormControl>
                        <Input :placeholder="t('customers.sections.address.postalCode')" v-bind="componentField" />
                    </FormControl>
                    <FormMessage />
                </FormItem>
            </FormField>

            <FormField v-slot="{ componentField }" name="city">
                <FormItem class="md:col-span-2">
                    <FormLabel>
                        {{ t('customers.sections.address.city') }}
                        <span class="text-destructive ml-1">*</span>
                    </FormLabel>
                    <FormControl>
                        <Input :placeholder="t('customers.sections.address.city')" v-bind="componentField" />
                    </FormControl>
                    <FormMessage />
                </FormItem>
            </FormField>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <FormField v-slot="{ componentField }" name="state">
                <FormItem>
                    <FormLabel>
                        {{ t('customers.sections.address.state') }}
                    </FormLabel>
                    <FormControl>
                        <Input :placeholder="t('customers.sections.address.state')" v-bind="componentField" />
                    </FormControl>
                    <FormMessage />
                </FormItem>
            </FormField>

            <!-- Workspace Country Display (Read-Only) -->
            <div v-if="effectiveWorkspaceCountryId" class="flex flex-col space-y-2">
                <Label class="text-xs font-bold uppercase tracking-wider text-muted-foreground">{{ t('customers.sections.address.workspaceCountry') }}</Label>
                <div class="h-10 px-3 py-2 rounded-md border border-input bg-muted text-sm text-muted-foreground flex items-center gap-2">
                     <span class="text-xs font-bold uppercase tracking-wider bg-primary/10 text-primary px-1.5 py-0.5 rounded">{{ t('customers.sections.address.context') }}</span>
                     {{ workspaceCountryName }}
                </div>
            </div>

            <FormField v-slot="{ componentField }" name="address_country_id">
                <FormItem>
                    <FormLabel>
                        {{ t('customers.sections.address.country') }}
                        <span class="text-destructive ml-1">*</span>
                    </FormLabel>
                    <Select v-bind="componentField" :model-value="componentField.modelValue ? String(componentField.modelValue) : undefined">
                        <FormControl>
                            <SelectTrigger>
                                <SelectValue :placeholder="t('customers.sections.address.selectCountry')" />
                            </SelectTrigger>
                        </FormControl>
                        <SelectContent>
                            <SelectItem v-for="country in countries" :key="country.id" :value="String(country.id)">
                                {{ country.name }}
                            </SelectItem>
                        </SelectContent>
                    </Select>
                    <FormMessage />
                </FormItem>
            </FormField>
        </div>
    </div>
</template>
