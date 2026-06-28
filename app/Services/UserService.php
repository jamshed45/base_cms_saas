<?php

namespace App\Services;

use App\Interfaces\UserRepositoryInterface;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class UserService
{
    public function __construct(
        protected readonly UserRepositoryInterface $repo,
    ) {}

    public function getUsers(): Collection
    {
        return $this->repo->all();
    }

    public function paginate(
        int $perPage = 15,
        ?string $search = null,
        array $filters = [],
        string $sortBy = 'created_at',
        string $sortDir = 'desc'
    ): LengthAwarePaginator {
        return $this->repo->paginate($perPage, $search, $filters, $sortBy, $sortDir);
    }

    public function findUser(int $id): ?User
    {
        return $this->repo->find($id);
    }

    public function findByEmail(string $email): ?User
    {
        return $this->repo->findByEmail($email);
    }

    public function createUser(array $data): User
    {
        // 'password' => 'hashed' cast on User model auto-hashes — do NOT pre-hash here
        $user = $this->repo->create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'status' => $data['status'] ?? 'active',
        ]);

        if (! empty($data['role'])) {
            $user->syncRoles($data['role']);
        }

        return $user;
    }

    public function updateUser(int $id, array $data): User
    {
        $payload = [
            'name' => $data['name'],
            'email' => $data['email'],
            'status' => $data['status'],
        ];

        // Only update password when explicitly provided
        if (! empty($data['password'])) {
            $payload['password'] = $data['password']; // model cast hashes it
        }

        $user = $this->repo->update($id, $payload);

        if (array_key_exists('role', $data)) {
            $user->syncRoles($data['role'] ? [$data['role']] : []);
        }

        return $user;
    }

    public function deleteUser(int $id): bool
    {
        return $this->repo->delete($id); // SoftDeletes: sets deleted_at
    }

    public function restoreUser(int $id): bool
    {
        return $this->repo->restore($id);
    }

    public function assignRole(int $id, string $role): User
    {
        $user = $this->repo->find($id);
        $user->syncRoles($role);

        return $user->fresh(['roles']);
    }
}
