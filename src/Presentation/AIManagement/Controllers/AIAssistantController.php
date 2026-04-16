<?php

declare(strict_types=1);

namespace Src\Presentation\AIManagement\Controllers;

use Illuminate\Http\Client\RequestException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;
use Src\Application\AI\Services\OpenAIAssistantService;
use Src\Application\Maps\Queries\GetMapsAnalyticsQuery;
use Src\Application\Maps\QueryHandlers\GetMapsAnalyticsHandler;
use Src\Application\Offers\Queries\GetOffersAnalyticsQuery;
use Src\Application\Offers\QueryHandlers\GetOffersAnalyticsHandler;
use Src\Application\Workspace\Services\WorkspaceService;
use Src\Domain\Analytics\ValueObjects\DateRange;
use Throwable;

final class AIAssistantController
{
    public function __construct(
        private readonly OpenAIAssistantService $assistantService,
        private readonly WorkspaceService $workspaceService,
        private readonly GetMapsAnalyticsHandler $mapsAnalyticsHandler,
        private readonly GetOffersAnalyticsHandler $offersAnalyticsHandler,
    ) {}

    public function index(Request $request): Response
    {
        $activeWorkspace = $this->workspaceService->getActiveWorkspace();

        return Inertia::render('AI/Index', [
            'configured' => $this->assistantService->isConfigured(),
            'model' => config('services.openai.model', 'gpt-4.1-mini'),
            'workspaceName' => $activeWorkspace?->name,
            'suggestions' => [
                'Fasse mir die wichtigsten offenen Leads für diese Woche zusammen.',
                'Welche Kunden brauchen dringend ein Follow-up?',
                'Welche Angebote wirken aktuell risikobehaftet?',
                'Welche nächsten Schritte empfiehlst du für meinen Vertrieb heute?',
            ],
        ]);
    }

    public function threads(Request $request): JsonResponse
    {
        $user = $request->user();

        return response()->json([
            'threads' => $this->listThreads($user->id),
        ]);
    }

    public function showThread(Request $request, int $threadId): JsonResponse
    {
        $user = $request->user();

        return response()->json($this->exportThread($threadId, $user->id));
    }

    public function overview(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'context' => ['required', 'array'],
        ]);

        try {
            $user = $request->user();
            $activeWorkspace = $this->workspaceService->getActiveWorkspace();
            $workspaceId = $activeWorkspace?->id
                ?? (isset($user->current_workspace_id) ? (int) $user->current_workspace_id : null)
                ?? (method_exists($user, 'getActiveWorkspaceId') ? $user->getActiveWorkspaceId() : null);
            $uiContext = is_array($validated['context'] ?? null) ? $validated['context'] : [];
            $thread = $this->createThread($user->id, $workspaceId, [
                'title' => $this->buildThreadTitle($uiContext, true),
                'locale' => $uiContext['locale'] ?? $request->input('locale'),
                'context_area' => $uiContext['current_area'] ?? null,
                'context_page' => $uiContext['current_page'] ?? null,
                'current_url' => $uiContext['current_url'] ?? null,
                'meta' => ['origin' => 'auto-overview'],
            ]);

            $runtimeContext = $this->buildRuntimeContext($uiContext, $workspaceId, $user);
            $locale = $this->resolveLocale($request, $uiContext);
            $prompt = $this->buildOverviewPrompt($uiContext);

            app()->setLocale($locale);

            $localOverviewData = $this->buildLocalOverview($uiContext, $runtimeContext, $locale, $user);
            $hasUrgentNews = $localOverviewData !== null ? $localOverviewData['urgent'] : true;
            $localOverviewText = $localOverviewData['text'] ?? null;

            $result = $localOverviewText !== null
                ? [
                    'id' => null,
                    'text' => $localOverviewText,
                    'model' => 'glassline-local-overview',
                    'usage' => [],
                ]
                : $this->assistantService->respond($prompt, [
                    'workspace_name' => $activeWorkspace?->name,
                    'workspace_id' => $workspaceId,
                    'user_name' => $user?->name,
                    'user_email' => $user?->email,
                    'locale' => $locale,
                    'available_domains' => ['customers', 'offers', 'maps', 'visit_protocols', 'reminders', 'leads', 'calendar'],
                    'current_page' => $uiContext['current_page'] ?? null,
                    'current_url' => $uiContext['current_url'] ?? null,
                    'current_area' => $uiContext['current_area'] ?? null,
                    ...$runtimeContext,
                ]);

            $this->appendMessage(
                $thread['id'],
                'assistant',
                (string) $result['text'],
                'overview',
                ['usage' => $result['usage'] ?? []],
            );

            $teaser = $this->extractTeaser((string) $result['text']);
            $this->updateThreadMetadata(
                $thread['id'],
                $user->id,
                $thread['title'],
                $teaser,
            );

            return response()->json([
                'thread' => $this->getThread($thread['id'], $user->id),
                'messages' => $this->getMessages($thread['id'], $user->id),
                'teaser' => $teaser,
                'has_urgent_news' => $hasUrgentNews,
                'auto_open' => ($uiContext['current_area'] ?? '') === 'dashboard',
            ]);
        } catch (RequestException $exception) {
            return response()->json([
                'message' => data_get($exception->response?->json(), 'error.message', 'OpenAI request failed.'),
            ], 422);
        } catch (Throwable $exception) {
            return response()->json([
                'message' => $exception->getMessage() ?: 'AI overview request failed.',
            ], 500);
        }
    }

    public function chat(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'prompt' => ['required', 'string', 'max:8000'],
            'thread_id' => ['nullable', 'integer'],
            'context' => ['nullable', 'array'],
        ]);

        try {
            $activeWorkspace = $this->workspaceService->getActiveWorkspace();
            $user = $request->user();
            $workspaceId = $activeWorkspace?->id
                ?? (isset($user->current_workspace_id) ? (int) $user->current_workspace_id : null)
                ?? (method_exists($user, 'getActiveWorkspaceId') ? $user->getActiveWorkspaceId() : null);
            $uiContext = is_array($validated['context'] ?? null) ? $validated['context'] : [];
            $locale = $this->resolveLocale($request, $uiContext);
            $thread = $this->resolveThread($request, $uiContext, $workspaceId);

            $this->appendMessage(
                $thread['id'],
                'user',
                $validated['prompt'],
            );

            $runtimeContext = $this->buildRuntimeContext($uiContext, $workspaceId, $user);

            $contextParams = [
                'workspace_name' => $activeWorkspace?->name,
                'workspace_id' => $workspaceId,
                'user_name' => $user?->name,
                'user_email' => $user?->email,
                'locale' => $locale,
                'available_domains' => ['customers', 'offers', 'maps', 'visit_protocols', 'reminders', 'leads', 'calendar'],
                'current_page' => $uiContext['current_page'] ?? null,
                'current_url' => $uiContext['current_url'] ?? null,
                'current_area' => $uiContext['current_area'] ?? null,
                'user_location' => $uiContext['user_location'] ?? null,
                'conversation' => $this->getRecentConversation($thread['id'], $user->id),
                ...$runtimeContext,
            ];

            $result = $this->assistantService->respond($validated['prompt'], $contextParams);

            $toolCalls = $result['tool_calls'] ?? [];
            $uiActions = [];
            $responseText = (string) ($result['text'] ?? '');
            
            if (!empty($toolCalls)) {
                $needsMultiTurn = false;
                $toolResponses = [];
                $assistantMessage = [
                    'role' => 'assistant',
                    'content' => $responseText === '' ? null : $responseText,
                    'tool_calls' => $toolCalls,
                ];

                foreach ($toolCalls as $toolCall) {
                    $func = $toolCall['function']['name'] ?? '';
                    $args = json_decode($toolCall['function']['arguments'] ?? '{}', true);

                    if ($func === 'find_nearby_records') {
                        $needsMultiTurn = true;
                        $lat = $uiContext['user_location']['lat'] ?? null;
                        $lng = $uiContext['user_location']['lng'] ?? null;

                        if (!$lat || !$lng) {
                            $toolResponses[] = [
                                'role' => 'tool',
                                'tool_call_id' => $toolCall['id'],
                                'name' => $func,
                                'content' => json_encode(['error' => 'Live user location is unknown. Explain that you need their browser location or a city name.']),
                            ];
                            continue;
                        }

                        $type = $args['type'] ?? 'customer';
                        $limit = (int) ($args['count'] ?? 5);
                        $hasProtocols = (bool) ($args['has_protocols'] ?? false);
                        $city = $args['city'] ?? null;
                        $status = $args['status'] ?? null;
                        $includeVisits = (bool) ($args['include_website_visits'] ?? false);
                        
                        $mapTable = $type === 'lead' ? 'lead_map_data' : 'customer_map_data';
                        $fkColumn = $type === 'lead' ? 'lead_id' : 'customer_id';
                        $modelsTable = $type === 'lead' ? 'leads' : 'customers';
                        $entityClass = $type === 'lead' ? 'Src\Domain\Leads\Entities\Lead' : 'Src\Domain\Customers\Entities\Customer';

                        $query = \Illuminate\Support\Facades\DB::table($mapTable)
                            ->join($modelsTable, "$modelsTable.id", '=', "$mapTable.$fkColumn")
                            ->select("$mapTable.*");

                        // Apply City filter or Haversine distance
                        if (!empty($city)) {
                            if ($type === 'lead') {
                                $query->join('lead_companies', 'leads.company_id', '=', 'lead_companies.id')
                                      ->where('lead_companies.city', 'LIKE', "%{$city}%");
                            } else {
                                $query->where("$modelsTable.city", 'LIKE', "%{$city}%");
                            }
                            $query->selectRaw('0 AS distance'); // Mock distance since we filtered by city
                        } else {
                            $query->selectRaw('( 6371 * acos( cos( radians(?) ) * cos( radians( latitude ) ) * cos( radians( longitude ) - radians(?) ) + sin( radians(?) ) * sin( radians( latitude ) ) ) ) AS distance', [$lat, $lng, $lat])
                                ->having('distance', '<', 50)
                                ->orderBy('distance');
                        }

                        // Apply Status filter
                        if (!empty($status)) {
                            $statusMap = mb_strtolower($status);
                            if ($type === 'lead') {
                                // Usually standard lead statuses: new, in_progress, interested, converted, no_interest
                                if (in_array($statusMap, ['new', 'in_progress', 'interested', 'converted', 'no_interest'])) {
                                    $query->where("$modelsTable.status", $statusMap);
                                }
                            } else {
                                // Maps to neglected/stale customer mostly
                                if (str_contains($statusMap, 'inactiv') || str_contains($statusMap, 'stale')) {
                                    $query->where(function ($q) use ($mapTable) {
                                        $q->whereNull("$mapTable.map_last_visited_at")
                                          ->orWhere("$mapTable.map_last_visited_at", '<', now()->subDays(60));
                                    });
                                }
                            }
                        }
                            
                        if ($hasProtocols) {
                            $query->whereExists(function($q) use ($mapTable, $fkColumn, $entityClass) {
                                $q->select(\Illuminate\Support\Facades\DB::raw(1))
                                  ->from('map_visits')
                                  ->whereColumn('map_visits.visitable_id', "$mapTable.$fkColumn")
                                  ->where('map_visits.visitable_type', $entityClass)
                                  ->whereNotNull('map_visits.protocol');
                            });
                        }
                        
                        $records = $query->limit($limit)->get();
                            
                        // Enrich with names
                        $enriched = [];
                        foreach ($records as $rec) {
                            $modelId = $rec->{$fkColumn};
                            $model = \Illuminate\Support\Facades\DB::table($modelsTable)->find($modelId);
                                
                            if ($model) {
                                $recordName = 'Unknown';
                                if ($type === 'lead') {
                                    $company = \Illuminate\Support\Facades\DB::table('lead_companies')->find($model->company_id ?? 0);
                                    $recordName = $company->name ?? $model->contact_name ?? 'Unknown Lead';
                                } else {
                                    $recordName = $model->company_name ?? $model->company ?? $model->contact_name ?? $model->name ?? 'Unknown Customer';
                                }

                                $recordData = [
                                    'id' => $modelId,
                                    'type' => $type,
                                    'name' => $recordName,
                                    'distance_km' => round((float) $rec->distance, 2),
                                    'lat' => (float) $rec->latitude,
                                    'lng' => (float) $rec->longitude,
                                ];
                                
                                if ($hasProtocols) {
                                     $protocols = \Illuminate\Support\Facades\DB::table('map_visits')
                                         ->where('visitable_id', $modelId)
                                         ->where('visitable_type', $entityClass)
                                         ->whereNotNull('protocol')
                                         ->orderByDesc('visited_at')
                                         ->limit(3)
                                         ->get(['protocol', 'visited_at']);
                                         
                                     if ($protocols->isNotEmpty()) {
                                         $recordData['recent_protocols'] = $protocols->map(function($p) {
                                             return [
                                                'date' => $p->visited_at,
                                                'text' => $p->protocol
                                             ];
                                         })->toArray();
                                     }
                                }

                                if ($type === 'lead' && $includeVisits) {
                                    $sessions = \Illuminate\Support\Facades\DB::table('lead_sessions')
                                        ->where('lead_id', $modelId)
                                        ->orderByDesc('started_at')
                                        ->limit(2)
                                        ->get();
                                    
                                    if ($sessions->isNotEmpty()) {
                                        $visits = [];
                                        foreach ($sessions as $session) {
                                            $pageVisits = \Illuminate\Support\Facades\DB::table('lead_visits')
                                                ->where('session_id', $session->id)
                                                ->pluck('page_title')
                                                ->toArray();
                                            $visits[] = [
                                                'date' => $session->started_at,
                                                'duration_seconds' => $session->duration_seconds,
                                                'interests' => implode(', ', array_filter($pageVisits)),
                                            ];
                                        }
                                        $recordData['website_visits'] = $visits;
                                    }
                                }
                                
                                $enriched[] = $recordData;
                            }
                        }

                        $toolResponses[] = [
                            'role' => 'tool',
                            'tool_call_id' => $toolCall['id'],
                            'name' => $func,
                            'content' => json_encode(['results' => $enriched]),
                        ];
                        
                        // Automatically inject the route planner UI Action
                        $uiActions[] = [
                            'action' => 'plan_route_with_stops',
                            'payload' => ['stops' => $enriched],
                        ];
                    } else if ($func === 'query_database' && isset($args['query'])) {
                        $needsMultiTurn = true;
                        $sql = trim($args['query']);
                        
                        try {
                            if (!preg_match('/^(SELECT|SHOW|DESCRIBE|EXPLAIN)\b/i', $sql)) {
                                throw new \Exception('Only read-only queries (SELECT, SHOW, DESCRIBE, EXPLAIN) are allowed.');
                            }
                            
                            $results = \Illuminate\Support\Facades\DB::select($sql);
                            $limitedResults = array_slice((array) $results, 0, 50);
                            
                            $toolResponses[] = [
                                'role' => 'tool',
                                'tool_call_id' => $toolCall['id'],
                                'name' => $func,
                                'content' => json_encode([
                                    'success' => true,
                                    'total_records_found' => count((array)$results),
                                    'records_returned' => count($limitedResults),
                                    'data' => $limitedResults
                                ]),
                            ];
                        } catch (\Throwable $e) {
                            $toolResponses[] = [
                                'role' => 'tool',
                                'tool_call_id' => $toolCall['id'],
                                'name' => $func,
                                'content' => json_encode(['success' => false, 'error' => $e->getMessage()]),
                            ];
                        }
                    } else if ($func === 'create_db_visit_record') {
                        $needsMultiTurn = true;
                        try {
                            $customer = \Illuminate\Support\Facades\DB::table('customers')
                                ->where(function($query) use ($args) {
                                    $query->where('company', 'LIKE', '%' . $args['customer_name'] . '%')
                                          ->orWhere('name', 'LIKE', '%' . $args['customer_name'] . '%');
                                })
                                ->first();

                            if (!$customer) {
                                throw new \Exception('Customer not found for name: ' . $args['customer_name']);
                            }
                            
                            $visitId = \Illuminate\Support\Facades\DB::table('map_visits')->insertGetId([
                                'user_id' => $user->id,
                                'visitable_type' => 'Src\\Domain\\Customers\\Entities\\Customer',
                                'visitable_id' => $customer->id,
                                'visited_at' => now(),
                                'visited_until' => now()->addMinutes((int)($args['duration_minutes'] ?? 30)),
                                'protocol' => $args['protocol_text'] ?? '',
                                'visit_type' => $args['visit_type'] ?? 'on_site_visit',
                                'box_given' => !empty($args['box_types']) ? 1 : 0,
                                'box_types' => !empty($args['box_types']) ? json_encode($args['box_types']) : null,
                                'is_external' => 0,
                                'created_at' => now(),
                                'updated_at' => now(),
                            ]);
                            
                            $toolResponses[] = [
                                'role' => 'tool',
                                'tool_call_id' => $toolCall['id'],
                                'name' => $func,
                                'content' => json_encode(['success' => true, 'visit_id' => $visitId, 'message' => 'Visit successfully recorded in the database.']),
                            ];
                        } catch (\Throwable $e) {
                            $toolResponses[] = [
                                'role' => 'tool',
                                'tool_call_id' => $toolCall['id'],
                                'name' => $func,
                                'content' => json_encode(['success' => false, 'error' => $e->getMessage()]),
                            ];
                        }
                    } else if ($func === 'create_db_followup_reminder') {
                        $needsMultiTurn = true;
                        try {
                            $customer = \Illuminate\Support\Facades\DB::table('customers')
                                ->where(function($query) use ($args) {
                                    $query->where('company', 'LIKE', '%' . $args['customer_name'] . '%')
                                          ->orWhere('name', 'LIKE', '%' . $args['customer_name'] . '%');
                                })
                                ->first();

                            if (!$customer) {
                                throw new \Exception('Customer not found for name: ' . $args['customer_name']);
                            }
                            
                            $datetime = $args['date'] . ' ' . ($args['time'] ?? '09:00:00');
                            
                            $eventId = \Illuminate\Support\Facades\DB::table('calendar_events')->insertGetId([
                                'title' => $args['title'] ?? 'Follow up',
                                'description' => $args['description'] ?? '',
                                'starts_at' => $datetime,
                                'ends_at' => date('Y-m-d H:i:s', strtotime($datetime . ' +30 minutes')),
                                'status' => 'pending',
                                'event_type' => 'reminder',
                                'source_type' => 'customer',
                                'source_id' => $customer->id,
                                'created_by' => $user->id,
                                'workspace_id' => $workspaceId,
                                'created_at' => now(),
                                'updated_at' => now(),
                            ]);
                            
                            $toolResponses[] = [
                                'role' => 'tool',
                                'tool_call_id' => $toolCall['id'],
                                'name' => $func,
                                'content' => json_encode(['success' => true, 'event_id' => $eventId, 'message' => 'Reminder successfully created in the database calendar.']),
                            ];
                        } catch (\Throwable $e) {
                            $toolResponses[] = [
                                'role' => 'tool',
                                'tool_call_id' => $toolCall['id'],
                                'name' => $func,
                                'content' => json_encode(['success' => false, 'error' => $e->getMessage()]),
                            ];
                        }
                    } else {
                        // All tools should force a multi-turn so the AI always explains what it just did.
                        $needsMultiTurn = true;
                        
                        if ($func === 'show_customer_on_map' && isset($args['customer_name'])) {
                            $customer = \Illuminate\Support\Facades\DB::table('customers')
                                ->where(function($query) use ($args) {
                                    $query->where('company', 'LIKE', '%' . $args['customer_name'] . '%')
                                          ->orWhere('name', 'LIKE', '%' . $args['customer_name'] . '%');
                                })
                                ->first();

                            if ($customer) {
                                $mapData = \Illuminate\Support\Facades\DB::table('customer_map_data')
                                    ->where('customer_id', $customer->id)
                                    ->first();
                                
                                if ($mapData && $mapData->latitude && $mapData->longitude) {
                                    $args['lat'] = (float) $mapData->latitude;
                                    $args['lng'] = (float) $mapData->longitude;
                                }
                            }
                        }

                        $uiActions[] = ['action' => $func, 'payload' => $args];

                        $toolResponses[] = [
                            'role' => 'tool',
                            'tool_call_id' => $toolCall['id'],
                            'name' => $func,
                            'content' => json_encode(['status' => 'UI action scheduled successfully. Please provide the requested information to the user now in text.']),
                        ];
                    }
                }

                if ($needsMultiTurn) {
                    $additionalMessages = [$assistantMessage, ...$toolResponses];
                    $result = $this->assistantService->respond($validated['prompt'], $contextParams, $additionalMessages);
                    $responseText = (string) ($result['text'] ?? '');
                    
                    // Allow the second iteration to also produce UI actions if provided
                    $secondToolCalls = $result['tool_calls'] ?? [];
                    foreach ($secondToolCalls as $toolCall) {
                        $func = $toolCall['function']['name'] ?? '';
                        $args = json_decode($toolCall['function']['arguments'] ?? '{}', true);
                        if ($func && $func !== 'find_nearby_records') {
                            $uiActions[] = ['action' => $func, 'payload' => $args];
                        }
                    }
                }
            }

            if (trim($responseText) === '') {
                $responseText = "Ich habe die Aktion für dich vorbereitet.";
            }

            $isReportAction = str_contains($responseText, '[ACTION:REPORT_ISSUE]');

            if ($isReportAction) {
                $responseText = trim(str_replace('[ACTION:REPORT_ISSUE]', '', $responseText));
            }

            $this->appendMessage(
                $thread['id'],
                'assistant',
                $responseText,
                'chat',
                ['usage' => $result['usage'] ?? [], 'ui_actions' => $uiActions],
            );

            $this->updateThreadMetadata(
                $thread['id'],
                $user->id,
                $thread['title'] ?? $this->buildThreadTitle($uiContext, false),
                $this->extractTeaser($responseText),
            );

            if ($isReportAction) {
                $issue = "Auto-escalation from AI Assistant.\nOriginal user prompt: " . $validated['prompt'];
                $this->sendReportInternal($thread['id'], $user, $activeWorkspace, $issue, $uiContext, $locale);
            }

            return response()->json([
                'thread' => $this->getThread($thread['id'], $user->id),
                'messages' => $this->getMessages($thread['id'], $user->id),
                'message' => $responseText,
                'meta' => [
                    'id' => $result['id'],
                    'model' => $result['model'],
                    'usage' => $result['usage'],
                    'ui_actions' => $uiActions,
                ],
            ]);
        } catch (RequestException $exception) {
            $message = data_get($exception->response?->json(), 'error.message', 'OpenAI request failed.');

            return response()->json([
                'message' => $message,
            ], 422);
        } catch (Throwable $exception) {
            return response()->json([
                'message' => $exception->getMessage() ?: 'AI assistant request failed.',
            ], 500);
        }
    }

    public function transcribe(Request $request): JsonResponse
    {
        $request->validate([
            'audio' => ['required', 'file'],
        ]);

        try {
            if (! $this->assistantService->isConfigured()) {
                return response()->json(['message' => 'AI is not configured.'], 400);
            }

            $text = $this->assistantService->transcribe($request->file('audio'));

            return response()->json(['text' => $text]);
        } catch (RequestException $exception) {
            $message = data_get($exception->response?->json(), 'error.message', 'OpenAI transcription failed.');
            \Illuminate\Support\Facades\Log::error('OpenAI Transcribe Error: ' . $exception->response?->body());

            return response()->json([
                'message' => $message,
            ], 422);
        } catch (Throwable $exception) {
            \Illuminate\Support\Facades\Log::error('Transcribe Error: ' . $exception->getMessage());
            return response()->json([
                'message' => 'Transcription failed. ' . $exception->getMessage(),
            ], 500);
        }
    }

    public function report(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'thread_id' => ['required', 'integer'],
            'issue' => ['nullable', 'string', 'max:4000'],
            'error_detail' => ['nullable', 'string', 'max:1000'],
            'current_url' => ['nullable', 'string', 'max:2000'],
            'current_page' => ['nullable', 'string', 'max:255'],
        ]);

        $user = $request->user();
        $activeWorkspace = $this->workspaceService->getActiveWorkspace();
        $uiContext = [
            'current_url' => $validated['current_url'] ?? null,
            'current_page' => $validated['current_page'] ?? null,
            'error_detail' => $validated['error_detail'] ?? null,
        ];
        $locale = $this->resolveLocale($request, []);

        $this->sendReportInternal((int) $validated['thread_id'], $user, $activeWorkspace, $validated['issue'] ?? '(Keine Beschreibung vom Nutzer)', $uiContext, $locale);

        return response()->json([
            'message' => 'Report sent successfully.',
        ]);
    }

    private function sendReportInternal(int $threadId, mixed $user, mixed $activeWorkspace, string $issue, array $uiContext, string $locale): void
    {
        $threadExport = $this->exportThread($threadId, $user->id);

        $lines = [
            'AI support escalation',
            '',
            'User: '.$user->name.' <'.$user->email.'>',
            'Workspace: '.($activeWorkspace?->name ?? '-'),
            'Locale: '.$locale,
            'Page: '.($uiContext['current_page'] ?? '-'),
            'URL: '.($uiContext['current_url'] ?? '-'),
            'Date/Time: '.now()->toDateTimeString(),
            '',
            'User issue:',
            $issue,
            '',
            'System Error Detail:',
            $uiContext['error_detail'] ?? '-',
            '',
            'Thread:',
            'Title: '.($threadExport['thread']['title'] ?? '-'),
            'Area: '.($threadExport['thread']['context_area'] ?? '-'),
            '',
            'Transcript:',
        ];

        foreach (($threadExport['messages'] ?? []) as $message) {
            $lines[] = sprintf('[%s] %s: %s', $message['created_at'] ?? '-', strtoupper((string) ($message['role'] ?? 'assistant')), (string) ($message['content'] ?? ''));
        }

        Mail::raw(implode("\n", $lines), function ($mail) use ($user) {
            $mail->to('itm@glassline.de')
                ->subject('AI escalation from '.$user->name.' <'.$user->email.'>');
        });
    }

    /**
     * @param  array<string, mixed>  $uiContext
     * @return array<string, mixed>
     */
    private function buildRuntimeContext(array $uiContext, ?int $workspaceId, mixed $user = null): array
    {
        $area = (string) ($uiContext['current_area'] ?? '');

        return match ($area) {
            'dashboard' => $this->buildDashboardContext($uiContext, $workspaceId),
            'customers' => $this->buildCustomersContext($uiContext, $workspaceId, $user),
            'leads' => $this->buildLeadsContext($uiContext, $workspaceId, $user),
            'offers' => $this->buildOffersContext($uiContext, $workspaceId, $user),
            'maps' => $this->buildMapsContext($uiContext, $workspaceId, $user),
            default => [],
        };
    }

    /**
     * @param  array<string, mixed>  $uiContext
     * @return array<string, mixed>
     */
    private function buildDashboardContext(array $uiContext, ?int $workspaceId): array
    {
        $filters = is_array($uiContext['filters'] ?? null) ? $uiContext['filters'] : [];
        $start = isset($filters['start']) ? (string) $filters['start'] : null;
        $end = isset($filters['end']) ? (string) $filters['end'] : null;
        $userId = isset($filters['user_id']) && $filters['user_id'] !== '' ? (int) $filters['user_id'] : null;

        $dateRange = ($start && $end)
            ? DateRange::fromDates($start, $end)
            : DateRange::last30Days();

        $mapsData = $this->mapsAnalyticsHandler->handle(new GetMapsAnalyticsQuery(
            dateRange: $dateRange,
            userId: $userId,
            workspaceId: $workspaceId,
            industryId: null,
        ));

        $offersData = $this->offersAnalyticsHandler->handle(new GetOffersAnalyticsQuery(
            dateRange: $dateRange,
            userId: $userId,
            workspaceId: $workspaceId,
        ));

        $neglectedAccounts = array_slice((array) ($mapsData['tableData']['neglectedAccounts'] ?? []), 0, 5);
        $customerIds = array_filter(array_map(fn($acc) => is_object($acc) ? $acc->id : ($acc['id'] ?? null), $neglectedAccounts));
        
        if (!empty($customerIds)) {
            $detailedCustomers = \Illuminate\Support\Facades\DB::table('customers')
                ->leftJoin('industries', 'customers.industry_id', '=', 'industries.id')
                ->leftJoin('customer_assignments', 'customers.id', '=', 'customer_assignments.customer_id')
                ->leftJoin('users as bet', 'customer_assignments.assigned_user_id', '=', 'bet.id')
                ->leftJoin('customer_addresses as addr', function($join) {
                    $join->on('customers.id', '=', 'addr.customer_id')->where('addr.is_default', '=', 1);
                })
                ->leftJoin('regions', 'addr.region_id', '=', 'regions.id')
                ->whereIn('customers.id', $customerIds)
                ->select(
                    'customers.id',
                    'customers.status',
                    'customers.phone',
                    'customers.email',
                    'customers.message',
                    'industries.name as industry_name',
                    'bet.name as assigned_user',
                    'regions.name as territory_name',
                    'addr.street',
                    'addr.postal_code',
                    'addr.city'
                )
                ->get()
                ->keyBy('id');

            foreach ($neglectedAccounts as &$acc) {
                $id = is_object($acc) ? $acc->id : $acc['id'];
                
                $visit = \Illuminate\Support\Facades\DB::table('map_visits')
                    ->leftJoin('users as visitor', 'map_visits.user_id', '=', 'visitor.id')
                    ->where('visitable_id', $id)
                    ->where('visitable_type', 'Src\\Domain\\Customers\\Entities\\Customer')
                    ->orderByDesc('visited_at')
                    ->select('map_visits.*', 'visitor.name as visitor_name')
                    ->first();
                    
                $customerDetail = $detailedCustomers->get($id);

                $enrich = [
                    'latest_protocol' => $visit ? $visit->protocol : null,
                    'last_visit_type' => $visit ? $visit->visit_type : null,
                    'last_visit_from' => $visit ? $visit->visited_at : null,
                    'last_visit_until' => $visit ? $visit->visited_until : null,
                    'last_visit_external_participants' => $visit ? $visit->external_participants : null,
                    'last_visit_materials_box' => $visit ? $visit->box_types : null,
                    'last_visit_visitor' => $visit ? $visit->visitor_name : null,
                    
                    'customer_industry' => $customerDetail ? $customerDetail->industry_name : null,
                    'customer_assigned_user' => $customerDetail ? $customerDetail->assigned_user : null,
                    'customer_territory' => $customerDetail ? $customerDetail->territory_name : null,
                    'customer_phone' => $customerDetail ? $customerDetail->phone : null,
                    'customer_email' => $customerDetail ? $customerDetail->email : null,
                    'customer_address' => $customerDetail ? trim(($customerDetail->street ?? '') . ' ' . ($customerDetail->postal_code ?? '') . ' ' . ($customerDetail->city ?? '')) : null,
                    'customer_internal_notes' => $customerDetail ? $customerDetail->message : null,
                ];

                if (is_object($acc)) {
                    foreach ($enrich as $key => $val) {
                        $acc->$key = $val;
                    }
                } else {
                    foreach ($enrich as $key => $val) {
                        $acc[$key] = $val;
                    }
                }
            }
            unset($acc);
        }

        return [
            'dashboard_filters' => [
                'start' => $dateRange->start->toDateString(),
                'end' => $dateRange->end->toDateString(),
                'user_id' => $userId,
            ],
            'dashboard_summary' => [
                'offers_kpis' => $this->summarizeKpiCards((array) ($offersData['kpiCards'] ?? [])),
                'maps_kpis' => $this->summarizeKpiCards((array) ($mapsData['kpiCards'] ?? [])),
                'offer_status_distribution' => array_slice((array) ($offersData['chartData']['statusDistribution'] ?? []), 0, 8),
                'internal_seller_leaderboard' => array_slice((array) ($mapsData['tableData']['internalLeaderboard'] ?? []), 0, 5),
                'external_seller_leaderboard' => array_slice((array) ($mapsData['tableData']['externalLeaderboard'] ?? []), 0, 5),
                'neglected_accounts' => $neglectedAccounts,
            ],
        ];
    }

    /**
     * @param  array<string, mixed>  $uiContext
     * @return array<string, mixed>
     */
    private function buildCustomersContext(array $uiContext, ?int $workspaceId, mixed $user): array
    {
        if (! $workspaceId) {
            return [];
        }

        $customerId = $this->extractEntityIdFromUrl((string) ($uiContext['current_url'] ?? ''), 'customers');
        $restrictToUserId = $this->isAdminUser($user) ? null : ($user?->id ?? null);

        $baseQuery = DB::table('customers')
            ->where('customers.workspace_id', $workspaceId)
            ->whereNull('customers.deleted_at');

        if ($restrictToUserId) {
            $baseQuery->whereExists(function ($query) use ($restrictToUserId) {
                $query->selectRaw('1')
                    ->from('customer_assignments')
                    ->whereColumn('customer_assignments.customer_id', 'customers.id')
                    ->where('customer_assignments.assigned_user_id', $restrictToUserId);
            });
        }

        $totals = (clone $baseQuery)
            ->selectRaw("
                COUNT(*) as total,
                SUM(status = 'active') as active_count,
                SUM(status = 'inactive') as inactive_count,
                SUM(status = 'archived') as archived_count
            ")
            ->first();

        $followUpCandidates = (clone $baseQuery)
            ->leftJoin('customer_map_data', 'customer_map_data.customer_id', '=', 'customers.id')
            ->where('customers.status', 'active')
            ->where(function ($query) {
                $query->whereNull('customer_map_data.map_last_visited_at')
                    ->orWhere('customer_map_data.map_last_visited_at', '<', now()->subDays(45));
            })
            ->count('customers.id');

        $recentCustomers = (clone $baseQuery)
            ->select([
                'customers.id',
                'customers.name',
                'customers.company',
                'customers.status',
                'customers.updated_at',
            ])
            ->orderByDesc('customers.updated_at')
            ->limit(5)
            ->get()
            ->map(fn (object $customer) => [
                'id' => $customer->id,
                'name' => $customer->company ?: $customer->name,
                'status' => $customer->status,
                'updated_at' => (string) $customer->updated_at,
            ])
            ->all();

        $context = [
            'customers_summary' => [
                'total' => (int) ($totals->total ?? 0),
                'active' => (int) ($totals->active_count ?? 0),
                'inactive' => (int) ($totals->inactive_count ?? 0),
                'archived' => (int) ($totals->archived_count ?? 0),
                'follow_up_candidates' => $followUpCandidates,
                'recent_customers' => $recentCustomers,
            ],
        ];

        if (! $customerId) {
            return $context;
        }

        $customer = (clone $baseQuery)
            ->leftJoin('customer_map_data', 'customer_map_data.customer_id', '=', 'customers.id')
            ->where('customers.id', $customerId)
            ->select([
                'customers.id',
                'customers.name',
                'customers.company',
                'customers.status',
                'customers.updated_at',
                'customer_map_data.map_last_visited_at',
            ])
            ->first();

        if (! $customer) {
            return $context;
        }

        $offerStats = DB::table('offers')
            ->where('workspace_id', $workspaceId)
            ->where('customer_id', $customerId)
            ->selectRaw('COUNT(*) as total, COALESCE(SUM(total), 0) as total_value')
            ->first();

        $visitStats = DB::table('map_visits')
            ->where('customer_id', $customerId)
            ->selectRaw("
                COUNT(*) as total_visits,
                SUM(CASE WHEN protocol IS NOT NULL AND protocol != '' THEN 1 ELSE 0 END) as protocol_count,
                MAX(visited_at) as last_visit_at
            ")
            ->first();

        $context['customer_focus'] = [
            'id' => $customer->id,
            'name' => $customer->company ?: $customer->name,
            'status' => $customer->status,
            'updated_at' => (string) $customer->updated_at,
            'map_last_visited_at' => $customer->map_last_visited_at,
            'offers_total' => (int) ($offerStats->total ?? 0),
            'offers_value' => (float) ($offerStats->total_value ?? 0),
            'visits_total' => (int) ($visitStats->total_visits ?? 0),
            'protocol_count' => (int) ($visitStats->protocol_count ?? 0),
            'last_visit_at' => $visitStats->last_visit_at,
        ];

        return $context;
    }

    /**
     * @param  array<string, mixed>  $uiContext
     * @return array<string, mixed>
     */
    private function buildLeadsContext(array $uiContext, ?int $workspaceId, mixed $user): array
    {
        if (! $workspaceId) {
            return [];
        }

        $leadId = $this->extractEntityIdFromUrl((string) ($uiContext['current_url'] ?? ''), 'leads');
        $restrictToUserId = $this->isAdminUser($user) ? null : ($user?->id ?? null);

        $baseQuery = DB::table('leads')->where('workspace_id', $workspaceId);

        if ($restrictToUserId) {
            $baseQuery->where('assigned_to_user_id', $restrictToUserId);
        }

        $stats = (clone $baseQuery)
            ->selectRaw("
                COUNT(*) as total,
                SUM(status = 'new') as new_count,
                SUM(status = 'in_progress') as in_progress_count,
                SUM(status = 'interested') as interested_count,
                SUM(status = 'converted') as converted_count,
                SUM(status = 'no_interest') as no_interest_count,
                SUM(priority IN ('very_high', 'high')) as urgent_count,
                SUM(is_blocked = 1) as blocked_count
            ")
            ->first();

        $recentLeads = (clone $baseQuery)
            ->select([
                'id',
                'company_name',
                'contact_name',
                'status',
                'priority',
                'updated_at',
            ])
            ->orderByDesc('updated_at')
            ->limit(5)
            ->get()
            ->map(fn (object $lead) => [
                'id' => $lead->id,
                'name' => $lead->company_name ?: $lead->contact_name ?: 'Lead #'.$lead->id,
                'status' => $lead->status,
                'priority' => $lead->priority,
                'updated_at' => (string) $lead->updated_at,
            ])
            ->all();

        $context = [
            'leads_summary' => [
                'total' => (int) ($stats->total ?? 0),
                'new' => (int) ($stats->new_count ?? 0),
                'in_progress' => (int) ($stats->in_progress_count ?? 0),
                'interested' => (int) ($stats->interested_count ?? 0),
                'converted' => (int) ($stats->converted_count ?? 0),
                'no_interest' => (int) ($stats->no_interest_count ?? 0),
                'urgent' => (int) ($stats->urgent_count ?? 0),
                'blocked' => (int) ($stats->blocked_count ?? 0),
                'recent_leads' => $recentLeads,
            ],
        ];

        if (! $leadId) {
            return $context;
        }

        $lead = (clone $baseQuery)
            ->where('id', $leadId)
            ->select([
                'id',
                'company_name',
                'contact_name',
                'status',
                'priority',
                'is_blocked',
                'assigned_to_user_id',
                'updated_at',
            ])
            ->first();

        if (! $lead) {
            return $context;
        }

        $activityCount = DB::table('lead_activities')->where('lead_id', $leadId)->count();
        $noteCount = DB::getSchemaBuilder()->hasTable('lead_notes')
            ? DB::table('lead_notes')->where('lead_id', $leadId)->count()
            : 0;

        $context['lead_focus'] = [
            'id' => $lead->id,
            'name' => $lead->company_name ?: $lead->contact_name ?: 'Lead #'.$lead->id,
            'status' => $lead->status,
            'priority' => $lead->priority,
            'is_blocked' => (bool) $lead->is_blocked,
            'assigned_to_user_id' => $lead->assigned_to_user_id,
            'updated_at' => (string) $lead->updated_at,
            'activity_count' => $activityCount,
            'note_count' => $noteCount,
        ];

        return $context;
    }

    /**
     * @param  array<string, mixed>  $uiContext
     * @return array<string, mixed>
     */
    private function buildOffersContext(array $uiContext, ?int $workspaceId, mixed $user): array
    {
        if (! $workspaceId) {
            return [];
        }

        $offerId = $this->extractEntityIdFromUrl((string) ($uiContext['current_url'] ?? ''), 'offers');
        $restrictToUserId = $this->canViewAllOffers($user) ? null : ($user?->id ?? null);

        $baseQuery = DB::table('offers')->where('workspace_id', $workspaceId);

        if ($restrictToUserId) {
            $baseQuery->where('user_id', $restrictToUserId);
        }

        $stats = (clone $baseQuery)
            ->selectRaw("
                COUNT(*) as total,
                SUM(status = 'draft') as draft_count,
                SUM(status = 'sent') as sent_count,
                COALESCE(SUM(total), 0) as total_value,
                COALESCE(AVG(total), 0) as average_value
            ")
            ->first();

        $stageDistribution = (clone $baseQuery)
            ->select('sales_stage', DB::raw('COUNT(*) as total'))
            ->whereNotNull('sales_stage')
            ->groupBy('sales_stage')
            ->orderByDesc('total')
            ->limit(5)
            ->get()
            ->map(fn (object $row) => [
                'stage' => $row->sales_stage,
                'total' => (int) $row->total,
            ])
            ->all();

        $context = [
            'offers_summary' => [
                'total' => (int) ($stats->total ?? 0),
                'draft' => (int) ($stats->draft_count ?? 0),
                'sent' => (int) ($stats->sent_count ?? 0),
                'total_value' => (float) ($stats->total_value ?? 0),
                'average_value' => (float) ($stats->average_value ?? 0),
                'top_stages' => $stageDistribution,
            ],
        ];

        if (! $offerId) {
            return $context;
        }

        $offer = (clone $baseQuery)
            ->where('id', $offerId)
            ->select([
                'id',
                'offer_no',
                'title',
                'status',
                'sales_stage',
                'customer_id',
                'total',
                'updated_at',
            ])
            ->first();

        if (! $offer) {
            return $context;
        }

        $itemCount = DB::getSchemaBuilder()->hasTable('offer_items')
            ? DB::table('offer_items')->where('offer_id', $offerId)->count()
            : 0;

        $context['offer_focus'] = [
            'id' => $offer->id,
            'offer_no' => $offer->offer_no,
            'title' => $offer->title,
            'status' => $offer->status,
            'sales_stage' => $offer->sales_stage,
            'customer_id' => $offer->customer_id,
            'total' => (float) ($offer->total ?? 0),
            'updated_at' => (string) $offer->updated_at,
            'item_count' => $itemCount,
        ];

        return $context;
    }

    /**
     * @param  array<string, mixed>  $uiContext
     * @return array<string, mixed>
     */
    private function buildMapsContext(array $uiContext, ?int $workspaceId, mixed $user): array
    {
        if (! $workspaceId) {
            return [];
        }

        $restrictToUserId = $this->isAdminUser($user) ? null : ($user?->id ?? null);
        $last30Days = now()->subDays(30);

        $visitsQuery = DB::table('map_visits')
            ->where('visited_at', '>=', $last30Days);

        if ($restrictToUserId) {
            $visitsQuery->where('user_id', $restrictToUserId);
        }

        $visitStats = (clone $visitsQuery)
            ->selectRaw("
                COUNT(*) as total_visits,
                SUM(CASE WHEN protocol IS NOT NULL AND protocol != '' THEN 1 ELSE 0 END) as protocols_count,
                COUNT(DISTINCT CASE WHEN visitable_type = 'Src\\\\Domain\\\\Customers\\\\Entities\\\\Customer' THEN visitable_id END) as customer_touchpoints,
                COUNT(DISTINCT CASE WHEN visitable_type = 'Src\\\\Domain\\\\Leads\\\\Entities\\\\Lead' THEN visitable_id END) as lead_touchpoints
            ")
            ->first();

        $visitTypes = (clone $visitsQuery)
            ->select('visit_type', DB::raw('COUNT(*) as total'))
            ->groupBy('visit_type')
            ->orderByDesc('total')
            ->limit(5)
            ->get()
            ->map(fn (object $row) => [
                'type' => $row->visit_type,
                'total' => (int) $row->total,
            ])
            ->all();

        $customersOnMap = DB::table('customer_map_data')
            ->join('customers', 'customers.id', '=', 'customer_map_data.customer_id')
            ->where('customers.workspace_id', $workspaceId)
            ->when($restrictToUserId, function ($query) use ($restrictToUserId) {
                $query->whereExists(function ($assignmentQuery) use ($restrictToUserId) {
                    $assignmentQuery->selectRaw('1')
                        ->from('customer_assignments')
                        ->whereColumn('customer_assignments.customer_id', 'customers.id')
                        ->where('customer_assignments.assigned_user_id', $restrictToUserId);
                });
            })
            ->count('customers.id');

        $leadsOnMap = DB::table('lead_map_data')
            ->join('leads', 'leads.id', '=', 'lead_map_data.lead_id')
            ->where('leads.workspace_id', $workspaceId)
            ->when($restrictToUserId, fn ($query) => $query->where('leads.assigned_to_user_id', $restrictToUserId))
            ->count('leads.id');

        $staleCustomers = DB::table('customer_map_data')
            ->join('customers', 'customers.id', '=', 'customer_map_data.customer_id')
            ->where('customers.workspace_id', $workspaceId)
            ->where(function ($query) {
                $query->whereNull('customer_map_data.map_last_visited_at')
                    ->orWhere('customer_map_data.map_last_visited_at', '<', now()->subDays(60));
            })
            ->when($restrictToUserId, function ($query) use ($restrictToUserId) {
                $query->whereExists(function ($assignmentQuery) use ($restrictToUserId) {
                    $assignmentQuery->selectRaw('1')
                        ->from('customer_assignments')
                        ->whereColumn('customer_assignments.customer_id', 'customers.id')
                        ->where('customer_assignments.assigned_user_id', $restrictToUserId);
                });
            })
            ->count('customers.id');

        return [
            'maps_summary' => [
                'range_days' => 30,
                'total_visits' => (int) ($visitStats->total_visits ?? 0),
                'protocols_count' => (int) ($visitStats->protocols_count ?? 0),
                'customer_touchpoints' => (int) ($visitStats->customer_touchpoints ?? 0),
                'lead_touchpoints' => (int) ($visitStats->lead_touchpoints ?? 0),
                'customers_on_map' => $customersOnMap,
                'leads_on_map' => $leadsOnMap,
                'stale_customers' => $staleCustomers,
                'top_visit_types' => $visitTypes,
            ],
        ];
    }

    /**
     * @param  array<int, array<string, mixed>>  $cards
     * @return array<int, array<string, mixed>>
     */
    private function summarizeKpiCards(array $cards): array
    {
        return array_map(static fn (array $card): array => [
            'label' => $card['label'] ?? null,
            'value' => $card['value'] ?? null,
            'trend' => $card['trend'] ?? null,
            'trendValue' => $card['trendValue'] ?? null,
        ], array_slice($cards, 0, 12));
    }

    /**
     * @param  array<string, mixed>  $uiContext
     * @return array<string, mixed>
     */
    private function resolveThread(Request $request, array $uiContext, ?int $workspaceId): array
    {
        $user = $request->user();
        $threadId = $request->integer('thread_id');

        if ($threadId) {
            return $this->getThread($threadId, $user->id);
        }

        return $this->createThread($user->id, $workspaceId, [
            'title' => $this->buildThreadTitle($uiContext, false),
            'locale' => $this->resolveLocale($request, $uiContext),
            'context_area' => $uiContext['current_area'] ?? null,
            'context_page' => $uiContext['current_page'] ?? null,
            'current_url' => $uiContext['current_url'] ?? null,
            'meta' => ['origin' => 'manual-chat'],
        ]);
    }

    /**
     * @param  array<string, mixed>  $uiContext
     */
    private function buildThreadTitle(array $uiContext, bool $overview): string
    {
        $page = (string) ($uiContext['current_page'] ?? 'Workspace');

        return $overview ? sprintf('%s overview', $page) : sprintf('%s chat', $page);
    }

    /**
     * @param  array<string, mixed>  $uiContext
     */
    private function buildOverviewPrompt(array $uiContext): string
    {
        $area = (string) ($uiContext['current_area'] ?? 'workspace');
        $page = (string) ($uiContext['current_page'] ?? 'workspace');

        return <<<TEXT
Create a smart proactive workspace hint for the current Glassline CRM area.

Current area: {$area}
Current page: {$page}

Requirements:
- The first sentence must be a short teaser of max 16 words.
- After one blank line, provide a compact executive summary with the most important risks, opportunities, and next steps.
- Focus on what is urgent and useful right now.
- If business data is available in app context, use it directly.
- If this is a list page, highlight the most relevant totals, bottlenecks, and follow-up candidates.
- If this is a detail page, focus on this specific record first and then mention one important next step.
- If the data is incomplete, say that briefly but still be helpful.
TEXT;
    }

    private function extractEntityIdFromUrl(string $url, string $area): ?int
    {
        $path = parse_url($url, PHP_URL_PATH);

        if (! is_string($path)) {
            return null;
        }

        if (preg_match(sprintf('#/%s/(\d+)(?:/|$)#', preg_quote($area, '#')), $path, $matches) !== 1) {
            return null;
        }

        return isset($matches[1]) ? (int) $matches[1] : null;
    }

    private function isAdminUser(mixed $user): bool
    {
        return (bool) ($user && method_exists($user, 'hasAnyRole') && $user->hasAnyRole(['Super Admin', 'Admin']));
    }

    private function canViewAllOffers(mixed $user): bool
    {
        return (bool) ($user
            && (
                (method_exists($user, 'can') && $user->can('offers.view-all'))
                || (method_exists($user, 'hasRole') && $user->hasRole('Super Admin'))
            ));
    }

    private function extractTeaser(string $text): string
    {
        $token = strtok($text, "\n");
        $firstParagraph = $token !== false ? trim($token) : trim($text);
        if ($firstParagraph === '') {
            return '';
        }
        $firstSentence = preg_split('/(?<=[.!?])\s+/u', $firstParagraph)[0] ?? $firstParagraph;

        return mb_strimwidth(trim($firstSentence), 0, 140, '...');
    }

    /**
     * @param  array<string, mixed>  $uiContext
     * @param  array<string, mixed>  $runtimeContext
     * @return array{text: string, urgent: bool}|null
     */
    private function buildLocalOverview(array $uiContext, array $runtimeContext, string $locale, mixed $user = null): ?array
    {
        $area = (string) ($uiContext['current_area'] ?? '');

        return match ($area) {
            'customers' => $this->buildLocalCustomersOverview($runtimeContext, $locale),
            'leads' => $this->buildLocalLeadsOverview($runtimeContext, $locale),
            'offers' => $this->buildLocalOffersOverview($runtimeContext, $locale),
            'maps' => $this->buildLocalMapsOverview($runtimeContext, $locale),
            'dashboard' => $this->buildLocalDashboardOverview($runtimeContext, $locale, $user),
            default => null,
        };
    }

    /**
     * @param  array<string, mixed>  $runtimeContext
     * @return array{text: string, urgent: bool}|null
     */
    private function buildLocalCustomersOverview(array $runtimeContext, string $locale): ?array
    {
        $summary = is_array($runtimeContext['customers_summary'] ?? null) ? $runtimeContext['customers_summary'] : null;

        if (! $summary) {
            return null;
        }

        $followUp = (int) ($summary['follow_up_candidates'] ?? 0);
        $active = (int) ($summary['active'] ?? 0);
        $total = (int) ($summary['total'] ?? 0);
        $archived = (int) ($summary['archived'] ?? 0);

        if ($followUp === 0) {
            $text = match ($this->normalizeLocale($locale)) {
                'de' => "Alles auf dem neuesten Stand!\n\nIn diesem Bereich sehen Sie aktuell $total Kunden. Da aktuell keine Kunden ein dringendes Follow-up benötigen, können Sie sich entspannt um aktuelle Vorgänge oder neue Leads kümmern.",
                'ro' => "Totul este la zi!\n\nIn aceasta zona aveti acum $total clienti. Nu exista clienti care necesita follow-up urgent, deci va puteti concentra pe ofertele actuale sau pe noi leaduri.",
                default => "Everything is up to date!\n\nThis area currently contains $total customers. Since no customers urgently need a follow-up, you can focus on active offers or incoming leads.",
            };
            return ['text' => $text, 'urgent' => false];
        }

        $text = match ($this->normalizeLocale($locale)) {
            'de' => "{$followUp} Kunden brauchen Follow-up.\n\nIn diesem Bereich sehen Sie aktuell {$total} Kunden, davon {$active} aktiv und {$archived} archiviert. Die wichtigste Aufgabe ist jetzt, die {$followUp} Kunden ohne frischen Kontakt zuerst nachzufassen und daraus Termine oder konkrete Vertriebsaktionen abzuleiten.",
            'ro' => "{$followUp} clienti au nevoie de follow-up.\n\nIn aceasta zona aveti acum {$total} clienti, dintre care {$active} activi si {$archived} arhivati. Urmatorul pas important este sa prioritizati cei {$followUp} clienti fara contact recent si sa pregatiti actiuni clare de follow-up.",
            default => "{$followUp} customers need follow-up.\n\nThis area currently contains {$total} customers, with {$active} active and {$archived} archived. The most important next step is to prioritize the {$followUp} customers without recent contact and turn them into concrete follow-up actions.",
        };

        return ['text' => $text, 'urgent' => true];
    }

    /**
     * @param  array<string, mixed>  $runtimeContext
     * @return array{text: string, urgent: bool}|null
     */
    private function buildLocalLeadsOverview(array $runtimeContext, string $locale): ?array
    {
        $summary = is_array($runtimeContext['leads_summary'] ?? null) ? $runtimeContext['leads_summary'] : null;

        if (! $summary) {
            return null;
        }

        $urgent = (int) ($summary['urgent'] ?? 0);
        $blocked = (int) ($summary['blocked'] ?? 0);
        $new = (int) ($summary['new'] ?? 0);
        $inProgress = (int) ($summary['in_progress'] ?? 0);

        if ($urgent === 0 && $blocked === 0) {
            $text = match ($this->normalizeLocale($locale)) {
                'de' => "Aktuell keine blockierten oder dringenden Leads.\n\nSie haben {$new} neue Leads und {$inProgress} in Bearbeitung. Sie können in Ihrem eigenen Rhythmus weiterarbeiten, da nichts direkt brennt.",
                'ro' => "Niciun lead blocat sau urgent.\n\nAveti {$new} leaduri noi si {$inProgress} in curs de procesare. Puteti lucra in propriul ritm, deoarece niciun lead nu este critic in prezent.",
                default => "No blocked or urgent leads.\n\nYou have {$new} new leads and {$inProgress} in progress. Since nothing is on fire, you can continue at your normal pace.",
            };
            return ['text' => $text, 'urgent' => false];
        }

        $text = match ($this->normalizeLocale($locale)) {
            'de' => "{$urgent} Leads sind gerade besonders kritisch.\n\nSie haben {$new} neue Leads, {$inProgress} laufende Leads und {$blocked} blockierte Fälle. Priorisieren Sie zuerst die Leads mit hoher Priorität und lösen Sie die blockierten Fälle, bevor neue Chancen kalt werden.",
            'ro' => "{$urgent} leaduri sunt acum critice.\n\nAveti {$new} leaduri noi, {$inProgress} in lucru si {$blocked} blocate. Prioritizati mai intai leadurile cu prioritate mare si deblocati cazurile blocate inainte ca oportunitatile noi sa se raceasca.",
            default => "{$urgent} leads need attention right now.\n\nYou currently have {$new} new leads, {$inProgress} in progress, and {$blocked} blocked cases. Start with the high-priority leads and unblock stalled cases before new opportunities cool down.",
        };

        return ['text' => $text, 'urgent' => true];
    }

    /**
     * @param  array<string, mixed>  $runtimeContext
     * @return array{text: string, urgent: bool}|null
     */
    private function buildLocalOffersOverview(array $runtimeContext, string $locale): ?array
    {
        $summary = is_array($runtimeContext['offers_summary'] ?? null) ? $runtimeContext['offers_summary'] : null;

        if (! $summary) {
            return null;
        }

        $total = (int) ($summary['total'] ?? 0);
        $draft = (int) ($summary['draft'] ?? 0);
        $sent = (int) ($summary['sent'] ?? 0);
        $value = number_format((float) ($summary['total_value'] ?? 0), 0, ',', '.');

        if ($total === 0) {
            $text = match ($this->normalizeLocale($locale)) {
                'de' => "Noch keine Angebote in diesem Bereich.\n\nAktuell sind hier keine offenen oder versendeten Angebote erfasst. Über Ihre Leads oder Kundenakte können Sie schnell neue Angebote starten.",
                'ro' => "Nicio oferta inca in aceasta zona.\n\nIn prezent nu aveti inregistrate oferte, dar le puteti crea usor din fisa de client sau din leadurile active.",
                default => "No offers in this area yet.\n\nNo active or draft offers recorded. You can start creating offers from your customers or leads easily.",
            };
            return ['text' => $text, 'urgent' => false];
        }

        $text = match ($this->normalizeLocale($locale)) {
            'de' => "{$sent} Angebote sind bereits draußen.\n\nInsgesamt liegen {$total} Angebote im Bereich, davon {$draft} Entwürfe und {$sent} gesendete Angebote mit einem Gesamtvolumen von ca. {$value}. Jetzt lohnt sich vor allem das Nachfassen bei versendeten Angeboten und das Finalisieren offener Entwürfe.",
            'ro' => "{$sent} oferte sunt deja trimise.\n\nIn total exista {$total} oferte in aceasta zona, dintre care {$draft} drafturi si {$sent} trimise, cu un volum total de aproximativ {$value}. Urmatorul pas util este sa urmariti ofertele trimise si sa finalizati drafturile deschise.",
            default => "{$sent} offers are already out with customers.\n\nThere are {$total} offers in this area, including {$draft} drafts and {$sent} sent offers, with a total volume of about {$value}. The best next move is to follow up on sent offers and finish the remaining drafts.",
        };

        return ['text' => $text, 'urgent' => ($draft > 0 || $sent > 0)];
    }

    /**
     * @param  array<string, mixed>  $runtimeContext
     * @return array{text: string, urgent: bool}|null
     */
    private function buildLocalMapsOverview(array $runtimeContext, string $locale): ?array
    {
        $summary = is_array($runtimeContext['maps_summary'] ?? null) ? $runtimeContext['maps_summary'] : null;

        if (! $summary) {
            return null;
        }

        $visits = (int) ($summary['total_visits'] ?? 0);
        $protocols = (int) ($summary['protocols_count'] ?? 0);
        $staleCustomers = (int) ($summary['stale_customers'] ?? 0);
        $rangeDays = (int) ($summary['range_days'] ?? 30);

        if ($staleCustomers === 0) {
            $text = match ($this->normalizeLocale($locale)) {
                'de' => "Alle Standorte sind gut versorgt!\n\nIn den letzten {$rangeDays} Tagen wurden {$visits} Besuche erfasst. Da Sie momentan keine vernachlässigten Kunden auf der Karte haben, machen Sie einfach weiter so.",
                'ro' => "Toate locatiile sunt bine acoperite!\n\nIn ultimele {$rangeDays} zile au avut loc {$visits} vizite. Deoarece nu aveti clienti neglijati pe harta, puteti continua in acelasi ritm excelent.",
                default => "All locations are well covered!\n\nYou got {$visits} visits in the last {$rangeDays} days. Since there are no neglected customers on your map, just keep up the good work.",
            };
            return ['text' => $text, 'urgent' => false];
        }

        $text = match ($this->normalizeLocale($locale)) {
            'de' => "{$staleCustomers} Standorte brauchen neue Aufmerksamkeit.\n\nIn den letzten {$rangeDays} Tagen wurden {$visits} Besuche und {$protocols} Protokolle erfasst. Der wichtigste Hebel ist jetzt, die {$staleCustomers} lange nicht besuchten Kunden auf der Karte gezielt neu einzuplanen.",
            'ro' => "{$staleCustomers} locatii au nevoie de atentie noua.\n\nIn ultimele {$rangeDays} zile au fost inregistrate {$visits} vizite si {$protocols} protocoale. Cel mai important pas acum este sa replanificati clientii care nu au mai fost vizitati de mult.",
            default => "{$staleCustomers} locations need renewed attention.\n\nIn the last {$rangeDays} days, {$visits} visits and {$protocols} protocols were recorded. The biggest lever now is to replan the {$staleCustomers} customers who have not been visited for too long.",
        };

        return ['text' => $text, 'urgent' => true];
    }

    private function buildLocalDashboardOverview(array $runtimeContext, string $locale, mixed $user = null): ?array
    {
        $summary = is_array($runtimeContext['dashboard_summary'] ?? null) ? $runtimeContext['dashboard_summary'] : null;

        if (! $summary) {
            return null;
        }

        $offers = is_array($summary['offers_kpis'] ?? null) ? count($summary['offers_kpis']) : 0;
        $maps = is_array($summary['maps_kpis'] ?? null) ? count($summary['maps_kpis']) : 0;
        $neglected = is_array($summary['neglected_accounts'] ?? null) ? count($summary['neglected_accounts']) : 0;

        $hour = (int) now()->format('H');
        $greetingDe = $hour < 12 ? 'Guten Morgen' : ($hour < 18 ? 'Guten Tag' : 'Guten Abend');
        
        $userName = $user->name ?? '';
        $firstName = trim(explode(' ', $userName)[0]);
        $greetingPrefix = $firstName ? "{$greetingDe}, {$firstName}!" : "{$greetingDe}!";
        $dateStr = now()->translatedFormat('l, d. F Y (H:i \U\h\r)');
        
        $kpiLines = [];
        foreach (($summary['maps_kpis'] ?? []) as $kpi) {
            if (!empty($kpi['label'])) {
                $labelStr = __($kpi['label']);
                $kpiLines[] = "- **{$labelStr}**: {$kpi['value']}";
            }
        }
        $kpiText = implode("\n", $kpiLines);
        $kpiSection = $kpiText ? "Deine aktuellen Maps-KPIs:\n{$kpiText}\n\n" : "";

        if ($neglected === 0) {
            $text = match ($this->normalizeLocale($locale)) {
                'de' => "{$greetingPrefix}\nHeute ist {$dateStr}. Deine Performance sieht so aus:\n\n{$kpiSection}Alles im grünen Bereich. Da es momentan keine stark vernachlässigten Konten gibt, weise ich auf keine unmittelbaren Gefahren hin. Arbeite einfach deine regulären Ranglisten ab. \n\nIch wünsche dir einen erfolgreichen Tag! Wenn du Hilfe benötigst, bin ich jederzeit hier für dich.",
                'ro' => "Salutare!\n\n{$kpiSection}Dashboardul grupeaza acum {$offers} KPI-uri de oferte si {$maps} KPI-uri de harta. Nu aveti conturi grav neglijate, deci puteti vizualiza datele in ritmul obisnuit.\n\nIti doresc o zi de succes! Daca ai nevoie de ajutor, sunt mereu aici.",
                default => "Hello!\n\n{$kpiSection}The dashboard currently combines {$offers} offer KPIs and {$maps} map KPIs. Since there are no heavily neglected accounts right now, just proceed with your regular workflows.\n\nHave a successful day! If you need any help, I am always here for you.",
            };
            return ['text' => $text, 'urgent' => false];
        }

        $neglectedNamesList = '';
        if ($neglected > 0) {
            $names = array_map(fn($acc) => "- **" . data_get($acc, 'name', 'Unbekannt') . "**", $summary['neglected_accounts']);
            $neglectedNamesList = "\nHier sind die " . $neglected . " kritischen Kunden:\n" . implode("\n", $names) . "\n";
        }

        $text = match ($this->normalizeLocale($locale)) {
            'de' => "{$greetingPrefix}\nHeute ist {$dateStr}. Deine Performance sieht so aus:\n\n{$kpiSection}{$neglected} Konten fallen heute jedoch direkt auf. {$neglectedNamesList}\nPrüfe am besten zuerst diese Konten und die oberen Verkäufer-Ranglisten, weil dort meist die schnellsten Vertriebshebel liegen. \n\nIch wünsche dir einen erfolgreichen Tag! Wenn du bei den Follow-Ups Hilfe benötigst, sag einfach Bescheid.",
            'ro' => "Salutare!\n\n{$kpiSection}{$neglected} conturi ies imediat in evidenta in dashboard. Verificati mai intai conturile neglijate si clasamentele vanzatorilor, fiindca acolo apar de obicei cele mai rapide oportunitati.\n\nIti doresc o zi de succes! Daca ai nevoie de ajutor pentru follow-ups, sunt aici.",
            default => "Hello!\n\n{$kpiSection}{$neglected} accounts stand out on the dashboard right now. Start with the neglected accounts and the seller leaderboards, because they usually reveal the fastest sales opportunities.\n\nHave a productive day! Let me know if you need help with any follow-ups.",
        };

        return ['text' => $text, 'urgent' => true];
    }

    private function normalizeLocale(string $locale): string
    {
        return strtolower(substr($locale, 0, 2));
    }

    /**
     * @param  array<string, mixed>  $uiContext
     */
    private function resolveLocale(Request $request, array $uiContext): string
    {
        $locale = $uiContext['locale']
            ?? $request->input('locale')
            ?? $request->user()?->lang
            ?? $request->user()?->locale()
            ?? 'de';

        return is_string($locale) ? $locale : 'de';
    }

    /**
     * @param  array<string, mixed>  $context
     * @return array<string, mixed>
     */
    private function createThread(int $userId, ?int $workspaceId, array $context = []): array
    {
        $id = DB::table('ai_assistant_threads')->insertGetId([
            'user_id' => $userId,
            'workspace_id' => $workspaceId,
            'title' => $context['title'] ?? null,
            'locale' => $context['locale'] ?? null,
            'context_area' => $context['context_area'] ?? null,
            'context_page' => $context['context_page'] ?? null,
            'current_url' => $context['current_url'] ?? null,
            'last_message_preview' => null,
            'last_message_at' => now(),
            'meta' => isset($context['meta']) ? json_encode($context['meta'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return $this->getThread($id, $userId);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function listThreads(int $userId, int $limit = 20): array
    {
        return DB::table('ai_assistant_threads')
            ->where('user_id', $userId)
            ->orderByDesc('last_message_at')
            ->limit($limit)
            ->get()
            ->map(fn ($thread) => $this->mapThread($thread))
            ->all();
    }

    /**
     * @return array<string, mixed>
     */
    private function getThread(int $threadId, int $userId): array
    {
        $thread = DB::table('ai_assistant_threads')
            ->where('id', $threadId)
            ->where('user_id', $userId)
            ->first();

        if (! $thread) {
            throw new \RuntimeException('AI thread not found.');
        }

        return $this->mapThread($thread);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function getMessages(int $threadId, int $userId): array
    {
        $this->getThread($threadId, $userId);

        return DB::table('ai_assistant_messages')
            ->where('thread_id', $threadId)
            ->orderBy('created_at')
            ->get()
            ->map(fn ($message) => [
                'id' => $message->id,
                'role' => $message->role,
                'kind' => $message->kind,
                'content' => $message->content,
                'meta' => $this->decodeJson($message->meta),
                'created_at' => (string) $message->created_at,
            ])
            ->all();
    }

    /**
     * @param  array<string, mixed>  $meta
     */
    private function appendMessage(int $threadId, string $role, string $content, string $kind = 'chat', array $meta = []): void
    {
        DB::table('ai_assistant_messages')->insert([
            'thread_id' => $threadId,
            'role' => $role,
            'kind' => $kind,
            'content' => $content,
            'meta' => ! empty($meta) ? json_encode($meta, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('ai_assistant_threads')
            ->where('id', $threadId)
            ->update([
                'last_message_preview' => mb_strimwidth(trim(preg_replace('/\s+/', ' ', $content) ?: ''), 0, 250, '...'),
                'last_message_at' => now(),
                'updated_at' => now(),
            ]);
    }

    /**
     * @return array<int, array{role: string, content: string}>
     */
    private function getRecentConversation(int $threadId, int $userId, int $limit = 12): array
    {
        $this->getThread($threadId, $userId);

        return DB::table('ai_assistant_messages')
            ->where('thread_id', $threadId)
            ->orderByDesc('created_at')
            ->limit($limit)
            ->get(['role', 'content'])
            ->reverse()
            ->values()
            ->map(fn ($message) => [
                'role' => $message->role,
                'content' => $message->content,
            ])
            ->all();
    }

    private function updateThreadMetadata(int $threadId, int $userId, ?string $title, ?string $preview): void
    {
        $this->getThread($threadId, $userId);

        DB::table('ai_assistant_threads')
            ->where('id', $threadId)
            ->update([
                'title' => $title,
                'last_message_preview' => $preview,
                'updated_at' => now(),
            ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function exportThread(int $threadId, int $userId): array
    {
        return [
            'thread' => $this->getThread($threadId, $userId),
            'messages' => $this->getMessages($threadId, $userId),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function mapThread(object $thread): array
    {
        return [
            'id' => $thread->id,
            'title' => $thread->title,
            'locale' => $thread->locale,
            'context_area' => $thread->context_area,
            'context_page' => $thread->context_page,
            'current_url' => $thread->current_url,
            'last_message_preview' => $thread->last_message_preview,
            'last_message_at' => (string) $thread->last_message_at,
            'meta' => $this->decodeJson($thread->meta),
            'created_at' => (string) $thread->created_at,
        ];
    }

    /**
     * @return array<string, mixed>|null
     */
    private function decodeJson(?string $value): ?array
    {
        if (! $value) {
            return null;
        }

        $decoded = json_decode($value, true);

        return is_array($decoded) ? $decoded : null;
    }
}
