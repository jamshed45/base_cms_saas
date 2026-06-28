<?php

namespace App\Http\Requests\Admin\Product;

use App\Enums\ProductCategoryEnum;
use App\Enums\ProductStatusEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('products.edit');
    }

    public function rules(): array
    {
        return [
            'name'          => ['required', 'string', 'max:255'],
            'slug'          => [
                'required', 'string', 'max:255', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique('products', 'slug')->ignore($this->route('product'))->withoutTrashed(),
            ],
            'sku'           => ['nullable', 'string', 'max:100', Rule::unique('products', 'sku')->ignore($this->route('product'))->withoutTrashed()],
            'description'   => ['nullable', 'string', 'max:5000'],
            'price'         => ['required', 'numeric', 'min:0', 'max:9999999.99'],
            'compare_price' => ['nullable', 'numeric', 'min:0', 'gte:price'],
            'cost'          => ['nullable', 'numeric', 'min:0', 'max:9999999.99'],
            'stock'         => ['required', 'integer', 'min:0', 'max:999999'],
            'category'      => ['required', 'string', Rule::in(array_column(ProductCategoryEnum::cases(), 'value'))],
            'status'        => ['required', 'string', Rule::in(array_column(ProductStatusEnum::cases(), 'value'))],
            'is_featured'   => ['boolean'],
            'image_url'     => ['nullable', 'url', 'max:500'],
        ];
    }
}
