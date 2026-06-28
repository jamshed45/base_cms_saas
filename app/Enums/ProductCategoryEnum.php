<?php

namespace App\Enums;

enum ProductCategoryEnum: string
{
    case Electronics = 'electronics';
    case Clothing    = 'clothing';
    case Books       = 'books';
    case Food        = 'food';
    case Sports      = 'sports';
    case HomeGarden  = 'home_garden';
    case Other       = 'other';

    public function label(): string
    {
        return match ($this) {
            self::Electronics => 'Electronics',
            self::Clothing    => 'Clothing',
            self::Books       => 'Books',
            self::Food        => 'Food & Beverages',
            self::Sports      => 'Sports & Outdoors',
            self::HomeGarden  => 'Home & Garden',
            self::Other       => 'Other',
        };
    }

    public static function options(): array
    {
        return array_map(fn ($case) => [
            'value' => $case->value,
            'label' => $case->label(),
        ], self::cases());
    }
}
