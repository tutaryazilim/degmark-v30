<?php

use Modules\Location\app\Models\City;
use Illuminate\Support\Facades\Schema;
use Modules\Location\app\Models\State;
use Modules\Location\app\Models\Country;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('username')->unique();
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('phone')->nullable();
            $table->string('designation')->nullable();
            $table->string('gender')->nullable();
            $table->unsignedBigInteger('country_id')->nullable();
            $table->unsignedBigInteger('state_id')->nullable();
            $table->unsignedBigInteger('city_id')->nullable();
            $table->string('zip_code')->nullable();
            $table->string('agree_policy')->nullable();
            $table->string('address')->nullable();
            $table->longText('about_me')->nullable();
            $table->longText('my_skill')->nullable();
            $table->string('facebook')->nullable();
            $table->string('pinterest')->nullable();
            $table->string('dribbble')->nullable();
            $table->string('twitter')->nullable();
            $table->string('linkedIn')->nullable();
            $table->string('image')->nullable();
            $table->string('forget_password_token')->nullable();
            $table->string('verification_token')->nullable();
            $table->string('is_banned')->default('no');
            $table->string('status')->default('active');
            $table->boolean('is_author')->default(false);
            $table->boolean('is_admin')->default(false);
            $table->boolean('kyc_verify')->default(false);
            $table->decimal('wallet_balance', 8, 2)->default(0.00);
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void {
        Schema::dropIfExists('users');
    }
};
