<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pickleball_matches', function (Blueprint $table) {
            $table->string('match_type')->default('single')->after('user_id');
            $table->string('partner_name')->nullable()->after('match_type');
            $table->string('opponent_two_name')->nullable()->after('opponent_name');
        });
    }

    public function down(): void
    {
        Schema::table('pickleball_matches', function (Blueprint $table) {
            $table->dropColumn([
                'match_type',
                'partner_name',
                'opponent_two_name',
            ]);
        });
    }
};
