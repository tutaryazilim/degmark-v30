<?php

namespace Modules\Testimonial\database\seeders;

use Faker\Factory as Faker;
use Illuminate\Database\Seeder;
use Modules\Testimonial\app\Models\Testimonial;

class TestimonialDatabaseSeeder extends Seeder {
    /**
     * Run the database seeds.
     */
    public function run(): void {
        $faker = Faker::create();

        for ($i = 1; $i < 7; $i++) {
            $data = new Testimonial();
            $data->image = "uploads/custom-images/client_{$i}.webp";
            $data->rating = 5;
            $data->name = $faker->name;
            $data->designation = $faker->jobTitle;
            $data->comment = $faker->paragraph(3);
            $data->status = true;
            $data->save();
        }
    }
}
