<?php

declare(strict_types=1);

namespace Src\Infrastructure\Catalog\Persistence\Repositories;

use Illuminate\Support\Facades\DB;
use Src\Domain\Catalog\Entities\Attribute;
use Src\Domain\Catalog\Entities\AttributeOption;
use Src\Domain\Catalog\Repositories\AttributeRepositoryInterface;

final class EloquentAttributeRepository implements AttributeRepositoryInterface
{
    public function findByCode(string $code): ?Attribute
    {
        return Attribute::where('code', $code)->first();
    }

    public function create(array $data): Attribute
    {
        return Attribute::create($data);
    }

    public function update(int $id, array $data): Attribute
    {
        $attribute = Attribute::findOrFail($id);
        $attribute->update($data);

        return $attribute->fresh();
    }

    public function createOption(int $attributeId, array $data): AttributeOption
    {
        $data['attribute_id'] = $attributeId;

        return AttributeOption::create($data);
    }

    public function findOrCreateOption(int $attributeId, string $value): AttributeOption
    {
        return AttributeOption::firstOrCreate(
            [
                'attribute_id' => $attributeId,
                'value' => $value,
            ],
            [
                'sort_order' => 0,
                'active' => true,
            ]
        );
    }

    public function linkVariantToOption(int $variantId, int $optionId): void
    {
        // Get the attribute_id from the option
        $option = AttributeOption::find($optionId);
        if (! $option) {
            return;
        }

        DB::table('product_variant_attribute_options')->updateOrInsert(
            [
                'product_variant_id' => $variantId,
                'attribute_id' => $option->attribute_id,
            ],
            [
                'attribute_option_id' => $optionId,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }

    public function updateTranslations(int $attributeId, array $translations): void
    {
        $attribute = Attribute::findOrFail($attributeId);

        $existingTranslations = is_array($attribute->translations) ? $attribute->translations : [];

        foreach ($translations as $locale => $translation) {
            $existingTranslations[$locale] = array_merge(
                $existingTranslations[$locale] ?? [],
                $translation
            );
        }

        $attribute->update(['translations' => $existingTranslations]);
    }

    public function updateOptionTranslations(int $optionId, array $translations): void
    {
        $option = AttributeOption::findOrFail($optionId);

        $existingTranslations = is_array($option->translations) ? $option->translations : [];

        foreach ($translations as $locale => $translation) {
            $existingTranslations[$locale] = array_merge(
                $existingTranslations[$locale] ?? [],
                $translation
            );
        }

        $option->update(['translations' => $existingTranslations]);
    }
}
