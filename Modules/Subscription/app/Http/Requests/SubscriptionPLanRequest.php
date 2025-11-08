<?php

namespace Modules\Subscription\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class SubscriptionPLanRequest extends FormRequest {
    public function authorize(): bool {
        return Auth::guard('admin')->check() ? true : false;
    }

    public function rules(): array {
        $rules = [
            'plan_name'       => 'required|string|max:255',
            'plan_price'      => 'required|numeric',
            'serial'          => 'required|unique:table,column,except,id|numeric',
            'upload_products' => 'required|numeric',
            'status'          => 'nullable|numeric|in:1,0',
            'featured_product_limit'          => 'required|numeric',
            'feature_duration_days'          => 'required|numeric',

        ];
        if ($this->isMethod('put')) {
            $rules['serial'] = 'required|string|max:255|unique:subscription_plans,serial,' . $this->subscription_plan->id . ',id';
            $rules['icon'] = 'nullable|image|mimes:jpeg,jpg,png,gif,webp,svg|max:512';
        }
        if ($this->isMethod('post')) {
            $rules['serial'] = 'required|string|max:255|unique:subscription_plans,serial';
            $rules['icon'] = 'required|image|mimes:jpeg,jpg,png,gif,webp,svg|max:512';
        }

        return $rules;
    }

    public function messages(): array {
        return [
            'plan_name.required'              => __('Plan name is required.'),
            'plan_name.string'                => __('Plan name must be a string.'),
            'plan_name.max'                   => __('Plan name may not be greater than 255 characters.'),

            'plan_price.required'             => __('Plan price is required.'),
            'plan_price.numeric'              => __('Plan price must be a numeric value.'),

            'serial.required'                 => __('Serial is required.'),
            'serial.unique'                   => __('Serial must be unique.'),
            'serial.numeric'                  => __('Serial must be numeric.'),
            'serial.string'                   => __('Serial must be a string.'),
            'serial.max'                      => __('Serial may not be greater than 255 characters.'),

            'upload_products.required'        => __('Upload products is required.'),
            'upload_products.numeric'         => __('Upload products must be a numeric value.'),

            'status.required'                 => __('Status is required.'),
            'status.numeric'                  => __('Status must be numeric.'),
            'status.in'                       => __('Status must be either active (1) or inactive (0).'),

            'featured_product_limit.required' => __('Featured product limit is required when featured is enabled.'),
            'featured_product_limit.numeric'  => __('Featured product limit must be a numeric value.'),

            'feature_duration_days.required'  => __('Feature duration days is required when featured is enabled.'),
            'feature_duration_days.numeric'   => __('Feature duration days must be a numeric value.'),

            'icon.required'                   => __('Icon is required'),
            'icon.image'                      => __('The icon must be an image.'),
            'icon.max'                        => __('The icon may not be greater than 512 kilobytes.'),
        ];
    }
}
