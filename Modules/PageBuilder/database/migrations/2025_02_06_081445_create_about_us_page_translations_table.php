<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\PageBuilder\app\Models\AboutUsPage;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('about_us_page_translations', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(AboutUsPage::class)->constrained()->cascadeOnDelete();
            $table->string('lang_code');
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
        Schema::dropIfExists('about_us_page_translations');
    }
};
