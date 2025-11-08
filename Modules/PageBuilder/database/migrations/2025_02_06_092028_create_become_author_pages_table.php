<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void {
        Schema::create('become_author_pages', function (Blueprint $table) {
            $table->id();
            $table->string('item_one_image')->nullable();
            $table->string('item_two_image')->nullable();
            $table->string('item_three_image')->nullable();
            $table->string('item_four_image')->nullable();
            $table->string('image')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void {
        Schema::dropIfExists('become_author_pages');
    }
};
