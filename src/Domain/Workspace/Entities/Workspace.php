<?php

declare(strict_types=1);

namespace Src\Domain\Workspace\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Src\Application\Shared\Services\TranslationService;
use Src\Domain\Country\Entities\Country;

/**
 * Workspace entity - represents company operations in a specific country.
 *
 * @property int $id
 * @property string $name
 * @property string $slug
 * @property int $country_id
 * @property string|null $description
 * @property bool $is_active
 * @property array|null $settings
 */
class Workspace extends Model
{
    use \Illuminate\Database\Eloquent\Factories\HasFactory;

    protected $table = 'workspaces';

    protected static function newFactory()
    {
        return \Src\Domain\Workspace\Factories\WorkspaceFactory::new();
    }

    protected $fillable = [
        'name',
        'slug',
        'country_id',
        'description',
        'is_active',
        'settings',
        'translations',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'country_id' => 'integer',
            'settings' => 'array',
            'translations' => 'array',
        ];
    }

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class, 'country_id');
    }

    /**
     * Ensure country cannot be changed after creation (immutability rule).
     */
    public function setCountryIdAttribute($value): void
    {
        if ($this->exists && $this->getOriginal('country_id') !== $value) {
            throw new \DomainException('Cannot change workspace country after creation');
        }

        $this->attributes['country_id'] = $value;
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

    public function updateSettings(array $settings): void
    {
        $this->settings = array_merge($this->settings ?? [], $settings);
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
     * Get translated description based on current locale.
     */
    public function getDescriptionTranslatedAttribute(): ?string
    {
        if (! $this->description) {
            return null;
        }

        $locale = get_current_locale();
        $service = app(TranslationService::class);

        // If translations exist and have description translations
        if (isset($this->translations['description'])) {
            return $service->getTranslatedValue(
                $this->translations['description'] ?? null,
                $locale,
                $this->description
            );
        }

        return $this->description;
    }
}
