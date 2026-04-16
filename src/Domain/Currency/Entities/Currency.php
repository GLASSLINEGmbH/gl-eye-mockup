<?php

declare(strict_types=1);

namespace Src\Domain\Currency\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Currency entity - represents a monetary currency.
 *
 * @property int $id
 * @property string $code
 * @property string $name
 * @property string $symbol
 * @property int $decimal_places
 * @property bool $is_active
 */
class Currency extends Model
{
    use \Illuminate\Database\Eloquent\Factories\HasFactory;

    protected $table = 'currencies';

    protected static function newFactory()
    {
        return \Src\Domain\Currency\Factories\CurrencyFactory::new();
    }

    protected $fillable = [
        'code',
        'name',
        'symbol',
        'decimal_places',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'decimal_places' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function countries(): HasMany
    {
        return $this->hasMany(\Src\Domain\Country\Entities\Country::class, 'currency_id');
    }

    public function activate(): void
    {
        $this->is_active = true;
        $this->save();
    }

    public function deactivate(): void
    {
        $this->is_active = false;
        $this->save();
    }
}
