<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('scoring_rules', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('min_remaining_tokens');
            $table->unsignedTinyInteger('max_remaining_tokens')->nullable();
            $table->unsignedTinyInteger('star_count');
            $table->unsignedSmallInteger('points');
            $table->timestamps();

            $table->index(['star_count', 'min_remaining_tokens'], 'idx_scoring_star_tokens');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('scoring_rules');
    }
};
