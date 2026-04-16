<script setup lang="ts">
import { ref, computed } from 'vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';
import AppLayout from '@/layouts/AppLayout.vue';
import { ScrollArea } from '@/shared/components/ui/scroll-area';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/shared/components/ui/card';
import { Button } from '@/shared/components/ui/button';
import { Badge } from '@/shared/components/ui/badge';
import { Textarea } from '@/shared/components/ui/textarea';
import { Label } from '@/shared/components/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/shared/components/ui/select';
import { Separator } from '@/shared/components/ui/separator';
import { Collapsible, CollapsibleContent, CollapsibleTrigger } from '@/shared/components/ui/collapsible';
import { ArrowLeft, ChevronDown, Clock, Copy, ExternalLink, Globe, MapPin, Monitor, User } from 'lucide-vue-next';
import type { ErrorLog, SelectOption } from '@/ErrorLogs/Types/ErrorLog';
import { index, updateStatus } from '@/actions/Src/Presentation/ErrorLogsManagement/Controllers/ErrorLogController';

const { t } = useI18n();

interface Props {
  errorLog: ErrorLog;
  statusOptions: SelectOption[];
}

const props = defineProps<Props>();

const breadcrumbs = [
  { title: 'Admin', href: '#' },
  { title: 'Error Logs', href: index.url() },
  { title: `Error #${props.errorLog.id}`, href: '#' },
];

const showVendorFrames = ref(false);
const stackTraceOpen = ref(true);
const contextOpen = ref(false);
const requestOpen = ref(false);

const statusForm = useForm({
  status: props.errorLog.status,
  notes: props.errorLog.notes || '',
});

const updateErrorStatus = () => {
  statusForm.patch(updateStatus.url(props.errorLog.id), {
    preserveScroll: true,
  });
};

const copyToClipboard = (text: string) => {
  navigator.clipboard.writeText(text);
};

const formatDate = (dateString: string | null) => {
  if (!dateString) return 'N/A';
  return new Date(dateString).toLocaleString();
};

const getSeverityBadgeVariant = (severity: string) => {
  switch (severity) {
    case 'emergency':
    case 'alert':
    case 'critical':
      return 'destructive';
    case 'error':
      return 'default';
    case 'warning':
      return 'secondary';
    default:
      return 'outline';
  }
};

const getStatusBadgeVariant = (status: string) => {
  switch (status) {
    case 'new':
      return 'destructive';
    case 'acknowledged':
      return 'default';
    case 'in_progress':
      return 'secondary';
    case 'resolved':
      return 'outline';
    case 'ignored':
      return 'secondary';
    default:
      return 'outline';
  }
};

const parsedStackTrace = computed(() => {
  if (!props.errorLog.stackTrace) return [];
  
  const lines = props.errorLog.stackTrace.split('\n');
  return lines.map((line, index) => {
    const isVendor = line.includes('/vendor/') || line.includes('\\vendor\\');
    const match = line.match(/#(\d+)\s+(.+?)(?:\((\d+)\))?:\s*(.+)?/);
    
    if (match) {
      return {
        index: match[1],
        file: match[2],
        line: match[3],
        call: match[4] || '',
        isVendor,
        raw: line,
      };
    }
    
    return {
      index: String(index),
      file: '',
      line: '',
      call: line,
      isVendor,
      raw: line,
    };
  });
});

const filteredStackTrace = computed(() => {
  if (showVendorFrames.value) {
    return parsedStackTrace.value;
  }
  return parsedStackTrace.value.filter(frame => !frame.isVendor);
});
</script>

<template>
  <AppLayout :breadcrumbs="breadcrumbs">
    <Head :title="`Error #${errorLog.id}`" />

    <ScrollArea class="h-full">
      <div class="flex flex-1 flex-col gap-6 px-6 py-8 lg:px-10">
        <!-- Header -->
        <header class="flex flex-col gap-4 md:flex-row md:items-start md:justify-between">
          <div class="space-y-2">
            <div class="flex items-center gap-2">
              <Button variant="ghost" size="icon" as="a" :href="index.url()">
                <ArrowLeft class="h-4 w-4" />
              </Button>
              <h1 class="text-2xl font-bold tracking-tight text-foreground">
                Error #{{ errorLog.id }}
              </h1>
              <Badge :variant="getSeverityBadgeVariant(errorLog.severity)">
                {{ errorLog.severity }}
              </Badge>
              <Badge :variant="getStatusBadgeVariant(errorLog.status)">
                {{ errorLog.statusLabel }}
              </Badge>
            </div>
            <p v-if="errorLog.exceptionClass" class="font-mono text-sm text-muted-foreground">
              {{ errorLog.exceptionClass }}
            </p>
          </div>

          <div class="flex items-center gap-2 text-sm text-muted-foreground">
            <Clock class="h-4 w-4" />
            <span>Last seen: {{ formatDate(errorLog.lastOccurrenceAt) }}</span>
            <Badge variant="outline" class="ml-2">
              {{ errorLog.occurrences }} occurrences
            </Badge>
          </div>
        </header>

        <div class="grid gap-6 lg:grid-cols-3">
          <!-- Main Content -->
          <div class="lg:col-span-2 space-y-6">
            <!-- Error Message -->
            <Card>
              <CardHeader>
                <CardTitle>Error Message</CardTitle>
              </CardHeader>
              <CardContent>
                <div class="rounded-lg bg-destructive/10 p-4 border border-destructive/20">
                  <p class="font-mono text-sm text-foreground whitespace-pre-wrap break-words">
                    {{ errorLog.message }}
                  </p>
                </div>
                <div class="mt-4 flex items-center gap-4 text-sm text-muted-foreground">
                  <span class="font-mono">{{ errorLog.location }}</span>
                  <Button variant="ghost" size="sm" @click="copyToClipboard(errorLog.file || '')">
                    <Copy class="mr-1 h-3 w-3" />
                    Copy path
                  </Button>
                </div>
              </CardContent>
            </Card>

            <!-- Stack Trace -->
            <Card v-if="errorLog.stackTrace">
              <Collapsible v-model:open="stackTraceOpen">
                <CardHeader>
                  <div class="flex items-center justify-between">
                    <CollapsibleTrigger as-child>
                      <Button variant="ghost" class="p-0 hover:bg-transparent">
                        <CardTitle class="flex items-center gap-2">
                          Stack Trace
                          <ChevronDown class="h-4 w-4 transition-transform" :class="{ 'rotate-180': stackTraceOpen }" />
                        </CardTitle>
                      </Button>
                    </CollapsibleTrigger>
                    <label class="flex items-center gap-2 text-sm">
                      <input type="checkbox" v-model="showVendorFrames" class="rounded" />
                      Show vendor frames
                    </label>
                  </div>
                </CardHeader>
                <CollapsibleContent>
                  <CardContent>
                    <div class="rounded-lg bg-muted/50 p-4 font-mono text-xs overflow-x-auto">
                      <div
                        v-for="frame in filteredStackTrace"
                        :key="frame.index"
                        class="py-1 hover:bg-muted/80 rounded px-2 -mx-2"
                        :class="{ 'opacity-50': frame.isVendor }"
                      >
                        <span class="text-muted-foreground mr-2">#{{ frame.index }}</span>
                        <span v-if="frame.file" class="text-primary">{{ frame.file }}</span>
                        <span v-if="frame.line" class="text-yellow-600">:{{ frame.line }}</span>
                        <span v-if="frame.call" class="text-muted-foreground ml-2">{{ frame.call }}</span>
                        <span v-if="!frame.file && !frame.call">{{ frame.raw }}</span>
                      </div>
                    </div>
                  </CardContent>
                </CollapsibleContent>
              </Collapsible>
            </Card>

            <!-- Context -->
            <Card v-if="errorLog.context">
              <Collapsible v-model:open="contextOpen">
                <CardHeader>
                  <CollapsibleTrigger as-child>
                    <Button variant="ghost" class="p-0 hover:bg-transparent">
                      <CardTitle class="flex items-center gap-2">
                        Context
                        <ChevronDown class="h-4 w-4 transition-transform" :class="{ 'rotate-180': contextOpen }" />
                      </CardTitle>
                    </Button>
                  </CollapsibleTrigger>
                </CardHeader>
                <CollapsibleContent>
                  <CardContent>
                    <pre class="rounded-lg bg-muted/50 p-4 font-mono text-xs overflow-x-auto">{{ JSON.stringify(errorLog.context, null, 2) }}</pre>
                  </CardContent>
                </CollapsibleContent>
              </Collapsible>
            </Card>
          </div>

          <!-- Sidebar -->
          <div class="space-y-6">
            <!-- Status Management -->
            <Card>
              <CardHeader>
                <CardTitle>Status</CardTitle>
                <CardDescription>Update the error status</CardDescription>
              </CardHeader>
              <CardContent class="space-y-4">
                <div class="space-y-2">
                  <Label>Status</Label>
                  <Select v-model="statusForm.status">
                    <SelectTrigger>
                      <SelectValue />
                    </SelectTrigger>
                    <SelectContent>
                      <SelectItem v-for="opt in statusOptions" :key="opt.value" :value="opt.value">
                        {{ opt.label }}
                      </SelectItem>
                    </SelectContent>
                  </Select>
                </div>
                <div class="space-y-2">
                  <Label>Notes</Label>
                  <Textarea v-model="statusForm.notes" placeholder="Add notes about this error..." rows="3" />
                </div>
                <Button @click="updateErrorStatus" :disabled="statusForm.processing" class="w-full">
                  Update Status
                </Button>
              </CardContent>
            </Card>

            <!-- Request Info -->
            <Card>
              <CardHeader>
                <CardTitle class="flex items-center gap-2">
                  <Globe class="h-4 w-4" />
                  Request
                </CardTitle>
              </CardHeader>
              <CardContent class="space-y-3 text-sm">
                <div class="flex justify-between">
                  <span class="text-muted-foreground">Method</span>
                  <Badge variant="outline">{{ errorLog.method || 'N/A' }}</Badge>
                </div>
                <div class="flex justify-between">
                  <span class="text-muted-foreground">URL</span>
                  <a v-if="errorLog.url" :href="errorLog.url" target="_blank" class="text-primary hover:underline flex items-center gap-1 truncate max-w-48">
                    {{ errorLog.url }}
                    <ExternalLink class="h-3 w-3" />
                  </a>
                  <span v-else class="text-muted-foreground">N/A</span>
                </div>
                <div class="flex justify-between">
                  <span class="text-muted-foreground">IP</span>
                  <span class="font-mono">{{ errorLog.ipAddress || 'N/A' }}</span>
                </div>
              </CardContent>
            </Card>

            <!-- User Info -->
            <Card>
              <CardHeader>
                <CardTitle class="flex items-center gap-2">
                  <User class="h-4 w-4" />
                  User
                </CardTitle>
              </CardHeader>
              <CardContent class="space-y-3 text-sm">
                <div class="flex justify-between">
                  <span class="text-muted-foreground">Name</span>
                  <span>{{ errorLog.userName || 'Guest' }}</span>
                </div>
                <div v-if="errorLog.userId" class="flex justify-between">
                  <span class="text-muted-foreground">ID</span>
                  <span class="font-mono">{{ errorLog.userId }}</span>
                </div>
              </CardContent>
            </Card>

            <!-- Browser Info -->
            <Card v-if="errorLog.userAgent">
              <CardHeader>
                <CardTitle class="flex items-center gap-2">
                  <Monitor class="h-4 w-4" />
                  Browser
                </CardTitle>
              </CardHeader>
              <CardContent>
                <p class="text-xs text-muted-foreground break-words">
                  {{ errorLog.userAgent }}
                </p>
              </CardContent>
            </Card>

            <!-- Resolution Info -->
            <Card v-if="errorLog.resolvedBy">
              <CardHeader>
                <CardTitle>Resolution</CardTitle>
              </CardHeader>
              <CardContent class="space-y-3 text-sm">
                <div class="flex justify-between">
                  <span class="text-muted-foreground">Resolved by</span>
                  <span>{{ errorLog.resolverName }}</span>
                </div>
                <div class="flex justify-between">
                  <span class="text-muted-foreground">Resolved at</span>
                  <span>{{ formatDate(errorLog.resolvedAt) }}</span>
                </div>
              </CardContent>
            </Card>

            <!-- Timestamps -->
            <Card>
              <CardHeader>
                <CardTitle class="flex items-center gap-2">
                  <Clock class="h-4 w-4" />
                  Timestamps
                </CardTitle>
              </CardHeader>
              <CardContent class="space-y-3 text-sm">
                <div class="flex justify-between">
                  <span class="text-muted-foreground">First seen</span>
                  <span>{{ formatDate(errorLog.createdAt) }}</span>
                </div>
                <div class="flex justify-between">
                  <span class="text-muted-foreground">Last seen</span>
                  <span>{{ formatDate(errorLog.lastOccurrenceAt) }}</span>
                </div>
              </CardContent>
            </Card>
          </div>
        </div>
      </div>
    </ScrollArea>
  </AppLayout>
</template>
