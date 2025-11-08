<?php

namespace Modules\SocialLink\database\seeders;

use Illuminate\Database\Seeder;
use Modules\SocialLink\app\Models\SocialLink;

class SocialLinkDatabaseSeeder extends Seeder {
    /**
     * Run the database seeds.
     */
    public function run(): void {
        SocialLink::insert([
            ['title' => 'Facebook', 'link' => 'https://www.facebook.com', 'icon' => 'fab fa-facebook-square'],
            ['title' => 'LinkedIn', 'link' => 'https://linkedin.com', 'icon' => 'fab fa-linkedin'],
            ['title' => 'Twitter', 'link' => 'https://twitter.com', 'icon' => 'fab fa-twitter-square'],
            ['title' => 'Pinterest', 'link' => 'https://pinterest.com', 'icon' => 'fab fa-pinterest'],
        ]);
    }
}
