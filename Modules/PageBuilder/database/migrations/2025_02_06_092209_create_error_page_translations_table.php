<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\PageBuilder\app\Models\ErrorPage;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void {
        Schema::create('error_page_translations', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(ErrorPage::class)->constrained()->cascadeOnDelete();
            $table->string('lang_code');
            $table->string('title')->nullable();
            $table->string('button_text')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void {
        Schema::dropIfExists('error_page_translations');
    }
};
