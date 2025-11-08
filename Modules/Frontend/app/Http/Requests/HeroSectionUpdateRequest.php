<?php

namespace Modules\Frontend\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class HeroSectionUpdateRequest extends FormRequest {
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array {
        return [
            'title'         => ['required', 'string', 'max:255'],
            'sub_title'     => ['required', 'string', 'max:255'],
            'total_sold'    => ['nullable', 'string', 'max:255'],
            'total_product' => ['nullable', 'string', 'max:255'],
            'total_user'    => ['nullable', 'string', 'max:255'],
            'image'         => ['nullable', 'image', 'mimes:jpeg,jpg,png,gif,webp,svg', 'max:512'],
        ];
    }

    public function messages(): array {
        return [
            'title.required'     => __('The title is required'),
            'title.string'       => __('The title must be a string'),
            'title.max'          => __('The title must not be more than 255 characters'),
            'sub_title.required' => __('The sub title is required'),
            'sub_title.string'   => __('The sub title must be a string'),
            'sub_title.max'      => __('The sub title must not be more than 255 characters'),

            'image.image'        => __('The image must be an image.'),
            'image.max'          => __('The image may not be greater than 2048 kilobytes.'),
        ];
    }

}
