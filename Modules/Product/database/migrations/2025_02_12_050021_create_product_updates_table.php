<?php

use App\Models\User;
use Illuminate\Support\Facades\Schema;
use Modules\Product\app\Models\Product;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Product\app\Models\ProductCategory;
use Modules\Product\app\Models\ProductSubCategory;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('product_updates', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(User::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(Product::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(ProductCategory::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(ProductSubCategory::class)->constrained()->cascadeOnDelete();
            $table->string('title')->unique();
            $table->longText('description');
            $table->longText('options')->nullable();
            $table->text('demo_link')->nullable();
            $table->string('version')->nullable();
            $table->longText('tags');
            $table->string('thumbnail')->nullable();
            $table->enum('preview_type',['image','audio','video'])->default('image');
            $table->string('preview_image')->nullable();
            $table->string('preview_video')->nullable();
            $table->string('preview_audio')->nullable();
            $table->string('main_file')->nullable();
            $table->longText('screenshots')->nullable();
            $table->double('regular_price')->nullable();
            $table->double('extended_price')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_updates');
    }
};
