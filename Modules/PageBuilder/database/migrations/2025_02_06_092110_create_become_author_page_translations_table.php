<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\PageBuilder\app\Models\BecomeAuthorPage;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('become_author_page_translations', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(BecomeAuthorPage::class)->constrained()->cascadeOnDelete();
            $table->string('lang_code');
            $table->string('item_one_title')->nullable();
            $table->string('item_two_title')->nullable();
            $table->string('item_three_title')->nullable();
            $table->string('item_four_title')->nullable();
            $table->string('top_title')->nullable();
            $table->string('title')->nullable();
            $table->longText('description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('become_author_page_translations');
    }
};
