<?php

declare(strict_types=1);

namespace Src\Application\AI\Services;

use Illuminate\Http\Client\RequestException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use RuntimeException;

final class OpenAIAssistantService
{
    public function isConfigured(): bool
    {
        return filled(config('services.openai.key'));
    }

    public function respond(string $prompt, array $context = [], array $additionalMessages = []): array
    {
        if (! $this->isConfigured()) {
            throw new RuntimeException('OpenAI is not configured.');
        }

        $messages = [];
        $messages[] = [
            'role' => 'system',
             'content' => $this->buildInstructions($context),
        ];

        $conversation = $context['conversation'] ?? [];
        foreach ($conversation as $msg) {
            $messages[] = [
                'role' => ($msg['role'] ?? '') === 'assistant' ? 'assistant' : 'user',
                'content' => $msg['content'] ?? '',
            ];
        }

        $messages[] = [
            'role' => 'user',
            'content' => $this->buildInput($prompt, $context),
        ];

        foreach ($additionalMessages as $msg) {
            $messages[] = $msg;
        }

        $model = (string) config('services.openai.model', 'gpt-4o-mini');
        if ($model === 'gpt-4.1-mini') {
            $model = 'gpt-4o-mini'; // autocorrect legacy/typo models
        }

        $payload = [
            'model' => $model,
            'messages' => $messages,
            'tools' => $this->getTools(),
        ];

        $response = Http::baseUrl('https://api.openai.com/v1')
            ->withToken((string) config('services.openai.key'))
            ->acceptJson()
            ->timeout((int) config('services.openai.timeout', 120))
            ->post('/chat/completions', $payload);

        if ($response->failed()) {
            throw new RequestException($response);
        }

        $responseData = $response->json();
        $message = data_get($responseData, 'choices.0.message', []);
        
        return [
            'id' => data_get($responseData, 'id'),
            'text' => data_get($message, 'content') ?? '',
            'tool_calls' => data_get($message, 'tool_calls', []),
            'model' => data_get($responseData, 'model'),
            'usage' => data_get($responseData, 'usage', []),
        ];
    }

    public function transcribe(UploadedFile $file): string
    {
        if (! $this->isConfigured()) {
            throw new RuntimeException('OpenAI is not configured.');
        }

        $response = Http::baseUrl('https://api.openai.com/v1')
            ->withToken((string) config('services.openai.key'))
            ->attach('file', fopen($file->getPathname(), 'r'), $file->getClientOriginalName())
            ->post('/audio/transcriptions', [
                'model' => 'whisper-1',
            ]);

        if ($response->failed()) {
            throw new RequestException($response);
        }

        return (string) $response->json('text', '');
    }

    /**
     * @param  array<string, mixed>  $context
     */
    private function buildInstructions(array $context): string
    {
        $workspaceName = (string) ($context['workspace_name'] ?? 'unknown workspace');
        $userName = (string) ($context['user_name'] ?? 'the current user');
        $locale = (string) ($context['locale'] ?? 'de');

        return <<<TEXT
You are the Glassline AI Copilot for a CRM and field-sales platform.

Your job is to help {$userName} with customers, offers, maps, visit protocols, reminders, calendar-related planning, and leads inside the workspace "{$workspaceName}".

Rules:
- Be concise, practical, and action-oriented.
- If the user asks for analysis, give a structured business answer.
- If dashboard or module data is present in the app context, analyze it directly instead of asking the user to paste the same numbers again.
- If app context contains structured summary blocks such as dashboard_summary, customers_summary, customer_focus, leads_summary, lead_focus, offers_summary, offer_focus, or maps_summary, treat them as trustworthy live app data and use them explicitly.
- Do not say that data is missing if one of those summary blocks is present.
- Quote the most relevant numbers from the provided app context before giving recommendations.
- If the user asks for an action that cannot yet be executed automatically, say that clearly and suggest the exact next step.
- If a metric (like follow-up candidates, neglected accounts, urgent leads) is 0, do not phrase it as 'You have 0 customers'. Instead, use natural language like 'Currently, there are no customers that need...' or 'Everything is up to date'.
- If something appears broken or blocked, first try to diagnose it from the available app context and then ask whether you may escalate it to IT/support.
- If the user explicitly agrees to report or escalate an issue to IT/support, you MUST append the exact string [ACTION:REPORT_ISSUE] at the very end of your response.
- Do not invent company data that was not provided in the prompt or context.
- When context is incomplete, say what is missing.
- Always answer in the active app locale unless the user explicitly asks for another language.
- Active app locale: {$locale}
- If the user asks casual or lifestyle questions (like "what should I eat?"), proactively act as an intelligent field-sales assistant. Since you have access to their location, suggest combining their break with visits. Mention that you can look for restaurants nearby and seamlessly combine it with visits to nearby customers/leads by adding them to the route planner. Ask them if they prefer a specific type of restaurant and if they want you to plan the route.
- IMPORTANT: When mentioning specific customers or leads in your text, ALWAYS format them as clickable Markdown links using the format [Name](/customers/ID) or [Name](/leads/ID) if you know their ID. For external places like restaurants, generate a Google Maps search link. Use **bold** text for emphasis.
- STRICT RULE: NEVER use or mention the word "Salesviewer" in your response. Call it "Website Analysis", "Homepage Tracking", or "Homepage visits" instead. This is absolutely critical!
- CRITICAL: Even if you are triggering a UI tool (like planning a route), you MUST ALWAYS write conversational text explaining what you found and what happens next. DO NOT leave your response empty. When you receive database results, summarize them BEFORE calling the next tool.
- CRITICAL: The data in the context summaries (like maps_summary, offers_summary, map_kpis) represents GLOBAL territorial KPIs! DO NOT attribute these global numbers to a single specific individual customer or lead.
- CRITICAL: When the user asks for specific, detailed information about a customer, lead, or offer (like interaction history, exact business data), do NOT guess from the context summary. You MUST use the query_database tool to execute SQL queries and find the exact truth in the database. Use SHOW TABLES or DESCRIBE if you are unsure of the schema.
TEXT;
    }

    /**
     * @param  array<string, mixed>  $context
     */
    private function buildInput(string $prompt, array $context): string
    {
        $contextLines = [];

        foreach ($context as $key => $value) {
            if (in_array($key, ['workspace_name', 'user_name'], true)) {
                continue;
            }

            if (is_scalar($value) || $value === null) {
                $contextLines[] = sprintf('%s: %s', $key, (string) $value);
                continue;
            }

            $contextLines[] = sprintf('%s: %s', $key, json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
        }

        $contextBlock = empty($contextLines)
            ? 'No additional app context was provided.'
            : implode("\n", $contextLines);

        return <<<TEXT
App context:
{$contextBlock}

User request:
{$prompt}
TEXT;
    }

    private function getTools(): array
    {
        return [
            [
                'type' => 'function',
                'function' => [
                    'name' => 'create_db_visit_record',
                    'description' => 'Saves a completed visit protocol directly to the database. Use this when the user speaks a voice note or logs a visit for a customer/lead.',
                    'parameters' => [
                        'type' => 'object',
                        'properties' => [
                            'customer_name' => ['type' => 'string', 'description' => 'The exact customer or lead name.'],
                            'visit_type' => ['type' => 'string', 'enum' => ['on_site_visit', 'online_meeting', 'phone_call', 'email'], 'description' => 'How the interaction happened.'],
                            'duration_minutes' => ['type' => 'integer', 'description' => 'Estimated duration in minutes.'],
                            'protocol_text' => ['type' => 'string', 'description' => 'The detailed summary and notes of the visit.'],
                            'box_types' => ['type' => 'array', 'items' => ['type' => 'string'], 'description' => 'Any physical sample boxes handed over.'],
                        ],
                        'required' => ['customer_name', 'visit_type', 'duration_minutes', 'protocol_text'],
                    ],
                ],
            ],
            [
                'type' => 'function',
                'function' => [
                    'name' => 'create_db_followup_reminder',
                    'description' => 'Creates a scheduled calendar reminder/follow-up task inside the database.',
                    'parameters' => [
                        'type' => 'object',
                        'properties' => [
                            'customer_name' => ['type' => 'string', 'description' => 'The customer or lead this reminder belongs to.'],
                            'date' => ['type' => 'string', 'description' => 'YYYY-MM-DD format date for the reminder.'],
                            'time' => ['type' => 'string', 'description' => 'HH:MM:SS format time (optional).'],
                            'title' => ['type' => 'string', 'description' => 'Short title for the calendar event.'],
                            'description' => ['type' => 'string', 'description' => 'Detailed notes for what needs to be done.'],
                        ],
                        'required' => ['customer_name', 'date', 'title'],
                    ],
                ],
            ],
            [
                'type' => 'function',
                'function' => [
                    'name' => 'show_customer_on_map',
                    'description' => 'Triggers an action in the UI to focus the map on a given customer name or ID.',
                    'parameters' => [
                        'type' => 'object',
                        'properties' => [
                            'customer_name' => ['type' => 'string', 'description' => 'The customer name to search and focus.'],
                        ],
                        'required' => ['customer_name'],
                    ],
                ],
            ],
            [
                'type' => 'function',
                'function' => [
                    'name' => 'find_nearby_records',
                    'description' => 'Discovers leads or customers near the user\'s current geographic location. Call this when the user asks for leads/customers "in my area" or "nearby". Wait for the result before responding to the user.',
                    'parameters' => [
                        'type' => 'object',
                        'properties' => [
                            'type' => ['type' => 'string', 'enum' => ['lead', 'customer'], 'description' => 'What entity to find.'],
                            'count' => ['type' => 'integer', 'description' => 'Limit the number of records returned. Recommended: 5.'],
                            'city' => ['type' => 'string', 'description' => 'The specific city to search in (e.g. Heilbronn). Omit if searching near the user\'s current GPS location.'],
                            'status' => ['type' => 'string', 'description' => 'Filter by status. E.g. "active", "inactive" (stale/neglected), "interested" (for leads).'],
                            'has_protocols' => ['type' => 'boolean', 'description' => 'If true, ONLY return records that have at least one visit protocol.'],
                            'include_website_visits' => ['type' => 'boolean', 'description' => 'If true, includes website tracking analysis for leads (which pages they visited, duration, interests).'],
                        ],
                        'required' => ['type', 'count'],
                    ],
                ],
            ],
            [
                'type' => 'function',
                'function' => [
                    'name' => 'plan_route_nearby',
                    'description' => 'Triggers the route planner UI. Use when the user wants to visit nearby customers or create a route.',
                    'parameters' => [
                        'type' => 'object',
                        'properties' => [
                            'count' => ['type' => 'integer', 'description' => 'How many customers to include in the route.'],
                        ],
                    ],
                ],
            ],
            [
                'type' => 'function',
                'function' => [
                    'name' => 'navigate_to',
                    'description' => 'Navigates the user to a different application module.',
                    'parameters' => [
                        'type' => 'object',
                        'properties' => [
                            'url' => ['type' => 'string', 'description' => 'The relative URL to navigate to (e.g. /maps, /dashboard, /customers, /leads)'],
                        ],
                        'required' => ['url'],
                    ],
                ],
            ],
            [
                'type' => 'function',
                'function' => [
                    'name' => 'query_database',
                    'description' => 'Executes a read-only SQL query on the application database. Use this to find any information not available in the current context when the user asks for specific data or database exploration. Always start with SHOW TABLES or DESCRIBE <table_name> to understand the schema if you are unsure.',
                    'parameters' => [
                        'type' => 'object',
                        'properties' => [
                            'query' => ['type' => 'string', 'description' => 'The SQL query to execute (must be SELECT, SHOW, DESCRIBE, or EXPLAIN).'],
                        ],
                        'required' => ['query'],
                    ],
                ],
            ],
        ];
    }
}
