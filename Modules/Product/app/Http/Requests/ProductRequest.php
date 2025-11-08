<?php

namespace Modules\Product\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Modules\Product\app\Models\ProductCategory;

class ProductRequest extends FormRequest {
    public function authorize(): bool {
        return true;
    }
    protected function prepareForValidation() {
        if ($this->has('title')) {
            $this->merge(['slug' => Str::slug($this->title)]);
        }
    }

    public function rules(): array {
        $setting = cache()->get('setting');
        $max_tags = $setting->max_tags;
        $rules = [
            'tags'                   => ['required', 'string', 'max:2000', function ($attr, $value, $fail) use ($max_tags) {
                $tags = json_decode($value, true);
                if (!is_array($tags) || count($tags) > $max_tags) {
                    $fail(__('You can add a maximum of') . " {$max_tags}  " . __('tags.'));
                }
            }],
            'description'            => 'required',
            'version'                => ['nullable', 'regex:/^\d+\.\d+(\.\d+)*$/', 'max:100'],
            'demo_link'              => ['nullable', 'url'],
            'regular_license_price'  => ['required', 'numeric', 'min:' . $setting->minimum_price, 'max:' . $setting->maximum_price],
            'extended_license_price' => ['required', 'numeric', 'min:' . $setting->minimum_price, 'max:' . $setting->maximum_price],
            'message'                => ['nullable', 'string'],
            'is_trending'            => 'nullable',
            'is_best_selling'        => 'nullable',
            'is_featured'            => 'nullable',
            'is_featured_at'            => 'nullable',
            'status'                 => 'nullable',
        ];

        $uniqueTitle = 'unique:products,title';
        $uniqueSlug = 'unique:products,slug';

        if ($this->isMethod('put')) {
            $uniqueTitle .= ',' . $this->product;
            $uniqueSlug .= ',' . $this->product;

            $rules['thumbnail'] = 'nullable|string';
            $rules['main_file'] = 'nullable|string';
        }
        $rules['title'] = "required|string|max:255|{$uniqueTitle}";
        $rules['slug'] = "required|string|max:255|{$uniqueSlug}";

        if ($this->isMethod('post')) {
            $rules = array_merge($rules, [
                'product_category_id'     => 'required|exists:product_categories,slug',
                'product_sub_category_id' => 'required|exists:product_sub_categories,slug',
                'thumbnail'               => 'required|string',
                'main_file'               => 'required|string',
            ]);
        }

        $category = ProductCategory::where('slug', $this->product_category_id)->first('file_type');

        if ($category) {
            $fileRules = [
                ProductCategory::FILE_TYPE_FILE_WITH_IMAGE_PREVIEW => ['preview_image', 'screenshots'],
                ProductCategory::FILE_TYPE_FILE_WITH_VIDEO_PREVIEW => ['preview_image', 'preview_video'],
                ProductCategory::FILE_TYPE_FILE_WITH_AUDIO_PREVIEW => ['preview_audio'],
            ];

            foreach ($fileRules[$category->file_type] ?? [] as $field) {
                $isPutRequest = $this->isMethod('put');
                $fieldRules = $isPutRequest ? 'nullable|string' : 'required|string';
                $fieldArrayRules = $isPutRequest ? 'nullable|array' : 'required|array';
                $itemRules = $isPutRequest ? 'nullable|string' : 'required|string';

                if ($field === 'screenshots') {
                    $rules[$field] = $fieldArrayRules;
                    $rules["{$field}.*"] = $itemRules;
                } else {
                    $rules[$field] = $fieldRules;
                }
            }
        }

        return $rules;
    }

    public function messages(): array {
        return [
            'title.required'                   => __('The title is required.'),
            'title.string'                     => __('The title must be a string.'),
            'title.max'                        => __('The title may not be greater than 255 characters.'),
            'title.unique'                     => __('Title must be unique.'),

            'slug.required'                    => __('Slug is required.'),
            'slug.string'                      => __('The slug must be a string.'),
            'slug.max'                         => __('The slug may not be greater than 255 characters.'),
            'slug.unique'                      => __('The slug has already been taken.'),

            'product_category_id.required'     => __('The product category is required.'),
            'product_category_id.exists'       => __('The selected product category is invalid.'),

            'product_sub_category_id.required' => __('The product subcategory is required.'),
            'product_sub_category_id.exists'   => __('The selected product subcategory is invalid.'),

            'tags.required'                    => __('Tags are required.'),
            'tags.string'                      => __('Tags must be a string.'),
            'tags.max'                         => __('Tags may not be greater than 2000 characters.'),

            'description.required'             => __('Description is required.'),

            'version.regex'                    => __('The version format is invalid.'),
            'version.max'                      => __('The version may not be greater than 100 characters.'),

            'demo_link.url'                    => __('The demo link must be a valid URL.'),

            'regular_license_price.required'   => __('The regular license price is required.'),
            'regular_license_price.numeric'    => __('The regular license price must be a number.'),
            'regular_license_price.min'        => __('The regular license price must be at least :min.'),
            'regular_license_price.max'        => __('The regular license price may not be greater than :max.'),

            'extended_license_price.required'  => __('The extended license price is required.'),
            'extended_license_price.numeric'   => __('The extended license price must be a number.'),
            'extended_license_price.min'       => __('The extended license price must be at least :min.'),
            'extended_license_price.max'       => __('The extended license price may not be greater than :max.'),

            'message.string'                   => __('The message must be a string.'),

            'thumbnail.required'               => __('The thumbnail is required.'),
            'thumbnail.string'                 => __('The thumbnail must be a string.'),

            'main_file.required'               => __('The main file is required.'),
            'main_file.string'                 => __('The main file must be a string.'),

            'preview_image.required'           => __('The preview image is required.'),
            'preview_image.string'             => __('The preview image must be a string.'),

            'screenshots.required'             => __('Screenshots are required.'),
            'screenshots.array'                => __('Screenshots must be an array.'),
            'screenshots.*.required'           => __('Each screenshot is required.'),
            'screenshots.*.string'             => __('Each screenshot must be a valid string path.'),

            'preview_video.required'           => __('The preview video is required.'),
            'preview_video.string'             => __('The preview video must be a string.'),

            'preview_audio.required'           => __('The preview audio is required.'),
            'preview_audio.string'             => __('The preview audio must be a string.'),
        ];
    }
}
