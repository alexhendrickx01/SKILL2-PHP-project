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
        Schema::create('trainings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('trainings_dag_id')->constrained();
            $table->foreignId('trainings_type_id')->constrained();
            $table->foreignId('persoon_id')->constrained()->onDelete(null)->onUpdate('cascade');
            $table->time('begintijd');
            $table->time('eindtijd');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trainings');
    }
};
