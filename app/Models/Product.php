<?php

namespace App\Models;

use App\Enums\ProductCategoryEnum;
use App\Enums\ProductStatusEnum;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $name
 * @property string $slug
 * @property string|null $sku
 * @property string|null $description
 * @property string $price
 * @property string|null $compare_price
 * @property string|null $cost
 * @property int $stock
 * @property ProductCategoryEnum|null $category
 * @property ProductStatusEnum $status
 * @property bool $is_featured
 * @property string|null $image_url
 * @property Carbon|null $deleted_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['name', 'slug', 'sku', 'description', 'price', 'compare_price', 'cost', 'stock', 'category', 'status', 'is_featured', 'image_url'])]
class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected function casts(): array
    {
        return [
            'price'         => 'decimal:2',
            'compare_price' => 'decimal:2',
            'cost'          => 'decimal:2',
            'stock'         => 'integer',
            'status'        => ProductStatusEnum::class,
            'category'      => ProductCategoryEnum::class,
            'is_featured'   => 'boolean',
        ];
    }

    public function isActive(): bool
    {
        return $this->status === ProductStatusEnum::Active;
    }

    public function hasDiscount(): bool
    {
        return $this->compare_price !== null && (float) $this->compare_price > (float) $this->price;
    }
}
