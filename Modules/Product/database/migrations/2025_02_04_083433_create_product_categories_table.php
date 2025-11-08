<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void {
        Schema::create('product_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('image')->nullable();
            $table->text('seo_title')->nullable();
            $table->text('seo_description')->nullable();
            $table->boolean('fee_type')->default(2)->comment('1 = amount, 2 = percentage');
            $table->double('regular_buyer_fee')->default(5);
            $table->double('extended_buyer_fee')->default(10);
            $table->text('regular_content')->nullable();
            $table->text('extend_content')->nullable();
            $table->enum('file_type', [1, 2, 3])->default(1)->comment('1:File With Preview Image  2:File With Video Preview  3:File With Audio Preview');
            $table->bigInteger('thumbnail_width')->default(120)->unsigned();
            $table->bigInteger('thumbnail_height')->default(120)->unsigned();
            $table->bigInteger('preview_image_width')->default(1200)->unsigned()->nullable();
            $table->bigInteger('preview_image_height')->default(610)->unsigned()->nullable();
            $table->bigInteger('maximum_screenshots')->default(10)->unsigned();
            $table->string('main_file_types')->default('zip,rar,pdf');
            $table->bigInteger('max_preview_file_size')->default(10485760)->unsigned();
            $table->bigInteger('views')->default(0);
            $table->bigInteger('sort_id')->default(0);
            $table->boolean('status')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void {
        Schema::dropIfExists('product_categories');
    }
};
