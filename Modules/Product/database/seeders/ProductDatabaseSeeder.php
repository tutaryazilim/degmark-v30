<?php

namespace Modules\Product\database\seeders;

use Illuminate\Database\Seeder;
use Modules\Order\database\seeders\OrderDatabaseSeeder;

class ProductDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->call([
            CategoriesSeeder::class,
            ProductSeeder::class,
            OrderDatabaseSeeder::class,
        ]);
    }
}
