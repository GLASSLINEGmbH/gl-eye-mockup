<script setup lang="ts">
import { File, Upload, Plus, Download } from 'lucide-vue-next';
import { Button } from '@/shared/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/shared/components/ui/card';
import type { LeadFile } from '../types';
import { formatDate } from '@/shared/lib/formatters';

const props = defineProps<{
    leadId: number;
    files?: LeadFile[];
}>();

import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import { toast } from 'vue-sonner';

const fileInput = ref<HTMLInputElement | null>(null);

const triggerUpload = () => {
    fileInput.value?.click();
};

const handleFileChange = (event: Event) => {
    const target = event.target as HTMLInputElement;
    if (target.files && target.files.length > 0) {
        const file = target.files[0];
        const formData = new FormData();
        formData.append('file', file);

        router.post(`/leads/${props.leadId}/files`, formData, {
            preserveScroll: true,
            onSuccess: () => {
                toast.success('Datei erfolgreich hochgeladen');
                target.value = ''; // Reset input
            },
            onError: () => {
                toast.error('Fehler beim Hochladen der Datei');
            }
        });
    }
};

</script>

<template>
    <Card
        class="overflow-hidden border border-zinc-200/50 dark:border-white/5 bg-white/50 dark:bg-zinc-900/50 backdrop-blur-xl shadow-sm">
        <CardHeader class="border-b border-border bg-muted/50 pb-3 h-14 flex items-center justify-between flex-row">
            <CardTitle
                class="flex items-center gap-3 text-sm font-bold uppercase tracking-wider text-muted-foreground pt-0">
                <File class="h-4 w-4" />
                Dateien
            </CardTitle>
            <Button variant="outline" size="sm" @click="triggerUpload"
                class="h-8 text-xs bg-background hover:bg-accent hover:text-accent-foreground border-input">
                <Plus class="h-3 w-3 mr-1" />
                Upload
            </Button>
            <input type="file" ref="fileInput" class="hidden" @change="handleFileChange" />
        </CardHeader>

        <CardContent class="pt-6 pb-6 min-h-[150px]">
            <div v-if="files && files.length > 0" class="space-y-3">
                <div v-for="file in files" :key="file.id"
                    class="flex items-center justify-between p-3 border border-border rounded-lg bg-muted/20 group transition-colors hover:bg-muted/40">
                    <div class="flex items-center gap-3 overflow-hidden">
                        <div
                            class="h-10 w-10 shrink-0 rounded-lg bg-blue-500/10 flex items-center justify-center text-blue-500">
                            <File class="h-5 w-5" />
                        </div>
                        <div class="truncate">
                            <p class="font-bold text-sm text-foreground truncate" :title="file.title || file.filename">
                                {{
                                    file.title || file.filename }}</p>
                            <p class="text-[10px] font-bold uppercase tracking-wider text-muted-foreground mt-0.5">{{
                                formatDate(file.created_at) }} • {{ file.user?.name }}</p>
                        </div>
                    </div>
                    <a :href="file.path" :download="file.filename"
                        class="p-2 text-muted-foreground hover:text-foreground transition-colors">
                        <Download class="h-4 w-4" />
                    </a>
                </div>
            </div>
            <div v-else class="text-center text-muted-foreground py-4 text-sm font-medium">
                Keine Dateien vorhanden.
            </div>
        </CardContent>
    </Card>
</template>
