<?php

namespace Modules\Frontend\database\seeders;

use Illuminate\Database\Seeder;
use Modules\Frontend\app\Models\ContactSection;

class ContactSectionSeeder extends Seeder {
    /**
     * Run the database seeds.
     */
    public function run(): void {
        ContactSection::create([
            'address'   => '7232 Broadway Suite 308, Jackson Heights, 11372, NY, United States',
            'phone'     => '+1347-430-9510',
            'phone_two' => '+1347-123-4567',
            'email'     => 'support@degmark.com',
            'email_two' => 'websolutionus1@gmail.com',
            'map'     => 'https://maps.google.com/maps?q=London%20Eye%2C%20London%2C%20United%20Kingdom&t=m&z=10&output=embed&iwloc=near',
        ]);
    }
}
