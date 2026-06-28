<div class="flex h-full w-full flex-1 flex-col gap-6 p-6">

    {{-- Page Header --}}
    <div class="flex items-start justify-between">
        <div>
            <flux:heading size="xl" level="1">Products</flux:heading>
            <flux:text class="mt-1 text-zinc-500 dark:text-zinc-400">
                Manage your product catalog, pricing, and inventory.
            </flux:text>
        </div>
        @can('products.create')
        <flux:button wire:click="openCreateForm" variant="primary" icon="plus">
            New Product
        </flux:button>
        @endcan
    </div>

    {{-- Success message --}}
    @if ($successMessage)
    <div
        x-data="{ show: true }"
        x-show="show"
        x-init="setTimeout(() => { show = false; $wire.dismissMessage() }, 4000)"
        class="flex items-center gap-2 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800 dark:border-green-700 dark:bg-green-900/30 dark:text-green-300"
    >
        <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
        </svg>
        {{ $successMessage }}
    </div>
    @endif

    {{-- Filters --}}
    <div class="flex flex-wrap items-center gap-3">
        <flux:input
            wire:model.live.debounce.300ms="search"
            placeholder="Search name, SKU, description…"
            icon="magnifying-glass"
            class="w-full sm:max-w-xs"
        />

        <flux:select wire:model.live="filterStatus" class="sm:w-44">
            <flux:select.option value="">All Statuses</flux:select.option>
            <flux:select.option value="active">Active</flux:select.option>
            <flux:select.option value="inactive">Inactive</flux:select.option>
            <flux:select.option value="draft">Draft</flux:select.option>
        </flux:select>

        <flux:select wire:model.live="filterCategory" class="sm:w-52">
            <flux:select.option value="">All Categories</flux:select.option>
            <flux:select.option value="electronics">Electronics</flux:select.option>
            <flux:select.option value="clothing">Clothing</flux:select.option>
            <flux:select.option value="books">Books</flux:select.option>
            <flux:select.option value="food">Food & Beverages</flux:select.option>
            <flux:select.option value="sports">Sports & Outdoors</flux:select.option>
            <flux:select.option value="home_garden">Home & Garden</flux:select.option>
            <flux:select.option value="other">Other</flux:select.option>
        </flux:select>

        <flux:select wire:model.live="filterFeatured" class="sm:w-40">
            <flux:select.option value="">All Products</flux:select.option>
            <flux:select.option value="1">Featured Only</flux:select.option>
        </flux:select>

        <flux:select wire:model.live="perPage" class="sm:w-24">
            <flux:select.option value="15">15</flux:select.option>
            <flux:select.option value="25">25</flux:select.option>
            <flux:select.option value="50">50</flux:select.option>
        </flux:select>

        @if ($search || $filterStatus || $filterCategory || $filterFeatured)
        <flux:button
            wire:click="$set('search', ''); $set('filterStatus', ''); $set('filterCategory', ''); $set('filterFeatured', '')"
            variant="ghost"
            size="sm"
        >
            Clear filters
        </flux:button>
        @endif
    </div>

    {{-- Products Table --}}
    <div class="overflow-hidden rounded-xl border border-zinc-200 bg-white dark:border-zinc-700 dark:bg-zinc-900">
        <table class="min-w-full divide-y divide-zinc-200 dark:divide-zinc-700">
            <thead class="bg-zinc-50 dark:bg-zinc-800">
                <tr>
                    @php
                        $th = fn(string $col, string $label) =>
                            '<th class="px-4 py-3 text-left">'
                            . '<button wire:click="sort(\'' . $col . '\')" class="flex items-center gap-1 text-xs font-medium uppercase tracking-wider text-zinc-500 hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-white">'
                            . $label
                            . ($sortBy === $col
                                ? ($sortDir === 'asc' ? ' <span>↑</span>' : ' <span>↓</span>')
                                : ' <span class="opacity-30">↕</span>')
                            . '</button></th>';
                    @endphp
                    {!! $th('id', 'ID') !!}
                    {!! $th('name', 'Product') !!}
                    {!! $th('sku', 'SKU') !!}
                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-zinc-500 dark:text-zinc-400">Category</th>
                    {!! $th('price', 'Price') !!}
                    {!! $th('stock', 'Stock') !!}
                    {!! $th('status', 'Status') !!}
                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-zinc-500 dark:text-zinc-400">Featured</th>
                    <th class="px-4 py-3 text-right text-xs font-medium uppercase tracking-wider text-zinc-500 dark:text-zinc-400">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-200 bg-white dark:divide-zinc-700 dark:bg-zinc-900">
                @forelse ($this->products as $product)
                <tr class="transition-colors hover:bg-zinc-50 dark:hover:bg-zinc-800/50" wire:key="product-{{ $product->id }}">

                    <td class="px-4 py-3 text-sm text-zinc-500 dark:text-zinc-400">
                        {{ $product->id }}
                    </td>

                    <td class="px-4 py-3">
                        <div class="text-sm font-medium text-zinc-900 dark:text-white">
                            {{ $product->name }}
                        </div>
                        <div class="font-mono text-xs text-zinc-400">/{{ $product->slug }}</div>
                    </td>

                    <td class="px-4 py-3 font-mono text-sm text-zinc-500 dark:text-zinc-400">
                        {{ $product->sku ?? '—' }}
                    </td>

                    <td class="px-4 py-3">
                        @if ($product->category)
                        <flux:badge size="sm" color="blue">{{ $product->category->label() }}</flux:badge>
                        @else
                        <span class="text-xs text-zinc-400">—</span>
                        @endif
                    </td>

                    <td class="px-4 py-3 text-sm">
                        <div class="font-medium text-zinc-900 dark:text-white">
                            ${{ number_format((float) $product->price, 2) }}
                        </div>
                        @if ($product->compare_price)
                        <div class="text-xs text-zinc-400 line-through">
                            ${{ number_format((float) $product->compare_price, 2) }}
                        </div>
                        @endif
                    </td>

                    <td class="px-4 py-3 text-sm">
                        @php $stock = $product->stock; @endphp
                        <span class="{{ $stock === 0 ? 'font-semibold text-red-600 dark:text-red-400' : ($stock <= 5 ? 'font-semibold text-orange-600 dark:text-orange-400' : ($stock <= 20 ? 'text-yellow-600 dark:text-yellow-400' : 'text-zinc-700 dark:text-zinc-300')) }}">
                            {{ number_format($stock) }}
                            @if ($stock === 0)
                            <span class="ml-1 text-xs">(Out)</span>
                            @elseif ($stock <= 5)
                            <span class="ml-1 text-xs">(Low)</span>
                            @endif
                        </span>
                    </td>

                    <td class="px-4 py-3">
                        <flux:badge size="sm" :color="$product->status?->color() ?? 'zinc'">
                            {{ $product->status?->label() ?? 'Unknown' }}
                        </flux:badge>
                    </td>

                    <td class="px-4 py-3">
                        @if ($product->is_featured)
                        <flux:badge size="sm" color="amber">★ Featured</flux:badge>
                        @else
                        <span class="text-xs text-zinc-400">—</span>
                        @endif
                    </td>

                    <td class="px-4 py-3">
                        <div class="flex items-center justify-end gap-1">
                            @can('products.edit')
                            <flux:button
                                wire:click="openEditForm({{ $product->id }})"
                                size="sm"
                                variant="ghost"
                                icon="pencil"
                                title="Edit product"
                            />
                            @endcan

                            @can('products.delete')
                            <flux:button
                                wire:click="confirmDelete({{ $product->id }}, '{{ addslashes($product->name) }}')"
                                size="sm"
                                variant="ghost"
                                icon="trash"
                                class="text-red-500 hover:text-red-700"
                                title="Delete product"
                            />
                            @endcan
                        </div>
                    </td>

                </tr>
                @empty
                <tr>
                    <td colspan="9" class="px-6 py-16 text-center">
                        <div class="flex flex-col items-center gap-2">
                            <svg class="h-10 w-10 text-zinc-300 dark:text-zinc-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                            </svg>
                            <flux:text class="text-zinc-400">No products found.</flux:text>
                            @can('products.create')
                            <flux:button wire:click="openCreateForm" size="sm" variant="ghost" class="mt-1">
                                Add your first product
                            </flux:button>
                            @endcan
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if ($this->products->hasPages())
    <div>{{ $this->products->links() }}</div>
    @endif

    {{-- Delete Confirmation Modal --}}
    <flux:modal wire:model="showDeleteModal" class="max-w-sm">
        <div class="space-y-4">
            <div>
                <flux:heading size="lg">Delete Product</flux:heading>
                <flux:text class="mt-1 text-zinc-500 dark:text-zinc-400">
                    Are you sure you want to delete
                    <strong class="text-zinc-900 dark:text-white">{{ $deletingProductName }}</strong>?
                    The product will be soft-deleted and can be restored later.
                </flux:text>
            </div>
            <div class="flex justify-end gap-3">
                <flux:button wire:click="cancelDelete" variant="ghost">Cancel</flux:button>
                <flux:button wire:click="deleteProduct" variant="danger" wire:loading.attr="disabled">
                    <span wire:loading.remove wire:target="deleteProduct">Delete</span>
                    <span wire:loading wire:target="deleteProduct">Deleting…</span>
                </flux:button>
            </div>
        </div>
    </flux:modal>

    {{-- Embed Form component — listens for open-product-form event --}}
    <livewire:admin.products.form />

</div>
