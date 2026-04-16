<script setup lang="ts">
import InputError from '@/shared/components/InputError.vue';
import { Button } from '@/shared/components/ui/button';
import { Input } from '@/shared/components/ui/input';
import { Label } from '@/shared/components/ui/label';
import { Spinner } from '@/shared/components/ui/spinner';
import AuthBase from '@/layouts/AuthLayout.vue';
import { Ziggy } from '@/ziggy';
import { Head, useForm } from '@inertiajs/vue3';
import { Eye, EyeOff } from 'lucide-vue-next';
import { ref } from 'vue';
import { route } from 'ziggy-js';

const props = defineProps<{
    token: string;
    user: {
        name: string;
        email: string;
    };
}>();

const showPassword = ref(false);
const showConfirmPassword = ref(false);

const form = useForm({
    password: '',
    password_confirmation: '',
    token: props.token,
});

const submit = () => {
    form.post(route('invitations.process', { token: props.token }, undefined, Ziggy as any) as unknown as string, {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
    <AuthBase
        title="Willkommen bei Glassline"
        :description="`Richten Sie Ihr Konto ein, um loszulegen.`"
    >
        <Head title="Einladung annehmen" />

        <form @submit.prevent="submit" class="flex flex-col gap-6">
            <div class="grid gap-6">
                <!-- Read-only Name -->
                <div class="grid gap-2">
                    <Label for="name">Name</Label>
                    <Input
                        id="name"
                        type="text"
                        :model-value="user.name"
                        disabled
                        class="bg-muted text-muted-foreground opacity-100"
                    />
                </div>

                <!-- Read-only Email -->
                <div class="grid gap-2">
                    <Label for="email">E-Mail</Label>
                    <Input
                        id="email"
                        type="email"
                        :model-value="user.email"
                        disabled
                        class="bg-muted text-muted-foreground opacity-100"
                    />
                </div>

                <!-- Password -->
                <div class="grid gap-2">
                    <Label for="password">Neues Passwort</Label>
                    <div class="relative">
                        <Input
                            id="password"
                            :type="showPassword ? 'text' : 'password'"
                            v-model="form.password"
                            required
                            autocomplete="new-password"
                            placeholder="Wählen Sie ein sicheres Passwort"
                        />
                         <button
                            type="button"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 hover:text-gray-700"
                            @click="showPassword = !showPassword"
                        >
                            <Eye v-if="!showPassword" class="h-4 w-4" />
                            <EyeOff v-else class="h-4 w-4" />
                        </button>
                    </div>
                    <InputError :message="form.errors.password" />
                </div>

                <!-- Confirm Password -->
                <div class="grid gap-2">
                    <Label for="password_confirmation">Passwort bestätigen</Label>
                    <div class="relative">
                        <Input
                            id="password_confirmation"
                            :type="showConfirmPassword ? 'text' : 'password'"
                            v-model="form.password_confirmation"
                            required
                            autocomplete="new-password"
                            placeholder="Passwort wiederholen"
                        />
                        <button
                            type="button"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 hover:text-gray-700"
                            @click="showConfirmPassword = !showConfirmPassword"
                        >
                            <Eye v-if="!showConfirmPassword" class="h-4 w-4" />
                            <EyeOff v-else class="h-4 w-4" />
                        </button>
                    </div>
                </div>

                <Button
                    type="submit"
                    class="mt-4 w-full"
                    :disabled="form.processing"
                >
                    <Spinner v-if="form.processing" class="mr-2" />
                    Konto erstellen & Anmelden
                </Button>
            </div>
        </form>
    </AuthBase>
</template>
