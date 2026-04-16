<script setup lang="ts">
import { ref, computed } from 'vue';
import { useForm } from 'vee-validate';
import { toTypedSchema } from '@vee-validate/zod';
import { z } from 'zod';
import { router } from '@inertiajs/vue3';
import { type DateValue, getLocalTimeZone, today, DateFormatter, startOfYear, endOfYear, startOfMonth, endOfMonth } from '@internationalized/date';
import { type DateRange } from 'reka-ui';
import { type Ref } from 'vue';
import { cn } from '@/shared/lib/utils';
import { importSalesViewer } from '@/actions/Src/Presentation/LeadsManagement/Controllers/LeadsController';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/shared/components/ui/dialog';
import { Button } from '@/shared/components/ui/button';
import { Label } from '@/shared/components/ui/label';
import { RadioGroup, RadioGroupItem } from '@/shared/components/ui/radio-group';
import { Input } from '@/shared/components/ui/input';
import { Alert, AlertDescription } from '@/shared/components/ui/alert';
import { Progress } from '@/shared/components/ui/progress';
import { Popover, PopoverContent, PopoverTrigger } from '@/shared/components/ui/popover';
import { Calendar } from '@/shared/components/ui/calendar';
import { RefreshCw, Upload, Zap, Layers, Info, CheckCircle2, AlertTriangle, Calendar as CalendarIcon } from 'lucide-vue-next';

interface Props {
    open: boolean;
}

const props = defineProps<Props>();
const emit = defineEmits<{
    (e: 'update:open', value: boolean): void;
    (e: 'import-complete', result: { success: boolean; message: string }): void;
}>();

// Zod schema for form validation
const importSchema = z.object({
    mode: z.enum(['queue', 'chunked']).default('queue'),
    chunkSize: z.number().min(10).max(100).default(50),
    dateFrom: z.string().optional(),
    dateTo: z.string().optional(),
});

const { values, setFieldValue, handleSubmit, errors, isSubmitting } = useForm({
    validationSchema: toTypedSchema(importSchema),
    initialValues: {
        mode: 'queue' as 'queue' | 'chunked',
        chunkSize: 50,
        dateFrom: '',
        dateTo: '',
    },
});

const df = new DateFormatter('de-DE', {
    dateStyle: 'medium',
});

const date = ref<DateRange>() as Ref<DateRange>;

// Watch for date changes and update form
const onDateSelect = (newDate: any) => {
    if (newDate?.start) {
        setFieldValue('dateFrom', newDate.start.toString());
    } else {
        setFieldValue('dateFrom', '');
    }
    
    if (newDate?.end) {
        setFieldValue('dateTo', newDate.end.toString());
    } else {
        setFieldValue('dateTo', '');
    }
};

// Date range presets
// Note: SalesViewer requires `to` to be <= today (not in the future).
const setPreset = (preset: 'today' | 'yesterday' | 'last7Days' | 'thisWeek' | 'lastWeek' | 'thisMonth' | 'lastMonth' | 'thisYear' | 'lastYear') => {
    const now = today(getLocalTimeZone());
    let start: DateValue;
    let end: DateValue;

    switch (preset) {
        case 'today':
            start = end = now;
            break;
        case 'yesterday':
            start = end = now.subtract({ days: 1 });
            break;
        case 'last7Days':
            start = now.subtract({ days: 6 });
            end = now;
            break;
        case 'thisWeek':
            // Monday = 1, Sunday = 0 (in JS getDay)
            // We want Monday as start of week
            const dayOfWeek = now.toDate(getLocalTimeZone()).getDay();
            const daysToMonday = dayOfWeek === 0 ? -6 : -(dayOfWeek - 1);
            start = now.add({ days: daysToMonday });
            // End at today (week-to-date) to avoid future dates
            end = now;
            break;
        case 'lastWeek':
            const lastWeekDate = now.subtract({ weeks: 1 });
            const dayOfWeekLast = lastWeekDate.toDate(getLocalTimeZone()).getDay();
            const daysToMondayLast = dayOfWeekLast === 0 ? -6 : -(dayOfWeekLast - 1);
            start = lastWeekDate.add({ days: daysToMondayLast });
            end = start.add({ days: 6 });
            break;
        case 'thisMonth':
            start = startOfMonth(now);
            // End at today (month-to-date) to avoid future dates
            end = now;
            break;
        case 'lastMonth':
            const lastMonthDate = now.subtract({ months: 1 });
            start = startOfMonth(lastMonthDate);
            end = endOfMonth(lastMonthDate);
            break;
        case 'thisYear':
            start = startOfYear(now);
            // End at today (year-to-date) to avoid future dates
            end = now;
            break;
        case 'lastYear':
            const lastYearDate = now.subtract({ years: 1 });
            start = startOfYear(lastYearDate);
            end = endOfYear(lastYearDate);
            break;
    }

    date.value = { start, end };
    onDateSelect({ start, end });
};

const isImporting = ref(false);
const importResult = ref<{ success: boolean; message: string } | null>(null);
const progress = ref(0);

const modeDescriptions = {
    queue: 'Schnellste Option. Leads werden im Hintergrund importiert. Sie können weiterarbeiten.',
    chunked: 'Synchroner Import in Blöcken. Sie sehen den Fortschritt in Echtzeit.',
};

const onSubmit = handleSubmit(async (formValues) => {
    isImporting.value = true;
    importResult.value = null;
    progress.value = 0;

    try {
        const action = importSalesViewer();

        router.post(action.url, {
            mode: formValues.mode,
            chunk_size: formValues.chunkSize,
            date_from: formValues.dateFrom || undefined,
            date_to: formValues.dateTo || undefined,
        }, {
            preserveState: true,
            preserveScroll: true,
            onSuccess: (page) => {
                const flash = page.props.flash as Record<string, string> | undefined;
                const message = flash?.success || flash?.info || 'Import gestartet';

                importResult.value = {
                    success: true,
                    message,
                };

                emit('import-complete', importResult.value);

                // Close dialog after short delay
                setTimeout(() => {
                    emit('update:open', false);
                }, 2000);
            },
            onError: (errors) => {
                const errorMessage = Object.values(errors).flat().join(', ') || 'Import fehlgeschlagen';
                importResult.value = {
                    success: false,
                    message: errorMessage,
                };
            },
            onFinish: () => {
                isImporting.value = false;
            },
        });
    } catch (error) {
        isImporting.value = false;
        importResult.value = {
            success: false,
            message: error instanceof Error ? error.message : 'Unbekannter Fehler',
        };
    }
});

const closeDialog = () => {
    emit('update:open', false);
};
</script>

<template>
    <Dialog :open="open" @update:open="$emit('update:open', $event)">
        <DialogContent class="sm:max-w-lg">
            <DialogHeader>
                <DialogTitle class="flex items-center gap-2">
                    <Upload class="h-5 w-5 text-primary" />
                    Leads Importieren
                </DialogTitle>
                <DialogDescription>
                    Importieren Sie Leads von SalesViewer in Ihr CRM.
                </DialogDescription>
            </DialogHeader>

            <form @submit.prevent="onSubmit" class="space-y-6">
                <!-- Import Mode Selection -->
                <div class="space-y-3">
                    <Label>Import-Modus</Label>
                    <RadioGroup :model-value="values.mode"
                        @update:model-value="setFieldValue('mode', $event as 'queue' | 'chunked')"
                        class="grid grid-cols-2 gap-4">
                        <label
                            class="flex flex-col items-center justify-between rounded-lg border-2 border-muted bg-popover p-4 hover:bg-accent hover:text-accent-foreground cursor-pointer transition-colors"
                            :class="{ 'border-primary': values.mode === 'queue' }">
                            <RadioGroupItem value="queue" class="sr-only" />
                            <Zap class="mb-2 h-6 w-6" />
                            <span class="font-semibold">Queue</span>
                            <span class="text-xs text-muted-foreground text-center mt-1">
                                Hintergrund
                            </span>
                        </label>
                        <label
                            class="flex flex-col items-center justify-between rounded-lg border-2 border-muted bg-popover p-4 hover:bg-accent hover:text-accent-foreground cursor-pointer transition-colors"
                            :class="{ 'border-primary': values.mode === 'chunked' }">
                            <RadioGroupItem value="chunked" class="sr-only" />
                            <Layers class="mb-2 h-6 w-6" />
                            <span class="font-semibold">Chunked</span>
                            <span class="text-xs text-muted-foreground text-center mt-1">
                                Synchron
                            </span>
                        </label>
                    </RadioGroup>
                    <p class="text-sm text-muted-foreground flex items-start gap-2">
                        <Info class="h-4 w-4 mt-0.5 shrink-0" />
                        {{ modeDescriptions[values.mode as keyof typeof modeDescriptions] }}
                    </p>
                </div>

                <!-- Chunk Size (only for chunked mode) -->
                <div v-if="values.mode === 'chunked'" class="space-y-2">
                    <Label for="chunkSize">Block-Größe</Label>
                    <Input id="chunkSize" type="number" :model-value="values.chunkSize"
                        @update:model-value="setFieldValue('chunkSize', Number($event))" min="10" max="100"
                        class="w-32" />
                    <p class="text-xs text-muted-foreground">
                        Anzahl der Sessions pro Block (10-100)
                    </p>
                </div>

                <!-- Date Range (Optional) -->
                <div class="space-y-3">
                    <Label>Zeitraum (optional)</Label>
                    
                    <!-- Quick Presets -->
                    <div class="flex flex-wrap gap-2">
                        <Button type="button" size="sm" variant="outline" @click="setPreset('today')">
                            Heute
                        </Button>
                        <Button type="button" size="sm" variant="outline" @click="setPreset('yesterday')">
                            Gestern
                        </Button>
                        <Button type="button" size="sm" variant="outline" @click="setPreset('last7Days')">
                            Letzte 7 Tage
                        </Button>
                        <Button type="button" size="sm" variant="outline" @click="setPreset('thisWeek')">
                            Diese Woche
                        </Button>
                        <Button type="button" size="sm" variant="outline" @click="setPreset('lastWeek')">
                            Letzte Woche
                        </Button>
                        <Button type="button" size="sm" variant="outline" @click="setPreset('thisMonth')">
                            Dieser Monat
                        </Button>
                        <Button type="button" size="sm" variant="outline" @click="setPreset('lastMonth')">
                            Letzter Monat
                        </Button>
                        <Button type="button" size="sm" variant="outline" @click="setPreset('thisYear')">
                            Dieses Jahr ({{ today(getLocalTimeZone()).year }})
                        </Button>
                        <Button type="button" size="sm" variant="outline" @click="setPreset('lastYear')">
                            Letztes Jahr ({{ today(getLocalTimeZone()).year - 1 }})
                        </Button>
                    </div>

                    <!-- Calendar Picker -->
                    <div class="grid gap-2">
                        <Popover>
                            <PopoverTrigger as-child>
                                <Button id="date" :variant="'outline'" :class="cn(
                                    'w-full justify-start text-left font-normal',
                                    (!date || !date.start) && 'text-muted-foreground'
                                )">
                                    <CalendarIcon class="mr-2 h-4 w-4" />
                                    <span>
                                        {{
                                            date && date.start
                                                ? (date.end ? `${df.format(date.start.toDate(getLocalTimeZone()))} - ${df.format(date.end.toDate(getLocalTimeZone()))}` : df.format(date.start.toDate(getLocalTimeZone())))
                                                : "Zeitraum wählen"
                                        }}
                                    </span>
                                </Button>
                            </PopoverTrigger>
                            <PopoverContent class="w-auto p-0" align="start">
                                <!-- @vue-ignore -->
                                <Calendar v-model="date" mode="range" :number-of-months="2"
                                    @update:model-value="onDateSelect" />
                            </PopoverContent>
                        </Popover>
                    </div>
                </div>

                <!-- Progress/Result -->
                <div v-if="isImporting" class="space-y-2">
                    <div class="flex items-center gap-2 text-sm">
                        <RefreshCw class="h-4 w-4 animate-spin" />
                        <span>Importiere Leads...</span>
                    </div>
                    <Progress :model-value="progress" class="h-2" />
                </div>

                <Alert v-if="importResult" :variant="importResult.success ? 'default' : 'destructive'">
                    <component :is="importResult.success ? CheckCircle2 : AlertTriangle" class="h-4 w-4" />
                    <AlertDescription>
                        {{ importResult.message }}
                    </AlertDescription>
                </Alert>

                <DialogFooter class="gap-2 sm:gap-0">
                    <Button type="button" variant="outline" @click="closeDialog" :disabled="isImporting">
                        Abbrechen
                    </Button>
                    <Button type="submit" :disabled="isImporting">
                        <RefreshCw v-if="isImporting" class="mr-2 h-4 w-4 animate-spin" />
                        <Upload v-else class="mr-2 h-4 w-4" />
                        {{ isImporting ? 'Importiere...' : 'Import starten' }}
                    </Button>
                </DialogFooter>
            </form>
        </DialogContent>
    </Dialog>
</template>

