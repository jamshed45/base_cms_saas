<?php

namespace App\Enums;

enum ProductStatusEnum: string
{
    case Active   = 'active';
    case Inactive = 'inactive';
    case Draft    = 'draft';

    public function label(): string
    {
        return match ($this) {
            self::Active   => 'Active',
            self::Inactive => 'Inactive',
            self::Draft    => 'Draft',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Active   => 'green',
            self::Inactive => 'red',
            self::Draft    => 'zinc',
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
