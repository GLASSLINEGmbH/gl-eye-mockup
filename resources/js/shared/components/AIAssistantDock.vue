<script setup lang="ts">
import { computed, onMounted, ref, watch } from 'vue';
import { router, usePage } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';
import {
    AlertTriangle,
    Bot,
    History,
    MessageSquare,
    Mic,
    RefreshCw,
    Send,
    Sparkles,
    Square,
    User,
    X,
} from 'lucide-vue-next';
import type { AppPageProps } from '@/types';
import { Button } from '@/shared/components/ui/button';
import { ScrollArea } from '@/shared/components/ui/scroll-area';
import { Textarea } from '@/shared/components/ui/textarea';

interface ThreadSummary {
    id: number;
    title: string | null;
    context_area: string | null;
    context_page: string | null;
    last_message_preview: string | null;
    last_message_at: string | null;
}

interface ChatMessage {
    id?: number;
    role: 'user' | 'assistant';
    kind?: string;
    content: string;
    created_at?: string;
    meta?: {
        usage?: {
            total_tokens?: number;
        };
    } | null;
}

const STORAGE_KEY = 'glassline-ai-dock-open';

const page = usePage<AppPageProps>();
const { t } = useI18n();

const isOpen = ref(false);
const isLoading = ref(false);
const isLoadingThreads = ref(false);
const isReporting = ref(false);
const showReportBox = ref(false);
const showHistory = ref(false);
const prompt = ref('');
const reportIssue = ref('');
const errorMessage = ref('');
const activeThreadId = ref<number | null>(null);
const threads = ref<ThreadSummary[]>([]);
const messages = ref<ChatMessage[]>([]);
const unreadCount = ref(0);
const teaser = ref('');
const showTeaser = ref(false);
const scrollAnchor = ref<HTMLElement | null>(null);
const isRecording = ref(false);
let mediaRecorder: MediaRecorder | null = null;
let audioChunks: Blob[] = [];
let autoOverviewTimer: number | null = null;

const configured = computed(() => page.props.ai?.configured ?? true);
const currentComponent = computed(() => String(page.component ?? ''));
const currentUrl = computed(() => String(page.url ?? ''));
const currentLocale = computed(() => String(page.props.locale ?? 'de'));
const currentUser = computed(() => page.props.auth.user);
const pageProps = computed<Record<string, unknown>>(() => (page.props ?? {}) as Record<string, unknown>);

const currentArea = computed(() => {
    const url = currentUrl.value.toLowerCase();

    if (url.includes('/customers')) return 'customers';
    if (url.includes('/offers')) return 'offers';
    if (url.includes('/maps')) return 'maps';
    if (url.includes('/leads')) return 'leads';
    if (url.includes('/calendar')) return 'calendar';
    if (url.includes('/catalog')) return 'catalog';
    if (url.includes('/dashboard')) return 'dashboard';

    return 'workspace';
});

const currentPageLabel = computed(() => currentComponent.value.split('/').join(' / '));

const suggestionMap: Record<string, string[]> = {
    customers: [
        'Welche Kunden brauchen jetzt dringend ein Follow-up?',
        'Gib mir die wichtigste Kundenübersicht für diesen Bereich.',
        'Welche nächsten Schritte empfiehlst du mir hier?',
    ],
    offers: [
        'Welche Angebote sind aktuell am riskantesten?',
        'Welche Angebote sollte ich heute nachfassen?',
        'Fasse mir die wichtigsten Angebotschancen kurz zusammen.',
    ],
    maps: [
        'Welche Auffälligkeiten gibt es in dieser Karten-Analyse?',
        'Welche Verkäufer brauchen hier Aufmerksamkeit?',
        'Welche nächsten Vertriebsaktionen empfiehlst du auf Basis dieser Ansicht?',
    ],
    leads: [
        'Welche Leads sollte ich zuerst bearbeiten?',
        'Welche Leads brauchen sofort ein Follow-up?',
        'Gib mir die wichtigsten Chancen und Risiken in diesem Bereich.',
    ],
    calendar: [
        'Welche Termine oder Aufgaben sollte ich priorisieren?',
        'Gib mir eine kurze Wochenübersicht mit den wichtigsten Punkten.',
        'Welche offenen Punkte sollte ich aus dem Kalender ableiten?',
    ],
    dashboard: [
        'Was sind die wichtigsten Auffälligkeiten auf diesem Dashboard?',
        'Welche drei Vertriebsaktionen sollte ich jetzt priorisieren?',
        'Fasse mir die wichtigsten KPIs und Risiken kurz zusammen.',
    ],
    workspace: [
        'Wobei kannst du mir in dieser Ansicht helfen?',
        'Gib mir eine kurze Zusammenfassung des wichtigsten Kontextes.',
        'Welche nächsten Schritte empfiehlst du mir hier?',
    ],
};

const suggestions = computed(() => suggestionMap[currentArea.value] ?? suggestionMap.workspace);
const dashboardFilters = computed(() => {
    const filters = pageProps.value.filters;
    return filters && typeof filters === 'object' ? filters : null;
});
const canSubmit = computed(() => prompt.value.trim().length > 0 && !isLoading.value && configured.value);
const canReport = computed(() => reportIssue.value.trim().length > 0 && activeThreadId.value !== null && !isReporting.value);
const activeThread = computed(() => threads.value.find((thread) => thread.id === activeThreadId.value) ?? null);
const shouldOfferReport = computed(() => Boolean(errorMessage.value) || showReportBox.value);
const userLocation = ref<{ lat: number, lng: number } | null>(null);

const sessionOverviewKey = computed(() => {
    const userId = currentUser.value?.id ?? 'guest';
    const csrf = String(pageProps.value.csrf_token ?? 'no-csrf');

    return `gl-ai-auto-v3-${currentArea.value}-${userId}-${csrf}`;
});

const buildContextPayload = () => ({
    current_page: currentPageLabel.value,
    current_url: currentUrl.value,
    current_area: currentArea.value,
    locale: currentLocale.value,
    filters: dashboardFilters.value,
    user_location: userLocation.value,
});

const applySuggestion = (value: string) => {
    prompt.value = value;
};

const syncThreads = (thread: ThreadSummary) => {
    threads.value = [thread, ...threads.value.filter((item) => item.id !== thread.id)];
};

const resetUnread = () => {
    unreadCount.value = 0;
    showTeaser.value = false;
};

const scrollToBottom = () => {
    window.setTimeout(() => {
        if (scrollAnchor.value) {
            scrollAnchor.value.scrollIntoView({ behavior: 'smooth', block: 'end' });
        }
    }, 100);
};

const clearAutoOverviewTimer = () => {
    if (autoOverviewTimer !== null) {
        window.clearTimeout(autoOverviewTimer);
        autoOverviewTimer = null;
    }
};

const loadThreads = async () => {
    isLoadingThreads.value = true;

    try {
        const response = await fetch('/ai-assistant/threads', {
            headers: {
                Accept: 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
        });

        if (!response.ok) {
            return;
        }

        const payload = await response.json();
        threads.value = Array.isArray(payload.threads) ? payload.threads : [];

        if (!activeThreadId.value && threads.value.length > 0) {
            activeThreadId.value = threads.value[0].id;
        }
    } finally {
        isLoadingThreads.value = false;
    }
};

const loadThread = async (threadId: number, options: { open?: boolean } = {}) => {
    const response = await fetch(`/ai-assistant/threads/${threadId}`, {
        headers: {
            Accept: 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
        },
    });

    if (!response.ok) {
        return;
    }

    const payload = await response.json();
    activeThreadId.value = payload.thread?.id ?? threadId;
    messages.value = Array.isArray(payload.messages) ? payload.messages : [];
    syncThreads(payload.thread);
    showHistory.value = false;

    if (options.open) {
        isOpen.value = true;
        resetUnread();
    }
};

const ensureAutoOverview = async () => {
    if (!configured.value || sessionStorage.getItem(sessionOverviewKey.value) === '1') {
        return;
    }

    sessionStorage.setItem(sessionOverviewKey.value, '1');

    try {
        const response = await fetch('/ai-assistant/overview', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                Accept: 'application/json',
                'X-CSRF-TOKEN': page.props.csrf_token,
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: JSON.stringify({
                context: buildContextPayload(),
            }),
        });

        if (!response.ok) {
            return;
        }

        const payload = await response.json();
        if (!payload.thread) {
            return;
        }

        activeThreadId.value = payload.thread.id;
        messages.value = Array.isArray(payload.messages) ? payload.messages : [];
        syncThreads(payload.thread);
        teaser.value = payload.teaser ?? '';

        if (!isOpen.value) {
            if (payload.auto_open) {
                isOpen.value = true;
            } else {
                const hasUrgentNews = payload.has_urgent_news ?? true;
                unreadCount.value = hasUrgentNews ? 1 : 0;
                showTeaser.value = hasUrgentNews && teaser.value.trim().length > 0;
            
                if (showTeaser.value) {
                    window.setTimeout(() => {
                        showTeaser.value = false;
                    }, 10000);
                }
            }
        }
    } catch {
        // Keep silent for proactive hints
    }
};

const scheduleAutoOverview = (delay = 5000) => {
    clearAutoOverviewTimer();

    if (!configured.value || sessionStorage.getItem(sessionOverviewKey.value) === '1') {
        return;
    }

    autoOverviewTimer = window.setTimeout(() => {
        ensureAutoOverview();
    }, delay);
};

const stopRecording = () => {
    if (mediaRecorder && mediaRecorder.state !== 'inactive') {
        mediaRecorder.stop();
        isRecording.value = false;
    }
};

const transcribeAudio = async (audioBlob: Blob) => {
    isLoading.value = true;
    errorMessage.value = '';

    const formData = new FormData();
    formData.append('audio', audioBlob, 'voice.webm');

    try {
        const response = await fetch('/ai-assistant/transcribe', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': page.props.csrf_token,
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: formData,
        });

        const payload = await response.json();

        if (!response.ok) {
            errorMessage.value = payload.message ?? 'Transcription failed.';
            showReportBox.value = true;
        } else if (payload.text) {
            prompt.value = prompt.value ? prompt.value + ' ' + payload.text : payload.text;
        }
    } catch (error) {
        errorMessage.value = error instanceof Error ? error.message : 'Transcription failed.';
        showReportBox.value = true;
    } finally {
        isLoading.value = false;
    }
};

const toggleRecording = async () => {
    if (isRecording.value) {
        stopRecording();
        return;
    }

    try {
        const stream = await navigator.mediaDevices.getUserMedia({ audio: true });
        mediaRecorder = new MediaRecorder(stream);
        audioChunks = [];

        mediaRecorder.addEventListener('dataavailable', (event) => {
            if (event.data.size > 0) {
                audioChunks.push(event.data);
            }
        });

        mediaRecorder.addEventListener('stop', async () => {
            const audioBlob = new Blob(audioChunks, { type: 'audio/webm' });
            stream.getTracks().forEach((track) => track.stop());
            await transcribeAudio(audioBlob);
        });

        mediaRecorder.start();
        isRecording.value = true;
    } catch (error) {
        if (error instanceof DOMException && error.name === 'NotAllowedError') {
            errorMessage.value = 'Mikrofon gesperrt. Bitte klicke im Browser auf Zulassen oder nutze HTTPS statt einer IP-Adresse.';
        } else {
            const extra = error instanceof Error ? error.message : String(error);
            errorMessage.value = 'Mikrofon nicht verfügbar. Läuft die Verbindung über HTTPS oder Localhost? (' + extra + ')';
        }
        showReportBox.value = true;
    }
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
                Accept: 'application/json',
                'X-CSRF-TOKEN': page.props.csrf_token,
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: JSON.stringify({
                prompt: prompt.value.trim(),
                thread_id: activeThreadId.value,
                context: buildContextPayload(),
            }),
        });

        const payload = await response.json();

        if (!response.ok) {
            errorMessage.value = payload.message ?? t('ai.dock.requestFailed');
            showReportBox.value = true;
            return;
        }

        if (payload.meta?.ui_actions?.length) {
            payload.meta.ui_actions.forEach((action: any) => {
                if (action.action === 'navigate_to' && action.payload?.url) {
                    router.visit(action.payload.url);
                } else if (action.action === 'plan_route_nearby') {
                    router.visit('/maps');
                } else {
                    const event = new CustomEvent('ai-action', { detail: action });
                    window.dispatchEvent(event);
                }
            });
        }

        prompt.value = '';
        activeThreadId.value = payload.thread?.id ?? activeThreadId.value;
        messages.value = Array.isArray(payload.messages) ? payload.messages : [];

        if (payload.thread) {
            syncThreads(payload.thread);
        }
    } catch (error) {
        errorMessage.value = error instanceof Error ? error.message : t('ai.dock.requestFailed');
        showReportBox.value = true;
    } finally {
        isLoading.value = false;
    }
};

const sendReport = async () => {
    if (!canReport.value) {
        return;
    }

    isReporting.value = true;

    try {
        const response = await fetch('/ai-assistant/report', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                Accept: 'application/json',
                'X-CSRF-TOKEN': page.props.csrf_token,
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: JSON.stringify({
                thread_id: activeThreadId.value,
                issue: reportIssue.value.trim(),
                error_detail: errorMessage.value,
                current_url: window.location.href,
                current_page: currentPageLabel.value,
            }),
        });

        const payload = await response.json();

        if (!response.ok) {
            errorMessage.value = payload.message ?? t('ai.dock.reportFailed');
            showReportBox.value = true;
            return;
        }

        reportIssue.value = '';
        errorMessage.value = '';
        showReportBox.value = false;
    } catch (error) {
        errorMessage.value = error instanceof Error ? error.message : t('ai.dock.reportFailed');
        showReportBox.value = true;
    } finally {
        isReporting.value = false;
    }
};

const clearConversation = () => {
    messages.value = [];
    activeThreadId.value = null;
    prompt.value = '';
    errorMessage.value = '';
    reportIssue.value = '';
    showReportBox.value = false;
};

const ensureGeolocation = () => {
    if (userLocation.value || !navigator.geolocation) return;
    
    // Only query if not already processing
    navigator.geolocation.getCurrentPosition(
        (pos) => {
            userLocation.value = {
                lat: pos.coords.latitude,
                lng: pos.coords.longitude,
            };
        },
        () => {
            // Silently fail if denied
        },
        { timeout: 10000 }
    );
};

onMounted(async () => {
    isOpen.value = window.localStorage.getItem(STORAGE_KEY) === '1';
    await loadThreads();
    if (activeThreadId.value) {
        await loadThread(activeThreadId.value, { open: false });
    }
    
    // Check if permission was already granted previously to load silently
    try {
        const result = await navigator.permissions.query({ name: 'geolocation' });
        if (result.state === 'granted') {
            ensureGeolocation();
        }
    } catch {
        // ignore
    }
    
    // Listen for proactive background triggers (e.g. from empty search states)
    window.addEventListener('ai-trigger-hidden-prompt', async (e: any) => {
        if (e.detail?.prompt && !isLoading.value) {
            prompt.value = e.detail.prompt;
            isOpen.value = true;
            await submitPrompt();
        }
    });
    
    scheduleAutoOverview();
});

watch(isOpen, async (value) => {
    window.localStorage.setItem(STORAGE_KEY, value ? '1' : '0');

    if (value) {
        resetUnread();
        ensureGeolocation();

        if (!activeThreadId.value && threads.value.length > 0) {
            await loadThread(threads.value[0].id);
        }
        scrollToBottom();
    }
});

watch(messages, () => {
    scrollToBottom();
}, { deep: true });

watch(currentUrl, () => {
    showHistory.value = false;
    reportIssue.value = '';
    scheduleAutoOverview();
});

const formatMessage = (text: string) => {
    if (!text) return '';
    let html = text.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
    html = html.replace(/\*\*(.*?)\*\*/g, '<strong class="text-white">$1</strong>');
    html = html.replace(/\[(.*?)\]\((.*?)\)/g, '<a href="$2" target="_blank" class="text-sky-400 hover:text-sky-300 hover:underline font-medium">$1</a>');
    html = html.replace(/\n/g, '<br/>');
    return html;
};
</script>

<template>
    <div class="pointer-events-none fixed right-5 bottom-5 z-40 flex flex-col items-end gap-3">
        <Transition
            enter-active-class="transition duration-200 ease-out"
            enter-from-class="translate-y-2 opacity-0"
            enter-to-class="translate-y-0 opacity-100"
            leave-active-class="transition duration-150 ease-in"
            leave-from-class="translate-y-0 opacity-100"
            leave-to-class="translate-y-2 opacity-0"
        >
            <button
                v-if="showTeaser && teaser"
                type="button"
                class="pointer-events-auto max-w-[360px] rounded-2xl border border-white/10 bg-[#17181d] px-4 py-3 text-left text-sm text-white shadow-[0_18px_60px_rgba(0,0,0,0.42)]"
                @click="isOpen = true"
            >
                <div class="flex items-center gap-2 text-[11px] font-black uppercase tracking-[0.2em] text-sky-300">
                    <Sparkles class="h-3.5 w-3.5" />
                    {{ t('ai.dock.smartHint') }}
                </div>
                <p class="mt-2 break-words [overflow-wrap:anywhere] text-sm leading-6 text-white/88">
                    {{ teaser }}
                </p>
            </button>
        </Transition>

        <Button
            type="button"
            size="lg"
            class="pointer-events-auto relative h-14 rounded-full border border-white/10 bg-[#141417] px-5 text-white shadow-[0_24px_80px_rgba(0,0,0,0.45)] hover:bg-[#1a1a1f]"
            @click="isOpen = true"
        >
            <Sparkles class="mr-2 h-4 w-4 text-sky-300" />
            {{ t('ai.dock.open') }}
            <span
                v-if="unreadCount > 0"
                class="absolute -top-1 -right-1 flex h-6 min-w-6 items-center justify-center rounded-full bg-sky-400 px-1 text-[11px] font-black text-black"
            >
                {{ unreadCount }}
            </span>
        </Button>
    </div>

    <Transition
        enter-active-class="transition duration-200 ease-out"
        enter-from-class="translate-y-3 opacity-0"
        enter-to-class="translate-y-0 opacity-100"
        leave-active-class="transition duration-150 ease-in"
        leave-from-class="translate-y-0 opacity-100"
        leave-to-class="translate-y-3 opacity-0"
    >
        <div
            v-if="isOpen"
            class="pointer-events-none fixed right-5 bottom-24 z-40 flex h-[800px] max-h-[calc(100vh-8rem)] w-[min(480px,calc(100vw-1.5rem))] flex-col overflow-hidden rounded-[28px] border border-white/10 bg-[#0d0e12] text-white shadow-[0_34px_120px_rgba(0,0,0,0.52)]"
        >
            <div class="pointer-events-auto border-b border-white/8 bg-white/[0.03] px-5 py-4 text-left">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <div class="flex items-center gap-2">
                            <Sparkles class="h-4 w-4 shrink-0 text-sky-300" />
                            <p class="truncate text-base font-black text-white">
                                GL-AI
                            </p>
                        </div>
                        <p class="mt-1 break-words text-sm text-white/55">
                            {{ t('ai.dock.subtitle') }}
                        </p>
                    </div>

                    <div class="flex items-center gap-2">
                        <Button
                            type="button"
                            variant="ghost"
                            size="icon"
                            class="h-9 w-9 rounded-full text-white/65 hover:bg-white/8 hover:text-white"
                            @click="showHistory = !showHistory"
                        >
                            <History class="h-4 w-4" />
                        </Button>
                        <Button
                            type="button"
                            variant="ghost"
                            size="icon"
                            class="h-9 w-9 rounded-full text-white/65 hover:bg-white/8 hover:text-white"
                            @click="clearConversation"
                        >
                            <RefreshCw class="h-4 w-4" />
                        </Button>
                        <Button
                            type="button"
                            variant="ghost"
                            size="icon"
                            class="h-9 w-9 rounded-full text-white/65 hover:bg-white/8 hover:text-white"
                            @click="isOpen = false"
                        >
                            <X class="h-4 w-4" />
                        </Button>
                    </div>
                </div>

                <div class="mt-4 flex flex-wrap gap-2 text-[11px]">
                    <span class="rounded-full border border-white/10 bg-white/[0.04] px-3 py-1 font-semibold text-white/65">
                        {{ t('ai.dock.page') }}: {{ currentPageLabel }}
                    </span>
                    <span class="rounded-full border border-white/10 bg-white/[0.04] px-3 py-1 font-semibold capitalize text-white/65">
                        {{ t('ai.dock.area') }}: {{ currentArea }}
                    </span>
                </div>
            </div>

            <div class="pointer-events-auto flex min-h-0 flex-1 flex-col">
                <div v-if="showHistory" class="border-b border-white/8 bg-white/[0.02] px-5 py-3">
                    <div class="mb-2 flex items-center gap-2 text-[11px] font-black uppercase tracking-[0.22em] text-white/35">
                        <History class="h-3.5 w-3.5" />
                        {{ t('ai.dock.history') }}
                    </div>
                    <div v-if="isLoadingThreads" class="text-sm text-white/45">
                        {{ t('common.loading') }}
                    </div>
                    <div v-else-if="threads.length === 0" class="text-sm text-white/45">
                        {{ t('ai.dock.noHistory') }}
                    </div>
                    <div v-else class="max-h-44 space-y-2 overflow-y-auto pr-1">
                        <button
                            v-for="thread in threads"
                            :key="thread.id"
                            type="button"
                            class="w-full rounded-2xl border border-white/10 bg-white/[0.03] px-3 py-3 text-left transition hover:bg-white/[0.06]"
                            @click="loadThread(thread.id)"
                        >
                            <div class="truncate text-sm font-semibold text-white">
                                {{ thread.title || t('ai.dock.untitled') }}
                            </div>
                            <div class="mt-1 line-clamp-2 text-xs leading-5 text-white/50">
                                {{ thread.last_message_preview || t('ai.dock.noPreview') }}
                            </div>
                        </button>
                    </div>
                </div>

                <ScrollArea class="min-h-0 flex-1">
                    <div class="space-y-4 px-5 py-5">
                        <div
                            v-if="!configured"
                            class="rounded-2xl border border-amber-500/20 bg-amber-500/10 px-4 py-3 text-sm text-amber-200"
                        >
                            {{ t('ai.status.missing') }}
                        </div>

                        <div v-if="messages.length === 0" class="space-y-4">
                            <div class="rounded-3xl border border-white/10 bg-white/[0.03] p-4">
                                <div class="flex items-center gap-2">
                                    <Bot class="h-4 w-4 text-sky-300" />
                                    <p class="text-sm font-semibold text-white">{{ t('ai.dock.welcomeTitle') }}</p>
                                </div>
                                <p class="mt-2 text-sm leading-6 text-white/58">
                                    {{ t('ai.dock.welcomeDescription') }}
                                </p>
                            </div>

                            <div class="space-y-2">
                                <p class="text-[11px] font-black uppercase tracking-[0.24em] text-white/30">
                                    {{ t('ai.suggestions') }}
                                </p>
                                <div class="flex flex-wrap gap-2">
                                    <button
                                        v-for="suggestion in suggestions"
                                        :key="suggestion"
                                        type="button"
                                        class="rounded-full border border-white/10 bg-white/[0.04] px-3 py-2 text-left text-xs font-semibold text-white/75 transition hover:bg-white/[0.08] hover:text-white"
                                        @click="applySuggestion(suggestion)"
                                    >
                                        {{ suggestion }}
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div
                            v-for="(message, index) in messages"
                            :key="message.id ?? `${message.role}-${message.created_at}-${index}`"
                            :class="[
                                'rounded-3xl border px-4 py-3 shadow-[0_12px_35px_rgba(0,0,0,0.18)]',
                                message.role === 'assistant'
                                    ? 'border-white/10 bg-white/[0.04] text-white'
                                    : 'ml-8 border-sky-500/30 bg-sky-500/10 text-sky-50',
                            ]"
                        >
                            <div class="mb-2 flex items-center gap-2 text-[11px] font-black uppercase tracking-[0.24em]">
                                <Bot v-if="message.role === 'assistant'" class="h-3.5 w-3.5 text-sky-300" />
                                <User v-else class="h-3.5 w-3.5 text-sky-200" />
                                <span class="text-white/45">
                                    {{ message.role === 'assistant' ? t('ai.dock.assistant') : t('ai.dock.you') }}
                                </span>

                            </div>
                            <div class="break-words [overflow-wrap:anywhere] whitespace-pre-wrap text-sm leading-6 text-white/82" v-html="formatMessage(message.content)">
                            </div>
                        </div>

                        <div
                            v-if="isLoading"
                            class="rounded-3xl border border-white/10 bg-white/[0.03] px-4 py-3 text-sm text-white/65"
                        >
                            {{ t('ai.sending') }}
                        </div>

                        <div
                            v-if="errorMessage"
                            class="rounded-3xl border border-rose-500/20 bg-rose-500/10 px-4 py-3 text-sm text-rose-200"
                        >
                            {{ errorMessage }}
                        </div>
                        <div ref="scrollAnchor" class="h-1"></div>
                    </div>
                </ScrollArea>

                <div class="border-t border-white/8 bg-white/[0.025] px-5 py-4">
                    <div v-if="shouldOfferReport" class="mb-4 rounded-2xl border border-white/8 bg-white/[0.03] px-4 py-3">
                        <div class="flex items-center gap-2 text-[11px] font-black uppercase tracking-[0.22em] text-white/35">
                            <AlertTriangle class="h-3.5 w-3.5 text-amber-300" />
                            {{ t('ai.dock.reportTitle') }}
                        </div>
                        <p class="mt-2 text-xs leading-5 text-white/48">
                            {{ t('ai.dock.reportDescription') }}
                        </p>
                        <div v-if="errorMessage" class="mt-2 rounded-lg bg-rose-500/10 p-2 text-xs text-rose-300 border border-rose-500/20">
                            <strong>Fehler-Detail:</strong> {{ errorMessage }}
                        </div>
                        <Textarea
                            v-model="reportIssue"
                            :placeholder="t('ai.dock.reportPlaceholder')"
                            class="mt-3 min-h-[72px] resize-none rounded-2xl border-white/10 bg-[#111219] px-4 py-3 text-sm text-white placeholder:text-white/28"
                        />
                        <div class="mt-3 flex justify-end">
                            <Button
                                type="button"
                                variant="outline"
                                class="rounded-2xl border-white/10 bg-transparent text-white hover:bg-white/8"
                                :disabled="!canReport"
                                @click="sendReport"
                            >
                                {{ isReporting ? t('common.saving') : t('ai.dock.reportSend') }}
                            </Button>
                        </div>
                    </div>

                    <label class="mb-2 block text-[11px] font-black uppercase tracking-[0.24em] text-white/30">
                        {{ t('ai.promptLabel') }}
                    </label>
                    <Textarea
                        v-model="prompt"
                        :placeholder="t('ai.promptPlaceholder')"
                        class="min-h-[110px] resize-none rounded-2xl border-white/10 bg-[#111219] px-4 py-3 text-sm text-white placeholder:text-white/28"
                        @keydown.enter.exact.prevent="submitPrompt"
                    />

                    <div class="mt-3 flex items-center justify-between gap-3">
                        <p class="text-xs text-white/36">
                            {{ t('ai.dock.footerHint') }}
                        </p>

                        <div class="flex items-center gap-2">
                            <Button
                                type="button"
                                variant="outline"
                                :class="[
                                    'rounded-2xl border-white/10 px-3 text-white transition-colors duration-200 disabled:cursor-not-allowed disabled:opacity-50',
                                    isRecording ? 'bg-rose-500/20 text-rose-300 hover:bg-rose-500/30 border-rose-500/50' : 'bg-transparent hover:bg-white/8'
                                ]"
                                :disabled="isLoading"
                                @click="toggleRecording"
                            >
                                <Square v-if="isRecording" class="h-4 w-4" />
                                <Mic v-else class="h-4 w-4" />
                            </Button>

                            <Button
                                type="button"
                                class="rounded-2xl bg-white text-black hover:bg-white/90 disabled:cursor-not-allowed disabled:opacity-50"
                                :disabled="!canSubmit"
                                @click="submitPrompt"
                            >
                                <Send class="mr-2 h-4 w-4" />
                                {{ t('ai.send') }}
                            </Button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </Transition>
</template>
