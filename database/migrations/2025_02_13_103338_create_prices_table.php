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
        Schema::create('prices', function (Blueprint $table) {
            $table->id(); // Voegt een auto-incrementing 'id' kolom toe
            $table->foreignId('season_type_id')->constrained('season_types')->cascadeOnDelete();
            $table->foreignId('seasonId')->constrained('seasons')->cascadeOnDelete();
            $table->double('price')->notNull();
            $table->unique(['season_type_id', 'seasonId']); // Zorgt ervoor dat de combinatie uniek is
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
