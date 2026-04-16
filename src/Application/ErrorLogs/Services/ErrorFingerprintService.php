<?php

declare(strict_types=1);

namespace Src\Application\ErrorLogs\Services;

/**
 * Service for generating consistent error fingerprints.
 * Fingerprints are used to group similar errors together.
 */
final class ErrorFingerprintService
{
    /**
     * Generate a fingerprint for an exception.
     *
     * The fingerprint is based on:
     * - Exception class name
     * - File where the error occurred
     * - Line number
     * - First 100 characters of the message (normalized)
     */
    public function generate(\Throwable $exception): string
    {
        $exceptionClass = get_class($exception);
        $file = $exception->getFile();
        $line = $exception->getLine();
        $messagePrefix = $this->normalizeMessage($exception->getMessage());

        $fingerprint = implode('|', [
            $exceptionClass,
            $file,
            $line,
            $messagePrefix,
        ]);

        return hash('sha256', $fingerprint);
    }

    /**
     * Generate a fingerprint from raw data.
     */
    public function generateFromData(
        string $exceptionClass,
        string $file,
        int $line,
        string $message
    ): string {
        $messagePrefix = $this->normalizeMessage($message);

        $fingerprint = implode('|', [
            $exceptionClass,
            $file,
            $line,
            $messagePrefix,
        ]);

        return hash('sha256', $fingerprint);
    }

    /**
     * Normalize the message for fingerprinting.
     * - Take first 100 characters
     * - Remove dynamic values like IDs, timestamps, etc.
     */
    private function normalizeMessage(string $message): string
    {
        // Take first 100 characters
        $normalized = substr($message, 0, 100);

        // Remove common dynamic patterns
        // Remove UUIDs
        $normalized = preg_replace('/[a-f0-9]{8}-[a-f0-9]{4}-[a-f0-9]{4}-[a-f0-9]{4}-[a-f0-9]{12}/i', '[UUID]', $normalized);

        // Remove numeric IDs
        $normalized = preg_replace('/\b\d+\b/', '[ID]', $normalized);

        // Remove timestamps
        $normalized = preg_replace('/\d{4}-\d{2}-\d{2}[T\s]\d{2}:\d{2}:\d{2}/', '[TIMESTAMP]', $normalized);

        // Remove email addresses
        $normalized = preg_replace('/[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}/', '[EMAIL]', $normalized);

        return $normalized;
    }
}
