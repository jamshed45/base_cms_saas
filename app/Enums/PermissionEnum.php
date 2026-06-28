<?php

namespace App\Enums;

enum PermissionEnum: string
{
    case DashboardView = 'dashboard.view';
    case UsersView = 'users.view';
    case UsersCreate = 'users.create';
    case UsersEdit = 'users.edit';
    case UsersDelete = 'users.delete';
    case RolesManage = 'roles.manage';
    case SettingsManage = 'settings.manage';
    case ProductsView   = 'products.view';
    case ProductsCreate = 'products.create';
    case ProductsEdit   = 'products.edit';
    case ProductsDelete = 'products.delete';

    public function label(): string
    {
        return match ($this) {
            self::DashboardView => 'View Dashboard',
            self::UsersView     => 'View Users',
            self::UsersCreate   => 'Create Users',
            self::UsersEdit     => 'Edit Users',
            self::UsersDelete   => 'Delete Users',
            self::RolesManage   => 'Manage Roles & Permissions',
            self::SettingsManage => 'Manage Settings',
            self::ProductsView   => 'View Products',
            self::ProductsCreate => 'Create Products',
            self::ProductsEdit   => 'Edit Products',
            self::ProductsDelete => 'Delete Products',
        };
    }

    /** All permissions — assigned to Admin */
    public static function adminPermissions(): array
    {
        return array_column(self::cases(), 'value');
    }

    /** Limited set — assigned to Manager */
    public static function managerPermissions(): array
    {
        return [
            self::DashboardView->value,
            self::UsersView->value,
            self::UsersCreate->value,
            self::UsersEdit->value,
            self::ProductsView->value,
            self::ProductsCreate->value,
            self::ProductsEdit->value,
        ];
    }

    /** Minimal set — assigned to User */
    public static function userPermissions(): array
    {
        return [
            self::DashboardView->value,
        ];
    }
}
