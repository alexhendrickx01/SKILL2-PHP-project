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
        Schema::create('game_attendances', function (Blueprint $table) {
            $table->foreignId('team_id')->constrained('teams');
            $table->foreignId('play_week_id')->constrained('play_weeks');
            $table->foreignId('user_id')->constrained('users');
            $table->boolean('attendance')->default(false);
            $table->string('remark')->nullable();
            $table->timestamps();
            $table->primary(['user_id', 'play_week_id','team_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('game_attendances');
    }
};
