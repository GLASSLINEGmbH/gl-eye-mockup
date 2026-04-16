<script setup lang="ts">
import { ref, watch } from 'vue';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/shared/components/ui/dialog';
import { Button } from '@/shared/components/ui/button';
import { Alert, AlertTitle, AlertDescription } from '@/shared/components/ui/alert';
import { Tabs, TabsContent, TabsList, TabsTrigger } from '@/shared/components/ui/tabs';
import { AlertCircle, CheckCircle2, Play, Users, MapPin, Building2, UserX, Copy, Ghost, Link2 } from 'lucide-vue-next';
import axios from 'axios';

const props = defineProps<{
    open: boolean;
}>();

const emit = defineEmits<{
    (e: 'update:open', value: boolean): void;
    (e: 'diagnosis-complete'): void;
}>();

const loading = ref(false);
const assigning = ref(false);
const error = ref<string | null>(null);
const result = ref<any>(null);
const assignmentResult = ref<string | null>(null);
const activeTab = ref('assignment');

// Fetch diagnosis data when dialog opens
watch(() => props.open, (isOpen) => {
    if (isOpen) {
        fetchDiagnosis();
    } else {
        result.value = null;
        error.value = null;
        assignmentResult.value = null;
        activeTab.value = 'assignment';
    }
});

const fetchDiagnosis = async () => {
    loading.value = true;
    error.value = null;
    try {
        const response = await axios.get('/leads/diagnose');
        result.value = response.data.data;
    } catch (e: any) {
        error.value = e.response?.data?.message || e.message || 'Fehler bei der Diagnose';
    } finally {
        loading.value = false;
    }
};

const runAutoAssign = async () => {
    assigning.value = true;
    try {
        const response = await axios.post('/leads/auto-assign');
        assignmentResult.value = response.data.message;
        await fetchDiagnosis();
        emit('diagnosis-complete');
    } catch (e: any) {
        error.value = e.response?.data?.message || e.message || 'Fehler bei der Zuweisung';
    } finally {
        assigning.value = false;
    }
};

const processing_action = ref(false);

const archiveZombies = async () => {
    processing_action.value = true;
    try {
        const response = await axios.post('/leads/archive-zombies');
        assignmentResult.value = response.data.message;
        await fetchDiagnosis();
        emit('diagnosis-complete');
    } catch (e: any) {
        error.value = e.response?.data?.message || e.message || 'Fehler beim Archivieren';
    } finally {
        processing_action.value = false;
    }
};

const retryGeocoding = async () => {
    processing_action.value = true;
    try {
        const response = await axios.post('/leads/retry-geocoding');
        assignmentResult.value = response.data.message;
        await fetchDiagnosis();
    } catch (e: any) {
        error.value = e.response?.data?.message || e.message || 'Fehler beim Geocoding-Start';
    } finally {
        processing_action.value = false;
    }
};

const cleanAssignments = async () => {
    assigning.value = true;
    try {
        const response = await axios.post('/leads/clean-assignments');
        assignmentResult.value = response.data.message;
        await fetchDiagnosis();
        emit('diagnosis-complete');
    } catch (e: any) {
        error.value = e.response?.data?.message || e.message || 'Fehler beim Bereinigen';
    } finally {
        assigning.value = false;
    }
};

const fixStats = async () => {
    processing_action.value = true;
    try {
        const response = await axios.post('/leads/fix-missing-stats');
        assignmentResult.value = response.data.message;
        await fetchDiagnosis();
        emit('diagnosis-complete');
    } catch (e: any) {
        error.value = e.response?.data?.message || e.message || 'Fehler beim Reparieren der Statistiken';
    } finally {
        processing_action.value = false;
    }
};

const fixWrongAssignments = async () => {
    processing_action.value = true;
    try {
        const response = await axios.post('/leads/fix-wrong-assignments');
        assignmentResult.value = response.data.message;
        await fetchDiagnosis();
        emit('diagnosis-complete');
    } catch (e: any) {
        error.value = e.response?.data?.message || e.message || 'Fehler beim Korrigieren der Zuweisungen';
    } finally {
        processing_action.value = false;
    }
};
</script>

<template>
    <Dialog :open="open" @update:open="$emit('update:open', $event)">
        <DialogContent class="sm:max-w-[800px] h-[80vh] flex flex-col">
            <DialogHeader>
                <DialogTitle>Lead Diagnose Center</DialogTitle>
                <DialogDescription>
                    Umfassende Prüfung der Datenqualität und Zuweisungen.
                </DialogDescription>
            </DialogHeader>

            <div class="flex-1 overflow-y-auto py-4 space-y-6">
                <!-- Loading State -->
                <div v-if="loading && !result" class="flex items-center justify-center py-12">
                    <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-primary"></div>
                    <span class="ml-3 text-muted-foreground">Analysiere Datenbestand...</span>
                </div>

                <!-- Error State -->
                <Alert v-if="error" variant="destructive">
                    <AlertCircle class="h-4 w-4" />
                    <AlertTitle>Fehler</AlertTitle>
                    <AlertDescription>{{ error }}</AlertDescription>
                </Alert>
                
                <Alert v-if="assignmentResult" class="bg-green-50 text-green-900 border-green-200">
                    <CheckCircle2 class="h-4 w-4 text-green-600" />
                    <AlertTitle>Aktion erfolgreich</AlertTitle>
                    <AlertDescription>{{ assignmentResult }}</AlertDescription>
                </Alert>

                <!-- Result Display -->
                <div v-if="result" class="space-y-6">
                    <div class="grid grid-cols-4 gap-4">
                        <div class="bg-muted/50 p-4 rounded-lg border border-border text-center">
                            <h3 class="text-2xl font-bold">{{ result.unassigned.count }}</h3>
                            <p class="text-xs text-muted-foreground">Nicht zugewiesen</p>
                        </div>
                        <div class="bg-muted/50 p-4 rounded-lg border border-border text-center">
                            <h3 class="text-2xl font-bold">{{ result.duplicates.count }}</h3>
                            <p class="text-xs text-muted-foreground">Duplikate</p>
                        </div>
                        <div class="bg-muted/50 p-4 rounded-lg border border-border text-center">
                            <h3 class="text-2xl font-bold">{{ result.missing_data.count }}</h3>
                            <p class="text-xs text-muted-foreground">Datenlücken</p>
                        </div>
                        <div class="bg-muted/50 p-4 rounded-lg border border-border text-center">
                            <h3 class="text-2xl font-bold">{{ result.zombies.count }}</h3>
                            <p class="text-xs text-muted-foreground">Inaktiv (>90d)</p>
                        </div>
                    </div>
                    
                    <!-- Invalid Assignments Alert -->
                    <Alert v-if="result.invalid_assignments.count > 0" variant="destructive">
                        <UserX class="h-4 w-4" />
                        <AlertTitle>Ungültige Zuweisungen</AlertTitle>
                        <AlertDescription class="flex items-center justify-between">
                            <span>{{ result.invalid_assignments.count }} Leads sind Benutzern ohne Berechtigung zugewiesen.</span>
                            <Button variant="destructive" size="sm" @click="cleanAssignments" :disabled="assigning">
                                <span v-if="assigning" class="animate-spin mr-2 h-4 w-4 border-2 border-current border-t-transparent rounded-full"></span>
                                Zuweisung entfernen
                            </Button>
                        </AlertDescription>
                    </Alert>

                    <!-- Missing Stats Alert -->
                    <Alert v-if="result.missing_stats?.count > 0" class="bg-amber-50 text-amber-900 border-amber-200 mb-6">
                        <AlertCircle class="h-4 w-4 text-amber-600" />
                        <AlertTitle>Fehlende Statistiken</AlertTitle>
                        <AlertDescription class="flex items-center justify-between">
                            <span>{{ result.missing_stats.count }} Leads haben Besuche, aber keine Summen.</span>
                            <Button variant="outline" size="sm" @click="fixStats" :disabled="processing_action">
                                <span v-if="processing_action" class="animate-spin mr-2 h-4 w-4 border-2 border-current border-t-transparent rounded-full"></span>
                                Statistiken reparieren
                            </Button>
                        </AlertDescription>
                    </Alert>

                    <!-- Wrong Assignments Alert -->
                    <Alert v-if="result.wrong_assignments?.count > 0" variant="destructive">
                        <UserX class="h-4 w-4" />
                        <AlertTitle>Falsche Zuweisungen</AlertTitle>
                        <AlertDescription class="flex items-center justify-between">
                            <span>{{ result.wrong_assignments.count }} Leads sind Benutzern außerhalb ihres Gebiets zugewiesen.</span>
                            <Button variant="destructive" size="sm" @click="fixWrongAssignments" :disabled="processing_action">
                                <span v-if="processing_action" class="animate-spin mr-2 h-4 w-4 border-2 border-current border-t-transparent rounded-full"></span>
                                Zuweisungen korrigieren
                            </Button>
                        </AlertDescription>
                    </Alert>

                    <Tabs v-model="activeTab" class="w-full">
                        <TabsList class="grid w-full grid-cols-4">
                            <TabsTrigger value="assignment">Zuweisung</TabsTrigger>
                            <TabsTrigger value="duplicates">Duplikate</TabsTrigger>
                            <TabsTrigger value="quality">Datenqualität</TabsTrigger>
                            <TabsTrigger value="geo">Geocoding</TabsTrigger>
                        </TabsList>
                        
                        <!-- Assignment Tab -->
                        <TabsContent value="assignment" class="space-y-4 pt-4">
                            <div v-if="result.unassigned.count === 0" class="flex flex-col items-center justify-center py-12 text-center text-muted-foreground">
                                <CheckCircle2 class="h-12 w-12 text-green-500 mb-2" />
                                <p>Alle Leads sind zugewiesen.</p>
                            </div>
                            <div v-else class="space-y-4">
                                <Alert>
                                    <Users class="h-4 w-4" />
                                    <AlertTitle>Aktionsbedarf</AlertTitle>
                                    <AlertDescription>
                                        <div class="mt-2 space-y-2">
                                            <p class="font-semibold">{{ result.unassigned.count }} Leads haben keinen Besitzer.</p>
                                            <ul class="list-disc list-inside text-sm space-y-1">
                                                <li v-if="result.unassigned.breakdown.no_company_data > 0">
                                                    <span class="font-medium text-red-600">{{ result.unassigned.breakdown.no_company_data }}</span> ohne Firmendaten (unzustellbar)
                                                </li>
                                                <li v-if="result.unassigned.breakdown.company_no_region > 0">
                                                    <span class="font-medium text-amber-600">{{ result.unassigned.breakdown.company_no_region }}</span> ohne Region/Bundesland
                                                </li>
                                                <li v-if="result.unassigned.breakdown.region_mismatch > 0">
                                                    <span class="font-medium text-amber-600">{{ result.unassigned.breakdown.region_mismatch }}</span> mit unbekannter Region (Datenkorrektur nötig)
                                                </li>
                                                <li v-if="result.unassigned.breakdown.orphaned_region > 0">
                                                    <span class="font-medium text-blue-600">{{ result.unassigned.breakdown.orphaned_region }}</span> in Regionen ohne Vertriebler (Gebiet zuweisen!)
                                                </li>
                                                <li v-if="result.unassigned.breakdown.valid_but_unassigned > 0">
                                                    <span class="font-medium text-green-600">{{ result.unassigned.breakdown.valid_but_unassigned }}</span> bereit für Auto-Zuweisung
                                                </li>
                                            </ul>
                                        </div>
                                    </AlertDescription>
                                </Alert>
                                <Button @click="runAutoAssign" :disabled="assigning">
                                    <Play class="mr-2 h-4 w-4" :class="{ 'animate-spin': assigning }" v-if="!assigning" />
                                    <div v-if="assigning" class="animate-spin mr-2 h-4 w-4 border-2 border-current border-t-transparent rounded-full"></div>
                                    Automatische Zuweisung starten
                                </Button>

                                <!-- Detailed List -->
                                <div v-if="result.unassigned.breakdown.examples && result.unassigned.breakdown.examples.length > 0" class="mt-6 border rounded-md p-4">
                                    <h4 class="font-semibold mb-2">Details (Top {{ result.unassigned.breakdown.examples.length }})</h4>
                                    <div class="max-h-[300px] overflow-y-auto">
                                        <table class="w-full text-sm text-left">
                                            <thead class="bg-muted text-muted-foreground sticky top-0">
                                                <tr>
                                                    <th class="p-2">Firma</th>
                                                    <th class="p-2">Ort/Region</th>
                                                    <th class="p-2">Problem</th>
                                                </tr>
                                            </thead>
                                            <tbody class="divide-y">
                                                <tr v-for="lead in result.unassigned.breakdown.examples" :key="lead.id">
                                                    <td class="p-2 font-medium">{{ lead.company_name }}</td>
                                                    <td class="p-2">{{ lead.city }} ({{ lead.state }})</td>
                                                    <td class="p-2 text-red-600">{{ lead.reason }}</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </TabsContent>

                        <!-- Duplicates Tab -->
                        <TabsContent value="duplicates" class="space-y-4 pt-4">
                            <div v-if="result.duplicates.count === 0" class="flex flex-col items-center justify-center py-12 text-center text-muted-foreground">
                                <CheckCircle2 class="h-12 w-12 text-green-500 mb-2" />
                                <p>Keine offensichtlichen Duplikate gefunden.</p>
                            </div>
                            <div v-else class="space-y-4">
                                <p class="text-sm text-muted-foreground">Folgende Unternehmen tauchen mehrfach auf:</p>
                                <div class="border rounded-md divide-y max-h-[300px] overflow-y-auto">
                                    <div v-for="(group, idx) in result.duplicates.groups" :key="idx" class="p-3 flex justify-between items-center">
                                        <span class="font-medium">{{ group.name }}</span>
                                        <span class="bg-red-100 text-red-800 text-xs px-2 py-1 rounded-full">{{ group.count }}x</span>
                                    </div>
                                </div>
                                <Button variant="outline" disabled>
                                    <Copy class="mr-2 h-4 w-4" />
                                    Merge-Tool öffnen (Coming Soon)
                                </Button>
                            </div>
                        </TabsContent>

                        <!-- Quality Tab -->
                        <TabsContent value="quality" class="space-y-4 pt-4">
                            <div class="grid gap-4 md:grid-cols-2">
                                <div class="border p-4 rounded-lg space-y-2">
                                    <h4 class="font-semibold flex items-center gap-2">
                                        <UserX class="h-4 w-4" /> Kontakt-Daten
                                    </h4>
                                    <div class="text-sm space-y-1 text-muted-foreground">
                                        <div class="flex justify-between">
                                            <span>Fehlende E-Mail:</span>
                                            <span class="font-medium text-foreground">{{ result.missing_data.fields.email }}</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span>Fehlende Telefonnr.:</span>
                                            <span class="font-medium text-foreground">{{ result.missing_data.fields.phone }}</span>
                                        </div>
                                    </div>
                                    <Button variant="secondary" size="sm" class="w-full mt-2" disabled>Enrichment starten</Button>
                                </div>

                                <div class="border p-4 rounded-lg space-y-2">
                                    <h4 class="font-semibold flex items-center gap-2">
                                        <Ghost class="h-4 w-4" /> Zombies (Inaktiv)
                                    </h4>
                                    <p class="text-sm text-muted-foreground">
                                        {{ result.zombies.count }} Leads sind seit über 90 Tagen inaktiv.
                                    </p>
                                    <Button 
                                        variant="destructive" 
                                        size="sm" 
                                        class="w-full mt-2" 
                                        @click="archiveZombies"
                                        :disabled="processing_action || result.zombies.count === 0"
                                    >
                                        <span v-if="processing_action" class="animate-spin mr-2 h-4 w-4 border-2 border-current border-t-transparent rounded-full"></span>
                                        Inaktive archivieren
                                    </Button>
                                </div>
                            </div>
                        </TabsContent>

                        <!-- Geo Tab -->
                        <TabsContent value="geo" class="space-y-4 pt-4">
                             <div v-if="result.geocoding.count === 0" class="flex flex-col items-center justify-center py-12 text-center text-muted-foreground">
                                <CheckCircle2 class="h-12 w-12 text-green-500 mb-2" />
                                <p>Alle adressierbaren Leads sind geocodiert.</p>
                            </div>
                            <div v-else class="space-y-4">
                                <Alert>
                                    <MapPin class="h-4 w-4" />
                                    <AlertTitle>Karte unvollständig</AlertTitle>
                                    <AlertDescription>
                                        {{ result.geocoding.count }} Leads haben Adressen, aber keine Koordinaten.
                                    </AlertDescription>
                                </Alert>
                                <Button 
                                    variant="outline" 
                                    @click="retryGeocoding"
                                    :disabled="processing_action"
                                >
                                    <Link2 class="mr-2 h-4 w-4" :class="{ 'animate-spin': processing_action }"/>
                                    Geocoding erneut anstoßen
                                </Button>
                            </div>
                        </TabsContent>
                    </Tabs>
                </div>
            </div>

            <DialogFooter>
                <Button variant="ghost" @click="$emit('update:open', false)">
                    Schließen
                </Button>
            </DialogFooter>
        </DialogContent>
    </Dialog>
</template>
