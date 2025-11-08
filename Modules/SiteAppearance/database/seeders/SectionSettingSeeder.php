<?php

namespace Modules\SiteAppearance\database\seeders;

use Illuminate\Database\Seeder;
use Modules\SiteAppearance\app\Models\SectionSetting;

class SectionSettingSeeder extends Seeder {
    /**
     * Run the database seeds.
     */
    public function run(): void {
        SectionSetting::Create(
            [
                'intro_section'  => 1,
                'category_section'  => 1,
                'product_section'  => 1,
                'countdown_section'  => 1,
                'special_offer_section'  => 1,
                'recent_product_section'  => 1,
                'mobile_app_section'  => 1,
                'testimonial_section'  => 1,
                'blog_section'  => 1,
                'why_choose_us_section'  => 1,
                'our_partner_section'  => 1,
                'our_team_about_section'  => 1,
                'why_choose_us_about_section'  => 1,
                'testimonial_about_section'  => 1,
                'mobile_app_about_section'  => 1,
                'partner_about_section'  => 1,
                'blog_about_section'  => 1,
            ]
        );
    }
}
