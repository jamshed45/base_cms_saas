<?php

namespace App\Interfaces;

use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface ProductRepositoryInterface
{
    public function all(): Collection;

    public function find(int $id): ?Product;

    public function paginate(
        int $perPage = 15,
        ?string $search = null,
        array $filters = [],
        string $sortBy = 'created_at',
        string $sortDir = 'desc'
    ): LengthAwarePaginator;

    public function create(array $data): Product;

    public function update(int $id, array $data): Product;

    public function delete(int $id): bool;

    public function restore(int $id): bool;

    public function existsBySlug(string $slug, ?int $excludeId = null): bool;

    public function existsBySku(string $sku, ?int $excludeId = null): bool;
}
