<?php

declare(strict_types=1);

namespace Src\Domain\Shared\Entities;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * OutboxEmail entity.
 * Email queue for sending emails related to domain entities.
 *
 * NOTE: This is an Eloquent model in the Domain layer, which violates clean architecture.
 * Consider moving to Infrastructure layer in future refactoring.
 *
 * @property int $id
 * @property string $to_email
 * @property string|null $to_name
 * @property string $subject
 * @property string|null $body_text
 * @property string|null $body_html
 * @property string $status
 * @property string|null $provider
 * @property string|null $provider_message_id
 * @property string $related_type
 * @property int $related_id
 * @property array|null $attachments_json
 * @property \Illuminate\Support\Carbon|null $sent_at
 * @property array|null $error_json
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 */
class OutboxEmail extends Model
{
    use HasFactory;

    protected $fillable = [
        'to_email', 'to_name', 'subject', 'body_text', 'body_html',
        'status', 'provider', 'provider_message_id',
        'related_type', 'related_id',
        'attachments_json', 'sent_at', 'error_json',
        'user_id', 'workspace_id',
    ];

    protected function casts(): array
    {
        return [
            'attachments_json' => 'array',
            'error_json' => 'array',
            'sent_at' => 'datetime',
            'related_id' => 'integer',
        ];
    }

    public function related(): MorphTo
    {
        return $this->morphTo();
    }
}
