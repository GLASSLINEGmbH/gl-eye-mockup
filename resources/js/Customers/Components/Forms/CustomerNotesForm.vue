<script setup lang="ts">
import { useI18n } from 'vue-i18n';
const { t } = useI18n();
import {
    FormControl,
    FormField,
    FormItem,
    FormLabel,
    FormMessage,
} from '@/shared/components/ui/form';
import { Textarea } from '@/shared/components/ui/textarea';
import { Label } from '@/shared/components/ui/label';
import { Info } from 'lucide-vue-next';
</script>

<template>
    <div class="space-y-6 px-1">
        <FormField v-slot="{ componentField }" name="message">
            <FormItem>
                <div class="flex items-center gap-2 mb-2">
                    <Info class="h-4 w-4 text-amber-500/70" />
                    <FormLabel class="font-black uppercase text-[10px] tracking-widest text-zinc-500">
                        {{ t('customers.sections.notes.internalMessage') }}
                    </FormLabel>
                </div>
                <p class="text-xs text-muted-foreground mb-2">
                    {{ t('customers.sections.notes.helpText') }}
                </p>
                <FormControl>
                    <Textarea 
                        :placeholder="t('customers.sections.notes.messagePlaceholder')" 
                        class="min-h-[120px] resize-none rounded-2xl bg-amber-50/20 dark:bg-amber-500/[0.02] border-amber-200/30 dark:border-amber-500/10 focus:ring-amber-500/20 text-zinc-900 dark:text-zinc-100 px-4 py-3 leading-relaxed italic" 
                        v-bind="componentField" 
                    />
                </FormControl>
                <FormMessage />
            </FormItem>
        </FormField>
    </div>
</template>
