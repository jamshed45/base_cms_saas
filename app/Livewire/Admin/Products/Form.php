<?php

namespace App\Livewire\Admin\Products;

use App\Enums\ProductCategoryEnum;
use App\Enums\ProductStatusEnum;
use App\Services\ProductService;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Attributes\On;
use Livewire\Component;

class Form extends Component
{
    public bool $showModal = false;

    #[Locked]
    public ?int $editingProductId = null;

    public string $name         = '';
    public string $slug         = '';
    public string $sku          = '';
    public string $description  = '';
    public string $price        = '';
    public string $comparePrice = '';
    public string $cost         = '';
    public string $stock        = '0';
    public string $category     = '';
    public string $status       = 'draft';
    public bool   $isFeatured   = false;
    public string $imageUrl     = '';

    #[On('open-product-form')]
    public function openForm(?int $productId = null): void
    {
        $this->resetForm();

        if ($productId) {
            $product = app(ProductService::class)->find($productId);

            if (! $product) {
                return;
            }

            $this->editingProductId = $productId;
            $this->name             = $product->name;
            $this->slug             = $product->slug;
            $this->sku              = $product->sku ?? '';
            $this->description      = $product->description ?? '';
            $this->price            = (string) $product->price;
            $this->comparePrice     = $product->compare_price !== null ? (string) $product->compare_price : '';
            $this->cost             = $product->cost !== null ? (string) $product->cost : '';
            $this->stock            = (string) $product->stock;
            $this->category         = $product->category instanceof ProductCategoryEnum
                ? $product->category->value
                : ($product->category ?? '');
            $this->status           = $product->status instanceof ProductStatusEnum
                ? $product->status->value
                : ($product->status ?? 'draft');
            $this->isFeatured       = (bool) $product->is_featured;
            $this->imageUrl         = $product->image_url ?? '';
        }

        $this->showModal = true;
    }

    // Auto-populate slug from name when creating a new product
    public function updatedName(): void
    {
        if (! $this->editingProductId) {
            $this->slug = Str::slug($this->name);
        }
    }

    public function save(): void
    {
        $this->validate($this->validationRules(), $this->validationMessages());

        $data = [
            'name'          => $this->name,
            'slug'          => $this->slug,
            'sku'           => $this->sku ?: null,
            'description'   => $this->description ?: null,
            'price'         => $this->price,
            'compare_price' => $this->comparePrice ?: null,
            'cost'          => $this->cost ?: null,
            'stock'         => (int) $this->stock,
            'category'      => $this->category,
            'status'        => $this->status,
            'is_featured'   => $this->isFeatured,
            'image_url'     => $this->imageUrl ?: null,
        ];

        if ($this->editingProductId) {
            abort_unless(auth()->user()?->can('products.edit'), 403);
            app(ProductService::class)->updateProduct($this->editingProductId, $data);
            $message = "Product \"{$this->name}\" updated successfully.";
        } else {
            abort_unless(auth()->user()?->can('products.create'), 403);
            app(ProductService::class)->createProduct($data);
            $message = "Product \"{$this->name}\" created successfully.";
        }

        $this->showModal = false;
        $this->resetForm();
        $this->dispatch('product-saved', message: $message);
    }

    public function closeModal(): void
    {
        $this->showModal = false;
        $this->resetForm();
    }

    #[Computed]
    public function categoryOptions(): array
    {
        return ProductCategoryEnum::options();
    }

    #[Computed]
    public function statusOptions(): array
    {
        return ProductStatusEnum::options();
    }

    private function validationRules(): array
    {
        $slugRule = $this->editingProductId
            ? Rule::unique('products', 'slug')->ignore($this->editingProductId)->withoutTrashed()
            : Rule::unique('products', 'slug')->withoutTrashed();

        $skuRule = $this->editingProductId
            ? Rule::unique('products', 'sku')->ignore($this->editingProductId)->withoutTrashed()
            : Rule::unique('products', 'sku')->withoutTrashed();

        return [
            'name'         => ['required', 'string', 'max:255'],
            'slug'         => ['required', 'string', 'max:255', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $slugRule],
            'sku'          => ['nullable', 'string', 'max:100', $skuRule],
            'description'  => ['nullable', 'string', 'max:5000'],
            'price'        => ['required', 'numeric', 'min:0', 'max:9999999.99'],
            'comparePrice' => ['nullable', 'numeric', 'min:0', 'gte:price'],
            'cost'         => ['nullable', 'numeric', 'min:0', 'max:9999999.99'],
            'stock'        => ['required', 'integer', 'min:0', 'max:999999'],
            'category'     => ['required', 'string', Rule::in(array_column(ProductCategoryEnum::cases(), 'value'))],
            'status'       => ['required', 'string', Rule::in(array_column(ProductStatusEnum::cases(), 'value'))],
            'isFeatured'   => ['boolean'],
            'imageUrl'     => ['nullable', 'url', 'max:500'],
        ];
    }

    private function validationMessages(): array
    {
        return [
            'name.required'        => 'The product name is required.',
            'name.max'             => 'The product name may not exceed 255 characters.',
            'slug.required'        => 'The URL slug is required.',
            'slug.regex'           => 'The slug may only contain lowercase letters, numbers, and hyphens.',
            'slug.unique'          => 'This slug is already taken by another product.',
            'sku.unique'           => 'This SKU is already in use by another product.',
            'sku.max'              => 'The SKU may not exceed 100 characters.',
            'description.max'      => 'The description may not exceed 5,000 characters.',
            'price.required'       => 'The selling price is required.',
            'price.numeric'        => 'The price must be a valid number.',
            'price.min'            => 'The price cannot be negative.',
            'comparePrice.numeric' => 'The compare price must be a valid number.',
            'comparePrice.gte'     => 'The compare price must be greater than or equal to the selling price.',
            'stock.required'       => 'Stock quantity is required.',
            'stock.integer'        => 'Stock must be a whole number.',
            'stock.min'            => 'Stock cannot be negative.',
            'category.required'    => 'Please select a product category.',
            'category.in'          => 'The selected category is invalid.',
            'status.required'      => 'Please select a product status.',
            'status.in'            => 'The selected status is invalid.',
            'imageUrl.url'         => 'The image URL must be a valid URL (e.g. https://example.com/image.jpg).',
        ];
    }

    protected function validationAttributes(): array
    {
        return [
            'comparePrice' => 'compare price',
            'isFeatured'   => 'featured flag',
            'imageUrl'     => 'image URL',
        ];
    }

    private function resetForm(): void
    {
        $this->editingProductId = null;
        $this->name             = '';
        $this->slug             = '';
        $this->sku              = '';
        $this->description      = '';
        $this->price            = '';
        $this->comparePrice     = '';
        $this->cost             = '';
        $this->stock            = '0';
        $this->category         = '';
        $this->status           = 'draft';
        $this->isFeatured       = false;
        $this->imageUrl         = '';
        $this->resetValidation();
    }

    public function render(): \Illuminate\View\View
    {
        return view('livewire.admin.products.form');
    }
}
