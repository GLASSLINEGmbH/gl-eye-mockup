<?php

declare(strict_types=1);

namespace Src\Domain\Catalog\Repositories;

use Src\Domain\Catalog\Entities\Attribute;
use Src\Domain\Catalog\Entities\AttributeOption;

interface AttributeRepositoryInterface
{
    /**
     * Find attribute by code.
     */
    public function findByCode(string $code): ?Attribute;

    /**
     * Create a new attribute.
     */
    public function create(array $data): Attribute;

    /**
     * Update an existing attribute.
     */
    public function update(int $id, array $data): Attribute;

    /**
     * Create a new attribute option.
     */
    public function createOption(int $attributeId, array $data): AttributeOption;

    /**
     * Find or create attribute option by value.
     */
    public function findOrCreateOption(int $attributeId, string $value): AttributeOption;

    /**
     * Link variant to attribute option.
     */
    public function linkVariantToOption(int $variantId, int $optionId): void;

    /**
     * Update attribute translations.
     */
    public function updateTranslations(int $attributeId, array $translations): void;

    /**
     * Update attribute option translations.
     */
    public function updateOptionTranslations(int $optionId, array $translations): void;
}
