<?php

if (! function_exists('admin_route')) {
    function admin_route(string $name, mixed $parameters = []): string
    {
        return route('admin.'.$name, $parameters);
    }
}

if (! function_exists('is_admin')) {
    function is_admin(): bool
    {
        return auth()->check() && auth()->user()->hasRole('admin');
    }
}

if (! function_exists('user_has_role')) {
    function user_has_role(string $role): bool
    {
        return auth()->check() && auth()->user()->hasRole($role);
    }
}

if (! function_exists('user_can')) {
    function user_can(string $permission): bool
    {
        return auth()->check() && auth()->user()->can($permission);
    }
}
