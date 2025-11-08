<?php

namespace Modules\OurTeam\database\seeders;

use Faker\Factory as Faker;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Modules\OurTeam\app\Models\OurTeam;

class OurTeamDatabaseSeeder extends Seeder {
    /**
     * Run the database seeds.
     */
    public function run(): void {
        $faker = Faker::create();

        for ($i = 1; $i < 5; $i++) {
            $name = $faker->name;
            OurTeam::create([
                'name'             => $name,
                'slug'             => Str::slug($name, '-'),
                'email'            => $faker->unique()->safeEmail,
                'phone'            => $faker->phoneNumber,
                'designation'      => $faker->jobTitle,
                'sort_description' => $faker->paragraphs(2, true),
                'facebook'         => 'https://facebook.com/',
                'twitter'          => 'https://twitter.com/',
                'instagram'        => 'https://instagram.com/',
                'linkedin'         => 'https://linkedin.com/',
                'image'            => "uploads/custom-images/our_team_{$i}.webp",
            ]);
        }
    }
}
