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

            $table->foreignId('season_type_id')->constrained('season_types')->cascadeOnDelete();
            $table->foreignId('seasonId')->constrained('seasons')->cascadeOnDelete();
            $table->double('price')->notNull();
            $table->primary(['season_type_id', 'seasonId']);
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
