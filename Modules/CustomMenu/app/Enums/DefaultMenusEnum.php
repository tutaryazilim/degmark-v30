<?php

namespace Modules\CustomMenu\app\Enums;

use Illuminate\Support\Collection;

enum DefaultMenusEnum: string {
    public static function getAll(): Collection {
        $setting = $setting = cache()->get('setting');

        $all_default_menus = [
            (object) ['name' => __('Home'), 'url' => '/'],
            (object) ['name' => __('About'), 'url' => '/about'],
            (object) ['name' => __('Contact'), 'url' => '/contact'],
            (object) ['name' => __('Products'), 'url' => '/products'],
            (object) ['name' => __('Blog'), 'url' => '/blogs'],
            (object) ['name' => __('FAQ'), 'url' => '/faq'],
            (object) ['name' => __('Privacy Policy'), 'url' => '/privacy-policy'],
            (object) ['name' => __('Terms and Conditions'), 'url' => '/terms-conditions'],
        ];
        if(is_subscription()){
            $all_default_menus[] = (object) ['name' => __('Pricing Plan'), 'url' => '/pricing-plan'];
        }
        foreach (customPages() as $page) {
            if(in_array($page->slug,['privacy-policy','terms-conditions'])){
                continue;
            }
            $all_default_menus[] = (object) ['name' => $page->title, 'url' => "/page/{$page->slug}"];
        }

        // Sort the array by the 'name' property
        usort($all_default_menus, function ($a, $b) {
            return strcmp($a->name, $b->name);
        });

        // Convert the sorted array to a collection
        return collect($all_default_menus);
    }
}
