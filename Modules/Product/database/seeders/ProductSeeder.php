<?php

namespace Modules\Product\database\seeders;

use App\Models\User;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Modules\Product\app\Models\Product;
use Modules\Product\app\Models\ProductReview;

class ProductSeeder extends Seeder {
    /**
     * Run the database seeds.
     */

    public function run(): void {
        $faker = Faker::create();
        $products = [
            [
                'user_id'                 => 1,
                'product_category_id'     => 2,
                'product_sub_category_id' => 3,
                'title'                   => 'Livewire Crash Course - Full Video Guide',
                'options'                 => [
                    "High Resolution" => "Yes",
                ],
                'version'                 => '1.0.0',
                'demo_link'               => 'https://codecanyon.net/item/degmark-digital-products-buy-sell-marketplace-flutter-user-app/47632307',
                'tags'                    => '[{"value":"laravel"},
          {"value":"livewire"},
          {"value":"crash course"},
          {"value":"video tutorial"},
          {"value":"php"},
          {"value":"web development"},
          {"value":"full stack"}]',
                'preview_type'            => 'video',
                'status'                  => 4,
            ],
            [
                'user_id'                 => 1,
                'product_category_id'     => 2,
                'product_sub_category_id' => 4,
                'title'                   => 'Master Tailwind CSS - Responsive UI',
                'options'                 => [
                    "High Resolution" => "Yes",
                ],
                'version'                 => '2.1.0',
                'demo_link'               => 'https://codecanyon.net/item/degmark-digital-products-buy-sell-marketplace-flutter-user-app/47632307',
                'tags'                    => '[{"value":"tailwind"},
          {"value":"css"},
          {"value":"responsive design"},
          {"value":"frontend"},
          {"value":"video"},
          {"value":"ui components"},
          {"value":"web design"}]',
                'preview_type'            => 'video',
                'status'                  => 4,
            ],
            [
                'user_id'                 => 2,
                'product_category_id'     => 3,
                'product_sub_category_id' => 5,
                'title'                   => 'UniFood - Single Restaurant Food Ordering',
                'options'                 => [
                    "High Resolution"     => "Yes",
                    "Compatible Browsers" => ["Firefox", "Chrome", "Safari", "Opera", "Edge"],
                    "Files Included"      => ["HTML Files", "JavaScript", "CSS", "PHP", "SQL"],
                    "Frameworks"          => ["Laravel"],
                ],
                'version'                 => '1.0.0',
                'demo_link'               => 'https://codecanyon.net/item/fitnes-gym-management-system-laravel-script/55390433',
                'tags'                    => '[{"value":"food order"},{"value":"online food order"},{"value":"restaurant management"},{"value":"restaurant software"},{"value":"single vendor"},{"value":"restaurant order system"},{"value":"restaurant website"}]',

                'preview_type'            => 'image',
                'status'                  => 4,
            ],
            [
                'user_id'                 => 6,
                'product_category_id'     => 3,
                'product_sub_category_id' => 5,
                'title'                   => 'DocMent - SaaS Based Doctor Appointment',
                'options'                 => [
                    "High Resolution"     => "Yes",
                    "Compatible Browsers" => ["Firefox", "Chrome", "Safari", "Opera", "Edge"],
                    "Files Included"      => ["HTML Files", "JavaScript", "CSS", "PHP", "SQL"],
                    "Frameworks"          => ["Laravel"],
                ],
                'version'                 => '1.0.0',
                'demo_link'               => 'https://codecanyon.net/item/docment-saas-based-multi-doctor-appointment-system/33132125',
                'tags'                    => '[{"value":"appointment"},
                            {"value":"booking"},
                            {"value":"doctor"},
                            {"value":"doctor app"},
                            {"value":"doctor appointment"},
                            {"value":"doctor appointment booking"},
                            {"value":"doctor appointment system"},
                            {"value":"doctor booking"},
                            {"value":"doctor management"},
                            {"value":"doctors appointment"},
                            {"value":"doctors finder"},
                            {"value":"doctors list"},
                            {"value":"medical"},
                            {"value":"online consultation"},
                            {"value":"online doctor appointment"}]',

                'preview_type'            => 'image',
                'status'                  => 4,
            ],
            [
                'user_id'                 => 6,
                'product_category_id'     => 3,
                'product_sub_category_id' => 5,
                'title'                   => 'Listkhoj - Business Directory CMS',
                'options'                 => [
                    "High Resolution"     => "Yes",
                    "Compatible Browsers" => ["Firefox", "Chrome", "Safari", "Opera", "Edge"],
                    "Files Included"      => ["HTML Files", "JavaScript", "CSS", "PHP", "SQL"],
                    "Frameworks"          => ["Laravel"],
                ],
                'version'                 => '1.0.0',
                'demo_link'               => 'https://codecanyon.net/item/listkhoj-saas-based-business-directory-cms/33732642',
                'tags'                    => '[{"value":"business directory"},{"value":"business directory app"},{"value":"business directory cms"},{"value":"city directory"},{"value":"directory"},{"value":"listing"},{"value":"listing map"},{"value":"listing website"}]',

                'preview_type'            => 'image',
                'status'                  => 4,
            ],

            [
                'user_id'                 => 1,
                'product_category_id'     => 5,
                'product_sub_category_id' => 12,
                'title'                   => 'Aabcserv - Multivendor On-Demand Service',
                'options'                 => [
                    "OpenAI Compatible"      => "Yes",
                    "Documentation Included" => "Yes",
                ],
                'version'                 => '2.0.0',
                'demo_link'               => 'https://codecanyon.net/item/aabcserv-multivendor-ondemand-service-handyman-marketplace-platform/43067763',
                'tags'                    => '[{"value":"handyman service"},{"value":"handyman"},{"value":"ac repair"},{"value":"online service booking"},{"value":"service app"},{"value":"Service Marketplace Platform"},{"value":"plumber"}]',

                'preview_type'            => 'image',
                'status'                  => 4,
            ],
            [
                'user_id'                 => 1,
                'product_category_id'     => 6,
                'product_sub_category_id' => 13,
                'title'                   => 'Gift Course Addon',
                'options'                 => [
                    "Documentation" => "Yes",
                    "Platform"      => ["Laravel"],
                ],
                'version'                 => '1.0.0',
                'demo_link'               => 'https://codecanyon.net/item/skillgro-lms-gift-course-addon/57630841',
                'tags'                    => '[{"value":"bulk course purchase"},
  {"value":"course"},
  {"value":"course packages"},
  {"value":"course sales"},
  {"value":"course selling"},
  {"value":"discounted bundles"},
  {"value":"education"},
  {"value":"elearning"},
  {"value":"gift course"},
  {"value":"grouped courses"},
  {"value":"laravel lms"},
  {"value":"lms"},
  {"value":"LMS Addon"},
  {"value":"multiple courses"},
  {"value":"skillgro lms"}]',

                'preview_type'            => 'image',
                'status'                  => 4,
            ],
            [
                'user_id'                 => 4,
                'product_category_id'     => 3,
                'product_sub_category_id' => 5,
                'title'                   => 'TopCommerce - Multi Vendor eCommerce',
                'options'                 => [
                    "High Resolution"     => "Yes",
                    "Compatible Browsers" => ["Firefox", "Chrome", "Safari", "Opera", "Edge"],
                    "Files Included"      => ["HTML Files", "JavaScript", "CSS", "PHP", "SQL"],
                    "Frameworks"          => ["Laravel"],
                ],
                'version'                 => '1.2.0',
                'demo_link'               => 'https://codecanyon.net/item/topcommerce-laravel-multi-vendor-ecommerce-script/36231125',
                'tags'                    => '[{"value":"best ecommerce script"},{"value":"cart"},{"value":"ecommerce"},{"value":"ecommerce website"},{"value":"ecommerce script"},{"value":"multi vendor ecommerce"},{"value":"shop"},{"value":"online shop"},{"value":"product"},{"value":"store"}]',

                'preview_type'            => 'image',
                'status'                  => 4,
            ],
            [
                'user_id'                 => 1,
                'product_category_id'     => 1,
                'product_sub_category_id' => 1,
                'title'                   => 'Royalty-Free Music Bundle',
                'options'                 => [
                    "High Resolution" => "Yes",
                ],
                'version'                 => '1.0.0',
                'demo_link'               => 'https://codecanyon.net/item/degmark-digital-products-buy-sell-marketplace-flutter-user-app/47632307',
                'tags'                    => '[{"value":"audio"},
          {"value":"royalty free"},
          {"value":"music pack"},
          {"value":"inspirational"},
          {"value":"soundtrack"},
          {"value":"mp3"},
          {"value":"wav"},
          {"value":"background music"}]',
                'preview_type'            => 'audio',
                'status'                  => 4,
            ],
            [
                'user_id'                 => 1,
                'product_category_id'     => 1,
                'product_sub_category_id' => 2,
                'title'                   => 'Relaxing Ambient Sounds',
                'options'                 => [
                    "High Resolution" => "Yes",
                ],
                'version'                 => '1.0.0',
                'demo_link'               => 'https://codecanyon.net/item/degmark-digital-products-buy-sell-marketplace-flutter-user-app/47632307',
                'tags'                    => '[{"value":"ambient"},
          {"value":"meditation"},
          {"value":"relaxation"},
          {"value":"music"},
          {"value":"audio"},
          {"value":"calming sounds"},
          {"value":"mp3"}]',
                'preview_type'            => 'audio',
                'status'                  => 4,
            ],
            [
                'user_id'                 => 3,
                'product_category_id'     => 3,
                'product_sub_category_id' => 5,
                'title'                   => 'DirList - Business Directory and Listing',
                'options'                 => [
                    "High Resolution"     => "Yes",
                    "Compatible Browsers" => ["Firefox", "Chrome", "Safari", "Opera", "Edge"],
                    "Files Included"      => ["HTML Files", "JavaScript", "CSS", "PHP", "SQL"],
                    "Frameworks"          => ["Laravel"],
                ],
                'version'                 => '2.0.0',
                'demo_link'               => 'https://codecanyon.net/item/dirlist-complete-business-directory-and-listing-script-saas/34924459',
                'tags'                    => '[{"value":"business directory"},{"value":"business directory app"},{"value":"business directory cms"},{"value":"city directory"},{"value":"directory"},{"value":"listing"},{"value":"listing map"},{"value":"listing website"}]',

                'preview_type'            => 'image',
                'status'                  => 4,
            ],
            [
                'user_id'                 => 4,
                'product_category_id'     => 3,
                'product_sub_category_id' => 5,
                'title'                   => 'TopLand - Real Estate Agency Portal',
                'options'                 => [
                    "High Resolution"     => "Yes",
                    "Compatible Browsers" => ["Firefox", "Chrome", "Safari", "Opera", "Edge"],
                    "Files Included"      => ["HTML Files", "JavaScript", "CSS", "PHP", "SQL"],
                    "Frameworks"          => ["Laravel"],
                ],
                'version'                 => '4.0.0',
                'demo_link'               => 'https://codecanyon.net/item/topland-laravel-real-estate-agency-portal-with-saas/36467538',
                'tags'                    => '[{"value":"directory script"},{"value":"house for sale"},{"value":"map listings"},{"value":"property listing"},{"value":"property script"},{"value":"real estate"},{"value":"rental listings"},{"value":"rental listings"}]',

                'preview_type'            => 'image',
                'status'                  => 4,
            ],
            [
                'user_id'                 => 2,
                'product_category_id'     => 4,
                'product_sub_category_id' => 10,
                'title'                   => 'ProfileTop - Resume and Portfolio Builder',
                'options'                 => [
                    "High Resolution"     => "Yes",
                    "Compatible Browsers" => ["Firefox", "Chrome", "Safari", "Opera", "Edge"],
                    "Files Included"      => ["HTML Files", "JavaScript", "CSS", "Saas"],
                ],
                'version'                 => '4.0.0',
                'demo_link'               => 'https://codecanyon.net/item/profiletop-multiuser-vcard-resume-and-portfolio-builder-saas/35361264',
                'tags'                    => '[{"value":"business card"},{"value":"personal portfolio"},{"value":"personal vcard"},{"value":"portfolio"},{"value":"profile"},{"value":"profile builder"},{"value":"Profile Maker"},{"value":"resume builder"}]',

                'preview_type'            => 'image',
                'status'                  => 4,
            ],

            [
                'user_id'                 => 3,
                'product_category_id'     => 5,
                'product_sub_category_id' => 12,
                'title'                   => 'FindEstate - Real Estate Listing CMS',
                'options'                 => [
                    "OpenAI Compatible"      => "No",
                    "Documentation Included" => "Yes",
                ],
                'version'                 => '4.0.0',
                'demo_link'               => 'https://codecanyon.net/item/findestate-laravel-real-estate-listing-cms-with-saas/34794209',
                'tags'                    => '[{"value":"business directory"},{"value":"business directory app"},{"value":"business directory cms"},{"value":"city directory"},{"value":"directory"},{"value":"listing"},{"value":"listing map"},{"value":"listing website"}]',

                'preview_type'            => 'image',
                'status'                  => 4,
            ],
            [
                'user_id'                 => 6,
                'product_category_id'     => 7,
                'product_sub_category_id' => 15,
                'title'                   => 'LawMent - Lawyer Appointment System',
                'options'                 => [
                    "Responsive"      => "Yes",
                    "Gutenberg Ready" => "Yes",
                ],
                'version'                 => '2.2.0',
                'demo_link'               => 'https://codecanyon.net/item/lawment-saas-based-multi-lawyer-appointment-system/34062613',
                'tags'                    => '[{"value":"advocate"},
  {"value":"appointment"},
  {"value":"attorney"},
  {"value":"case management"},
  {"value":"court"},
  {"value":"crime"},
  {"value":"criminal law"},
  {"value":"education law"},
  {"value":"family law"},
  {"value":"justice"},
  {"value":"law"},
  {"value":"lawyer"},
  {"value":"lawyer appointment"},
  {"value":"legal"}]',

                'preview_type'            => 'image',
                'status'                  => 4,
            ],
            [
                'user_id'                 => 1,
                'product_category_id'     => 4,
                'product_sub_category_id' => 10,
                'title'                   => 'ServiceTop - Professional Service Selling',
                'options'                 => [
                    "High Resolution"     => "Yes",
                    "Compatible Browsers" => ["Firefox", "Chrome", "Safari", "Opera", "Edge"],
                    "Files Included"      => ["HTML Files", "JavaScript", "CSS", "Saas"],
                ],
                'version'                 => '3.1.0',
                'demo_link'               => 'https://codecanyon.net/item/servicetop-professional-service-selling-marketplace/33853836',
                'tags'                    => '[{"value":"booking system"},
  {"value":"cleaning service"},
  {"value":"customer"},
  {"value":"electrician"},
  {"value":"freelancer"},
  {"value":"handyman"},
  {"value":"hire"},
  {"value":"home service finder"},
  {"value":"marketplace"},
  {"value":"plumbers"},
  {"value":"professionals"},
  {"value":"schedule service"},
  {"value":"service listing"},
  {"value":"service provider"},
  {"value":"service seller"}]',

                'preview_type'            => 'image',
                'status'                  => 4,
            ],
            [
                'user_id'                 => 1,
                'product_category_id'     => 6,
                'product_sub_category_id' => 13,
                'title'                   => 'SkillGro LMS - Course Bundle Addon',
                'options'                 => [
                    "Documentation" => "Yes",
                    "Platform"      => ["Laravel"],
                ],
                'version'                 => '1.0.0',
                'demo_link'               => 'https://codecanyon.net/item/skillgro-lms-course-bundle-addon/57044494',
                'tags'                    => '[{"value":"bulk course purchase"},
  {"value":"course"},
  {"value":"course bundle"},
  {"value":"course packages"},
  {"value":"course sales"},
  {"value":"course selling"},
  {"value":"discounted bundles"},
  {"value":"education"},
  {"value":"elearning"},
  {"value":"grouped courses"},
  {"value":"laravel lms"},
  {"value":"lms"},
  {"value":"LMS Addon"},
  {"value":"multiple courses"},
  {"value":"skillgro lms"}]',

                'preview_type'            => 'image',
                'status'                  => 4,
            ],
            [
                'user_id'                 => 6,
                'product_category_id'     => 3,
                'product_sub_category_id' => 5,
                'title'                   => 'Frisk - Multipurpose Laravel CMS',
                'options'                 => [
                    "High Resolution"     => "Yes",
                    "Compatible Browsers" => ["Firefox", "Chrome", "Safari", "Opera", "Edge"],
                    "Files Included"      => ["HTML Files", "JavaScript", "CSS", "PHP", "SQL"],
                    "Frameworks"          => ["Laravel"],
                ],
                'version'                 => '1.0.0',
                'demo_link'               => 'https://codecanyon.net/item/frisk-multipurpose-laravel-cms-for-business-portfolio-creative-agencies/57319760',
                'tags'                    => '[{"value":"agency"},{"value":"agency cms"},{"value":"business"},{"value":"business cms"},{"value":"business website"},{"value":"company"},{"value":"company cms"}]',

                'preview_type'            => 'image',
                'status'                  => 4,
            ],
            [
                'user_id'                 => 1,
                'product_category_id'     => 3,
                'product_sub_category_id' => 5,
                'title'                   => 'SkillGro - Learning Management System',
                'options'                 => [
                    "High Resolution"     => "Yes",
                    "Compatible Browsers" => ["Firefox", "Chrome", "Safari", "Opera", "Edge"],
                    "Files Included"      => ["HTML Files", "JavaScript", "CSS", "PHP", "SQL"],
                    "Frameworks"          => ["Laravel"],
                ],
                'version'                 => '1.0.0',
                'demo_link'               => 'https://codecanyon.net/item/skillgro-course-learning-management-system-laravel-script-lms/53608520',
                'tags'                    => '[{"value":"academy"},{"value":"course"},{"value":"education"},{"value":"elearning"},{"value":"institute"},{"value":"laravel lms"},{"value":"teaching"},{"value":"tutorial"}]',

                'preview_type'            => 'image',
                'status'                  => 4,
            ],
            [
                'user_id'                 => 2,
                'product_category_id'     => 7,
                'product_sub_category_id' => 15,
                'title'                   => 'Fitnes - Gym Management System',
                'options'                 => [
                    "Responsive"      => "Yes",
                    "Gutenberg Ready" => "Yes",
                ],
                'version'                 => '1.0.0',
                'demo_link'               => 'https://codecanyon.net/item/fitnes-gym-management-system-laravel-script/55390433',
                'tags'                    => '[{"value":"fitness"},{"value":"gym management"},{"value":"gym solution"},{"value":"physical center"},{"value":"workout tracking"},{"value":"yoga"},{"value":"personal trainer"}]',

                'preview_type'            => 'image',
                'status'                  => 4,

            ],

        ];
        $key_features = "You can make a package Free or Premium. In this software, users can do free registration, buy or enroll package and add their own portfolio. They will also have advanced QR code builder to build customized QR Code. Admin or the website owner can earn money easily creating packages for the users.</p><p>This system was made using the popular Laravel php framework. Strong security was maintained during the development and there is no sql injection, xss attack, csrf attack possible.</p>
<h3 id=\"item-description__key-features\">Key Features</h3>\r\n<ul>\r\n<li><strong>Powered by Laravel 12</strong>&nbsp;&ndash; A modern and robust PHP framework</li>\r\n<li><strong>Frontend powered by Bootstrap 5</strong>&nbsp;&ndash; Clean, responsive, and user-friendly design</li>\r\n<li><strong>Intuitive and well-structured code</strong>&nbsp;&ndash; Easy to navigate and customize</li>\r\n<li><strong>Fully responsive and eye-catching UI</strong>&nbsp;&ndash; Seamlessly adapts to all devices</li>\r\n<li><strong>Advanced security</strong>&nbsp;&ndash; Protects against SQL injection, XSS, and CSRF attacks</li>\r\n<li><strong>Multiple homepage layouts</strong>&nbsp;&ndash; Choose from various pre-built designs</li>\r\n<li><strong>Comprehensive service management</strong>&nbsp;&ndash; Easily create and manage service offerings</li>\r\n<li><strong>Portfolio management</strong>&nbsp;&ndash; Showcase projects with a sleek portfolio system</li>\r\n<li><strong>E-commerce functionality</strong>&nbsp;&ndash; Full product management with shopping cart support</li>\r\n<li><strong>Product Sales</strong>&nbsp;&ndash; Sell both digital and physical products.</li>\r\n<li><strong>Instant Buy Now feature</strong>&nbsp;&ndash; Users can purchase directly or add products to their cart</li>\r\n<li><strong>Team management module</strong>&nbsp;&ndash; Organize and display team members effortlessly</li>\r\n<li><strong>Built-in customer support system</strong>&nbsp;&ndash; Engage with users efficiently</li>\r\n<li><strong>Multiple payment gateways</strong>&nbsp;&ndash; Seamless transactions with various providers</li>\r\n<li><strong>Dedicated dashboards</strong>&nbsp;&ndash; Separate panels for Admins and Users</li>\r\n<li><strong>Coupon and discount module</strong>&nbsp;&ndash; Attract customers with promotional offers</li>\r\n<li><strong>RTL (Right-to-Left) support</strong>&nbsp;&ndash; Fully compatible with Arabic and other RTL languages</li>\r\n<li><strong>Multi-language support</strong>&nbsp;&ndash; Easily switch between different languages</li>\r\n<li><strong>Automatic script update</strong>&nbsp;&ndash; Stay up-to-date with hassle-free version updates</li>\r\n</ul>\r\n";


        $totalProducts = count($products);
        // Pick unique random indexes
        $featuredIndexes = collect(range(0, $totalProducts - 1))->shuffle()->take(8)->toArray();
        $isTrendingIndexes = collect(range(0, $totalProducts - 1))->shuffle()->take(18)->toArray();
        $isBestSellingIndexes = collect(range(0, $totalProducts - 1))->shuffle()->take(18)->toArray();

        foreach ($products as $key => $product) {
            $isFeatured = in_array($key, $featuredIndexes);
            $isTrending = in_array($key, $isTrendingIndexes);
            $isBestSelling = in_array($key, $isBestSellingIndexes);

            $index = ++$key;
            $regular_price = $faker->numberBetween(15, 59);
            $extended_price = $regular_price + $faker->numberBetween(60, 120);
            $preview_type = $product['preview_type'];

            $screenshots = null;
            if ($preview_type == 'image') {
                $images = [
                    "products/product-{$faker->numberBetween(1, 20)}.webp",
                    "products/product-{$faker->numberBetween(1, 20)}.webp",
                    "products/product-{$faker->numberBetween(1, 20)}.webp",
                    "products/product-{$faker->numberBetween(1, 20)}.webp",
                ];
                $screenshots = array_unique($images);
            }

            $item = Product::create([
                'user_id'                 => $product['user_id'],
                'product_category_id'     => $product['product_category_id'],
                'product_sub_category_id' => $product['product_sub_category_id'],
                'title'                   => $product['title'],
                'slug'                    => Str::slug($product['title']),
                'description'             => "<p>{$product['title']}. {$key_features}",
                'options'                 => $product['options'],
                'version'                 => $product['version'],
                'demo_link'               => $product['demo_link'],
                'tags'                    => $product['tags'],

                'thumbnail'               => "products/product-{$index}.webp",
                'preview_type'            => $product['preview_type'],
                'preview_image'           => $preview_type != 'audio' ? "products/product-{$faker->numberBetween(1, 20)}.webp" : null,
                'preview_video'           => $preview_type == 'video' ? "products/video.mp4" : null,
                'preview_audio'           => $preview_type == 'audio' ? "products/audio.mp3" : null,
                'screenshots'             => $screenshots,

                'main_file'               => 'products/main_files.zip',
                'regular_price'           => $regular_price,
                'extended_price'          => $extended_price,
                'is_trending'             => $isTrending,
                'is_best_selling'         => $isBestSelling,
                'is_on_discount'          => $faker->boolean,
                'was_approved'            => true,
                'status'                  => $product['status'],
                'last_update_at'          => $faker->dateTimeBetween('now', '+1 year'),
                'price_updated_at'        => $faker->dateTimeBetween('now', '+1 year'),

                'is_featured'             => $isFeatured,
                'is_featured_at'          => $isFeatured ? $faker->dateTimeBetween('now', '+1 month') : null,
            ]);

            $random_rating = $faker->numberBetween(2,  6);

            for ($i=2; $i <= $random_rating; $i++) { 
                ProductReview::create([
                    'product_id' => $item->id,
                    'user_id'    => $i,
                    'admin_id'   => 0,
                    'review'     => $faker->paragraph,
                    'rating'     => 5,
                    'status'     => $faker->boolean,
                ]);
            }
        }

        //favourite product seeders added
        $products = Product::inRandomOrder()->take(8)->pluck('id');
        $user = User::where('email','user@gmail.com')->first();
        $user->favoriteProducts()->attach($products);
    }
}
