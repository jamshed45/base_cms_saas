<?php

namespace App\Interfaces;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Spatie\Permission\Models\Role;

interface RoleRepositoryInterface
{
    public function all(): Collection;

    public function find(int $id): ?Role;

    public function paginate(int $perPage = 15, ?string $search = null): LengthAwarePaginator;

    public function create(array $data): Role;

    public function update(int $id, array $data): Role;

    public function delete(int $id): bool;

    public function syncPermissions(Role $role, array $permissions): void;

    public function getAllPermissions(): Collection;
}
