<?php

declare(strict_types=1);

namespace Src\Domain\ErrorLogs\Entities;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Src\Domain\ErrorLogs\Enums\ErrorLogSeverity;
use Src\Domain\ErrorLogs\Enums\ErrorLogStatus;
use Src\Domain\ErrorLogs\Factories\ErrorLogFactory;
use Src\Domain\Users\Entities\User;

/**
 * ErrorLog entity.
 * Represents a logged application error with full context.
 *
 * @property int $id
 * @property ErrorLogSeverity $severity
 * @property ErrorLogStatus $status
 * @property string $message
 * @property string|null $exception_class
 * @property string|null $file
 * @property int|null $line
 * @property string|null $stack_trace
 * @property array|null $context
 * @property string|null $url
 * @property string|null $method
 * @property int|null $user_id
 * @property string|null $user_agent
 * @property string|null $ip_address
 * @property int|null $workspace_id
 * @property int|null $resolved_by
 * @property \Illuminate\Support\Carbon|null $resolved_at
 * @property string|null $notes
 * @property string $fingerprint
 * @property int $occurrences
 * @property \Illuminate\Support\Carbon $last_occurrence_at
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 */
class ErrorLog extends Model
{
    use HasFactory;

    protected $table = 'error_logs';

    protected $fillable = [
        'severity',
        'status',
        'message',
        'exception_class',
        'file',
        'line',
        'stack_trace',
        'context',
        'url',
        'method',
        'user_id',
        'user_agent',
        'ip_address',
        'workspace_id',
        'resolved_by',
        'resolved_at',
        'notes',
        'fingerprint',
        'occurrences',
        'last_occurrence_at',
    ];

    protected function casts(): array
    {
        return [
            'severity' => ErrorLogSeverity::class,
            'status' => ErrorLogStatus::class,
            'context' => 'array',
            'line' => 'integer',
            'user_id' => 'integer',
            'workspace_id' => 'integer',
            'resolved_by' => 'integer',
            'resolved_at' => 'datetime',
            'occurrences' => 'integer',
            'last_occurrence_at' => 'datetime',
        ];
    }

    /**
     * Create a new factory instance for the model.
     */
    protected static function newFactory(): ErrorLogFactory
    {
        return ErrorLogFactory::new();
    }

    // ─────────────────────────────────────────────────────────────────────────────
    // RELATIONSHIPS
    // ─────────────────────────────────────────────────────────────────────────────

    /**
     * Get the user who triggered the error (if authenticated).
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Get the admin who resolved the error.
     */
    public function resolver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'resolved_by');
    }

    // ─────────────────────────────────────────────────────────────────────────────
    // SCOPES
    // ─────────────────────────────────────────────────────────────────────────────

    /**
     * Scope to filter by severity.
     */
    public function scopeBySeverity($query, ErrorLogSeverity|array $severity)
    {
        if (is_array($severity)) {
            return $query->whereIn('severity', $severity);
        }

        return $query->where('severity', $severity);
    }

    /**
     * Scope to filter by status.
     */
    public function scopeByStatus($query, ErrorLogStatus|array $status)
    {
        if (is_array($status)) {
            return $query->whereIn('status', $status);
        }

        return $query->where('status', $status);
    }

    /**
     * Scope to filter open errors (not resolved/ignored).
     */
    public function scopeOpen($query)
    {
        return $query->whereIn('status', [
            ErrorLogStatus::New,
            ErrorLogStatus::Acknowledged,
            ErrorLogStatus::InProgress,
        ]);
    }

    /**
     * Scope to filter closed errors (resolved/ignored).
     */
    public function scopeClosed($query)
    {
        return $query->whereIn('status', [
            ErrorLogStatus::Resolved,
            ErrorLogStatus::Ignored,
        ]);
    }

    /**
     * Scope to search by message, file, or exception class.
     */
    public function scopeSearch($query, string $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('message', 'like', "%{$search}%")
                ->orWhere('file', 'like', "%{$search}%")
                ->orWhere('exception_class', 'like', "%{$search}%");
        });
    }

    /**
     * Scope to filter by date range.
     */
    public function scopeDateRange($query, $from, $to)
    {
        if ($from) {
            $query->where('created_at', '>=', $from);
        }
        if ($to) {
            $query->where('created_at', '<=', $to);
        }

        return $query;
    }

    /**
     * Scope to filter by user.
     */
    public function scopeByUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    // ─────────────────────────────────────────────────────────────────────────────
    // BUSINESS LOGIC
    // ─────────────────────────────────────────────────────────────────────────────

    /**
     * Increment the occurrence count and update last_occurrence_at.
     */
    public function incrementOccurrence(): void
    {
        $this->occurrences++;
        $this->last_occurrence_at = now();
        $this->save();
    }

    /**
     * Mark the error as acknowledged.
     */
    public function acknowledge(): void
    {
        $this->status = ErrorLogStatus::Acknowledged;
        $this->save();
    }

    /**
     * Mark the error as in progress.
     */
    public function markInProgress(): void
    {
        $this->status = ErrorLogStatus::InProgress;
        $this->save();
    }

    /**
     * Mark the error as resolved.
     */
    public function resolve(int $resolvedBy, ?string $notes = null): void
    {
        $this->status = ErrorLogStatus::Resolved;
        $this->resolved_by = $resolvedBy;
        $this->resolved_at = now();
        if ($notes !== null) {
            $this->notes = $notes;
        }
        $this->save();
    }

    /**
     * Mark the error as ignored.
     */
    public function ignore(int $resolvedBy, ?string $notes = null): void
    {
        $this->status = ErrorLogStatus::Ignored;
        $this->resolved_by = $resolvedBy;
        $this->resolved_at = now();
        if ($notes !== null) {
            $this->notes = $notes;
        }
        $this->save();
    }

    /**
     * Get a short version of the file path for display.
     */
    public function getShortFileAttribute(): string
    {
        if (! $this->file) {
            return '';
        }

        // Remove base path if present
        $basePath = base_path();
        $file = str_replace($basePath, '', $this->file);

        return ltrim($file, '/\\');
    }

    /**
     * Get file and line formatted for display.
     */
    public function getLocationAttribute(): string
    {
        if (! $this->file) {
            return 'Unknown';
        }

        return $this->short_file.($this->line ? ':'.$this->line : '');
    }

    /**
     * Check if this is a critical error (emergency, alert, or critical).
     */
    public function isCritical(): bool
    {
        return in_array($this->severity, [
            ErrorLogSeverity::Emergency,
            ErrorLogSeverity::Alert,
            ErrorLogSeverity::Critical,
        ], true);
    }
}
