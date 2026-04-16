<script setup lang="ts">
import { ref } from 'vue';
import { useForm, router } from '@inertiajs/vue3';
import { toast } from 'vue-sonner';
import { Plus, StickyNote, Pencil, Trash2, User } from 'lucide-vue-next';
import { Button } from '@/shared/components/ui/button';
import { Textarea } from '@/shared/components/ui/textarea';
import { Card, CardContent, CardHeader, CardTitle } from '@/shared/components/ui/card';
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
import type { LeadNote } from '../types';
import { formatDate } from '@/shared/lib/formatters';
import {
    addNote as addNoteAction,
    updateNote as updateNoteAction,
    deleteNote as deleteNoteAction
} from '@/actions/Src/Presentation/LeadsManagement/Controllers/LeadsController';

const props = defineProps<{
    leadId: number;
    notes?: LeadNote[];
}>();

const isAdding = ref(false);
const editingNoteId = ref<number | null>(null);
const showDeleteDialog = ref(false);
const noteIdToDelete = ref<number | null>(null);

const form = useForm({
    note: '',
});

const startAdding = () => {
    isAdding.value = true;
    editingNoteId.value = null;
    form.defaults({
        note: '',
    });
    form.reset();
    form.clearErrors();
};

const startEditing = (note: LeadNote) => {
    editingNoteId.value = note.id;
    isAdding.value = true;
    form.defaults({
        note: note.note,
    });
    form.reset();
    form.clearErrors();
};

const cancel = () => {
    isAdding.value = false;
    editingNoteId.value = null;
    form.reset();
    form.clearErrors();
};

const submit = () => {
    if (!form.note) return;

    if (editingNoteId.value) {
        form.patch(updateNoteAction.url(editingNoteId.value), {
            only: ['lead', 'activities'],
            onSuccess: () => {
                isAdding.value = false;
                editingNoteId.value = null;
                form.reset();
                toast.success('Notiz aktualisiert');
            },
        });
    } else {
        form.post(addNoteAction.url(props.leadId), {
            only: ['lead', 'activities'],
            onSuccess: () => {
                isAdding.value = false;
                form.reset();
                toast.success('Notiz hinzugefügt');
            },
        });
    }
};

const confirmDelete = (id: number) => {
    noteIdToDelete.value = id;
    showDeleteDialog.value = true;
};

const handleDelete = () => {
    if (noteIdToDelete.value) {
        router.delete(deleteNoteAction.url(noteIdToDelete.value), {
            only: ['lead', 'activities'],
            onSuccess: () => {
                toast.success('Notiz gelöscht');
                showDeleteDialog.value = false;
                noteIdToDelete.value = null;
            },
        });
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
                <StickyNote class="h-4 w-4" />
                Notizen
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
                    <Textarea v-model="form.note" placeholder="Notiz eingeben..."
                        class="min-h-[120px] bg-background border-input text-foreground p-4 focus:ring-primary/20" />
                    <p v-if="form.errors.note" class="text-xs text-destructive mt-1">{{ form.errors.note }}</p>
                </div>
                <div class="flex items-center gap-3 pt-2">
                    <Button @click="submit" :disabled="form.processing || !form.note" class="px-6">
                        {{ editingNoteId ? 'Aktualisieren' : 'Hinzufügen' }}
                    </Button>
                    <Button variant="ghost" @click="cancel" class="px-6">
                        Abbrechen
                    </Button>
                </div>
            </div>

            <!-- List View -->
            <div v-else-if="notes && notes.length > 0" class="space-y-3">
                <div v-for="note in notes" :key="note.id"
                    class="group relative flex items-start justify-between p-4 border border-border rounded-xl bg-muted/30 hover:bg-muted/50 transition-all">
                    <div class="flex items-start gap-4">
                        <div
                            class="mt-1 flex h-8 w-8 items-center justify-center rounded-lg bg-background border border-border text-muted-foreground">
                            <User class="h-4 w-4" />
                        </div>
                        <div>
                            <p class="text-sm text-foreground leading-relaxed whitespace-pre-wrap">{{ note.note }}</p>
                            <p v-if="note.user" class="text-[10px] text-muted-foreground mt-2 font-medium">
                                Erstellt von: {{ note.user.name }}
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <div
                            class="px-2.5 py-1 rounded-full bg-background border border-border text-[10px] font-bold text-muted-foreground whitespace-nowrap">
                            {{ formatDate(note.created_at) }}
                        </div>
                        <div
                            class="flex items-center gap-1 opacity-100 sm:opacity-0 sm:group-hover:opacity-100 transition-opacity">
                            <button @click="startEditing(note)"
                                class="p-1.5 text-muted-foreground hover:text-primary transition-colors">
                                <Pencil class="h-3.5 w-3.5" />
                            </button>
                            <button @click="confirmDelete(note.id)"
                                class="p-1.5 text-muted-foreground hover:text-destructive transition-colors">
                                <Trash2 class="h-3.5 w-3.5" />
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <div v-else-if="!isAdding" class="text-center text-muted-foreground py-8 text-sm font-medium">
                Keine Notizen vorhanden.
            </div>
        </CardContent>

        <AlertDialog v-model:open="showDeleteDialog">
            <AlertDialogContent>
                <AlertDialogHeader>
                    <AlertDialogTitle>Notiz löschen</AlertDialogTitle>
                    <AlertDialogDescription>
                        Sind Sie sicher, dass Sie diese Notiz löschen möchten? Dieser Vorgang kann nicht rückgängig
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
