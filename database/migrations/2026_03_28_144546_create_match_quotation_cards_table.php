<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('match_quotation_cards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('match_id')->constrained('matches');
            $table->foreignId('quotation_card_id')->constrained();
            $table->timestamps();

            $table->unique(['match_id', 'quotation_card_id'], 'uniq_mqc_match_quotation');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('match_quotation_cards');
    }
};
