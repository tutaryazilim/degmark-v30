<?php

namespace Modules\Frontend\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ChooseUsSectionRequest extends FormRequest {
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array {
        return [
            'title_one'        => ['required', 'string', 'max:255'],
            'title_two'        => ['required', 'string', 'max:255'],
            'background_image' => ['nullable', 'image', 'mimes:jpeg,jpg,png,gif,webp,svg', 'max:512'],

            'item_image_one'   => ['nullable', 'image', 'mimes:jpeg,jpg,png,gif,webp,svg', 'max:2048'],
            'item_one_title'   => ['required', 'string', 'max:255'],

            'item_image_two'   => ['nullable', 'image', 'mimes:jpeg,jpg,png,gif,webp,svg', 'max:2048'],
            'item_two_title'   => ['required', 'string', 'max:255'],

            'item_image_three' => ['nullable', 'image', 'mimes:jpeg,jpg,png,gif,webp,svg', 'max:2048'],
            'item_three_title' => ['required', 'string', 'max:255'],
        ];
    }

    public function messages(): array {
        return [
            'title_one.required'        => __('The title one field is required.'),
            'title_one.string'          => __('The title one must be a string.'),
            'title_one.max'             => __('The title one may not be greater than 255 characters.'),
            'title_two.required'        => __('The title two field is required.'),
            'title_two.string'          => __('The title two must be a string.'),
            'title_two.max'             => __('The title two may not be greater than 255 characters.'),

            'background_image.image'    => __('The background image must be an image.'),
            'background_image.max'      => __('The background image may not be greater than 2048 kilobytes.'),

            'item_image_one.nullable'   => __('Item one image must be a file.'),
            'item_image_one.image'      => __('Item one image must be an image.'),
            'item_image_one.max'        => __('Item one image may not be greater than 2048 kilobytes.'),
            'item_one_title.required'   => __('Item one title field is required.'),
            'item_one_title.string'     => __('Item one title must be a string.'),
            'item_one_title.max'        => __('Item one title may not be greater than 255 characters.'),

            'item_image_two.nullable'   => __('Item two image must be a file.'),
            'item_image_two.image'      => __('Item two image must be an image.'),
            'item_image_two.max'        => __('Item two image may not be greater than 2048 kilobytes.'),
            'item_two_title.required'   => __('Item two title field is required.'),
            'item_two_title.string'     => __('Item two title must be a string.'),
            'item_two_title.max'        => __('Item two title may not be greater than 255 characters.'),

            'item_image_three.nullable' => __('Item three image must be a file.'),
            'item_image_three.image'    => __('Item three image must be an image.'),
            'item_image_three.max'      => __('Item three image may not be greater than 2048 kilobytes.'),
            'item_three_title.required' => __('Item three title field is required.'),
            'item_three_title.string'   => __('Item three title must be a string.'),
            'item_three_title.max'      => __('Item three title may not be greater than 255 characters.'),

        ];
    }

}
