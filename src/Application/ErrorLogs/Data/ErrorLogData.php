<?php

declare(strict_types=1);

namespace Src\Application\ErrorLogs\Data;

use Spatie\LaravelData\Data;
use Src\Domain\ErrorLogs\Entities\ErrorLog;
use Src\Domain\ErrorLogs\Enums\ErrorLogSeverity;
use Src\Domain\ErrorLogs\Enums\ErrorLogStatus;

/**
 * Data Transfer Object for ErrorLog.
 */
final class ErrorLogData extends Data
{
    public function __construct(
        public readonly int $id,
        public readonly ErrorLogSeverity $severity,
        public readonly ErrorLogStatus $status,
        public readonly string $message,
        public readonly ?string $exceptionClass,
        public readonly ?string $file,
        public readonly ?int $line,
        public readonly ?string $stackTrace,
        public readonly ?array $context,
        public readonly ?string $url,
        public readonly ?string $method,
        public readonly ?int $userId,
        public readonly ?string $userName,
        public readonly ?string $userAgent,
        public readonly ?string $ipAddress,
        public readonly ?int $workspaceId,
        public readonly ?int $resolvedBy,
        public readonly ?string $resolverName,
        public readonly ?string $resolvedAt,
        public readonly ?string $notes,
        public readonly string $fingerprint,
        public readonly int $occurrences,
        public readonly string $lastOccurrenceAt,
        public readonly string $createdAt,
        public readonly string $updatedAt,
        // Computed/display fields
        public readonly string $location,
        public readonly string $shortFile,
        public readonly bool $isCritical,
        public readonly string $severityColor,
        public readonly string $statusColor,
        public readonly string $statusLabel,
    ) {}

    /**
     * Create from ErrorLog entity.
     */
    public static function fromEntity(ErrorLog $errorLog): self
    {
        $errorLog->loadMissing(['user', 'resolver']);

        return new self(
            id: $errorLog->id,
            severity: $errorLog->severity,
            status: $errorLog->status,
            message: $errorLog->message,
            exceptionClass: $errorLog->exception_class,
            file: $errorLog->file,
            line: $errorLog->line,
            stackTrace: $errorLog->stack_trace,
            context: $errorLog->context,
            url: $errorLog->url,
            method: $errorLog->method,
            userId: $errorLog->user_id,
            userName: $errorLog->user?->full_name,
            userAgent: $errorLog->user_agent,
            ipAddress: $errorLog->ip_address,
            workspaceId: $errorLog->workspace_id,
            resolvedBy: $errorLog->resolved_by,
            resolverName: $errorLog->resolver?->full_name,
            resolvedAt: $errorLog->resolved_at?->toIso8601String(),
            notes: $errorLog->notes,
            fingerprint: $errorLog->fingerprint,
            occurrences: $errorLog->occurrences,
            lastOccurrenceAt: $errorLog->last_occurrence_at->toIso8601String(),
            createdAt: $errorLog->created_at->toIso8601String(),
            updatedAt: $errorLog->updated_at->toIso8601String(),
            location: $errorLog->location,
            shortFile: $errorLog->short_file,
            isCritical: $errorLog->isCritical(),
            severityColor: $errorLog->severity->color(),
            statusColor: $errorLog->status->color(),
            statusLabel: $errorLog->status->label(),
        );
    }
}
