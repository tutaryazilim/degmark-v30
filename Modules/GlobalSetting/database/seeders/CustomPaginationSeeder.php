<?php

namespace Modules\GlobalSetting\database\seeders;

use Illuminate\Database\Seeder;
use Modules\GlobalSetting\app\Models\CustomPagination;

class CustomPaginationSeeder extends Seeder {
    /**
     * Run the database seeds.
     */
    public function run(): void {
        $item1 = new CustomPagination();
        $item1->section_name = 'Home Blog List';
        $item1->item_qty = 3;
        $item1->save();

        $item1 = new CustomPagination();
        $item1->section_name = 'About Blog List';
        $item1->item_qty = 20;
        $item1->save();


        $item1 = new CustomPagination();
        $item1->section_name = 'Blog List';
        $item1->item_qty = 6;
        $item1->save();

        $item2 = new CustomPagination();
        $item2->section_name = 'Blog Comment';
        $item2->item_qty = 4;
        $item2->save();

        $item1 = new CustomPagination();
        $item1->section_name = 'Home Category List';
        $item1->item_qty = 6;
        $item1->save();

        $item1 = new CustomPagination();
        $item1->section_name = 'Home Product List';
        $item1->item_qty = 8;
        $item1->save();

        $item1 = new CustomPagination();
        $item1->section_name = 'Recent Product List';
        $item1->item_qty = 18;
        $item1->save();

        $item1 = new CustomPagination();
        $item1->section_name = 'Product List';
        $item1->item_qty = 6;
        $item1->save();

        $item1 = new CustomPagination();
        $item1->section_name = 'Product Comment';
        $item1->item_qty = 6;
        $item1->save();

        $item1 = new CustomPagination();
        $item1->section_name = 'Product Reviews';
        $item1->item_qty = 6;
        $item1->save();

        $item1 = new CustomPagination();
        $item1->section_name = 'Product Wishlist';
        $item1->item_qty = 6;
        $item1->save();

        $item1 = new CustomPagination();
        $item1->section_name = 'Home Partner List';
        $item1->item_qty = 20;
        $item1->save();

        $item1 = new CustomPagination();
        $item1->section_name = 'About Partner List';
        $item1->item_qty = 10;
        $item1->save();

        $item1 = new CustomPagination();
        $item1->section_name = 'About Team List';
        $item1->item_qty = 10;
        $item1->save();


        $item1 = new CustomPagination();
        $item1->section_name = 'Home Testimonial List';
        $item1->item_qty = 6;
        $item1->save();

        $item1 = new CustomPagination();
        $item1->section_name = 'About Testimonial List';
        $item1->item_qty = 3;
        $item1->save();

        $item3 = new CustomPagination();
        $item3->section_name = 'Language List';
        $item3->item_qty = 50;
        $item3->save();
        
    }
}
