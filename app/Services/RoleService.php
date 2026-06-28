<?php

namespace App\Services;

use App\Interfaces\RoleRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Spatie\Permission\Models\Role;

class RoleService
{
    public function __construct(
        protected readonly RoleRepositoryInterface $repo,
    ) {}

    public function paginate(int $perPage = 15, ?string $search = null): LengthAwarePaginator
    {
        return $this->repo->paginate($perPage, $search);
    }

    public function find(int $id): ?Role
    {
        return $this->repo->find($id);
    }

    public function createRole(array $data): Role
    {
        $role = $this->repo->create($data);

        if (! empty($data['permissions'])) {
            $this->repo->syncPermissions($role, $data['permissions']);
        }

        return $role;
    }

    public function updateRole(int $id, array $data): Role
    {
        $role = $this->repo->update($id, $data);

        $this->repo->syncPermissions($role, $data['permissions'] ?? []);

        return $role;
    }

    public function deleteRole(int $id): bool
    {
        return $this->repo->delete($id);
    }

    public function getAll(): Collection
    {
        return $this->repo->all();
    }

    public function getAllPermissions(): Collection
    {
        return $this->repo->getAllPermissions();
    }
}
