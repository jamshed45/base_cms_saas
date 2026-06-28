<?php

namespace App\Repositories;

use App\Interfaces\ProductRepositoryInterface;
use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class ProductRepository implements ProductRepositoryInterface
{
    private const SORTABLE = ['id', 'name', 'sku', 'price', 'stock', 'status', 'created_at'];

    public function all(): Collection
    {
        return Product::query()->get();
    }

    public function find(int $id): ?Product
    {
        return Product::find($id);
    }

    public function paginate(
        int $perPage = 15,
        ?string $search = null,
        array $filters = [],
        string $sortBy = 'created_at',
        string $sortDir = 'desc'
    ): LengthAwarePaginator {
        $sortBy  = in_array($sortBy, self::SORTABLE) ? $sortBy : 'created_at';
        $sortDir = $sortDir === 'asc' ? 'asc' : 'desc';

        return Product::query()
            ->when($search, fn ($q) => $q
                ->where(fn ($sub) => $sub
                    ->where('name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")))
            ->when($filters['status'] ?? null, fn ($q, $status) => $q->where('status', $status))
            ->when($filters['category'] ?? null, fn ($q, $cat) => $q->where('category', $cat))
            ->when($filters['featured'] ?? null, fn ($q) => $q->where('is_featured', true))
            ->orderBy($sortBy, $sortDir)
            ->paginate($perPage);
    }

    public function create(array $data): Product
    {
        return Product::create($data);
    }

    public function update(int $id, array $data): Product
    {
        $product = Product::findOrFail($id);
        $product->update($data);

        return $product->fresh();
    }

    public function delete(int $id): bool
    {
        return Product::destroy($id) > 0;
    }

    public function restore(int $id): bool
    {
        return (bool) Product::withTrashed()->findOrFail($id)->restore();
    }

    public function existsBySlug(string $slug, ?int $excludeId = null): bool
    {
        return Product::withTrashed()
            ->where('slug', $slug)
            ->when($excludeId, fn ($q) => $q->where('id', '!=', $excludeId))
            ->exists();
    }

    public function existsBySku(string $sku, ?int $excludeId = null): bool
    {
        return Product::withTrashed()
            ->where('sku', $sku)
            ->when($excludeId, fn ($q) => $q->where('id', '!=', $excludeId))
            ->exists();
    }
}
