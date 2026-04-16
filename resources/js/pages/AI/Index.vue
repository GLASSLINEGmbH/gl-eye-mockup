<script setup lang="ts">
import { computed, ref } from 'vue';
import { Head, usePage } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';
import AppLayout from '@/layouts/AppLayout.vue';
import { Sparkles, Send, Bot, AlertCircle } from 'lucide-vue-next';

interface Props {
    configured: boolean;
    model: string;
    workspaceName?: string | null;
    suggestions: string[];
}

const props = defineProps<Props>();
const page = usePage<{ csrf_token: string }>();
const { t } = useI18n();

const prompt = ref('');
const isLoading = ref(false);
const errorMessage = ref('');
const answer = ref('');
const usage = ref<number | null>(null);

const breadcrumbs = [
    { title: t('common.navigation.dashboard'), href: '/dashboard' },
    { title: t('common.navigation.aiCopilot'), href: '/ai-assistant' },
];

const canSubmit = computed(() => prompt.value.trim().length > 0 && !isLoading.value);

const applySuggestion = (value: string) => {
    prompt.value = value;
};

const submitPrompt = async () => {
    if (!canSubmit.value) {
        return;
    }

    isLoading.value = true;
    errorMessage.value = '';

    try {
        const response = await fetch('/ai-assistant/chat', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': page.props.csrf_token,
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: JSON.stringify({
                prompt: prompt.value,
            }),
        });

        const payload = await response.json();

        if (!response.ok) {
            errorMessage.value = payload.message ?? 'AI request failed.';
            return;
        }

        answer.value = payload.message ?? '';
        usage.value = payload.meta?.usage?.total_tokens ?? null;
    } catch (error) {
        errorMessage.value = error instanceof Error ? error.message : 'AI request failed.';
    } finally {
        isLoading.value = false;
    }
};
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <Head :title="t('common.navigation.aiCopilot')" />

        <div class="space-y-6 px-4 py-6 sm:px-6 lg:px-8">
            <section class="glass-card overflow-hidden">
                <div class="border-b border-white/5 bg-white/5 px-6 py-5">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <div class="flex items-center gap-2">
                                <Sparkles class="h-4 w-4 text-white/60" />
                                <p class="text-[10px] font-black uppercase tracking-widest text-white/35">
                                    {{ t('common.navigation.aiCopilot') }}
                                </p>
                            </div>
                            <h1 class="mt-2 text-3xl font-black text-white">{{ t('ai.title') }}</h1>
                            <p class="mt-2 max-w-3xl text-sm text-white/50">
                                {{ t('ai.subtitle') }}
                            </p>
                        </div>

                        <div class="rounded-2xl border border-white/10 bg-white/[0.04] px-4 py-3 text-right">
                            <p class="text-[10px] font-black uppercase tracking-widest text-white/35">{{ t('ai.model') }}</p>
                            <p class="mt-1 text-sm font-semibold text-white">{{ model }}</p>
                            <p class="mt-2 text-[10px] font-black uppercase tracking-widest text-white/35">{{ t('ai.workspace') }}</p>
                            <p class="mt-1 text-sm font-semibold text-white">{{ workspaceName || '-' }}</p>
                        </div>
                    </div>
                </div>

                <div class="grid gap-6 p-6 lg:grid-cols-[1.2fr_0.8fr]">
                    <div class="space-y-5">
                        <div :class="[
                            'rounded-2xl border px-4 py-3 text-sm',
                            configured ? 'border-emerald-500/20 bg-emerald-500/8 text-emerald-300' : 'border-amber-500/20 bg-amber-500/8 text-amber-300'
                        ]">
                            {{ configured ? t('ai.status.configured') : t('ai.status.missing') }}
                            <p v-if="!configured" class="mt-2 text-xs text-amber-200/80">
                                {{ t('ai.missingKeyHint') }}
                            </p>
                        </div>

                        <div class="rounded-2xl border border-white/10 bg-black/20 p-5">
                            <h2 class="text-lg font-black text-white">{{ t('ai.intro.title') }}</h2>
                            <p class="mt-2 text-sm text-white/55">
                                {{ t('ai.intro.description') }}
                            </p>
                        </div>

                        <div class="rounded-2xl border border-white/10 bg-black/20 p-5">
                            <label class="text-[10px] font-black uppercase tracking-widest text-white/35">
                                {{ t('ai.promptLabel') }}
                            </label>
                            <textarea
                                v-model="prompt"
                                :placeholder="t('ai.promptPlaceholder')"
                                class="mt-3 min-h-[180px] w-full rounded-2xl border border-white/10 bg-[#0f0f10] px-4 py-3 text-sm text-white outline-none transition focus:border-white/20"
                            />

                            <div class="mt-4 flex flex-wrap items-center justify-between gap-3">
                                <div class="flex flex-wrap gap-2">
                                    <button
                                        v-for="suggestion in suggestions"
                                        :key="suggestion"
                                        type="button"
                                        class="rounded-full border border-white/10 bg-white/[0.04] px-3 py-1.5 text-xs font-semibold text-white/70 transition hover:bg-white/[0.08] hover:text-white"
                                        @click="applySuggestion(suggestion)"
                                    >
                                        {{ suggestion }}
                                    </button>
                                </div>

                                <button
                                    type="button"
                                    class="inline-flex items-center justify-center rounded-xl border border-white/10 bg-white/[0.05] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-white/[0.09] disabled:cursor-not-allowed disabled:opacity-50"
                                    :disabled="!canSubmit"
                                    @click="submitPrompt"
                                >
                                    <Send class="mr-2 h-4 w-4" />
                                    {{ isLoading ? t('ai.sending') : t('ai.send') }}
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-5">
                        <div class="rounded-2xl border border-white/10 bg-black/20 p-5">
                            <div class="flex items-center gap-2">
                                <Bot class="h-4 w-4 text-white/60" />
                                <h2 class="text-lg font-black text-white">{{ t('ai.answer') }}</h2>
                            </div>

                            <div
                                v-if="answer"
                                class="mt-4 rounded-2xl border border-white/10 bg-[#0f0f10] px-4 py-4 text-sm leading-7 text-white/85 whitespace-pre-wrap"
                            >
                                {{ answer }}
                            </div>

                            <div
                                v-else
                                class="mt-4 rounded-2xl border border-dashed border-white/10 bg-[#0f0f10] px-4 py-8 text-center text-sm text-white/40"
                            >
                                {{ t('ai.suggestions') }}
                            </div>

                            <div v-if="usage !== null" class="mt-4 text-xs text-white/40">
                                {{ t('ai.usage') }}: {{ usage }}
                            </div>
                        </div>

                        <div
                            v-if="errorMessage"
                            class="rounded-2xl border border-rose-500/20 bg-rose-500/8 p-4 text-sm text-rose-200"
                        >
                            <div class="flex items-start gap-2">
                                <AlertCircle class="mt-0.5 h-4 w-4 shrink-0" />
                                <span>{{ errorMessage }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </AppLayout>
</template>
