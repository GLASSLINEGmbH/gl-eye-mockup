<script setup lang="ts">
import { ref, computed } from 'vue';
import { useForm } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';
import { Loader2, Send, Mail } from 'lucide-vue-next';
import { Button } from '@/shared/components/ui/button';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
    DialogTrigger,
} from '@/shared/components/ui/dialog';
import { Input } from '@/shared/components/ui/input';
import { Label } from '@/shared/components/ui/label';
import { Textarea } from '@/shared/components/ui/textarea';
import { toast } from 'vue-sonner';

const props = defineProps<{
    offer: any;
    customer: any;
    partners: any[]; // Sales partners assigned to offer
}>();

const { t } = useI18n();
const isOpen = ref(false);

const form = useForm({
    to: props.partners?.[0]?.email || props.customer?.email || '',
    subject: `${t('common.offer')} #${props.offer.offer_no} - ${props.offer.title}`,
    body: `<p>${t('common.greeting')},</p><p>${t('offers.email.defaultBody')}</p><p>${t('common.regards')},<br>${props.offer.user?.name || 'Glassline'}</p>`,
    cc: [] as string[],
    bcc: [] as string[],
});

// Helper for comma-separated CC/BCC input handling if simple input used
const ccInput = ref('');
const bccInput = ref('');

const submit = () => {
    // Process CC/BCC inputs to array
    if (ccInput.value) {
        form.cc = ccInput.value.split(',').map(e => e.trim()).filter(e => e);
    }
    if (bccInput.value) {
        form.bcc = bccInput.value.split(',').map(e => e.trim()).filter(e => e);
    }

    form.post(route('offers.send', props.offer.id), {
        onSuccess: () => {
            isOpen.value = false;
            toast.success(t('common.success'), {
                description: t('offers.email.sentSuccessfully'),
            });
        },
        onError: (errors) => {
            toast.error(t('common.error'), {
                description: Object.values(errors)[0] || t('common.errorUnknown'),
            });
        },
    });
};
</script>

<template>
    <Dialog v-model:open="isOpen">
        <DialogTrigger as-child>
            <Button variant="outline" class="gap-2">
                <Send class="h-4 w-4" />
                {{ t('offers.actions.send') }}
            </Button>
        </DialogTrigger>
        <DialogContent class="sm:max-w-xl">
            <DialogHeader>
                <DialogTitle>{{ t('offers.actions.send') }}</DialogTitle>
                <DialogDescription>
                    {{ t('offers.email.description') }}
                </DialogDescription>
            </DialogHeader>

            <div class="grid gap-4 py-4">
                <!-- To -->
                <div class="grid grid-cols-4 items-center gap-4">
                    <Label for="to" class="text-right">
                        {{ t('offers.email.to') }}
                    </Label>
                    <Input id="to" v-model="form.to" class="col-span-3" :placeholder="t('offers.email.toPlaceholder')" />
                    <div v-if="form.errors.to" class="col-span-3 col-start-2 text-sm text-destructive">
                        {{ form.errors.to }}
                    </div>
                </div>

                <!-- CC -->
                <div class="grid grid-cols-4 items-center gap-4">
                    <Label for="cc" class="text-right">
                        {{ t('offers.email.cc') }}
                    </Label>
                    <Input id="cc" v-model="ccInput" class="col-span-3" :placeholder="t('offers.email.toPlaceholder')" />
                </div>

                <!-- Subject -->
                <div class="grid grid-cols-4 items-center gap-4">
                    <Label for="subject" class="text-right">
                        {{ t('offers.email.subject') }}
                    </Label>
                    <Input id="subject" v-model="form.subject" class="col-span-3" />
                    <div v-if="form.errors.subject" class="col-span-3 col-start-2 text-sm text-destructive">
                        {{ form.errors.subject }}
                    </div>
                </div>

                <!-- Body -->
                <div class="grid grid-cols-4 gap-4">
                    <Label for="body" class="text-right pt-2">
                        {{ t('offers.email.message') }}
                    </Label>
                    <div class="col-span-3">
                         <!-- Simple Textarea for now, rich text could be added -->
                         <!-- Using a contenteditable or plain text and converting newlines might be safer for MVP -->
                         <!-- Since we send HTML, let's allow basic HTML editing or Just plain text and wrap in p tags in backend? 
                              Command assumes HTML. Let's use simple textarea and assume user types plain text that we wrap? 
                              Or just let them type. For now, textarea. -->
                        <Textarea id="body" v-model="form.body" class="min-h-[150px]" />
                        <p class="text-xs text-muted-foreground mt-1">
                            {{ t('offers.email.htmlSupported') }}
                        </p>
                    </div>
                    <div v-if="form.errors.body" class="col-span-3 col-start-2 text-sm text-destructive">
                        {{ form.errors.body }}
                    </div>
                </div>
            </div>

            <DialogFooter>
                <Button variant="ghost" @click="isOpen = false" :disabled="form.processing">
                    {{ t('common.cancel') }}
                </Button>
                <Button type="button" @click="submit" :disabled="form.processing" class="gap-2">
                    <Loader2 v-if="form.processing" class="h-4 w-4 animate-spin" />
                    <Send v-else class="h-4 w-4" />
                    {{ t('offers.actions.send') }}
                </Button>
            </DialogFooter>
        </DialogContent>
    </Dialog>
</template>
