<?php

namespace App\Repositories;

use App\Interfaces\UserRepositoryInterface;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class UserRepository implements UserRepositoryInterface
{
    private const SORTABLE = ['id', 'name', 'email', 'status', 'created_at'];

    public function all(): Collection
    {
        return User::with('roles')->get();
    }

    public function find(int $id): ?User
    {
        return User::with('roles')->find($id);
    }

    public function findByEmail(string $email): ?User
    {
        return User::where('email', $email)->first();
    }

    public function paginate(
        int $perPage = 15,
        ?string $search = null,
        array $filters = [],
        string $sortBy = 'created_at',
        string $sortDir = 'desc'
    ): LengthAwarePaginator {
        $sortBy = in_array($sortBy, self::SORTABLE) ? $sortBy : 'created_at';
        $sortDir = $sortDir === 'asc' ? 'asc' : 'desc';

        return User::with('roles')
            ->when($search, fn ($q) => $q
                ->where(fn ($sub) => $sub
                    ->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")))
            ->when($filters['role'] ?? null, fn ($q, $role) => $q->role($role))
            ->when($filters['status'] ?? null, fn ($q, $status) => $q->where('status', $status))
            ->orderBy($sortBy, $sortDir)
            ->paginate($perPage);
    }

    public function create(array $data): User
    {
        return User::create($data);
    }

    public function update(int $id, array $data): User
    {
        $user = User::findOrFail($id);
        $user->update($data);

        return $user->fresh(['roles']);
    }

    public function delete(int $id): bool
    {
        return User::destroy($id) > 0;
    }

    public function restore(int $id): bool
    {
        return (bool) User::withTrashed()->findOrFail($id)->restore();
    }
}
