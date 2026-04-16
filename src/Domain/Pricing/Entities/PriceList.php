<?php

declare(strict_types=1);

namespace Src\Domain\Pricing\Entities;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Src\Domain\Shared\Traits\HasWorkspaceScope;

class PriceList extends Model
{
    use HasFactory, HasWorkspaceScope;

    protected static function newFactory()
    {
        return \Src\Domain\Pricing\Factories\PriceListFactory::new();
    }

    protected $table = 'price_lists';

    protected $fillable = [
        'workspace_id',
        'name',
        'currency',
        'is_default',
        'active',
    ];

    protected function casts(): array
    {
        return [
            'is_default' => 'boolean',
            'active' => 'boolean',
        ];
    }

    // Relationships

    // Relationship handled by HasWorkspaceScope trait

    public function prices(): HasMany
    {
        return $this->hasMany(Price::class);
    }

    // Scopes

    public function scopeDefault($query)
    {
        return $query->where('is_default', true);
    }

    public function scopeActive($query)
    {
        return $query->where('active', true);
    }
}
