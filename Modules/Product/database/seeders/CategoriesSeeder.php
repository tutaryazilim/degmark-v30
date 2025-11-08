<?php

namespace Modules\Product\database\seeders;

use Illuminate\Database\Seeder;
use Modules\Product\app\Models\ProductCategory;
use Modules\Product\app\Models\ProductCategoryOption;
use Modules\Product\app\Models\ProductSubCategory;

class CategoriesSeeder extends Seeder {
    /**
     * Run the database seeds.
     */
    public function run(): void {
        $categories = [
            [
                'name'                  => 'Audio',
                'image'                 => 'uploads/custom-images/category-audio.webp',
                'slug'                  => 'audio',
                'fee_type'              => 1,
                'regular_buyer_fee'     => 10,
                'extended_buyer_fee'    => 25,
                'regular_content'       => '<ul class="feature"><li>All time Future updates</li><li>Quality checked by DigMark</li><li>6 months support from author</li></ul>',
                'extend_content'        => '<ul class="feature"><li>All time Future updates</li><li>Quality checked by DigMark</li><li>12 months support from author</li></ul>',
                'file_type'             => 3,
                'main_file_types'       => 'zip,rar,mp3,wev',
                'max_preview_file_size' => 5242880,
                'subCategories'         => [
                    ['name' => 'Music', 'slug' => 'music'],
                    ['name' => 'Sound Effects', 'slug' => 'sound-effects'],
                ],
                'options'               => [
                    ['name' => 'High Resolution', 'type' => 1, 'options' => ["Yes", "No"], 'is_required' => 1],
                ],
            ],
            [
                'name'                  => 'Video',
                'image'                 => 'uploads/custom-images/category-video.webp',
                'slug'                  => 'video',
                'fee_type'              => 2,
                'regular_buyer_fee'     => 5,
                'extended_buyer_fee'    => 10,
                'regular_content'       => '<ul class="feature"><li>All time Future updates</li><li>Quality checked by DigMark</li><li>6 months support from author</li></ul>',
                'extend_content'        => '<ul class="feature"><li>All time Future updates</li><li>Quality checked by DigMark</li><li>12 months support from author</li></ul>',
                'file_type'             => 2,
                'main_file_types'       => 'zip,rar,mp4,webm',
                'max_preview_file_size' => 5242880,
                'subCategories'         => [
                    ['name' => 'Effects', 'slug' => 'effects'],
                    ['name' => 'Graphics', 'slug' => 'graphics'],
                ],
                'options'               => [
                    ['name' => 'High Resolution', 'type' => 1, 'options' => ["Yes", "No"], 'is_required' => 1],
                ],
            ],
            [
                'name'                  => 'PHP Script',
                'image'                 => 'uploads/custom-images/category-php-scripts.webp',
                'slug'                  => 'php-script',
                'fee_type'              => 2,
                'regular_buyer_fee'     => 10,
                'extended_buyer_fee'    => 15,
                'regular_content'       => '<ul class="\&quot;feature\&quot;"><li>All time Future updates</li><li>Quality checked by DigMark</li><li>6 months support from author</li></ul>',
                'extend_content'        => '<ul class="\&quot;feature\&quot;"><li>All time Future updates</li><li>Quality checked by DigMark</li><li>12 months support from author</li></ul>',
                'file_type'             => 1,
                'maximum_screenshots'   => 5,
                'main_file_types'       => 'zip,rar',
                'max_preview_file_size' => 5242880,
                'subCategories'         => [
                    ['name' => 'Laravel', 'slug' => 'laravel'],
                    ['name' => '.Net', 'slug' => 'dot-net'],
                    ['name' => 'Symfony', 'slug' => 'symfony'],
                ],
                'options'               => [
                    ['name' => 'High Resolution', 'type' => 1, 'options' => ["Yes", "No"], 'is_required' => 1],
                    ['name' => 'Compatible Browsers', 'type' => 2, 'options' => ["Firefox", "Chrome", "Safari", "Opera", "Edge"], 'is_required' => 1],
                    ['name' => 'Files Included', 'type' => 2, 'options' => ["HTML Files", "JavaScript", "CSS", "XML", "LESS", "Sass", "PSD", "PHP", "SQL"], 'is_required' => 1],
                    ['name' => 'Frameworks', 'type' => 2, 'options' => ["React", "Vue", "Angular", "Next JS", "Laravel", "Codeigniter", "Cake PHP", "Yii"], 'is_required' => 0],
                ],
            ],
            [
                'name'                  => 'HTML 5',
                'image'                 => 'uploads/custom-images/category-html.webp',
                'slug'                  => 'html-5',
                'fee_type'              => 2,
                'regular_buyer_fee'     => 5,
                'extended_buyer_fee'    => 10,
                'regular_content'       => '<ul class="\&quot;feature\&quot;"><li>All time Future updates</li><li>Quality checked by DigMark</li><li>6 months support from author</li></ul>',
                'extend_content'        => '<ul class="\&quot;feature\&quot;"><li>All time Future updates</li><li>Quality checked by DigMark</li><li>12 months support from author</li></ul>',
                'file_type'             => 1,
                'maximum_screenshots'   => 5,
                'main_file_types'       => 'zip,rar',
                'max_preview_file_size' => 5242880,
                'subCategories'         => [
                    ['name' => 'CSS3', 'slug' => 'css3'],
                    ['name' => 'JavaScript', 'slug' => 'javascript'],
                    ['name' => 'HTML5', 'slug' => 'html'],
                ],
                'options'               => [
                    ['name' => 'High Resolution', 'type' => 1, 'options' => ["Yes", "No"], 'is_required' => 1],
                    ['name' => 'Compatible Browsers', 'type' => 2, 'options' => ["Firefox", "Chrome", "Safari", "Opera", "Edge"], 'is_required' => 1],
                    ['name' => 'Files Included', 'type' => 2, 'options' => ["HTML Files", "JavaScript", "CSS", "Sass"], 'is_required' => 1],
                ],
            ],
            [
                'name'                  => 'AI Tools',
                'image'                 => 'uploads/custom-images/category-ai-tools.webp',
                'slug'                  => 'ai-tools',
                'fee_type'              => 2,
                'regular_buyer_fee'     => 20,
                'extended_buyer_fee'    => 40,
                'regular_content'       => '<ul class="feature"><li>All time Future updates</li><li>Quality checked by DigMark</li><li>6 months support from author</li></ul>',
                'extend_content'        => '<ul class="feature"><li>All time Future updates</li><li>Quality checked by DigMark</li><li>12 months support from author</li></ul>',
                'file_type'             => 2,
                'main_file_types'       => 'zip,rar',
                'max_preview_file_size' => 5242880,
                'subCategories'         => [
                    ['name' => 'Prompt Packs', 'slug' => 'prompt-packs'],
                    ['name' => 'Scripts & API', 'slug' => 'scripts-api'],
                ],
                'options'               => [
                    ['name' => 'OpenAI Compatible', 'type' => 1, 'options' => ["Yes", "No"], 'is_required' => 1],
                    ['name' => 'Documentation Included', 'type' => 1, 'options' => ["Yes", "No"], 'is_required' => 1],
                ],
            ],
            [
                'name'                  => 'Plugin',
                'image'                 => 'uploads/custom-images/category-plugin.webp',
                'slug'                  => 'plugin',
                'fee_type'              => 2,
                'regular_buyer_fee'     => 12,
                'extended_buyer_fee'    => 22,
                'regular_content'       => '<ul class="feature"><li>All time Future updates</li><li>Quality checked by DigMark</li><li>6 months support from author</li></ul>',
                'extend_content'        => '<ul class="feature"><li>All time Future updates</li><li>Quality checked by DigMark</li><li>12 months support from author</li></ul>',
                'file_type'             => 2,
                'main_file_types'       => 'zip,rar',
                'max_preview_file_size' => 5242880,
                'subCategories'         => [
                    ['name' => 'CMS Plugins', 'slug' => 'cms-plugins'],
                    ['name' => 'E-commerce Plugins', 'slug' => 'ecommerce-plugins'],
                ],
                'options'               => [
                    ['name' => 'Platform', 'type' => 2, 'options' => ["WordPress", "Shopify", "Magento", "Joomla"], 'is_required' => 1],
                    ['name' => 'Documentation', 'type' => 1, 'options' => ["Yes", "No"], 'is_required' => 1],
                ],
            ],
            [
                'name'                  => 'WP Themes',
                'image'                 => 'uploads/custom-images/category-wp-themes.webp',
                'slug'                  => 'wp-themes',
                'fee_type'              => 1,
                'regular_buyer_fee'     => 12,
                'extended_buyer_fee'    => 25,
                'regular_content'       => '<ul class="feature"><li>All time Future updates</li><li>Quality checked by DigMark</li><li>6 months support from author</li></ul>',
                'extend_content'        => '<ul class="feature"><li>All time Future updates</li><li>Quality checked by DigMark</li><li>12 months support from author</li></ul>',
                'file_type'             => 1,
                'maximum_screenshots'   => 5,
                'main_file_types'       => 'zip,rar',
                'max_preview_file_size' => 5242880,
                'subCategories'         => [
                    ['name' => 'Business Themes', 'slug' => 'business-themes'],
                    ['name' => 'Portfolio Themes', 'slug' => 'portfolio-themes'],
                ],
                'options'               => [
                    ['name' => 'Responsive', 'type' => 1, 'options' => ["Yes", "No"], 'is_required' => 1],
                    ['name' => 'Gutenberg Ready', 'type' => 1, 'options' => ["Yes", "No"], 'is_required' => 1],
                ],
            ],
        ];

        foreach ($categories as $categoryData) {
            $category = ProductCategory::create(
                collect($categoryData)->except(['subCategories', 'options'])->toArray()
            );

            foreach ($categoryData['subCategories'] as $subCategoryData) {
                ProductSubCategory::create(array_merge($subCategoryData, ['product_category_id' => $category->id]));
            }

            foreach ($categoryData['options'] as $optionData) {
                ProductCategoryOption::create([
                    'product_category_id' => $category->id,
                    'name'                => $optionData['name'],
                    'type'                => $optionData['type'],
                    'options'             => $optionData['options'],
                    'is_required'         => $optionData['is_required'],
                ]);
            }
        }
    }
}
