<script setup lang="ts">
import { ref, computed, watch } from 'vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';
import AppLayout from '@/layouts/AppLayout.vue';
import { ScrollArea, ScrollBar } from '@/shared/components/ui/scroll-area';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/shared/components/ui/card';
import { Button } from '@/shared/components/ui/button';
import { Input } from '@/shared/components/ui/input';
import { Badge } from '@/shared/components/ui/badge';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/shared/components/ui/select';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/shared/components/ui/table';
import { Dialog, DialogContent, DialogDescription, DialogFooter, DialogHeader, DialogTitle, DialogTrigger } from '@/shared/components/ui/dialog';
import { Label } from '@/shared/components/ui/label';
import { Checkbox } from '@/shared/components/ui/checkbox';
import { Popover, PopoverContent, PopoverTrigger } from '@/shared/components/ui/popover';
import { Calendar } from '@/shared/components/ui/calendar';
import { AlertTriangle, Bug, Download, Filter, RefreshCw, Search, Trash2, XCircle, AlertCircle, Info, Eye, Calendar as CalendarIcon } from 'lucide-vue-next';
import type { ErrorLog, ErrorLogStatistics, SelectOption, ErrorLogFilters } from '@/ErrorLogs/Types/ErrorLog';
import { index, purge, show } from '@/actions/Src/Presentation/ErrorLogsManagement/Controllers/ErrorLogController';
import { format, parseISO, isValid } from 'date-fns';
import { DateFormatter, getLocalTimeZone, parseDate, today, type DateValue } from '@internationalized/date';
import { cn as _cn } from '@/shared/lib/utils';

const cn = _cn;

const { t } = useI18n();

interface Props {
  errorLogs: {
    data: ErrorLog[];
    links: unknown;
    meta: {
      current_page: number;
      last_page: number;
      per_page: number;
      total: number;
    };
  };
  statistics: ErrorLogStatistics;
  filters: ErrorLogFilters;
  severityOptions: SelectOption[];
  statusOptions: SelectOption[];
}

const props = defineProps<Props>();

const breadcrumbs = [
  { title: 'Admin', href: '#' },
  { title: 'Error Logs', href: index.url() },
];

const df = new DateFormatter('en-US', {
  dateStyle: 'medium',
});

// Filters
const search = ref(props.filters.search || '');
const selectedSeverity = ref(props.filters.severity as string || 'all');
const selectedStatus = ref(props.filters.status as string || 'all');

// Date handling
const dateFrom = ref<DateValue | undefined>(props.filters.date_from ? parseDate(props.filters.date_from) : undefined);
const dateTo = ref<DateValue | undefined>(props.filters.date_to ? parseDate(props.filters.date_to) : undefined);

// Purge dialog
const purgeDialogOpen = ref(false);
const purgeForm = useForm({
  date_from: '',
  date_to: '',
  confirm: false,
});

const applyFilters = () => {
  router.get(index.url(), {
    search: search.value || undefined,
    severity: selectedSeverity.value === 'all' ? undefined : selectedSeverity.value,
    status: selectedStatus.value === 'all' ? undefined : selectedStatus.value,
    date_from: dateFrom.value ? dateFrom.value.toString() : undefined,
    date_to: dateTo.value ? dateTo.value.toString() : undefined,
  }, {
    preserveState: true,
    preserveScroll: true,
  });
};

const clearFilters = () => {
  search.value = '';
  selectedSeverity.value = 'all';
  selectedStatus.value = 'all';
  dateFrom.value = undefined;
  dateTo.value = undefined;
  router.get(index.url());
};

const handlePurge = () => {
  purgeForm.delete(purge.url(), {
    onSuccess: () => {
      purgeDialogOpen.value = false;
      purgeForm.reset();
    },
  });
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

const formatDate = (dateString: string) => {
  return new Date(dateString).toLocaleString();
};

const truncateMessage = (message: string, length = 80) => {
  return message.length > length ? message.slice(0, length) + '...' : message;
};

const exportUrl = computed(() => {
  const filterParams: Record<string, string> = { ...props.filters as Record<string, string> };
  const params = new URLSearchParams(filterParams).toString();
  return `${index.url()}/export?${params}`;
});
</script>

<template>
  <AppLayout :breadcrumbs="breadcrumbs">
    <Head title="Error Logs" />

    <ScrollArea class="h-full">
      <div class="flex flex-1 flex-col gap-6 px-6 py-8 lg:px-10">
        <!-- Header -->
        <header class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
          <div class="space-y-1">
            <h1 class="text-3xl font-bold tracking-tight text-foreground transition-all hover:translate-x-1 duration-300">
              Error Monitoring
            </h1>
            <p class="text-muted-foreground">
              Track and manage application errors
            </p>
          </div>

          <div class="flex items-center gap-2">
            <Button 
                variant="outline" 
                size="sm" 
                @click="router.reload()" 
                class="transition-all hover:scale-105 hover:bg-accent active:scale-95 cursor-pointer shadow-sm"
            >
              <RefreshCw class="mr-2 h-4 w-4" />
              Refresh
            </Button>
            <Button 
                variant="outline" 
                size="sm" 
                as="a" 
                :href="exportUrl" 
                class="transition-all hover:scale-105 hover:bg-accent active:scale-95 cursor-pointer shadow-sm"
            >
              <Download class="mr-2 h-4 w-4" />
              Export CSV
            </Button>
            <Dialog v-model:open="purgeDialogOpen">
              <DialogTrigger as-child>
                <Button 
                    variant="destructive" 
                    size="sm" 
                    class="transition-all hover:scale-105 active:scale-95 cursor-pointer shadow-md hover:shadow-destructive/20"
                >
                  <Trash2 class="mr-2 h-4 w-4" />
                  Purge Errors
                </Button>
              </DialogTrigger>
              <DialogContent>
                <DialogHeader>
                  <DialogTitle>Purge Error Logs</DialogTitle>
                  <DialogDescription>
                    Delete all error logs within a specific date range. This action cannot be undone.
                  </DialogDescription>
                </DialogHeader>
                <div class="grid gap-4 py-4">
                  <div class="grid gap-2">
                    <Label>From Date</Label>
                    <Popover>
                      <PopoverTrigger asChild>
                        <Button
                          variant="outline"
                          :class="cn(
                            'w-full justify-start text-left font-normal bg-muted/30 hover:bg-muted/50 transition-colors cursor-pointer',
                            !purgeForm.date_from && 'text-muted-foreground font-light'
                          )"
                        >
                          <CalendarIcon class="mr-2 h-4 w-4" />
                          {{ purgeForm.date_from ? df.format(parseDate(purgeForm.date_from).toDate(getLocalTimeZone())) : "Select starting date" }}
                        </Button>
                      </PopoverTrigger>
                      <PopoverContent class="w-auto p-0">
                        <Calendar 
                            :model-value="purgeForm.date_from ? parseDate(purgeForm.date_from) : undefined" 
                            @update:model-value="(v) => purgeForm.date_from = v ? v.toString() : ''" 
                            initial-focus 
                        />
                      </PopoverContent>
                    </Popover>
                  </div>
                  <div class="grid gap-2">
                    <Label>To Date</Label>
                    <Popover>
                      <PopoverTrigger asChild>
                        <Button
                          variant="outline"
                          :class="cn(
                            'w-full justify-start text-left font-normal bg-muted/30 hover:bg-muted/50 transition-colors cursor-pointer',
                            !purgeForm.date_to && 'text-muted-foreground font-light'
                          )"
                        >
                          <CalendarIcon class="mr-2 h-4 w-4" />
                          {{ purgeForm.date_to ? df.format(parseDate(purgeForm.date_to).toDate(getLocalTimeZone())) : "Select ending date" }}
                        </Button>
                      </PopoverTrigger>
                      <PopoverContent class="w-auto p-0">
                        <Calendar 
                            :model-value="purgeForm.date_to ? parseDate(purgeForm.date_to) : undefined" 
                            @update:model-value="(v) => purgeForm.date_to = v ? v.toString() : ''" 
                            initial-focus 
                        />
                      </PopoverContent>
                    </Popover>
                  </div>
                  <div class="flex items-center gap-2">
                    <Checkbox id="confirm" v-model:checked="purgeForm.confirm" />
                    <Label for="confirm" class="text-sm text-muted-foreground cursor-pointer">
                      I understand this will permanently delete all errors in this date range
                    </Label>
                  </div>
                </div>
                <DialogFooter>
                  <Button variant="outline" @click="purgeDialogOpen = false" class="hover:scale-105 active:scale-95 transition-all cursor-pointer">Cancel</Button>
                  <Button
                    variant="destructive"
                    @click="handlePurge"
                    :disabled="!purgeForm.confirm || !purgeForm.date_from || !purgeForm.date_to || purgeForm.processing"
                    class="hover:scale-105 active:scale-95 transition-all cursor-pointer"
                  >
                    Delete Errors
                  </Button>
                </DialogFooter>
              </DialogContent>
            </Dialog>
          </div>
        </header>

        <!-- Statistics Cards -->
        <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-4">
          <Card class="transition-all hover:shadow-md hover:-translate-y-1 duration-300 cursor-default group">
            <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
              <CardTitle class="text-sm font-medium">Total Errors</CardTitle>
              <Bug class="h-4 w-4 text-muted-foreground group-hover:text-primary transition-colors" />
            </CardHeader>
            <CardContent>
              <div class="text-2xl font-bold">{{ statistics.total }}</div>
              <p class="text-xs text-muted-foreground">
                {{ statistics.openCount }} open
              </p>
            </CardContent>
          </Card>
          <Card class="transition-all hover:shadow-md hover:-translate-y-1 duration-300 cursor-default group">
            <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
              <CardTitle class="text-sm font-medium">Critical Today</CardTitle>
              <AlertTriangle class="h-4 w-4 text-destructive group-hover:scale-125 transition-transform" />
            </CardHeader>
            <CardContent>
              <div class="text-2xl font-bold text-destructive">{{ statistics.criticalCount }}</div>
              <p class="text-xs text-muted-foreground">
                {{ statistics.today }} total today
              </p>
            </CardContent>
          </Card>
          <Card class="transition-all hover:shadow-md hover:-translate-y-1 duration-300 cursor-default group">
            <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
              <CardTitle class="text-sm font-medium">This Week</CardTitle>
              <XCircle class="h-4 w-4 text-muted-foreground group-hover:text-orange-500 transition-colors" />
            </CardHeader>
            <CardContent>
              <div class="text-2xl font-bold">{{ statistics.thisWeek }}</div>
              <p class="text-xs text-muted-foreground">
                {{ statistics.thisMonth }} this month
              </p>
            </CardContent>
          </Card>
          <Card class="transition-all hover:shadow-md hover:-translate-y-1 duration-300 cursor-default group">
            <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
              <CardTitle class="text-sm font-medium">Resolution Rate</CardTitle>
              <Info class="h-4 w-4 text-muted-foreground group-hover:text-green-500 transition-colors" />
            </CardHeader>
            <CardContent>
              <div class="text-2xl font-bold">{{ statistics.resolutionRate }}%</div>
              <p class="text-xs text-muted-foreground">
                resolved or ignored
              </p>
            </CardContent>
          </Card>
        </div>

        <!-- Filters -->
        <Card class="border-accent/40 shadow-sm">
          <CardHeader class="pb-3">
            <CardTitle class="flex items-center gap-2 text-base font-semibold">
              <Filter class="h-4 w-4 text-primary" />
              Filters
            </CardTitle>
          </CardHeader>
          <CardContent>
            <div class="flex flex-wrap items-center gap-3">
              <!-- Search -->
              <div class="relative min-w-[240px] flex-1">
                <Search class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-muted-foreground" />
                <Input
                  v-model="search"
                  placeholder="Search errors..."
                  class="pl-9 bg-muted/30 focus-visible:bg-background transition-colors"
                  @keyup.enter="applyFilters"
                />
              </div>

              <!-- Severity -->
              <div class="w-44">
                <Select v-model="selectedSeverity">
                  <SelectTrigger class="bg-muted/30 hover:bg-muted/50 transition-colors cursor-pointer">
                    <SelectValue placeholder="All Severities" />
                  </SelectTrigger>
                  <SelectContent>
                    <SelectItem value="all">All Severities</SelectItem>
                    <SelectItem v-for="opt in severityOptions" :key="opt.value" :value="opt.value">
                      {{ opt.label }}
                    </SelectItem>
                  </SelectContent>
                </Select>
              </div>

              <!-- Status -->
              <div class="w-44">
                <Select v-model="selectedStatus">
                  <SelectTrigger class="bg-muted/30 hover:bg-muted/50 transition-colors cursor-pointer">
                    <SelectValue placeholder="All Statuses" />
                  </SelectTrigger>
                  <SelectContent>
                    <SelectItem value="all">All Statuses</SelectItem>
                    <SelectItem v-for="opt in statusOptions" :key="opt.value" :value="opt.value">
                      {{ opt.label }}
                    </SelectItem>
                  </SelectContent>
                </Select>
              </div>
              
              <!-- Date Range -->
              <div class="flex items-center gap-2">
                <Popover>
                  <PopoverTrigger asChild>
                    <Button
                      variant="outline"
                      :class="cn(
                        'min-w-[150px] justify-start text-left font-normal bg-muted/30 hover:bg-muted/50 transition-colors cursor-pointer',
                        !dateFrom && 'text-muted-foreground font-light'
                      )"
                    >
                      <CalendarIcon class="mr-2 h-4 w-4" />
                      {{ dateFrom ? df.format(dateFrom.toDate(getLocalTimeZone())) : "From Date" }}
                    </Button>
                  </PopoverTrigger>
                  <PopoverContent class="w-auto p-0">
                    <Calendar 
                        :model-value="dateFrom as DateValue" 
                        @update:model-value="(v) => dateFrom = v as DateValue | undefined" 
                        initial-focus 
                    />
                  </PopoverContent>
                </Popover>

                <Popover>
                  <PopoverTrigger asChild>
                    <Button
                      variant="outline"
                      :class="cn(
                        'min-w-[150px] justify-start text-left font-normal bg-muted/30 hover:bg-muted/50 transition-colors cursor-pointer',
                        !dateTo && 'text-muted-foreground font-light'
                      )"
                    >
                      <CalendarIcon class="mr-2 h-4 w-4" />
                      {{ dateTo ? df.format(dateTo.toDate(getLocalTimeZone())) : "To Date" }}
                    </Button>
                  </PopoverTrigger>
                  <PopoverContent class="w-auto p-0">
                    <Calendar 
                         :model-value="dateTo as DateValue" 
                         @update:model-value="(v) => dateTo = v as DateValue | undefined" 
                         initial-focus 
                    />
                  </PopoverContent>
                </Popover>
              </div>

              <!-- Actions -->
              <div class="flex items-center gap-2 ml-auto">
                <Button 
                    @click="applyFilters" 
                    class="transition-all hover:scale-105 active:scale-95 cursor-pointer px-6 shadow-sm"
                >
                    Apply
                </Button>
                <Button 
                    variant="ghost" 
                    @click="clearFilters" 
                    class="transition-all hover:bg-accent active:scale-95 cursor-pointer text-muted-foreground hover:text-foreground"
                    title="Reset Filters"
                >
                    Clear
                </Button>
              </div>
            </div>
          </CardContent>
        </Card>

        <!-- Error Logs Table -->
        <Card class="overflow-hidden border-accent/20">
          <CardHeader class="bg-muted/10 pb-4">
            <CardTitle class="text-lg">Error Logs</CardTitle>
            <CardDescription>
              {{ errorLogs.meta.total }} errors found
            </CardDescription>
          </CardHeader>
          <CardContent class="p-0">
            <ScrollArea class="w-full whitespace-nowrap">
              <Table>
                <TableHeader class="bg-muted/20">
                  <TableRow>
                    <TableHead class="w-24 px-4 py-3 text-xs uppercase tracking-wider font-semibold">Severity</TableHead>
                    <TableHead class="w-28 px-4 py-3 text-xs uppercase tracking-wider font-semibold">Status</TableHead>
                    <TableHead class="max-w-md px-4 py-3 text-xs uppercase tracking-wider font-semibold">Message</TableHead>
                    <TableHead class="px-4 py-3 text-xs uppercase tracking-wider font-semibold">Location</TableHead>
                    <TableHead class="px-4 py-3 text-xs uppercase tracking-wider font-semibold">User</TableHead>
                    <TableHead class="w-20 text-center px-4 py-3 text-xs uppercase tracking-wider font-semibold">Count</TableHead>
                    <TableHead class="px-4 py-3 text-xs uppercase tracking-wider font-semibold">Last Seen</TableHead>
                    <TableHead class="w-16 px-4 py-3"></TableHead>
                  </TableRow>
                </TableHeader>
                <TableBody>
                  <TableRow 
                    v-for="log in errorLogs.data" 
                    :key="log.id" 
                    class="group cursor-pointer hover:bg-accent/30 transition-colors"
                  >
                    <TableCell class="px-4 py-3">
                      <Badge :variant="getSeverityBadgeVariant(log.severity)">
                        {{ log.severity }}
                      </Badge>
                    </TableCell>
                    <TableCell class="px-4 py-3">
                      <Badge :variant="getStatusBadgeVariant(log.status)">
                        {{ log.statusLabel }}
                      </Badge>
                    </TableCell>
                    <TableCell class="max-w-md px-4 py-3">
                      <div class="space-y-1">
                        <p class="font-mono text-sm truncate group-hover:text-primary transition-colors" :title="log.message">
                          {{ truncateMessage(log.message) }}
                        </p>
                        <p v-if="log.exceptionClass" class="text-xs text-muted-foreground truncate opacity-70 group-hover:opacity-100 transition-opacity">
                          {{ log.exceptionClass }}
                        </p>
                      </div>
                    </TableCell>
                    <TableCell class="px-4 py-3">
                      <span class="font-mono text-xs text-muted-foreground bg-muted/40 px-1.5 py-0.5 rounded">
                        {{ log.location }}
                      </span>
                    </TableCell>
                    <TableCell class="px-4 py-3">
                      <span v-if="log.userName" class="text-sm font-medium">{{ log.userName }}</span>
                      <span v-else class="text-sm text-muted-foreground italic">Guest</span>
                    </TableCell>
                    <TableCell class="text-center px-4 py-3">
                      <Badge variant="outline" class="font-mono bg-background shadow-xs group-hover:border-primary/50 transition-colors">
                        {{ log.occurrences }}
                      </Badge>
                    </TableCell>
                    <TableCell class="px-4 py-3">
                      <span class="text-sm text-muted-foreground font-light">
                        {{ formatDate(log.lastOccurrenceAt) }}
                      </span>
                    </TableCell>
                    <TableCell class="px-4 py-3">
                      <Button 
                        variant="ghost" 
                        size="icon-sm" 
                        as="a" 
                        :href="show.url(log.id)"
                        class="hover:scale-110 active:scale-90 transition-all"
                      >
                        <Eye class="h-4 w-4" />
                      </Button>
                    </TableCell>
                  </TableRow>
                  <TableRow v-if="errorLogs.data.length === 0">
                    <TableCell :colspan="8" class="h-32 text-center bg-muted/5">
                      <div class="flex flex-col items-center gap-3 text-muted-foreground">
                        <AlertCircle class="h-10 w-10 opacity-30" />
                        <p class="text-sm font-medium">No errors found matching current filters</p>
                        <Button variant="outline" size="sm" @click="clearFilters">Clear all filters</Button>
                      </div>
                    </TableCell>
                  </TableRow>
                </TableBody>
              </Table>
              <ScrollBar orientation="horizontal" />
            </ScrollArea>

            <!-- Pagination -->
            <div v-if="errorLogs.meta.last_page > 1" class="px-6 py-4 flex items-center justify-between bg-muted/5 border-t">
              <p class="text-sm text-muted-foreground font-light">
                Showing <span class="font-medium text-foreground">{{ (errorLogs.meta.current_page - 1) * errorLogs.meta.per_page + 1 }}</span> to 
                <span class="font-medium text-foreground">{{ Math.min(errorLogs.meta.current_page * errorLogs.meta.per_page, errorLogs.meta.total) }}</span> of 
                <span class="font-medium text-foreground">{{ errorLogs.meta.total }}</span> entries
              </p>
              <div class="flex gap-2">
                <Button
                  variant="outline"
                  size="sm"
                  :disabled="errorLogs.meta.current_page === 1"
                  @click="router.get(index.url(), { ...filters, page: errorLogs.meta.current_page - 1 })"
                  class="hover:scale-105 active:scale-95 transition-all cursor-pointer"
                >
                  Previous
                </Button>
                <div class="flex items-center gap-1">
                    <Button
                        v-for="p in errorLogs.meta.last_page"
                        :key="p"
                        variant="ghost"
                        size="icon-sm"
                        :class="cn(
                          'transition-all hover:scale-110 active:scale-90 font-medium cursor-pointer',
                          errorLogs.meta.current_page === p ? 'bg-primary text-primary-foreground hover:bg-primary/90' : ''
                        )"
                        @click="router.get(index.url(), { ...filters, page: p })"
                        v-show="p === 1 || p === errorLogs.meta.last_page || (p >= errorLogs.meta.current_page - 1 && p <= errorLogs.meta.current_page + 1)"
                    >
                        {{ p }}
                    </Button>
                </div>
                <Button
                  variant="outline"
                  size="sm"
                  :disabled="errorLogs.meta.current_page === errorLogs.meta.last_page"
                  @click="router.get(index.url(), { ...filters, page: errorLogs.meta.current_page + 1 })"
                  class="hover:scale-105 active:scale-95 transition-all cursor-pointer"
                >
                  Next
                </Button>
              </div>
            </div>
          </CardContent>
        </Card>
      </div>
    </ScrollArea>
  </AppLayout>
</template>
