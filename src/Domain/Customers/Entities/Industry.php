<?php

declare(strict_types=1);

namespace Src\Domain\Customers\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * Industry reference data
 */
class Industry extends Model
{
    use \Illuminate\Database\Eloquent\Factories\HasFactory;

    protected $table = 'industries';

    protected static function newFactory()
    {
        return \Src\Domain\Customers\Factories\IndustryFactory::new();
    }

    protected $fillable = [
        'code',
        'name',
        'description',
        'active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function customers(): BelongsToMany
    {
        return $this->hasMany(Customer::class);
    }

    public function scopeActive($query)
    {
        return $query->where('active', true);
    }
}
