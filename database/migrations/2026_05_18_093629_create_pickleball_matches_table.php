<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pickleball_matches', function (Blueprint $table) {
            $table->id();
            $table->string('opponent_name');
            $table->unsignedTinyInteger('your_score');
            $table->unsignedTinyInteger('opponent_score');
            $table->date('played_at');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pickleball_matches');
    }
};
