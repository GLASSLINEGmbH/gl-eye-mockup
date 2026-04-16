<?php

declare(strict_types=1);

namespace Src\Domain\Catalog\Entities;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Src\Domain\Catalog\Factories\UnitOfMeasureFactory;

class UnitOfMeasure extends Model
{
    use HasFactory;

    protected static function newFactory()
    {
        return UnitOfMeasureFactory::new();
    }

    protected $table = 'unit_of_measures';

    protected $fillable = [
        'code',
        'symbol',
        'conversion_factor',
        'active',
        'translations',
    ];

    protected function casts(): array
    {
        return [
            'conversion_factor' => 'decimal:4',
            'active' => 'boolean',
            'translations' => 'array',
        ];
    }

    // Business Logic

    public function getLocalizedName(?string $locale = null): string
    {
        $locale = $locale ?? app()->getLocale();

        if (is_array($this->translations) && ! empty($this->translations)) {
            return $this->translations[$locale]['name']
                ?? $this->translations['de']['name']
                ?? $this->translations['en']['name']
                ?? $this->code;
        }

        return $this->code;
    }

    public function getLocalizedSymbol(?string $locale = null): string
    {
        $locale = $locale ?? app()->getLocale();

        if (is_array($this->translations) && ! empty($this->translations)) {
            return $this->translations[$locale]['symbol']
                ?? $this->symbol;
        }

        return $this->symbol;
    }

    // Scopes

    public function scopeActive($query)
    {
        return $query->where('active', true);
    }
}
