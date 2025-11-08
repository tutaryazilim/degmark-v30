<?php

use App\Models\User;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(User::class)->constrained()->cascadeOnDelete();
            $table->string('order_id')->unique();
            $table->integer('cart_qty')->default(1);

            $table->double('subtotal_usd')->default(0);
            $table->double('discount_usd')->default(0);
            $table->double('amount_usd')->default(0);
            
            $table->string('subtotal')->default(0);
            $table->string('discount')->default(0);
            $table->string('paid_amount');

            $table->double('conversion_rate')->nullable();
            $table->string('gateway_charge')->nullable();
            $table->string('payable_with_charge')->nullable();
            $table->string('payable_currency')->nullable();

            $table->string('payment_method');
            $table->string('transaction_id')->nullable();
            $table->enum('payment_status', ['pending', 'success', 'declined','refund'])->default('pending');
            $table->enum('order_status', ['draft','pending', 'process', 'success','declined','refund'])->default('pending');
            $table->enum('order_type',[1,2])->comment("1 = product order , 2 = subscription order")->default(1);
            $table->longText('payment_details')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
