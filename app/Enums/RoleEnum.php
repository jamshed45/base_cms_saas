<?php

namespace App\Enums;

enum RoleEnum: string
{
    case Admin = 'admin';
    case Manager = 'manager';
    case User = 'user';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Administrator',
            self::Manager => 'Manager',
            self::User => 'User',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Admin => 'red',
            self::Manager => 'yellow',
            self::User => 'blue',
        };
    }
}
