<script setup lang="ts">
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
    DialogTrigger,
} from '@/shared/components/ui/dialog';
import { Button } from '@/shared/components/ui/button';
import { Input } from '@/shared/components/ui/input';
import { Label } from '@/shared/components/ui/label';
import { Textarea } from '@/shared/components/ui/textarea';
import {
    FormControl,
    FormField,
    FormItem,
    FormLabel,
    FormMessage,
} from '@/shared/components/ui/form';
import { useLeadForm } from '../Composables/useLeadForm';
import { ref } from 'vue';

const open = ref(false);

const { form, onSubmit, isSubmitting } = useLeadForm(() => {
    open.value = false;
});
</script>

<template>
    <Dialog v-model:open="open">
        <DialogTrigger as-child>
            <slot>
                <Button>New Lead</Button>
            </slot>
        </DialogTrigger>
        <DialogContent class="sm:max-w-[425px]">
            <DialogHeader>
                <DialogTitle>Create New Lead</DialogTitle>
                <DialogDescription>
                    Add a new potential customer to your leads list.
                </DialogDescription>
            </DialogHeader>

            <form @submit="onSubmit" class="space-y-4">
                <!-- Company Name -->
                <FormField v-slot="{ componentField }" name="company_name">
                    <FormItem>
                        <FormLabel>Company Name</FormLabel>
                        <FormControl>
                            <Input type="text" placeholder="Acme Inc." v-bind="componentField" />
                        </FormControl>
                        <FormMessage />
                    </FormItem>
                </FormField>

                <!-- Contact Name -->
                <FormField v-slot="{ componentField }" name="contact_name">
                    <FormItem>
                        <FormLabel>Contact Person</FormLabel>
                        <FormControl>
                            <Input type="text" placeholder="John Doe" v-bind="componentField" />
                        </FormControl>
                        <FormMessage />
                    </FormItem>
                </FormField>

                <!-- Email -->
                <FormField v-slot="{ componentField }" name="email">
                    <FormItem>
                        <FormLabel>Email</FormLabel>
                        <FormControl>
                            <Input type="email" placeholder="john@example.com" v-bind="componentField" />
                        </FormControl>
                        <FormMessage />
                    </FormItem>
                </FormField>

                <!-- Phone -->
                <FormField v-slot="{ componentField }" name="phone">
                    <FormItem>
                        <FormLabel>Phone</FormLabel>
                        <FormControl>
                            <Input type="text" placeholder="+1 234 567 890" v-bind="componentField" />
                        </FormControl>
                        <FormMessage />
                    </FormItem>
                </FormField>

                <!-- Website -->
                <FormField v-slot="{ componentField }" name="website">
                    <FormItem>
                        <FormLabel>Website</FormLabel>
                        <FormControl>
                            <Input type="text" placeholder="https://example.com" v-bind="componentField" />
                        </FormControl>
                        <FormMessage />
                    </FormItem>
                </FormField>

                <!-- Notes -->
                <FormField v-slot="{ componentField }" name="notes">
                    <FormItem>
                        <FormLabel>Notes</FormLabel>
                        <FormControl>
                            <Textarea placeholder="Initial notes..." v-bind="componentField" />
                        </FormControl>
                        <FormMessage />
                    </FormItem>
                </FormField>

                <DialogFooter>
                    <Button type="submit" :disabled="isSubmitting">
                        {{ isSubmitting ? 'Creating...' : 'Create Lead' }}
                    </Button>
                </DialogFooter>
            </form>
        </DialogContent>
    </Dialog>
</template>

