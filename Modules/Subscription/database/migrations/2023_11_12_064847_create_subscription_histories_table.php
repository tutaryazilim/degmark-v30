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
        Schema::create('subscription_histories', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->integer('user_id');
            $table->integer('order_id');
            $table->integer('subscription_plan_id');
            $table->string('plan_name');
            $table->double('plan_price', 8, 2);
            $table->integer('upload_products')->default(0);
            $table->integer('featured_product_limit')->default(0);
            $table->integer('feature_duration_days')->default(0);

            $table->enum('payment_status', ['pending', 'success', 'rejected'])->default('pending')->comment('pending, success, rejected');
            $table->enum('status', ['pending', 'active', 'expired'])->default('pending')->comment('pending, active, expired');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subscription_histories');
    }
};
