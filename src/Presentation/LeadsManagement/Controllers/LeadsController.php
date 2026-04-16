<?php

declare(strict_types=1);

namespace Src\Presentation\LeadsManagement\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Src\Application\Leads\Commands\AddLeadNoteCommand;
use Src\Application\Leads\Commands\AssignLeadToUsersCommand;
use Src\Application\Leads\Commands\CreateLeadCommand;
use Src\Application\Leads\Commands\UpdateLeadPriorityCommand;
use Src\Application\Leads\Commands\UpdateLeadStatusCommand;
use Src\Application\Leads\Handlers\AddLeadNoteHandler;
use Src\Application\Leads\Handlers\AssignLeadToUsersHandler;
use Src\Application\Leads\Handlers\CreateLeadHandler;
use Src\Application\Leads\Handlers\GetLeadActivitiesHandler;
use Src\Application\Leads\Handlers\GetLeadMetricsHandler;
use Src\Application\Leads\Handlers\GetLeadSessionsHandler;
use Src\Application\Leads\Handlers\GetLeadVisitsHandler;
use Src\Application\Leads\Handlers\ListLeadsHandler;
use Src\Application\Leads\Handlers\ShowLeadHandler;
use Src\Application\Leads\Handlers\UpdateLeadPriorityHandler;
use Src\Application\Leads\Handlers\UpdateLeadStatusHandler;
use Src\Application\Leads\Queries\ListLeadsQuery;
use Src\Application\Leads\Queries\ShowLeadQuery;
use Src\Domain\Leads\Enums\LeadPriority;
use Src\Domain\Leads\Enums\LeadStatus;
use Src\Presentation\LeadsManagement\Resources\LeadResource;

final class LeadsController extends Controller
{
    public function index(
        Request $request,
        ListLeadsHandler $handler,
        \Src\Application\Leads\Handlers\GetLeadStatsHandler $statsHandler,
        \Src\Application\Leads\Handlers\GetLeadsDashboardDataHandler $dashboardHandler
    ): Response {
        $user = $request->user();

        // Role-based access control
        // Sales Representatives can only see their own leads
        // Admins and Super Admins can see all leads
        $canViewAllLeads = $user->hasAnyRole(['Admin', 'Super Admin']);
        $canManageLeads = $user->hasAnyRole(['Admin', 'Super Admin']);
        $isSuperAdmin = $user->hasRole('Super Admin');

        $assignedToUserId = $request->input('assigned_to_user_id');

        // Force filter for Sales Reps
        if (! $canViewAllLeads) {
            // Force-clear the assignment filter for restricted users.
            // This prevents sticky filters (e.g. "?assigned_to_user_id=26") from accidentally hiding Territory leads.
            // Restricted users will always see "Territory + Assigned" leads by default.
            $assignedToUserId = null;
        }

        $query = new ListLeadsQuery(
            workspaceId: $user->current_workspace_id,
            search: $request->input('search'),
            sort: $request->input('sort', 'imported_at'),
            direction: $request->input('direction', 'desc'),
            perPage: (int) $request->input('per_page', 15),
            status: $request->input('status'),
            assignedToUserId: $assignedToUserId,
            priority: $request->input('priority'),
            country: $request->input('country'),
            state: $request->input('state'),
            region: $request->input('region'),
            dateFrom: $request->input('dateFrom'),
            dateTo: $request->input('dateTo'),
            showAllWorkspaces: $isSuperAdmin,
        );

        $leads = $handler->handle($query);

        return Inertia::render('Leads/Index', [
            'leads' => LeadResource::collection($leads),
            'filters' => $request->only(['search', 'status', 'priority', 'sort', 'direction', 'assigned_to_user_id', 'country', 'state', 'region', 'dateFrom', 'dateTo']),
            'stats' => Inertia::defer(fn () => $statsHandler->handle(
                new \Src\Application\Leads\Queries\GetLeadStatsQuery(
                    $request->user()->current_workspace_id,
                    $isSuperAdmin
                )
            )),
            'dashboard_data' => Inertia::defer(fn () => $dashboardHandler->handle(
                new \Src\Application\Leads\Queries\GetLeadsDashboardDataQuery(
                    $request->user()->current_workspace_id,
                    $request->user()->id,
                    $isSuperAdmin
                )
            )),
            'pagination' => [
                'total' => $leads->total(),
                'current_page' => $leads->currentPage(),
                'per_page' => $leads->perPage(),
                'last_page' => $leads->lastPage(),
                'has_more_pages' => $leads->hasMorePages(),
            ],
            'statuses' => collect(LeadStatus::cases())->map(fn (LeadStatus $status) => [
                'value' => $status->value,
                'label' => $status->label(),
            ]),
            'priorities' => collect(LeadPriority::cases())->map(fn (LeadPriority $priority) => [
                'value' => $priority->value,
                'label' => $priority->label(),
            ]),
            'countries' => fn () => $this->getCountriesForFilter(),
            'regions' => \Src\Domain\Geo\Entities\Region::orderBy('name')->pluck('name'),
            'states' => \Src\Domain\Leads\Entities\LeadCompany::distinct()->whereNotNull('state')->where('state', '!=', '')->pluck('state')->sort()->values(),
            'users' => \Src\Domain\Users\Entities\User::query()
                ->when(! $canViewAllLeads, function ($q) use ($request) {
                    $q->whereHas('workspaces', fn ($sq) => $sq->where('workspaces.id', $request->user()->current_workspace_id));
                })
                ->whereHas('roles', fn ($q) => $q->where('name', 'Sales Representative'))
                ->orderBy('name')
                ->get(['id', 'name']),
            'permissions' => [
                'can_manage_leads' => $canManageLeads,
                'can_view_all_leads' => $canViewAllLeads,
            ],
        ]);
    }

    public function diagnose(Request $request, \Src\Application\Leads\Services\LeadDiagnosisService $service): \Illuminate\Http\JsonResponse
    {
        $workspaceId = $request->user()->current_workspace_id;

        abort_unless($request->user()->hasAnyRole(['Admin', 'Super Admin']), 403, 'Unauthorized');

        $diagnosis = $service->diagnose($workspaceId);

        return response()->json([
            'status' => 'success',
            'data' => $diagnosis,
        ]);
    }

    public function autoAssign(Request $request): \Illuminate\Http\JsonResponse
    {
        abort_unless($request->user()->hasAnyRole(['Admin', 'Super Admin']), 403, 'Unauthorized');

        try {
            // Trigger the command programmatically
            \Illuminate\Support\Facades\Artisan::call('leads:assign');
            $output = \Illuminate\Support\Facades\Artisan::output();

            return response()->json([
                'status' => 'success',
                'message' => 'Auto-assignment completed successfully.',
                'output' => $output,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Auto-assignment failed: '.$e->getMessage(),
            ], 500);
        }
    }

    public function fixWrongAssignments(Request $request): \Illuminate\Http\JsonResponse
    {
        abort_unless($request->user()->hasAnyRole(['Admin', 'Super Admin']), 403, 'Unauthorized');

        try {
            // Trigger the fix command programmatically
            \Illuminate\Support\Facades\Artisan::call('leads:fix-assignments');
            $output = \Illuminate\Support\Facades\Artisan::output();

            return response()->json([
                'status' => 'success',
                'message' => 'Falsche Zuweisungen wurden korrigiert.',
                'output' => $output,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Fehler beim Korrigieren: '.$e->getMessage(),
            ], 500);
        }
    }

    public function show(
        int $id,
        Request $request,
        ShowLeadHandler $handler,
        GetLeadActivitiesHandler $activitiesHandler,
        GetLeadSessionsHandler $sessionsHandler,
        GetLeadVisitsHandler $visitsHandler,
        GetLeadMetricsHandler $metricsHandler
    ): Response {
        $showAllWorkspaces = $request->user()->hasAnyRole(['Admin', 'Super Admin']);
        $query = new ShowLeadQuery($id, $request->user()->current_workspace_id, $showAllWorkspaces);
        $leadData = $handler->handle($query);

        return Inertia::render('Leads/Show', [
            'lead' => $leadData,
            'metrics' => Inertia::defer(fn () => $metricsHandler->handle($query)),
            'sessions' => Inertia::defer(fn () => $sessionsHandler->handle($query)),
            'visits' => Inertia::defer(fn () => $visitsHandler->handle($query)),
            'activities' => Inertia::defer(fn () => $activitiesHandler->handle($query)),
            'statuses' => LeadStatus::cases(),
            'priorities' => LeadPriority::cases(),
            'users' => \Src\Domain\Users\Entities\User::query()
                ->when(! $request->user()->hasAnyRole(['Admin', 'Super Admin']), function ($q) use ($request) {
                    $q->whereHas('workspaces', fn ($sq) => $sq->where('workspaces.id', $request->user()->current_workspace_id));
                })
                ->whereHas('roles', fn ($q) => $q->where('name', 'Sales Representative'))
                ->orderBy('name')
                ->get(['id', 'name', 'avatar'])
                ->map(fn ($u) => [
                    'id' => $u->id,
                    'name' => $u->name,
                    'avatar_url' => $u->avatar_url,
                ]),
        ]);
    }

    public function store(Request $request, CreateLeadHandler $handler): RedirectResponse
    {
        // Validation should ideally be in a FormRequest
        $validated = $request->validate([
            'company_name' => ['required', 'string', 'max:255'],
            'contact_name' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'status' => ['nullable', 'string'],
            'priority' => ['nullable', 'string'],
            'website' => ['nullable', 'url', 'max:255'],
            'notes' => ['nullable', 'string'],
        ]);

        $command = new CreateLeadCommand(
            workspaceId: $request->user()->current_workspace_id,
            companyName: $validated['company_name'],
            contactName: $validated['contact_name'],
            email: $validated['email'],
            phone: $validated['phone'],
            website: $validated['website'] ?? null,
            status: $validated['status'] ? LeadStatus::from($validated['status']) : LeadStatus::NEW,
            priority: $validated['priority'] ? LeadPriority::from($validated['priority']) : LeadPriority::MEDIUM,
            assignedToUserId: $request->user()->id, // Assign to creator by default for now
            notes: $validated['notes'] ?? null,
        );

        $handler->handle($command);

        return redirect()->route('leads.index');
    }

    public function matchCustomers(
        Request $request,
        \Src\Application\Leads\Handlers\MatchLeadsToCustomersHandler $handler
    ): \Illuminate\Http\RedirectResponse {
        $result = $handler->handle(
            new \Src\Application\Leads\Commands\MatchLeadsToCustomersCommand(
                $request->user()->current_workspace_id
            )
        );

        return redirect()->back()->with('success', "Abgleich abgeschlossen. {$result['matched']} Leads wurden Kunden zugeordnet.");
    }

    public function updateStatus(int $id, Request $request, UpdateLeadStatusHandler $handler): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string'],
        ]);

        $handler->handle(new UpdateLeadStatusCommand(
            leadId: $id,
            status: $validated['status'],
            userId: $request->user()->id
        ));

        return redirect()->back(); // Optimistic UI update usually
    }

    public function updatePriority(int $id, Request $request, UpdateLeadPriorityHandler $handler): RedirectResponse
    {
        $validated = $request->validate([
            'priority' => ['required', 'string'],
        ]);

        $handler->handle(new UpdateLeadPriorityCommand(
            leadId: $id,
            priority: $validated['priority'],
            userId: $request->user()->id
        ));

        return redirect()->back();
    }

    public function assign(int $id, Request $request, AssignLeadToUsersHandler $handler): RedirectResponse
    {
        $validated = $request->validate([
            'user_ids' => ['required', 'array'],
            'user_ids.*' => ['integer', 'exists:users,id'],
        ]);

        $handler->handle(new AssignLeadToUsersCommand(
            leadId: $id,
            userIds: $validated['user_ids'],
            assignedByUserId: $request->user()->id
        ));

        return redirect()->back();
    }

    public function bulkAssign(Request $request, AssignLeadToUsersHandler $handler): RedirectResponse
    {
        $validated = $request->validate([
            'lead_ids' => ['required', 'array'],
            'lead_ids.*' => ['integer', 'exists:leads,id'],
            'user_id' => ['required', 'integer', 'exists:users,id'],
        ]);

        $userId = $validated['user_id'];
        $leadIds = $validated['lead_ids'];

        // Could be optimized with a dedicated BulkAssignCommand for transaction/performance
        // but looping handler is acceptable for typical batch sizes (e.g. < 50)
        foreach ($leadIds as $leadId) {
            $handler->handle(new AssignLeadToUsersCommand(
                leadId: (int) $leadId,
                userIds: [$userId], // Assign as simple array
                assignedByUserId: $request->user()->id
            ));
        }

        return redirect()->back()->with('success', count($leadIds).' Leads wurden zugewiesen.');
    }

    public function addNote(int $id, Request $request, AddLeadNoteHandler $handler): RedirectResponse
    {
        $validated = $request->validate([
            'note' => ['required', 'string'],
        ]);

        $handler->handle(new AddLeadNoteCommand(
            leadId: $id,
            note: $validated['note'],
            userId: $request->user()->id
        ));

        return redirect()->back();
    }

    public function updateNote(int $noteId, Request $request, \Src\Application\Leads\Handlers\UpdateLeadNoteHandler $handler): RedirectResponse
    {
        $validated = $request->validate([
            'note' => ['required', 'string'],
        ]);

        $handler->handle(new \Src\Application\Leads\Commands\UpdateLeadNoteCommand(
            noteId: $noteId,
            workspaceId: $request->user()->current_workspace_id,
            userId: $request->user()->id,
            note: $validated['note']
        ));

        return back();
    }

    public function deleteNote(int $noteId, Request $request, \Src\Application\Leads\Handlers\DeleteLeadNoteHandler $handler): RedirectResponse
    {
        $handler->handle(new \Src\Application\Leads\Commands\DeleteLeadNoteCommand(
            noteId: $noteId,
            workspaceId: $request->user()->current_workspace_id,
            userId: $request->user()->id
        ));

        return back();
    }

    public function block(int $id, Request $request, \Src\Application\Leads\Handlers\BlockLeadHandler $handler): RedirectResponse
    {
        $handler->handle(new \Src\Application\Leads\Commands\BlockLeadCommand(
            leadId: $id,
            userId: $request->user()->id
        ));

        return redirect()->back();
    }

    public function unblock(int $id, Request $request, \Src\Application\Leads\Handlers\UnblockLeadHandler $handler): RedirectResponse
    {
        $handler->handle(new \Src\Application\Leads\Commands\UnblockLeadCommand(
            leadId: $id,
            userId: $request->user()->id
        ));

        return redirect()->back();
    }

    public function updateInteraction(int $id, Request $request, \Src\Application\Leads\Handlers\UpdateLeadInteractionHandler $handler): RedirectResponse
    {
        $handler->handle(new \Src\Application\Leads\Commands\UpdateLeadInteractionCommand(
            leadId: $id,
            workspaceId: $request->user()->current_workspace_id,
            called: $request->boolean('called'),
            emailed: $request->boolean('emailed')
        ));

        return back();
    }

    public function storeReminder(int $id, Request $request, \Src\Application\Leads\Handlers\CreateLeadReminderHandler $handler): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'remind_at' => 'required|date',
            'notify_before_minutes' => 'nullable|integer|min:0',
            'note' => 'nullable|string',
        ]);

        $handler->handle(new \Src\Application\Leads\Commands\CreateLeadReminderCommand(
            leadId: $id,
            workspaceId: $request->user()->current_workspace_id,
            userId: $request->user()->id,
            title: $validated['title'],
            remindAt: $validated['remind_at'],
            notifyBeforeMinutes: (int) ($validated['notify_before_minutes'] ?? 0),
            note: $validated['note'] ?? null
        ));

        return back();
    }

    public function updateReminder(int $reminderId, Request $request, \Src\Application\Leads\Handlers\UpdateLeadReminderHandler $handler): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'remind_at' => 'required|date',
            'notify_before_minutes' => 'nullable|integer|min:0',
            'note' => 'nullable|string',
            'is_completed' => 'nullable|boolean',
        ]);

        $handler->handle(new \Src\Application\Leads\Commands\UpdateLeadReminderCommand(
            reminderId: $reminderId,
            workspaceId: $request->user()->current_workspace_id,
            userId: $request->user()->id,
            title: $validated['title'],
            remindAt: $validated['remind_at'],
            notifyBeforeMinutes: (int) ($validated['notify_before_minutes'] ?? 0),
            note: $validated['note'] ?? null,
            isCompleted: (bool) ($validated['is_completed'] ?? false)
        ));

        return back();
    }

    public function deleteReminder(int $reminderId, Request $request, \Src\Application\Leads\Handlers\DeleteLeadReminderHandler $handler): RedirectResponse
    {
        $handler->handle(new \Src\Application\Leads\Commands\DeleteLeadReminderCommand(
            reminderId: $reminderId,
            workspaceId: $request->user()->current_workspace_id,
            userId: $request->user()->id
        ));

        return back();
    }

    public function storeFile(int $id, Request $request, \Src\Application\Leads\Handlers\UploadLeadFileHandler $handler): RedirectResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'max:10240'], // 10MB max
        ]);

        $handler->handle(new \Src\Application\Leads\Commands\UploadLeadFileCommand(
            leadId: $id,
            workspaceId: $request->user()->current_workspace_id,
            userId: $request->user()->id,
            file: $request->file('file')
        ));

        return back()->with('success', 'File uploaded successfully');
    }

    /**
     * Import leads from SalesViewer API.
     * Supports queue-based (default) and chunked modes.
     */
    public function importSalesViewer(
        Request $request,
        \Src\Infrastructure\Leads\Adapters\SalesViewerAdapter $adapter,
        \Src\Application\Leads\Commands\ImportSalesViewerLead\ImportSalesViewerLeadHandler $handler,
    ): RedirectResponse|\Illuminate\Http\JsonResponse {
        $validated = $request->validate([
            'mode' => ['nullable', 'string', 'in:queue,chunked'],
            'chunk_size' => ['nullable', 'integer', 'min:10', 'max:100'],
            'chunk_index' => ['nullable', 'integer', 'min:0'],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date'],
        ]);

        $mode = $validated['mode'] ?? 'queue';
        $chunkSize = (int) ($validated['chunk_size'] ?? 50);
        $chunkIndex = (int) ($validated['chunk_index'] ?? 0);

        abort_unless($request->user()->hasAnyRole(['Admin', 'Super Admin']), 403, 'Unauthorized');

        // Prepare params
        // SalesViewer requires:
        // - `to` must be <= today (not in the future)
        // - `to` must be >= `from`
        $params = [];
        $today = now()->toDateString();
        $from = ! empty($validated['date_from'])
            ? \Carbon\Carbon::parse($validated['date_from'])->toDateString()
            : null;
        $to = ! empty($validated['date_to'])
            ? \Carbon\Carbon::parse($validated['date_to'])->toDateString()
            : null;

        // Clamp `to` to today to prevent API 400s (e.g. presets like endOfYear)
        if ($to !== null && $to > $today) {
            $to = $today;
        }

        // If both exist and clamping made the range invalid, coerce `to` to `from`
        if ($from !== null && $to !== null && $to < $from) {
            $to = $from;
        }

        if ($from !== null) {
            $params['from'] = $from;
        }
        if ($to !== null) {
            $params['to'] = $to;
        }

        // Queue-based import
        if ($mode === 'queue') {
            $batchId = \Illuminate\Support\Str::uuid()->toString();

            \Src\Infrastructure\Leads\Jobs\FetchAndImportSalesViewerSessionsJob::dispatch($params, $batchId);

            return redirect()->back()->with([
                'success' => 'Import gestartet. Die Daten werden im Hintergrund geladen und verarbeitet.',
                'import_stats' => [
                    'status' => 'started',
                    'batch_id' => $batchId,
                    'mode' => 'queue',
                ],
            ]);
        }

        // Fallback for chunked mode (still sync fetch for now, or could be removed if unused)
        // For now, if mode is chunked, we still need to fetch.
        // BUT, the original code fetched *before* determining mode.
        // I should move the fetch inside the chunked block or just duplicate it for chunked mode since queue is default.

        $response = $adapter->fetchSessions($params);
        $sessions = $response['sessions'] ?? [];
        $totalSessions = count($sessions);

        if ($totalSessions === 0) {
            return redirect()->back()->with('info', 'Keine Sessions zum Importieren gefunden.');
        }

        // Chunked import (synchronous)
        $chunks = array_chunk($sessions, $chunkSize);
        $totalChunks = count($chunks);
        $currentChunk = $chunks[$chunkIndex] ?? [];

        if (empty($currentChunk)) {
            return redirect()->back()->with('success', 'Import abgeschlossen.');
        }

        $imported = 0;
        $errors = 0;

        foreach ($currentChunk as $session) {
            try {
                $command = new \Src\Application\Leads\Commands\ImportSalesViewerLead\ImportSalesViewerLeadCommand($session);
                $handler->handle($command);
                $imported++;
            } catch (\Exception $e) {
                $errors++;
                \Illuminate\Support\Facades\Log::error('SalesViewer import error', [
                    'error' => $e->getMessage(),
                    'session' => $session['guid'] ?? 'unknown',
                ]);
            }
        }

        $isLastChunk = ($chunkIndex + 1) >= $totalChunks;

        if (! $isLastChunk) {
            return response()->json([
                'success' => true,
                'continue' => true,
                'chunk_index' => $chunkIndex + 1,
                'total_chunks' => $totalChunks,
                'imported' => $imported,
                'errors' => $errors,
                'message' => 'Chunk '.($chunkIndex + 1)."/{$totalChunks} verarbeitet. {$imported} importiert, {$errors} Fehler.",
            ]);
        }

        $message = "Import abgeschlossen. {$imported} Leads importiert";
        if ($errors > 0) {
            $message .= ", {$errors} Fehler aufgetreten.";
        } else {
            $message .= '.';
        }

        return redirect()->back()->with('success', $message);
    }

    private function getCountriesForFilter(): \Illuminate\Support\Collection
    {
        // 1. Get all unique country codes from matching companies
        $codes = \Src\Domain\Leads\Entities\LeadCompany::distinct()
            ->whereNotNull('country_code')
            ->where('country_code', '!=', '')
            ->pluck('country_code')
            ->toArray();

        // 2. Resolve names from Land entity
        $countries = \Src\Domain\Geo\Entities\Land::whereIn('code', $codes)
            ->get(['code', 'name'])
            ->map(fn ($land) => [
                'code' => $land->code,
                'name' => $land->name,
            ]);

        // 3. Add codes that don't have a name in Land table (fallback to intl)
        $knownCodes = $countries->pluck('code')->toArray();
        $missingCodes = array_diff($codes, $knownCodes);

        foreach ($missingCodes as $code) {
            // Try to get name from intl
            $name = $code;
            if (extension_loaded('intl')) {
                // locale_get_display_region returns 'Deutschland' for 'DE' if locale is 'de'
                // Prepends generic locale 'de' assuming app is German context as seen in Tinker output
                $resolved = locale_get_display_region('-'.$code, 'de');
                if ($resolved && $resolved !== '-'.$code) {
                    $name = $resolved;
                }
            }

            $countries->push([
                'code' => $code,
                'name' => $name,
            ]);
        }

        return $countries->sortBy('name')->values();
    }

    public function archiveZombies(Request $request, \Src\Application\Leads\Services\LeadDiagnosisService $service): \Illuminate\Http\JsonResponse
    {
        $count = $service->archiveZombies($request->user()->current_workspace_id);

        return response()->json([
            'status' => 'success',
            'message' => "{$count} inaktive Leads wurden archiviert.",
        ]);
    }

    public function retryGeocoding(Request $request, \Src\Application\Leads\Services\LeadDiagnosisService $service): \Illuminate\Http\JsonResponse
    {
        $count = $service->retryGeocoding($request->user()->current_workspace_id);

        return response()->json([
            'status' => 'success',
            'message' => "Geocoding für {$count} Leads gestartet.",
        ]);
    }

    public function cleanAssignments(Request $request, \Src\Application\Leads\Services\LeadDiagnosisService $service): \Illuminate\Http\JsonResponse
    {
        $count = $service->cleanInvalidAssignments($request->user()->current_workspace_id);

        return response()->json([
            'message' => "{$count} ungültige Zuweisungen entfernt.",
        ]);
    }

    public function fixMissingStats(Request $request, \Src\Application\Leads\Services\LeadDiagnosisService $service): \Illuminate\Http\JsonResponse
    {
        $count = $service->fixMissingStats($request->user()->current_workspace_id);

        return response()->json([
            'message' => "{$count} Lead-Sessions wurden aktualisiert.",
        ]);
    }
}
