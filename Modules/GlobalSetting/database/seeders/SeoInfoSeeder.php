<?php

namespace Modules\GlobalSetting\database\seeders;

use Illuminate\Database\Seeder;
use Modules\GlobalSetting\app\Models\SeoSetting;

class SeoInfoSeeder extends Seeder {
    /**
     * Run the database seeds.
     */
    public function run(): void {
        $item1 = new SeoSetting();
        $item1->page_name = 'home_page';
        $item1->seo_title = 'Home || DegMark - Multi Vendor Digital Product Marketplace';
        $item1->seo_description = 'Home || DegMark - Multi Vendor Digital Product Marketplace';
        $item1->save();

        $item2 = new SeoSetting();
        $item2->page_name = 'about_page';
        $item2->seo_title = 'About Us || DegMark - Multi Vendor Digital Product Marketplace';
        $item2->seo_description = 'About Us || DegMark - Multi Vendor Digital Product Marketplace';
        $item2->save();

        $item2 = new SeoSetting();
        $item2->page_name = 'contact_page';
        $item2->seo_title = 'Contact Us || DegMark - Multi Vendor Digital Product Marketplace';
        $item2->seo_description = 'Contact Us || DegMark - Multi Vendor Digital Product Marketplace';
        $item2->save();

        $item2 = new SeoSetting();
        $item2->page_name = 'product_page';
        $item2->seo_title = 'Our Product || DegMark - Multi Vendor Digital Product Marketplace';
        $item2->seo_description = 'Our Product || DegMark - Multi Vendor Digital Product Marketplace';
        $item2->save();
        
        $item2 = new SeoSetting();
        $item2->page_name = 'blog_page';
        $item2->seo_title = 'Blog || DegMark - Multi Vendor Digital Product Marketplace';
        $item2->seo_description = 'Blog || DegMark - Multi Vendor Digital Product Marketplace';
        $item2->save();


        $item2 = new SeoSetting();
        $item2->page_name = 'cart_page';
        $item2->seo_title = 'Cart || DegMark - Multi Vendor Digital Product Marketplace';
        $item2->seo_description = 'Cart || DegMark - Multi Vendor Digital Product Marketplace';
        $item2->save();

        $item2 = new SeoSetting();
        $item2->page_name = 'checkout_page';
        $item2->seo_title = 'Checkout || DegMark - Multi Vendor Digital Product Marketplace';
        $item2->seo_description = 'Checkout || DegMark - Multi Vendor Digital Product Marketplace';
        $item2->save();

        $item2 = new SeoSetting();
        $item2->page_name = 'faq_page';
        $item2->seo_title = 'FAQs || DegMark - Multi Vendor Digital Product Marketplace';
        $item2->seo_description = 'FAQs || DegMark - Multi Vendor Digital Product Marketplace';
        $item2->save();

        $item2 = new SeoSetting();
        $item2->page_name = 'pricing_plan';
        $item2->seo_title = 'Pricing Plan || DegMark - Multi Vendor Digital Product Marketplace';
        $item2->seo_description = 'Pricing Plan || DegMark - Multi Vendor Digital Product Marketplace';
        $item2->save();
    }
}
