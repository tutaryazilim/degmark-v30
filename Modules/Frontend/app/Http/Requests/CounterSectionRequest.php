<?php

namespace Modules\Frontend\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CounterSectionRequest extends FormRequest {
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array {
        return [
            'background_image'        => ['nullable', 'image', 'mimes:jpeg,jpg,png,gif,webp,svg', 'max:512'],

            'item_image_one'          => ['nullable', 'image', 'mimes:jpeg,jpg,png,gif,webp,svg', 'max:2048'],
            'item_one_title'          => ['required', 'string', 'max:255'],
            'item_one_sub_title'      => ['required', 'string', 'max:255'],
            'item_one_link'           => ['required', 'string', 'max:255'],

            'item_image_two'          => ['nullable', 'image', 'mimes:jpeg,jpg,png,gif,webp,svg', 'max:2048'],
            'item_two_title'          => ['required', 'string', 'max:255'],
            'item_two_sub_title'      => ['required', 'string', 'max:255'],
            'item_two_link'           => ['required', 'string', 'max:255'],

            'counter_one'             => ['nullable', 'string', 'max:255'],
            'counter_one_title'       => ['required', 'string', 'max:255'],
            'counter_one_sub_title'   => ['required', 'string', 'max:255'],

            'counter_two'             => ['nullable', 'string', 'max:255'],
            'counter_two_title'       => ['required', 'string', 'max:255'],
            'counter_two_sub_title'   => ['required', 'string', 'max:255'],

            'counter_three'           => ['nullable', 'string', 'max:255'],
            'counter_three_title'     => ['required', 'string', 'max:255'],
            'counter_three_sub_title' => ['required', 'string', 'max:255'],
        ];
    }

    public function messages(): array {
        return [
            'background_image.image'           => __('The background image must be an image.'),
            'background_image.max'             => __('The background image may not be greater than 2048 kilobytes.'),

            'item_image_one.nullable'          => __('Item one image must be a file.'),
            'item_image_one.image'             => __('Item one image must be an image.'),
            'item_image_one.max'               => __('Item one image may not be greater than 2048 kilobytes.'),
            'item_one_title.required'          => __('Item one title field is required.'),
            'item_one_title.string'            => __('Item one title must be a string.'),
            'item_one_title.max'               => __('Item one title may not be greater than 255 characters.'),
            'item_one_sub_title.required'      => __('The sub title is required'),
            'item_one_sub_title.string'        => __('The sub title must be a string'),
            'item_one_sub_title.max'           => __('The sub title must not be more than 255 characters'),
            'item_one_link.required'           => __('Item one link field is required.'),
            'item_one_link.string'             => __('Item one link must be a string.'),
            'item_one_link.max'                => __('Item one link may not be greater than 255 characters.'),

            'item_image_two.nullable'          => __('Item two image must be a file.'),
            'item_image_two.image'             => __('Item two image must be an image.'),
            'item_image_two.max'               => __('Item two image may not be greater than 2048 kilobytes.'),
            'item_two_title.required'          => __('Item two title field is required.'),
            'item_two_title.string'            => __('Item two title must be a string.'),
            'item_two_title.max'               => __('Item two title may not be greater than 255 characters.'),
            'item_two_sub_title.required'      => __('The sub title is required'),
            'item_two_sub_title.string'        => __('The sub title must be a string'),
            'item_two_sub_title.max'           => __('The sub title must not be more than 255 characters'),
            'item_two_link.required'           => __('Item two link field is required.'),
            'item_two_link.string'             => __('Item two link must be a string.'),
            'item_two_link.max'                => __('Item two link may not be greater than 255 characters.'),

            'counter_one_title.required'       => __('Item two title field is required.'),
            'counter_one_title.string'         => __('Item two title must be a string.'),
            'counter_one_title.max'            => __('Item two title may not be greater than 255 characters.'),
            'counter_one_sub_title.required'   => __('The sub title is required'),
            'counter_one_sub_title.string'     => __('The sub title must be a string'),
            'counter_one_sub_title.max'        => __('The sub title must not be more than 255 characters'),

            'counter_two_title.required'       => __('Item two title field is required.'),
            'counter_two_title.string'         => __('Item two title must be a string.'),
            'counter_two_title.max'            => __('Item two title may not be greater than 255 characters.'),
            'counter_two_sub_title.required'   => __('The sub title is required'),
            'counter_two_sub_title.string'     => __('The sub title must be a string'),
            'counter_two_sub_title.max'        => __('The sub title must not be more than 255 characters'),

            'counter_three_title.required'     => __('Item two title field is required.'),
            'counter_three_title.string'       => __('Item two title must be a string.'),
            'counter_three_title.max'          => __('Item two title may not be greater than 255 characters.'),
            'counter_three_sub_title.required' => __('The sub title is required'),
            'counter_three_sub_title.string'   => __('The sub title must be a string'),
            'counter_three_sub_title.max'      => __('The sub title must not be more than 255 characters'),

        ];
    }
}
