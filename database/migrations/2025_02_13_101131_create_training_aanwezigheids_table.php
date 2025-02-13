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
        Schema::create('training_aanwezigheids', function (Blueprint $table) {
            $table->foreignId('trainings_dags_id')->constrained();
            $table->foreignId('persoon_id')->constrained()->onDelete(null)->onUpdate('cascade');
            $table->foreignId('trainings_type_id')->constrained();
            $table->string('opmerking')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('training_aanwezigheids');
    }
};
