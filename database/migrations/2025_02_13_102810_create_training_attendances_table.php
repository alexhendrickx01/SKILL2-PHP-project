<?php
//Senne Fabri - R0987051 & Omer Unlu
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
        Schema::create('training_attendances', function (Blueprint $table) {
            $table->foreignId('training_day_id')->constrained();
            $table->foreignId('user_id')->constrained();
            $table->foreignId('training_type_id')->constrained();
            $table->boolean('attendance')->default(false);
            $table->string('comment')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('training_attendances');
    }
};
