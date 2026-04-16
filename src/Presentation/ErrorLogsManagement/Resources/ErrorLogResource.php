<?php

declare(strict_types=1);

namespace Src\Presentation\ErrorLogsManagement\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * API Resource for ErrorLog.
 */
class ErrorLogResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $this->loadMissing(['user', 'resolver']);

        return [
            'id' => $this->id,
            'severity' => $this->severity->value,
            'status' => $this->status->value,
            'message' => $this->message,
            'exceptionClass' => $this->exception_class,
            'file' => $this->file,
            'line' => $this->line,
            'stackTrace' => $this->when($request->routeIs('admin.error-logs.show'), $this->stack_trace),
            'context' => $this->when($request->routeIs('admin.error-logs.show'), $this->context),
            'url' => $this->url,
            'method' => $this->method,
            'userId' => $this->user_id,
            'userName' => $this->user?->full_name,
            'userAgent' => $this->user_agent,
            'ipAddress' => $this->ip_address,
            'workspaceId' => $this->workspace_id,
            'resolvedBy' => $this->resolved_by,
            'resolverName' => $this->resolver?->full_name,
            'resolvedAt' => $this->resolved_at?->toIso8601String(),
            'notes' => $this->notes,
            'fingerprint' => $this->fingerprint,
            'occurrences' => $this->occurrences,
            'lastOccurrenceAt' => $this->last_occurrence_at->toIso8601String(),
            'createdAt' => $this->created_at->toIso8601String(),
            'updatedAt' => $this->updated_at->toIso8601String(),
            // Display fields
            'location' => $this->location,
            'shortFile' => $this->short_file,
            'isCritical' => $this->isCritical(),
            'severityColor' => $this->severity->color(),
            'statusColor' => $this->status->color(),
            'statusLabel' => $this->status->label(),
        ];
    }
}
