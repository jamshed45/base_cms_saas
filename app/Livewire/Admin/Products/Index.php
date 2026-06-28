<?php

namespace App\Livewire\Admin\Products;

use App\Services\ProductService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Attributes\On;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    #[Url(as: 'q')]
    public string $search = '';

    #[Url]
    public string $filterStatus = '';

    #[Url]
    public string $filterCategory = '';

    #[Url]
    public string $filterFeatured = '';

    #[Url]
    public string $sortBy = 'created_at';

    #[Url]
    public string $sortDir = 'desc';

    public int $perPage = 15;

    public bool $showDeleteModal = false;

    #[Locked]
    public ?int $deletingProductId = null;

    public string $deletingProductName = '';

    public string $successMessage = '';

    public function mount(): void
    {
        abort_unless(auth()->user()?->can('products.view'), 403);
    }

    public function updatedSearch(): void        { $this->resetPage(); }
    public function updatedFilterStatus(): void   { $this->resetPage(); }
    public function updatedFilterCategory(): void { $this->resetPage(); }
    public function updatedFilterFeatured(): void { $this->resetPage(); }
    public function updatedPerPage(): void        { $this->resetPage(); }

    public function sort(string $column): void
    {
        if ($this->sortBy === $column) {
            $this->sortDir = $this->sortDir === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy  = $column;
            $this->sortDir = 'asc';
        }
        $this->resetPage();
    }

    #[Computed]
    public function products(): LengthAwarePaginator
    {
        return app(ProductService::class)->paginate(
            perPage: $this->perPage,
            search: $this->search ?: null,
            filters: array_filter([
                'status'   => $this->filterStatus ?: null,
                'category' => $this->filterCategory ?: null,
                'featured' => $this->filterFeatured === '1' ? true : null,
            ]),
            sortBy: $this->sortBy,
            sortDir: $this->sortDir,
        );
    }

    public function openCreateForm(): void
    {
        abort_unless(auth()->user()?->can('products.create'), 403);
        $this->dispatch('open-product-form', productId: null);
    }

    public function openEditForm(int $productId): void
    {
        abort_unless(auth()->user()?->can('products.edit'), 403);
        $this->dispatch('open-product-form', productId: $productId);
    }

    public function confirmDelete(int $productId, string $name): void
    {
        abort_unless(auth()->user()?->can('products.delete'), 403);
        $this->deletingProductId   = $productId;
        $this->deletingProductName = $name;
        $this->showDeleteModal     = true;
    }

    public function deleteProduct(): void
    {
        abort_unless(auth()->user()?->can('products.delete'), 403);

        if ($this->deletingProductId) {
            app(ProductService::class)->deleteProduct($this->deletingProductId);
        }

        $this->deletingProductId   = null;
        $this->deletingProductName = '';
        $this->showDeleteModal     = false;
        $this->successMessage      = 'Product deleted successfully.';
        unset($this->products);
    }

    public function cancelDelete(): void
    {
        $this->deletingProductId   = null;
        $this->deletingProductName = '';
        $this->showDeleteModal     = false;
    }

    #[On('product-saved')]
    public function onProductSaved(string $message = ''): void
    {
        $this->successMessage = $message;
        unset($this->products);
    }

    public function dismissMessage(): void
    {
        $this->successMessage = '';
    }

    public function render(): \Illuminate\View\View
    {
        return view('livewire.admin.products.index')
            ->layout('layouts.app');
    }
}
