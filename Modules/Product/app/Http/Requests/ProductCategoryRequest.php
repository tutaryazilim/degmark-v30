<?php

namespace Modules\Product\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Modules\Product\app\Models\ProductCategory;

class ProductCategoryRequest extends FormRequest {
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
            'name'                  => ['required', 'string', 'max:255'],
            'seo_title'             => ['nullable', 'string', 'max:70'],
            'seo_description'       => ['nullable', 'string', 'max:150'],
            'regular_content'       => ['nullable', 'string', 'max:1000'],
            'extend_content'        => ['nullable', 'string', 'max:1000'],
            'thumbnail_width'       => ['required', 'integer', 'min:1'],
            'thumbnail_height'      => ['required', 'integer', 'min:1'],
            'main_file_types'       => ['required', 'string'],
            'max_preview_file_size' => ['required', 'integer', 'min:1'],
            'file_type' => ['required', 'integer', 'in:' . implode(',', array_keys(ProductCategory::getFileTypeOptions()))],
            'status'                => 'nullable',
        ];

        if (is_subscription()) {
            $rules['fee_type'] = 'required|numeric|in:1,2';
            $rules['regular_buyer_fee'] = 'required|numeric|min:0';
            $rules['extended_buyer_fee'] = 'required|numeric|min:0';
        }
        if ($this->isMethod('post')) {
            $rules['slug'] = 'required|string|max:255|unique:product_categories,slug';
            $rules['image'] = 'required|image|mimes:jpeg,jpg,png,gif,webp,svg|max:2048';
        }
        if ($this->isMethod('put')) {
            $rules['slug'] = "required|string|max:255|unique:product_categories,slug,{$this->category->id}";
            $rules['image'] = 'nullable|image|mimes:jpeg,jpg,png,gif,webp,svg|max:2048';
        }

        if ($this->file_type != ProductCategory::FILE_TYPE_FILE_WITH_AUDIO_PREVIEW) {
            $rules['preview_image_width'] = ['required', 'integer', 'min:1'];
            $rules['preview_image_height'] = ['required', 'integer', 'min:1'];
        } else {
            $this->merge(['preview_image_width' => null, 'preview_image_height' => null]);
        }

        if ($this->file_type == ProductCategory::FILE_TYPE_FILE_WITH_IMAGE_PREVIEW) {
            $rules['maximum_screenshots'] = ['required', 'integer', 'min:1', 'max:100'];

        } else {
            $this->merge(['maximum_screenshots' => null]);
        }

        return $rules;
    }

    public function messages(): array {
        return [
            'name.required'                  => __('Name is required'),
            'name.string'                    => __('The Name must be a string.'),
            'name.max'                       => __('The Name may not be greater than 255 characters.'),
            'slug.required'                  => __('Slug is required.'),
            'slug.string'                    => __('The slug must be a string.'),
            'slug.max'                       => __('The slug may not be greater than 255 characters.'),
            'slug.unique'                    => __('The slug has already been taken.'),

            'image.required'                 => __('Image is required'),
            'image.image'                    => __('The image must be an image.'),
            'image.max'                      => __('The image may not be greater than 2048 kilobytes.'),

            'fee_type.required'              => __('The Fee type is required.'),
            'fee_type.numeric'               => __('The Fee type must be a number.'),
            'fee_type.in'                    => __('The fee type is invalid.'),

            'regular_buyer_fee.required'     => __('The Regular Buyer Fee is required.'),
            'regular_buyer_fee.numeric'      => __('The Regular Buyer Fee must be a number.'),
            'regular_buyer_fee.min'          => __('The Regular Buyer Fee must be at least 0.'),

            'extended_buyer_fee.required'    => __('The Extended Buyer Fee is required.'),
            'extended_buyer_fee.numeric'     => __('The Extended Buyer Fee must be a number.'),
            'extended_buyer_fee.min'         => __('The Extended Buyer Fee must be at least 0.'),

            'file_type.required'             => __('The File Type is required.'),
            'file_type.integer'              => __('The File Type must be an integer.'),
            'file_type.in'                   => __('The selected File Type is invalid.'),

            'thumbnail_width.required'       => __('The Thumbnail Width is required.'),
            'thumbnail_width.integer'        => __('The Thumbnail Width must be an integer.'),
            'thumbnail_width.min'            => __('The Thumbnail Width must be at least 1.'),

            'thumbnail_height.required'      => __('The Thumbnail Height is required.'),
            'thumbnail_height.integer'       => __('The Thumbnail Height must be an integer.'),
            'thumbnail_height.min'           => __('The Thumbnail Height must be at least 1.'),

            'main_file_types.required'       => __('The Main File Types field is required.'),
            'main_file_types.string'         => __('The Main File Types must be a string.'),

            'max_preview_file_size.required' => __('The Max Preview File Size is required.'),
            'max_preview_file_size.integer'  => __('The Max Preview File Size must be an integer.'),
            'max_preview_file_size.min'      => __('The Max Preview File Size must be at least 1.'),

            'seo_title.max'                  => __('SEO title may not be greater than 1000 characters.'),
            'seo_title.string'               => __('SEO title must be a string.'),
            'seo_description.max'            => __('SEO description may not be greater than 2000 characters.'),
            'seo_description.string'         => __('SEO description must be a string.'),

            'preview_image_width.required'   => __('The Preview Image Width is required.'),
            'preview_image_width.integer'    => __('The Preview Image Width must be an integer.'),
            'preview_image_width.min'        => __('The Preview Image Width must be at least 1.'),

            'preview_image_height.required'  => __('The Preview Image Height is required.'),
            'preview_image_height.integer'   => __('The Preview Image Height must be an integer.'),
            'preview_image_height.min'       => __('The Preview Image Height must be at least 1.'),

            'maximum_screenshots.required'   => __('The Maximum Screenshots field is required.'),
            'maximum_screenshots.integer'    => __('The Maximum Screenshots must be an integer.'),
            'maximum_screenshots.min'        => __('The Maximum Screenshots must be at least 1.'),
            'maximum_screenshots.max'        => __('The Maximum Screenshots may not be greater than 100.'),

            'regular_content.max'            => __('Regular License Buyer fee Content may not be greater than 1000 characters.'),
            'regular_content.string'         => __('Regular License Buyer fee Content must be a string.'),
            'extend_content.max'             => __('Extend License Buyer fee Content may not be greater than 1000 characters.'),
            'extend_content.string'          => __('Extend License Buyer fee Content must be a string.'),
        ];
    }
}
