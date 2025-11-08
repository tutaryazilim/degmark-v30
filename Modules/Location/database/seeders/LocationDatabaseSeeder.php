<?php

namespace Modules\Location\database\seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Modules\Location\app\Models\City;
use Modules\Location\app\Models\CityTranslation;
use Modules\Location\app\Models\Country;
use Modules\Location\app\Models\CountryTranslation;
use Modules\Location\app\Models\State;
use Modules\Location\app\Models\StateTranslation;

class LocationDatabaseSeeder extends Seeder {
    /**
     * Run the database seeds.
     */
    public function run(): void {

        // Define the country, state, and city list
        $country_list = [
            "Bangladesh"     => [
                "Dhaka"      => ["Uttara", "Mirpur", "Gulshan"],
                "Chittagong" => ["Patenga", "Patiya", "Boalkhali"],
                "Rajshahi"   => ["Godagari", "Tanore", "Puthia"],
            ],
            "United States"  => [
                "California" => ["Los Angeles", "San Francisco", "San Diego"],
                "Texas"      => ["Houston", "Dallas", "Austin"],
                "New York"   => ["New York City", "Buffalo", "Rochester"],
            ],
            "United Kingdom" => [
                "England"  => ["London", "Manchester", "Birmingham"],
                "Scotland" => ["Edinburgh", "Glasgow", "Aberdeen"],
                "Wales"    => ["Cardiff", "Swansea", "Newport"],
            ],
            "Australia"      => [
                "New South Wales" => ["Sydney", "Newcastle", "Wollongong"],
                "Queensland"      => ["Brisbane", "Cairns", "Gold Coast"],
                "Victoria"        => ["Melbourne", "Geelong", "Ballarat"],
            ],
            "India"          => [
                "Delhi"       => ["Central Delhi", "North Delhi", "South Delhi"],
                "Maharashtra" => ["Mumbai", "Pune", "Nagpur"],
                "Karnataka"   => ["Bengaluru", "Mysuru", "Mangalore"],
            ],
        ];

        foreach ($country_list as $country => $states) {
            // Create a new country
            $data = new Country();
            $data->slug = Str::slug($country, '-');

            if ($data->save()) {
                // Create translations for the country
                foreach (allLanguages() as $language) {
                    CountryTranslation::create([
                        'country_id' => $data->id,
                        'lang_code'  => $language->code,
                        'name'       => $country,
                    ]);
                }

                // Now, handle the states for this country
                foreach ($states as $state => $cities) {
                    $stateData = new State();
                    $stateData->country_id = $data->id;
                    $stateData->slug = Str::slug($state, '-');

                    if ($stateData->save()) {
                        // Create translations for the state
                        foreach (allLanguages() as $language) {
                            StateTranslation::create([
                                'state_id'  => $stateData->id,
                                'lang_code' => $language->code,
                                'name'      => $state,
                            ]);
                        }

                        // Handle the cities for this state
                        foreach ($cities as $city) {
                            $cityData = new City();
                            $cityData->state_id = $stateData->id;
                            $cityData->slug = Str::slug($city, '-');

                            if ($cityData->save()) {
                                // Create translations for the city
                                foreach (allLanguages() as $language) {
                                    CityTranslation::create([
                                        'city_id'   => $cityData->id,
                                        'lang_code' => $language->code,
                                        'name'      => $city,
                                    ]);
                                }
                            }
                        }
                    }
                }
            }
        }

    }
}
