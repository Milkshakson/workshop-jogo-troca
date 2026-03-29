<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('username', 20)->after('id');
            $table->unsignedInteger('total_xp')->default(0)->after('password');
            $table->foreignId('player_rank_id')->nullable()->after('total_xp')->constrained('player_ranks');
            $table->unique('username');
            $table->index('total_xp');
            $table->dropColumn('name');
        });

        DB::statement('ALTER TABLE users ADD CONSTRAINT chk_users_username_length CHECK (CHAR_LENGTH(username) BETWEEN 3 AND 20)');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE users DROP CONSTRAINT chk_users_username_length');

        Schema::table('users', function (Blueprint $table) {
            $table->string('name')->after('id');
            $table->dropForeign(['player_rank_id']);
            $table->dropUnique(['username']);
            $table->dropIndex(['total_xp']);
            $table->dropColumn(['username', 'total_xp', 'player_rank_id']);
        });
    }
};
