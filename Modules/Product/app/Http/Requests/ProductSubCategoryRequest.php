<?php

namespace Modules\Product\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ProductSubCategoryRequest extends FormRequest {
    public function authorize(): bool {
        return Auth::guard('admin')->check() ? true : false;
    }
    protected function prepareForValidation() {
        if ($this->has('name')) {
            $this->merge(['slug' => Str::slug($this->name)]);
        }
    }

    public function rules(): array {
        $rules = [
            'name'                => ['required', 'string', 'max:255'],
            'seo_title'           => ['nullable', 'string', 'max:70'],
            'seo_description'     => ['nullable', 'string', 'max:150'],
            'status'              => 'nullable',
        ];

        if ($this->isMethod('post')) {
            $rules['product_category_id']  = 'required|exists:product_categories,id';
            $rules['slug'] = 'required|string|max:255|unique:product_sub_categories,slug';
        }
        if ($this->isMethod('put')) {
            $rules['slug'] = "required|string|max:255|unique:product_sub_categories,slug,{$this->sub_category->id}";
        }

        return $rules;
    }

    public function messages(): array {
        return [
            'product_category_id.required' => __('The category is required.'),
            'product_category_id.exists'   => __('The selected category is invalid.'),

            'name.required'                => __('Name is required'),
            'name.string'                  => __('The Name must be a string.'),
            'name.max'                     => __('The Name may not be greater than 255 characters.'),

            'slug.required'                => __('Slug is required.'),
            'slug.string'                  => __('The slug must be a string.'),
            'slug.max'                     => __('The slug may not be greater than 255 characters.'),
            'slug.unique'                  => __('The slug has already been taken.'),

            'seo_title.max'                => __('SEO title may not be greater than 1000 characters.'),
            'seo_title.string'             => __('SEO title must be a string.'),

            'seo_description.max'          => __('SEO description may not be greater than 2000 characters.'),
            'seo_description.string'       => __('SEO description must be a string.'),
        ];
    }
}
