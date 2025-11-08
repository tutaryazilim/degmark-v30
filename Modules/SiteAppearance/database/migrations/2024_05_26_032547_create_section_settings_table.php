<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('section_settings', function (Blueprint $table) {
            $table->id();
            $table->boolean('intro_section')->default(0);
            $table->boolean('category_section')->default(0);
            $table->boolean('product_section')->default(0);
            $table->boolean('countdown_section')->default(0);
            $table->boolean('special_offer_section')->default(0);
            $table->boolean('recent_product_section')->default(0);
            $table->boolean('mobile_app_section')->default(0);
            $table->boolean('testimonial_section')->default(0);
            $table->boolean('blog_section')->default(0);
            $table->boolean('why_choose_us_section')->default(0);
            $table->boolean('our_partner_section')->default(0);
            $table->boolean('our_team_about_section')->default(0);
            $table->boolean('why_choose_us_about_section')->default(0);
            $table->boolean('testimonial_about_section')->default(0);
            $table->boolean('mobile_app_about_section')->default(0);
            $table->boolean('partner_about_section')->default(0);
            $table->boolean('blog_about_section')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('section_settings');
    }
};
