<template>
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex items-center justify-between px-2">
            <div class="flex items-center gap-2">
                <span class="text-[10px] font-black uppercase tracking-[0.2em] text-zinc-500 dark:text-zinc-400">
                    {{ t('customers.sections.discounts.discountInPercent') }}
                </span>
            </div>
            <Button 
                type="button" 
                variant="outline" 
                @click="addDiscount"
                class="h-9 px-4 rounded-full bg-zinc-100 dark:bg-white/5 border-zinc-200 dark:border-white/5 hover:bg-primary hover:text-primary-foreground hover:border-primary transition-all duration-300 text-[10px] font-black uppercase tracking-widest shadow-sm active:scale-95"
            >
                <Plus class="mr-2 h-3.5 w-3.5" />
                {{ t('customers.sections.discounts.addDiscount') }}
            </Button>
        </div>

        <!-- No Discounts State -->
        <div v-if="fields.length === 0"
            class="rounded-3xl border border-dashed border-zinc-200 dark:border-zinc-800 p-12 text-center bg-zinc-50/30 dark:bg-white/[0.01]">
            <div class="inline-flex h-16 w-16 items-center justify-center rounded-2xl bg-zinc-100 dark:bg-white/5 mb-4 group-hover:scale-110 transition-transform">
                <Percent class="h-8 w-8 text-zinc-300 dark:text-zinc-600" />
            </div>
            <p class="text-sm text-zinc-500 font-bold tracking-tight">
                {{ t('customers.sections.discounts.noDiscounts') }}
            </p>
        </div>

        <!-- Discounts Grid -->
        <div v-else class="space-y-3">
            <div v-for="(field, index) in fields" :key="field.key" 
                class="group/item relative flex items-center gap-4 p-4 rounded-3xl border border-zinc-200/50 dark:border-white/5 bg-white shadow-xl shadow-zinc-900/5 dark:bg-zinc-950 dark:shadow-none transition-all duration-300 hover:border-primary/30">
                
                <div class="flex-1">
                    <FormField v-slot="{ componentField }" :name="`discounts[${index}]`">
                        <FormItem class="space-y-1">
                            <FormLabel class="text-[9px] font-black uppercase tracking-[0.2em] text-zinc-400 ml-1">
                                {{ t('customers.sections.discounts.discountInPercent') }}
                            </FormLabel>
                            <FormControl>
                                <div class="relative flex items-center bg-zinc-50/50 dark:bg-white/[0.02] rounded-2xl border border-zinc-100 dark:border-white/5 focus-within:border-primary/30 transition-all">
                                    <Input 
                                        type="number" 
                                        step="0.01" 
                                        min="0" 
                                        max="100"
                                        placeholder="0"
                                        class="h-14 pl-5 pr-12 text-2xl font-black bg-transparent border-none focus-visible:ring-0 shadow-none"
                                        v-bind="componentField" 
                                    />
                                    <span class="absolute right-5 text-xl font-black text-zinc-300 dark:text-zinc-700 select-none pointer-events-none">
                                        %
                                    </span>
                                </div>
                            </FormControl>
                        </FormItem>
                    </FormField>
                </div>

                <div class="flex items-center pr-2">
                    <Button 
                        type="button" 
                        variant="ghost" 
                        size="icon" 
                        @click="remove(index)"
                        class="h-12 w-12 rounded-2xl text-zinc-300 hover:text-red-500 hover:bg-red-50 dark:hover:bg-red-950/30 transition-all active:scale-95"
                    >
                        <Trash2 class="h-5 w-5" />
                    </Button>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import { FormField, FormItem, FormControl, FormLabel } from '@/shared/components/ui/form';
import { Button } from '@/shared/components/ui/button';
import { Input } from '@/shared/components/ui/input';
import { Plus, Trash2, Percent } from 'lucide-vue-next';
import { useI18n } from 'vue-i18n';
import { useFieldArray } from 'vee-validate';

const { t } = useI18n();

const { fields, push, remove } = useFieldArray<number>('discounts');

const addDiscount = () => {
    push(0);
};
</script>
