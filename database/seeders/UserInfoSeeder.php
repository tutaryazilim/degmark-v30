<?php

namespace Database\Seeders;

use App\Models\User;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserInfoSeeder extends Seeder {
    /**
     * Run the database seeds.
     */
    public function run(): void {
        $faker = Faker::create();

        $users = [
            [
                'name'         => 'Admin',
                'email'        => 'admin@gmail.com',
                'is_author'    => true,
                'kyc_verify'   => true,
                'gender'       => 'male',
                'designation'  => 'Frontend developer',
                'agree_policy' => true,
                'is_admin'     => true,
                'address'      => '742 Evergreen Terrace',
            ],
            [
                'name'         => 'Curtis Campher',
                'email'        => 'user@gmail.com',
                'gender'       => 'male',
                'is_author'    => true,
                'kyc_verify'   => true,
                'designation'  => 'Graphics Designer',
                'agree_policy' => true,
                'is_admin'     => false,
                'address'      => '742 Evergreen Terrace',
            ],

            [
                'name'         => 'Fatima Noor',
                'email'        => 'fatima.noor@example.com',
                'gender'       => 'female',
                'is_author'    => true,
                'kyc_verify'   => true,
                'designation'  => 'App Developer',
                'agree_policy' => true,
                'is_admin'     => false,
                'address'      => '23-B Model Town',
            ],
            [
                'name'         => 'John Doe',
                'email'        => 'johndoe@gmail.com',
                'gender'       => 'male',
                'is_author'    => true,
                'kyc_verify'   => true,
                'designation'  => 'Digital Marketer',
                'agree_policy' => true,
                'is_admin'     => false,
                'address'      => '1600 Pennsylvania Ave NW',
            ],
            [
                'name'         => 'Liam Smith',
                'email'        => 'liam.smith@example.com',
                'gender'       => 'male',
                'is_author'    => true,
                'kyc_verify'   => true,
                'designation'  => 'Frontend designer',
                'agree_policy' => true,
                'is_admin'     => false,
                'address'      => '5 George Street',
            ],
            [
                'name'         => 'Towfik Hasan',
                'email'        => 'tufikhasan05@gmail.com',
                'gender'       => 'Male',
                'is_author'    => true,
                'kyc_verify'   => true,
                'designation'  => 'Web Developer',
                'agree_policy' => true,
                'is_admin'     => false,
                'address'      => '23-B Model Town',
            ],
        ];

        $about_me = "<p>UI, UX, Frontend Development, Backend Development and much more...</p>
                <p>PHP, HTML5, CSS3, jQuery, Web Design, UI - UX Design.</p>
                <p>I have been working as a freelancer for more than 10 years. And I have experience at this level as well. If you have special requests, you can contact me by e-mail. I can do what you want in a short time and deliver it in a very clean way.</p>
                <p>Mail: Demoemail@mail.com</p>
                <p>You can contact me faster on Instagram. If you follow and send a message, I will respond to messages within 30 minutes. If you don't follow me, I won't see the message because it goes to your other folder.</p>
                <p>Contact me on Instagram!</p>
                <p>Thank you.</p>";
        $my_skill = "<p>This is one of the best WordPress Theme. It is clean, user friendly, fully responsive, pixel perfect, modern design with latest WordPress Technologies</p>
                <p>Fully Responsive Bootstrap Based (3.x) Latest</p>
        <ul>
            <li>Clean, Modern & Beautiful Design</li>
            <li>4 Unique Header Style</li>
            <li>Elementor Page Builder</li>
            <li>4 Footer Copyright Style</li>
            <li>100% Valid Code</li>
            <li>3000+ Font Icon</li>
            <li>One Click Demo Import</li>
            <li>Powerful Options Panel</li>
        </ul>";

        foreach ($users as $user) {
            User::create([
                'name'              => $user['name'],
                'username'          => Str::slug($user['name']),
                'email'             => $user['email'],
                'password'          => Hash::make(1234),
                'is_author'         => $user['is_author'],
                'kyc_verify'        => $user['kyc_verify'],
                'is_admin'          => $user['is_admin'],
                'agree_policy'      => $user['agree_policy'],
                'email_verified_at' => now(),
                'phone'             => $faker->phoneNumber,
                'gender'            => $user['gender'],
                'designation'       => $user['designation'],
                'country_id'        => 2,
                'state_id'          => $faker->numberBetween(4, 6),
                'city_id'           => $faker->numberBetween(10, 18),
                'address'           => $user['address'],
                'about_me'          => "<p>Hello, I’m {$user['name']}.</p> {$about_me}",
                'my_skill'          => $my_skill,
                'facebook'          => 'https://facebook.com/',
                'pinterest'         => 'https://pinterest.com/',
                'dribbble'          => 'https://dribbble.com/',
                'twitter'           => 'https://twitter.com/',
                'linkedIn'          => 'https://linkedin.com/in/',
                'wallet_balance'       => $faker->numberBetween(100, 500),
            ]);
        }
    }
}
