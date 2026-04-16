<?php

declare(strict_types=1);

namespace Src\Domain\Country\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Src\Application\Shared\Services\TranslationService;
use Src\Domain\Currency\Entities\Currency;

/**
 * Country entity - represents a geographic country.
 *
 * @property int $id
 * @property string $code
 * @property string|null $locale
 * @property string $name
 * @property int $currency_id
 * @property string|null $phone_code
 * @property bool $is_active
 */
class Country extends Model
{
    use \Illuminate\Database\Eloquent\Factories\HasFactory;

    protected $table = 'countries';

    protected static function newFactory()
    {
        return \Src\Domain\Country\Factories\CountryFactory::new();
    }

    protected $fillable = [
        'code',
        'locale',
        'name',
        'currency_id',
        'vat_rate',
        'phone_code',
        'is_active',
        'translations',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'currency_id' => 'integer',
            'vat_rate' => 'float',
            'translations' => 'array',
        ];
    }

    public function currency(): BelongsTo
    {
        return $this->belongsTo(Currency::class, 'currency_id');
    }

    public function workspace(): HasOne
    {
        return $this->hasOne(\Src\Domain\Workspace\Entities\Workspace::class, 'country_id');
    }

    public function regions(): HasMany
    {
        return $this->hasMany(\Src\Domain\Territories\Entities\Region::class);
    }

    public function hasWorkspace(): bool
    {
        return $this->workspace()->exists();
    }

    public function activate(): void
    {
        $this->is_active = true;
        $this->save();
    }

    public function deactivate(): void
    {
        if ($this->hasWorkspace()) {
            throw new \DomainException('Cannot deactivate country with existing workspace');
        }

        $this->is_active = false;
        $this->save();
    }

    /**
     * Get translated name based on current locale.
     */
    public function getNameTranslatedAttribute(): string
    {
        $locale = get_current_locale();

        return $this->getTranslatedName($locale);
    }

    /**
     * Get translated name for a specific locale.
     */
    public function getTranslatedName(string $locale): string
    {
        $service = app(TranslationService::class);

        return $service->getTranslatedValue($this->translations, $locale, $this->name);
    }

    /**
     * Get the locale for this country.
     * Falls back to English if no locale is set.
     */
    public function getLocale(): string
    {
        return $this->locale ?? 'en';
    }

    /**
     * Set the locale for this country.
     * Validates against supported locales.
     */
    public function setLocale(string $locale): void
    {
        $supportedLocales = ['bg', 'cs', 'de', 'en', 'fr', 'it', 'ka', 'pl', 'ro', 'ru'];

        if (! in_array($locale, $supportedLocales)) {
            throw new \DomainException("Unsupported locale: {$locale}");
        }

        $this->locale = $locale;
        $this->save();
    }
}
