<?php

namespace Modules\Subscription\database\seeders;

use Illuminate\Database\Seeder;
use Modules\Subscription\app\Models\SubscriptionPlan;

class SubscriptionDatabaseSeeder extends Seeder {
    /**
     * Run the database seeds.
     */
    public function run(): void {
        $plans = [
            [
                'icon'                   => 'uploads/custom-images/free_plan.png',
                'plan_name'              => 'Free',
                'plan_price'             => 0.00,
                'upload_products'        => 1,
                'featured_product_limit' => 0,
                'feature_duration_days'  => 0,
                'serial'                 => 1,
                'status'                 => 1,
            ],
            [
                'icon'                   => 'uploads/custom-images/premium_plan.png',
                'plan_name'              => 'Premium',
                'plan_price'             => 29.00,
                'upload_products'        => 15,
                'featured_product_limit' => 2,
                'feature_duration_days'  => 7,
                'serial'                 => 2,
                'status'                 => 1,
            ],
            [
                'icon'                   => 'uploads/custom-images/gold_plan.png',
                'plan_name'              => 'Gold',
                'plan_price'             => 49.00,
                'upload_products'        => 30,
                'featured_product_limit' => 5,
                'feature_duration_days'  => 30,
                'serial'                 => 3,
                'status'                 => 1,
            ],
        ];

        foreach ($plans as $plan) {
            SubscriptionPlan::create($plan);
        }

    }
}
