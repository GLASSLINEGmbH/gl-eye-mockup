<?php

declare(strict_types=1);

namespace Src\Domain\Maps\Entities;

use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Src\Domain\Customers\Entities\Customer;
use Src\Domain\Customers\Entities\Industry;
use Src\Domain\Leads\Entities\Lead;
use Src\Domain\Maps\Enums\VisitType;
use Src\Domain\Maps\Factories\MapVisitFactory;
use Src\Domain\Maps\Observers\MapVisitObserver;
use Src\Domain\Users\Entities\User;

#[ObservedBy([MapVisitObserver::class])]
class MapVisit extends Model
{
    use HasFactory;

    protected $table = 'map_visits';

    protected $fillable = [
        'user_id',
        'visitable_type',
        'visitable_id',
        'visited_at',
        'visited_until',
        'protocol',
        'external_participants',
        'industry_id',
        'box_given',
        'box_types',
        'visit_type',
        'is_external',
    ];

    public function participants(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(User::class, 'map_visit_participants');
    }

    protected function casts(): array
    {
        return [
            'visited_at' => 'datetime',
            'visited_until' => 'datetime',
            'box_given' => 'boolean',
            'box_types' => 'array',
            'visit_type' => VisitType::class,
            'industry_id' => 'integer',
            'is_external' => 'boolean',
        ];
    }

    protected static function newFactory(): MapVisitFactory
    {
        return MapVisitFactory::new();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function visitable()
    {
        return $this->morphTo();
    }

    public function industry(): BelongsTo
    {
        return $this->belongsTo(Industry::class);
    }

    public function isCustomerVisit(): bool
    {
        return $this->visitable_type === Customer::class;
    }

    public function isLeadVisit(): bool
    {
        return $this->visitable_type === Lead::class;
    }
}
