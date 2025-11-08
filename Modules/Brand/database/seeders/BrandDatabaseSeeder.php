<?php

namespace Modules\Brand\database\seeders;

use Faker\Factory as Faker;
use Illuminate\Database\Seeder;
use Modules\Brand\app\Models\Brand;

class BrandDatabaseSeeder extends Seeder {
    /**
     * Run the database seeds.
     */
    public function run(): void {
        $faker = Faker::create();

        for ($i = 1; $i < 6; $i++) {
            Brand::create([
                'name'  => $faker->company,
                'image' => "uploads/custom-images/brand-{$i}.webp",
                'url'   => 'https://websolutionus.com',
            ]);
        }
    }
}
