<?php

declare(strict_types=1);

namespace Src\Application\ErrorLogs\Services;

use Illuminate\Http\Request;
use Src\Domain\ErrorLogs\Entities\ErrorLog;
use Src\Domain\ErrorLogs\Enums\ErrorLogSeverity;
use Src\Domain\ErrorLogs\Enums\ErrorLogStatus;
use Src\Domain\ErrorLogs\Repositories\ErrorLogRepositoryInterface;
use Src\Domain\Users\Entities\User;

/**
 * Service for logging exceptions to the database.
 */
final class ErrorLogService
{
    public function __construct(
        private readonly ErrorLogRepositoryInterface $repository,
        private readonly ErrorFingerprintService $fingerprintService,
    ) {}

    /**
     * Log an exception to the database.
     * Groups similar errors using fingerprinting.
     */
    public function logException(
        \Throwable $exception,
        ?Request $request = null,
        ?User $user = null,
    ): ErrorLog {
        $fingerprint = $this->fingerprintService->generate($exception);

        // Check if we already have this error
        $existingError = $this->repository->findByFingerprint($fingerprint);

        if ($existingError) {
            // Increment occurrence count
            $existingError->incrementOccurrence();

            return $existingError;
        }

        // Create new error log
        return $this->repository->create([
            'severity' => $this->determineSeverity($exception),
            'status' => ErrorLogStatus::New,
            'message' => $exception->getMessage(),
            'exception_class' => get_class($exception),
            'file' => $exception->getFile(),
            'line' => $exception->getLine(),
            'stack_trace' => $exception->getTraceAsString(),
            'context' => $this->buildContext($exception, $request),
            'url' => $request?->fullUrl(),
            'method' => $request?->method(),
            'user_id' => $user?->id,
            'user_agent' => $request?->userAgent(),
            'ip_address' => $request?->ip(),
            'workspace_id' => $user?->getActiveWorkspaceId(),
            'fingerprint' => $fingerprint,
            'occurrences' => 1,
            'last_occurrence_at' => now(),
        ]);
    }

    /**
     * Determine the severity based on exception type.
     */
    private function determineSeverity(\Throwable $exception): ErrorLogSeverity
    {
        // Critical exceptions
        if ($exception instanceof \Error ||
            $exception instanceof \ParseError ||
            $exception instanceof \TypeError) {
            return ErrorLogSeverity::Critical;
        }

        // Database exceptions
        if ($exception instanceof \Illuminate\Database\QueryException) {
            return ErrorLogSeverity::Error;
        }

        // HTTP exceptions - check status code
        if ($exception instanceof \Symfony\Component\HttpKernel\Exception\HttpException) {
            $statusCode = $exception->getStatusCode();
            if ($statusCode >= 500) {
                return ErrorLogSeverity::Error;
            }

            return ErrorLogSeverity::Warning;
        }

        // Default to Error
        return ErrorLogSeverity::Error;
    }

    /**
     * Build context array with additional information.
     */
    private function buildContext(\Throwable $exception, ?Request $request): array
    {
        $context = [
            'exception_code' => $exception->getCode(),
        ];

        if ($request) {
            $context['request'] = [
                'headers' => $this->sanitizeHeaders($request->headers->all()),
                'query' => $request->query->all(),
                'body' => $this->sanitizeBody($request->except(['password', 'password_confirmation', 'token', 'api_key'])),
            ];
        } elseif (app()->runningInConsole()) {
            $context['console'] = [
                'arguments' => $_SERVER['argv'] ?? [],
                'user' => get_current_user(),
            ];
        }

        // Add previous exception if exists
        if ($exception->getPrevious()) {
            $context['previous'] = [
                'class' => get_class($exception->getPrevious()),
                'message' => $exception->getPrevious()->getMessage(),
                'file' => $exception->getPrevious()->getFile(),
                'line' => $exception->getPrevious()->getLine(),
            ];
        }

        return $context;
    }

    /**
     * Sanitize headers to remove sensitive information.
     */
    private function sanitizeHeaders(array $headers): array
    {
        $sensitiveHeaders = [
            'authorization',
            'cookie',
            'x-api-key',
            'x-csrf-token',
        ];

        foreach ($sensitiveHeaders as $header) {
            if (isset($headers[$header])) {
                $headers[$header] = ['[REDACTED]'];
            }
        }

        return $headers;
    }

    /**
     * Sanitize request body to remove sensitive information.
     */
    private function sanitizeBody(array $body): array
    {
        $sensitiveFields = [
            'password',
            'password_confirmation',
            'token',
            'api_key',
            'secret',
            'credit_card',
            'cvv',
        ];

        foreach ($sensitiveFields as $field) {
            if (isset($body[$field])) {
                $body[$field] = '[REDACTED]';
            }
        }

        return $body;
    }
}
