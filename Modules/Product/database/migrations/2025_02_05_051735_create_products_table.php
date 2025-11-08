<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\Product\app\Models\ProductCategory;
use Modules\Product\app\Models\ProductSubCategory;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(User::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(ProductCategory::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(ProductSubCategory::class)->constrained()->cascadeOnDelete();
            $table->string('title')->unique();
            $table->string('slug')->unique();
            $table->longText('description');
            $table->longText('options')->nullable();
            $table->string('version')->nullable();
            $table->text('demo_link')->nullable();
            $table->longText('tags')->nullable();
            $table->string('thumbnail')->nullable();
            $table->enum('preview_type',['image','audio','video'])->default('image');
            $table->string('preview_image')->nullable();
            $table->string('preview_video')->nullable();
            $table->string('preview_audio')->nullable();
            $table->string('main_file');
            $table->longText('screenshots')->nullable();
            $table->double('regular_price');
            $table->double('extended_price');
            $table->boolean('is_trending')->default(false);
            $table->boolean('is_best_selling')->default(false);
            $table->boolean('is_on_discount')->default(false);
            $table->boolean('is_featured')->default(false);
            $table->boolean('was_approved')->default(false);
            $table->enum('status', [1, 2, 3, 4, 5, 6])->default(1)->comment('1:Pending 2:Soft rejected 3:Resubmitted 4:Approved 5:Hard Rejected 6:Deleted');
            $table->dateTime('is_featured_at')->nullable();
            $table->dateTime('last_update_at')->nullable();
            $table->dateTime('price_updated_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void {
        Schema::dropIfExists('products');
    }
};
