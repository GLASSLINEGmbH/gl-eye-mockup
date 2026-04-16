<?php

declare(strict_types=1);

namespace Src\Domain\Catalog\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Src\Domain\Catalog\Enums\ImageType;

class ProductImage extends Model
{
    protected $table = 'product_images';

    protected $fillable = [
        'imageable_type',
        'imageable_id',
        'type',
        'path',
        'sort',
        'alt_text',
        'metadata_json',
    ];

    protected function casts(): array
    {
        return [
            'type' => ImageType::class,
            'sort' => 'integer',
            'metadata_json' => 'array',
        ];
    }

    // Polymorphic Relationship

    public function imageable(): MorphTo
    {
        return $this->morphTo();
    }

    // Scopes

    public function scopeOfType($query, ImageType $type)
    {
        return $query->where('type', $type);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort');
    }
}
