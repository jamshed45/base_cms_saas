<div>
    <flux:modal wire:model="showModal" class="w-full max-w-2xl">
        <div class="space-y-5">

            {{-- Modal Header --}}
            <div>
                <flux:heading size="lg">
                    {{ $editingProductId ? 'Edit Product' : 'Create Product' }}
                </flux:heading>
                <flux:text class="mt-1 text-zinc-500 dark:text-zinc-400">
                    {{ $editingProductId ? 'Update the product details below.' : 'Fill in the details to add a new product to your catalog.' }}
                </flux:text>
            </div>

            {{-- Name --}}
            <flux:field>
                <flux:label>Product Name <span class="text-red-500">*</span></flux:label>
                <flux:input
                    wire:model.live.debounce.400ms="name"
                    placeholder="e.g. iPhone 15 Pro Max"
                    autofocus
                />
                @error('name') <flux:error>{{ $message }}</flux:error> @enderror
            </flux:field>

            {{-- Slug --}}
            <flux:field>
                <flux:label>
                    URL Slug <span class="text-red-500">*</span>
                    @if (!$editingProductId)
                    <span class="ml-1 text-xs font-normal text-zinc-400">(auto-generated from name, editable)</span>
                    @endif
                </flux:label>
                <flux:input
                    wire:model="slug"
                    placeholder="product-url-slug"
                    prefix="/products/"
                />
                @error('slug') <flux:error>{{ $message }}</flux:error> @enderror
            </flux:field>

            {{-- SKU + Stock --}}
            <div class="grid grid-cols-2 gap-4">
                <flux:field>
                    <flux:label>SKU / Product Code</flux:label>
                    <flux:input
                        wire:model="sku"
                        placeholder="e.g. PROD-001"
                    />
                    @error('sku') <flux:error>{{ $message }}</flux:error> @enderror
                </flux:field>

                <flux:field>
                    <flux:label>Stock Quantity <span class="text-red-500">*</span></flux:label>
                    <flux:input
                        wire:model="stock"
                        type="number"
                        min="0"
                        step="1"
                        placeholder="0"
                    />
                    @error('stock') <flux:error>{{ $message }}</flux:error> @enderror
                </flux:field>
            </div>

            {{-- Pricing (3 columns) --}}
            <div class="grid grid-cols-3 gap-4">
                <flux:field>
                    <flux:label>Selling Price ($) <span class="text-red-500">*</span></flux:label>
                    <flux:input
                        wire:model="price"
                        type="number"
                        step="0.01"
                        min="0"
                        placeholder="0.00"
                    />
                    @error('price') <flux:error>{{ $message }}</flux:error> @enderror
                </flux:field>

                <flux:field>
                    <flux:label>
                        Compare Price ($)
                        <span class="block text-xs font-normal text-zinc-400">"Was" / original price</span>
                    </flux:label>
                    <flux:input
                        wire:model="comparePrice"
                        type="number"
                        step="0.01"
                        min="0"
                        placeholder="0.00"
                    />
                    @error('comparePrice') <flux:error>{{ $message }}</flux:error> @enderror
                </flux:field>

                <flux:field>
                    <flux:label>
                        Cost Price ($)
                        <span class="block text-xs font-normal text-zinc-400">Internal, not shown</span>
                    </flux:label>
                    <flux:input
                        wire:model="cost"
                        type="number"
                        step="0.01"
                        min="0"
                        placeholder="0.00"
                    />
                    @error('cost') <flux:error>{{ $message }}</flux:error> @enderror
                </flux:field>
            </div>

            {{-- Category + Status --}}
            <div class="grid grid-cols-2 gap-4">
                <flux:field>
                    <flux:label>Category <span class="text-red-500">*</span></flux:label>
                    <flux:select wire:model="category">
                        <flux:select.option value="" disabled>Select category…</flux:select.option>
                        @foreach ($this->categoryOptions as $option)
                        <flux:select.option value="{{ $option['value'] }}">{{ $option['label'] }}</flux:select.option>
                        @endforeach
                    </flux:select>
                    @error('category') <flux:error>{{ $message }}</flux:error> @enderror
                </flux:field>

                <flux:field>
                    <flux:label>Status <span class="text-red-500">*</span></flux:label>
                    <flux:select wire:model="status">
                        @foreach ($this->statusOptions as $option)
                        <flux:select.option value="{{ $option['value'] }}">{{ $option['label'] }}</flux:select.option>
                        @endforeach
                    </flux:select>
                    @error('status') <flux:error>{{ $message }}</flux:error> @enderror
                </flux:field>
            </div>

            {{-- Description --}}
            <flux:field>
                <flux:label>Description</flux:label>
                <textarea
                    wire:model="description"
                    rows="3"
                    placeholder="Describe the product…"
                    class="w-full rounded-lg border border-zinc-200 bg-white px-3 py-2 text-sm text-zinc-900 placeholder:text-zinc-400 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white dark:placeholder:text-zinc-500"
                ></textarea>
                @error('description') <flux:error>{{ $message }}</flux:error> @enderror
            </flux:field>

            {{-- Image URL + Featured --}}
            <div class="grid grid-cols-3 gap-4">
                <div class="col-span-2">
                    <flux:field>
                        <flux:label>Image URL</flux:label>
                        <flux:input
                            wire:model="imageUrl"
                            type="url"
                            placeholder="https://example.com/image.jpg"
                        />
                        @error('imageUrl') <flux:error>{{ $message }}</flux:error> @enderror
                    </flux:field>
                </div>

                <flux:field>
                    <flux:label>Options</flux:label>
                    <label class="mt-2 flex cursor-pointer items-center gap-2">
                        <input
                            type="checkbox"
                            wire:model="isFeatured"
                            class="h-4 w-4 rounded border-zinc-300 text-blue-600 focus:ring-blue-500 dark:border-zinc-600 dark:bg-zinc-800"
                        />
                        <span class="text-sm text-zinc-700 dark:text-zinc-300">Mark as Featured</span>
                    </label>
                    @error('isFeatured') <flux:error>{{ $message }}</flux:error> @enderror
                </flux:field>
            </div>

            {{-- Actions --}}
            <div class="flex justify-end gap-3 border-t border-zinc-200 pt-4 dark:border-zinc-700">
                <flux:button wire:click="closeModal" variant="ghost">Cancel</flux:button>
                <flux:button
                    wire:click="save"
                    variant="primary"
                    wire:loading.attr="disabled"
                >
                    <span wire:loading.remove wire:target="save">
                        {{ $editingProductId ? 'Update Product' : 'Create Product' }}
                    </span>
                    <span wire:loading wire:target="save">Saving…</span>
                </flux:button>
            </div>

        </div>
    </flux:modal>
</div>
