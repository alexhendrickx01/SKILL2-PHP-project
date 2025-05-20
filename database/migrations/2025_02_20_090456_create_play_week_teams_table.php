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
        Schema::create('play_week_teams', function (Blueprint $table) {
            $table->id();
            $table->foreignId('team_id')->constrained('teams');
            $table->foreignId('play_week_id')->constrained('play_weeks');
            $table->date('play_day');
            $table->time('play_hour');
            $table->boolean('home')->default(true);
            $table->foreignId('opponent_id');
            $table->timestamps();
            $table->unique(['team_id', 'play_week_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('play_week_teams');
    }
};
