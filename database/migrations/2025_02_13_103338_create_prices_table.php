<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Youssouf Nait Salah - r1011105
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('prices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('season_type_id')->constrained('season_types')->cascadeOnDelete();
            $table->foreignId('seasonId')->constrained('seasons')->cascadeOnDelete();
            $table->double('price')->notNull();
            $table->unique(['season_type_id', 'seasonId']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prices');
    }
};
