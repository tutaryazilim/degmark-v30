<?php

use Illuminate\Support\Facades\Schema;
use Modules\Location\app\Models\State;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('state_translations', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(State::class)->constrained()->cascadeOnDelete();
            $table->string('lang_code');
            $table->string('name');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('state_translations');
    }
};
