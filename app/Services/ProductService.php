<?php

namespace App\Services;

use App\Interfaces\ProductRepositoryInterface;
use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Str;

class ProductService
{
    public function __construct(
        protected readonly ProductRepositoryInterface $repo,
    ) {}

    public function paginate(
        int $perPage = 15,
        ?string $search = null,
        array $filters = [],
        string $sortBy = 'created_at',
        string $sortDir = 'desc'
    ): LengthAwarePaginator {
        return $this->repo->paginate($perPage, $search, $filters, $sortBy, $sortDir);
    }

    public function find(int $id): ?Product
    {
        return $this->repo->find($id);
    }

    public function createProduct(array $data): Product
    {
        $data['slug'] = $this->resolveUniqueSlug($data['slug'] ?: $data['name']);

        return $this->repo->create($data);
    }

    public function updateProduct(int $id, array $data): Product
    {
        $data['slug'] = $this->resolveUniqueSlug($data['slug'] ?: $data['name'], $id);

        return $this->repo->update($id, $data);
    }

    public function deleteProduct(int $id): bool
    {
        return $this->repo->delete($id);
    }

    public function restoreProduct(int $id): bool
    {
        return $this->repo->restore($id);
    }

    private function resolveUniqueSlug(string $base, ?int $excludeId = null): string
    {
        $slug      = Str::slug($base);
        $candidate = $slug;
        $counter   = 1;

        while ($this->repo->existsBySlug($candidate, $excludeId)) {
            $candidate = "{$slug}-{$counter}";
            $counter++;
        }

        return $candidate;
    }
}
