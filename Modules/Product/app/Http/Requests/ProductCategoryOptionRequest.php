<?php

namespace Modules\Product\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Modules\Product\app\Models\ProductCategoryOption;

class ProductCategoryOptionRequest extends FormRequest {
    public function authorize(): bool {
        return Auth::guard('admin')->check() ? true : false;
    }

    public function rules(): array {
        $rules = [
            'type'        => ['required', 'integer', 'in:' . implode(',', array_keys(ProductCategoryOption::getFileTypeOptions()))],
            'name'        => ['required', 'string', 'max:255'],
            'status' => 'nullable',
            'is_required' => 'nullable',
            'options.*'   => ['required', 'string', 'max:255'],
        ];

        if ($this->isMethod('post')) {
            $rules['product_category_id'] = 'required|exists:product_categories,id';
        }
        $this->merge(['required' => ($this->has('required')) ? 1 : 0]);

        return $rules;
    }

    public function messages(): array {
        return [
            'product_category_id.required' => __('The category is required.'),
            'product_category_id.exists'   => __('The selected category is invalid.'),

            'name.required'                => __('Name is required'),
            'name.string'                  => __('The Name must be a string.'),
            'name.max'                     => __('The Name may not be greater than 255 characters.'),
            'options.*.required'           => __('The Options is required'),
            'options.*.string'             => __('The Options must be a string.'),
            'options.*.max'                => __('The Options may not be greater than 255 characters.'),
        ];
    }
}
