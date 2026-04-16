<?php

declare(strict_types=1);

namespace Src\Domain\Shared\Entities;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * Event entity.
 * Activity/audit logging for domain events.
 *
 * NOTE: This is an Eloquent model in the Domain layer, which violates clean architecture.
 * Consider moving to Infrastructure layer in future refactoring.
 *
 * @property int $id
 * @property string $actor_type
 * @property int|null $actor_id
 * @property string $subject_type
 * @property int $subject_id
 * @property string $action
 * @property array|null $meta_json
 * @property \Illuminate\Support\Carbon $created_at
 */
class Event extends Model
{
    use HasFactory;

    protected $table = 'events';

    public $timestamps = false; // created_at managed as useCurrent()

    protected $fillable = ['actor_type', 'actor_id', 'subject_type', 'subject_id', 'action', 'meta_json', 'created_at'];

    protected function casts(): array
    {
        return [
            'meta_json' => 'array',
            'created_at' => 'datetime',
            'actor_id' => 'integer',
            'subject_id' => 'integer',
        ];
    }

    public function subject(): MorphTo
    {
        return $this->morphTo();
    }

    public function actor(): MorphTo
    {
        return $this->morphTo();
    }
}
