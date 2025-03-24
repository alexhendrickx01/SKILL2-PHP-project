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
        Schema::create('season_registrations', function (Blueprint $table) {
            // Set primary key
            $table->id();
            // Define foreign keys
            $table->foreignId('user_id')->references('id')->on('users');
            $table->foreignId('season_id')->references('id')->on('seasons');
            $table->foreignId('ranking_id')->nullable()->constrained('rankings')->onDelete('set null');
            $table->foreignId('season_type_id')->references('id')->on('season_types')->onDelete('restrict');
            $table->string('description')->nullable();
            $table->date('payment_date')->nullable();
            $table->date('registration_date');
            $table->date('approval_date')->nullable();
            $table->timestamps();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('season_registrations');
    }
};
