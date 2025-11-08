<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void {
        Schema::create('subscription_plans', function (Blueprint $table) {
            $table->id();
            $table->string('icon')->nullable();
            $table->string('plan_name');
            $table->double('plan_price');

            $table->unsignedBigInteger('serial')->unique();
            $table->integer('upload_products')->default(0);
            $table->integer('featured_product_limit')->default(0);
            $table->integer('feature_duration_days')->default(0);
            $table->boolean('status')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void {
        Schema::dropIfExists('subscription_plans');
    }
};
