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
import { User, Phone, Building2, Info } from 'lucide-vue-next';
import type { CustomerType, Industry } from '../../Types';
import { useI18n } from 'vue-i18n';
import { useFormContext } from 'vee-validate';
import { computed } from 'vue';

const props = defineProps<{
    customerTypes: CustomerType[];
    industries: Industry[];
}>();

const { t } = useI18n();

const { errors: formErrors, values: formValues } = useFormContext();

// Computed error state for name/company - both are red if both are empty
const showIdentificationError = computed(() => {
    return formErrors.value.name || formErrors.value.company;
});

const salutations = ['mr', 'mrs', 'ms', 'dr'];
</script>

<template>
    <div class="space-y-6">
        <!-- Info Alert -->
        <Alert>
            <Info class="h-4 w-4" />
            <AlertDescription class="space-y-1">
                <div v-html="t('customers.sections.basicInfo.requirementAlertEmail')"></div>
                <div v-html="t('customers.sections.basicInfo.requirementAlertName')"></div>
            </AlertDescription>
        </Alert>

        <!-- Salutation & Name -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <FormField v-slot="{ componentField }" name="salutation">
                <FormItem>
                    <FormLabel>{{ t('customers.forms.salutation') }}</FormLabel>
                    <Select v-bind="componentField">
                        <FormControl>
                            <SelectTrigger>
                                <SelectValue :placeholder="t('customers.forms.selectSalutation')" />
                            </SelectTrigger>
                        </FormControl>
                        <SelectContent>
                            <SelectItem v-for="salutation in salutations" :key="salutation" :value="salutation">
                                {{ t(`customers.salutations.${salutation}`) }}
                            </SelectItem>
                        </SelectContent>
                    </Select>
                    <FormMessage />
                </FormItem>
            </FormField>

            <FormField v-slot="{ componentField }" name="name" class="md:col-span-2">
                <FormItem class="md:col-span-2">
                    <FormLabel>
                        {{ t('customers.forms.name') }}
                        <span class="text-muted-foreground text-xs ml-1">{{ t('customers.sections.basicInfo.orCompanySuffix') }}</span>
                    </FormLabel>
                    <FormControl>
                        <div class="relative group">
                            <User 
                                class="absolute left-3 top-2.5 h-4 w-4 transition-colors"
                                :class="showIdentificationError ? 'text-red-500' : 'text-muted-foreground'"
                            />
                            <Input 
                                :placeholder="t('customers.placeholders.name')" 
                                v-bind="componentField" 
                                class="pl-9 transition-all"
                                :class="{ 'border-red-500 ring-red-500/20 focus-visible:ring-red-500/20': showIdentificationError }"
                            />
                        </div>
                    </FormControl>
                    <div v-if="showIdentificationError" class="mt-2 text-[0.8rem] font-medium text-red-500">
                        {{ t('customers.forms.identificationRequired', { name: t('customers.forms.name'), company: t('customers.forms.company') }) }}
                    </div>
                </FormItem>
            </FormField>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <FormField v-slot="{ componentField }" name="company">
                <FormItem>
                    <FormLabel>
                        {{ t('customers.forms.company') }}
                        <span class="text-muted-foreground text-xs ml-1">{{ t('customers.sections.basicInfo.orNameSuffix') }}</span>
                    </FormLabel>
                    <FormControl>
                        <div class="relative group">
                            <Building2 
                                class="absolute left-3 top-2.5 h-4 w-4 transition-colors"
                                :class="showIdentificationError ? 'text-red-500' : 'text-muted-foreground'"
                            />
                            <Input 
                                :placeholder="t('customers.placeholders.company')" 
                                v-bind="componentField" 
                                class="pl-9 transition-all"
                                :class="{ 'border-red-500 ring-red-500/20 focus-visible:ring-red-500/20': showIdentificationError }"
                            />
                        </div>
                    </FormControl>
                    <div v-if="showIdentificationError" class="mt-2 text-[0.8rem] font-medium text-red-500">
                        {{ t('customers.forms.identificationRequired', { name: t('customers.forms.name'), company: t('customers.forms.company') }) }}
                    </div>
                </FormItem>
            </FormField>
        </div>

        <!-- Contact Info -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <FormField v-slot="{ componentField }" name="email">
                <FormItem>
                    <FormLabel>
                        {{ t('customers.forms.email') }}
                        <span class="text-destructive ml-1">*</span>
                    </FormLabel>
                    <FormControl>
                        <Input :placeholder="t('customers.placeholders.email')" type="email" v-bind="componentField" />
                    </FormControl>
                    <FormMessage />
                    <FormDescription>
                        {{ t('customers.sections.basicInfo.emailDescription') }}
                    </FormDescription>
                </FormItem>
            </FormField>

            <FormField v-slot="{ componentField }" name="phone">
                <FormItem>
                    <FormLabel>{{ t('customers.forms.phone') }}</FormLabel>
                    <FormControl>
                        <div class="relative">
                            <Phone class="absolute left-3 top-2.5 h-4 w-4 text-muted-foreground" />
                            <Input :placeholder="t('customers.placeholders.phone')" v-bind="componentField" class="pl-9" />
                        </div>
                    </FormControl>
                    <FormMessage />
                </FormItem>
            </FormField>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <FormField v-slot="{ componentField }" name="mobile">
                <FormItem>
                    <FormLabel>{{ t('customers.forms.mobile') }}</FormLabel>
                    <FormControl>
                        <Input :placeholder="t('customers.placeholders.mobile')" v-bind="componentField" />
                    </FormControl>
                    <FormMessage />
                </FormItem>
            </FormField>

            <FormField v-slot="{ componentField }" name="fax">
                <FormItem>
                    <FormLabel>{{ t('customers.sections.contactInfo.fax') }}</FormLabel>
                    <FormControl>
                        <Input :placeholder="t('customers.placeholders.fax')" v-bind="componentField" />
                    </FormControl>
                    <FormMessage />
                </FormItem>
            </FormField>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <FormField v-slot="{ componentField }" name="website">
                <FormItem>
                    <FormLabel>{{ t('customers.forms.website') }}</FormLabel>
                    <FormControl>
                        <Input :placeholder="t('customers.placeholders.website')" v-bind="componentField" />
                    </FormControl>
                    <FormMessage />
                </FormItem>
            </FormField>

            <FormField v-slot="{ componentField }" name="preferred_contact_method">
                <FormItem>
                    <FormLabel>{{ t('customers.sections.contactInfo.preferredContactMethod') }}</FormLabel>
                    <Select v-bind="componentField">
                        <FormControl>
                            <SelectTrigger>
                                <SelectValue :placeholder="t('customers.sections.contactInfo.preferredContactMethod')" />
                            </SelectTrigger>
                        </FormControl>
                        <SelectContent>
                            <SelectItem value="email">{{ t('customers.forms.email') }}</SelectItem>
                            <SelectItem value="phone">{{ t('customers.forms.phone') }}</SelectItem>
                            <SelectItem value="mobile">{{ t('customers.forms.mobile') }}</SelectItem>
                            <SelectItem value="fax">{{ t('customers.sections.contactInfo.fax') }}</SelectItem>
                        </SelectContent>
                    </Select>
                    <FormMessage />
                </FormItem>
            </FormField>
        </div>

        <!-- Classification -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <FormField v-slot="{ componentField }" name="customer_type_id">
                <FormItem>
                    <FormLabel>{{ t('customers.forms.customerType') }}</FormLabel>
                    <Select v-bind="componentField">
                        <FormControl>
                            <SelectTrigger>
                                <SelectValue :placeholder="t('customers.forms.selectType')" />
                            </SelectTrigger>
                        </FormControl>
                        <SelectContent>
                            <SelectItem v-for="type in customerTypes" :key="type.id" :value="String(type.id)">
                                {{ type.name }}
                            </SelectItem>
                        </SelectContent>
                    </Select>
                    <FormMessage />
                </FormItem>
            </FormField>

            <FormField v-slot="{ componentField }" name="industry_id">
                <FormItem>
                    <FormLabel>{{ t('customers.forms.industry') }}</FormLabel>
                    <Select v-bind="componentField">
                        <FormControl>
                            <SelectTrigger>
                                <SelectValue :placeholder="t('customers.forms.selectIndustry')" />
                            </SelectTrigger>
                        </FormControl>
                        <SelectContent>
                            <SelectItem v-for="industry in industries" :key="industry.id" :value="String(industry.id)">
                                {{ industry.name }}
                            </SelectItem>
                        </SelectContent>
                    </Select>
                    <FormMessage />
                </FormItem>
            </FormField>
        </div>
        
        <!-- Tax Numbers -->
         <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <FormField v-slot="{ componentField }" name="tax_number">
                <FormItem>
                    <FormLabel>{{ t('customers.taxNumber') }}</FormLabel>
                    <FormControl>
                         <Input :placeholder="t('customers.taxNumber')" v-bind="componentField" />
                    </FormControl>
                    <FormMessage />
                </FormItem>
            </FormField>
             <FormField v-slot="{ componentField }" name="vat_number">
                <FormItem>
                    <FormLabel>{{ t('customers.vatNumber') }}</FormLabel>
                    <FormControl>
                         <Input :placeholder="t('customers.vatNumber')" v-bind="componentField" />
                    </FormControl>
                    <FormMessage />
                </FormItem>
            </FormField>
             <FormField v-slot="{ componentField }" name="vat_id_number">
                <FormItem>
                    <FormLabel>{{ t('customers.vatIdNumber') }}</FormLabel>
                    <FormControl>
                         <Input :placeholder="t('customers.vatIdNumber')" v-bind="componentField" />
                    </FormControl>
                    <FormMessage />
                </FormItem>
            </FormField>
        </div>
    </div>
</template>
