<script setup lang="ts">
import { ref } from 'vue';
import { useForm, router } from '@inertiajs/vue3';
import { toast } from 'vue-sonner';
import {
    storeReminder as storeReminderAction,
    updateReminder as updateReminderAction,
    deleteReminder as deleteReminderAction
} from '@/actions/Src/Presentation/LeadsManagement/Controllers/LeadsController';
import { Input } from '@/shared/components/ui/input';
import { Label } from '@/shared/components/ui/label';
import { Button } from '@/shared/components/ui/button';
import { Textarea } from '@/shared/components/ui/textarea';
import { Card, CardContent, CardHeader, CardTitle } from '@/shared/components/ui/card';
import { Bell, CheckSquare, Plus, Pencil, Trash2, Calendar, Clock } from 'lucide-vue-next';
import {
    AlertDialog,
    AlertDialogAction,
    AlertDialogCancel,
    AlertDialogContent,
    AlertDialogDescription,
    AlertDialogFooter,
    AlertDialogHeader,
    AlertDialogTitle,
} from '@/shared/components/ui/alert-dialog';
import type { LeadReminder } from '../types';
import { formatDate, formatDateTime } from '@/shared/lib/formatters';

const props = defineProps<{
    leadId: number;
    reminders?: LeadReminder[];
}>();

const isAdding = ref(false);
const editingReminderId = ref<number | null>(null);
const showDeleteDialog = ref(false);
const reminderIdToDelete = ref<number | null>(null);

const form = useForm({
    title: '',
    remind_at: '',
    notify_before_minutes: 0,
    note: '',
});

const startAdding = () => {
    isAdding.value = true;
    editingReminderId.value = null;
    form.defaults({
        title: '',
        remind_at: '',
        notify_before_minutes: 0,
        note: '',
    });
    form.reset();
    form.clearErrors();
};

const startEditing = (reminder: LeadReminder) => {
    editingReminderId.value = reminder.id;
    isAdding.value = true;
    form.defaults({
        title: reminder.title,
        remind_at: reminder.remind_at.substring(0, 16), // Format for datetime-local
        notify_before_minutes: reminder.notify_before_minutes,
        note: reminder.note || '',
    });
    form.reset();
    form.clearErrors();
};

const cancel = () => {
    isAdding.value = false;
    editingReminderId.value = null;
    form.reset();
    form.clearErrors();
};

const submit = () => {
    if (editingReminderId.value) {
        form.patch(updateReminderAction.url(editingReminderId.value), {
            only: ['lead', 'activities'],
            onSuccess: () => {
                isAdding.value = false;
                editingReminderId.value = null;
                form.reset();
                toast.success('Erinnerung aktualisiert');
            },
        });
    } else {
        form.post(storeReminderAction.url(props.leadId), {
            only: ['lead', 'activities'],
            onSuccess: () => {
                isAdding.value = false;
                form.reset();
                toast.success('Erinnerung erstellt');
            },
        });
    }
};

const confirmDelete = (id: number) => {
    reminderIdToDelete.value = id;
    showDeleteDialog.value = true;
};

const handleDelete = () => {
    if (reminderIdToDelete.value) {
        router.delete(deleteReminderAction.url(reminderIdToDelete.value), {
            only: ['lead', 'activities'],
            onSuccess: () => {
                toast.success('Erinnerung gelöscht');
                showDeleteDialog.value = false;
                reminderIdToDelete.value = null;
            },
        });
    }
};

const openPicker = (e: any) => {
    if ('showPicker' in HTMLInputElement.prototype) {
        try {
            e.target.showPicker();
        } catch (error) {
            console.error(error);
        }
    }
};
</script>

<template>
    <Card
        class="overflow-hidden border-zinc-200/50 dark:border-white/5 bg-white/50 dark:bg-zinc-900/50 backdrop-blur-xl shadow-sm">
        <CardHeader
            class="border-b border-border bg-muted/50 dark:bg-white/5 pb-3 h-14 flex items-center justify-between flex-row">
            <CardTitle
                class="flex items-center gap-3 text-sm font-bold uppercase tracking-wider text-muted-foreground pt-0">
                <Bell class="h-4 w-4" />
                Erinnerungen
            </CardTitle>
            <Button v-if="!isAdding" @click="startAdding" variant="outline" size="sm" class="h-8 text-xs">
                <Plus class="h-3 w-3 mr-1" />
                Neu
            </Button>
        </CardHeader>

        <CardContent class="pt-6 pb-6 min-h-[150px]">
            <!-- Inline Form -->
            <div v-if="isAdding"
                class="space-y-6 border border-border rounded-xl bg-muted/30 p-6 animate-in fade-in slide-in-from-top-2">
                <div class="space-y-4">
                    <div class="space-y-2">
                        <Label for="title"
                            class="text-xs font-bold text-muted-foreground uppercase tracking-wider">Titel
                            *</Label>
                        <Input id="title" v-model="form.title"
                            class="bg-background border-input text-foreground h-10 px-4" />
                        <p v-if="form.errors.title" class="text-xs text-destructive mt-1">{{ form.errors.title }}</p>
                    </div>
                    <div class="space-y-2">
                        <Label for="remind_at"
                            class="text-xs font-bold text-muted-foreground uppercase tracking-wider">Erinnerung am
                            *</Label>
                        <Input id="remind_at" type="datetime-local" v-model="form.remind_at" @click="openPicker"
                            class="bg-background border-input text-foreground h-10 px-4 custom-datetime-input" />
                        <p v-if="form.errors.remind_at" class="text-xs text-destructive mt-1">{{ form.errors.remind_at
                        }}
                        </p>
                    </div>
                    <div class="space-y-2">
                        <Label for="notify_before"
                            class="text-xs font-bold text-muted-foreground uppercase tracking-wider">Vorab
                            benachrichtigen
                            (Minuten)</Label>
                        <Input id="notify_before" type="number" v-model="form.notify_before_minutes"
                            class="bg-background border-input text-foreground h-10 px-4" />
                        <p v-if="form.errors.notify_before_minutes" class="text-xs text-destructive mt-1">{{
                            form.errors.notify_before_minutes }}</p>
                    </div>
                    <div class="space-y-2">
                        <Label for="note"
                            class="text-xs font-bold text-muted-foreground uppercase tracking-wider">Notiz</Label>
                        <Textarea id="note" v-model="form.note"
                            class="bg-background border-input text-foreground min-h-[100px] p-4" />
                        <p v-if="form.errors.note" class="text-xs text-destructive mt-1">{{ form.errors.note }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-3 pt-2">
                    <Button @click="submit" :disabled="form.processing" class="px-6">
                        {{ editingReminderId ? 'Aktualisieren' : 'Erstellen' }}
                    </Button>
                    <Button variant="ghost" @click="cancel" class="px-6">
                        Abbrechen
                    </Button>
                </div>
            </div>

            <!-- List View -->
            <div v-else-if="reminders && reminders.length > 0" class="space-y-3">
                <div v-for="reminder in reminders" :key="reminder.id"
                    class="group relative flex items-start justify-between p-4 border border-border rounded-xl bg-muted/30 hover:bg-muted/50 transition-all">
                    <div class="flex items-start gap-4">
                        <div
                            class="mt-1 flex h-8 w-8 items-center justify-center rounded-lg bg-background border border-border text-muted-foreground">
                            <Calendar v-if="reminder.is_completed" class="h-4 w-4 text-emerald-500" />
                            <Clock v-else class="h-4 w-4" />
                        </div>
                        <div>
                            <p class="font-bold text-sm text-foreground"
                                :class="{ 'line-through text-muted-foreground opacity-50': reminder.is_completed }">
                                {{ reminder.title }}
                            </p>
                            <p v-if="reminder.note" class="text-xs text-muted-foreground mt-1 leading-relaxed">{{
                                reminder.note
                            }}</p>
                            <p v-if="reminder.user" class="text-[10px] text-muted-foreground mt-2 font-medium">
                                Erstellt von: {{ reminder.user.name }}
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <div
                            class="px-2.5 py-1 rounded-full bg-background border border-border text-[10px] font-bold text-muted-foreground">
                            {{ formatDateTime(reminder.remind_at) }}
                        </div>
                        <div
                            class="flex items-center gap-1 opacity-100 sm:opacity-0 sm:group-hover:opacity-100 transition-opacity">
                            <button @click="startEditing(reminder)"
                                class="p-1.5 text-muted-foreground hover:text-primary transition-colors">
                                <Pencil class="h-3.5 w-3.5" />
                            </button>
                            <button @click="confirmDelete(reminder.id)"
                                class="p-1.5 text-muted-foreground hover:text-destructive transition-colors">
                                <Trash2 class="h-3.5 w-3.5" />
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <div v-else-if="!isAdding" class="text-center text-muted-foreground py-8 text-sm font-medium">
                Keine Erinnerungen vorhanden.
            </div>
        </CardContent>

        <AlertDialog v-model:open="showDeleteDialog">
            <AlertDialogContent>
                <AlertDialogHeader>
                    <AlertDialogTitle>Erinnerung löschen</AlertDialogTitle>
                    <AlertDialogDescription>
                        Sind Sie sicher, dass Sie diese Erinnerung löschen möchten? Dieser Vorgang kann nicht rückgängig
                        gemacht werden.
                    </AlertDialogDescription>
                </AlertDialogHeader>
                <AlertDialogFooter>
                    <AlertDialogCancel>Abbrechen</AlertDialogCancel>
                    <AlertDialogAction @click="handleDelete"
                        class="bg-destructive text-destructive-foreground hover:bg-destructive/90">
                        Löschen
                    </AlertDialogAction>
                </AlertDialogFooter>
            </AlertDialogContent>
        </AlertDialog>
    </Card>
</template>

<style scoped>
.custom-datetime-input::-webkit-calendar-picker-indicator {
    cursor: pointer;
    opacity: 0.6;
    transition: opacity 0.2s;
}

.dark .custom-datetime-input::-webkit-calendar-picker-indicator {
    filter: invert(1);
}

.custom-datetime-input::-webkit-calendar-picker-indicator:hover {
    opacity: 1;
}
</style>
