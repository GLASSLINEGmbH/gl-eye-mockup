<?php

declare(strict_types=1);

namespace Src\Application\CustomProduct\CommandHandlers;

use Illuminate\Support\Str;
use Src\Application\Bus\CommandHandler;
use Src\Application\CustomProduct\Commands\CreateCustomProductCommand;
use Src\Domain\Catalog\Entities\Attribute;
use Src\Domain\Catalog\Enums\AttributeType;
use Src\Domain\CustomProduct\Entities\CustomProduct;
use Src\Domain\CustomProduct\Repositories\CustomProductRepositoryInterface;

final readonly class CreateCustomProductHandler implements CommandHandler
{
    public function __construct(
        private CustomProductRepositoryInterface $customProductRepository
    ) {}

    public function handle(CreateCustomProductCommand $command): CustomProduct
    {
        $customProduct = new CustomProduct([
            'workspace_id' => $command->workspaceId,
            'created_by' => $command->createdBy,
            'name' => $command->name,
            'sku' => $command->sku,
            'description' => $command->description,
            'image_path' => $command->imagePath,
            'unit_price' => $command->unitPrice,
            'uom_id' => $command->uomId,
            'active' => true,
        ]);

        $this->customProductRepository->save($customProduct);

        // Process attributes if provided
        if (! empty($command->attributes)) {
            $attributeOptionIds = [];

            foreach ($command->attributes as $attrData) {
                if (empty($attrData['name']) || empty($attrData['value'])) {
                    continue;
                }

                // Find or create attribute by code (slug of name)
                $code = Str::slug($attrData['name'], '_');
                $unit = $attrData['unit'] ?? null;

                $attribute = Attribute::firstOrCreate(
                    ['code' => $code],
                    [
                        'name' => $attrData['name'],
                        'type' => AttributeType::Enum,
                        'unit' => $unit,
                        'translations' => [
                            'de' => ['name' => $attrData['name']],
                            'en' => ['name' => $attrData['name']],
                        ],
                        'filterable' => false,
                        'active' => true,
                    ]
                );

                // Update unit if it was provided and attribute already existed without one
                if ($unit && empty($attribute->unit)) {
                    $attribute->unit = $unit;
                    $attribute->save();
                }

                // Find or create option by value
                $option = $attribute->options()->firstOrCreate(
                    ['value' => $attrData['value']],
                    [
                        'translations' => [
                            'de' => ['label' => $attrData['value']],
                            'en' => ['label' => $attrData['value']],
                        ],
                        'sort_order' => ($attribute->options()->max('sort_order') ?? 0) + 1,
                        'active' => true,
                    ]
                );

                // Store option id with its attribute_id for the pivot table
                $attributeOptionIds[$option->id] = ['attribute_id' => $attribute->id];
            }

            // Sync all attribute options with their attribute_id pivot data
            if (! empty($attributeOptionIds)) {
                $customProduct->attributeOptions()->sync($attributeOptionIds);
            }
        }

        return $customProduct;
    }
}
