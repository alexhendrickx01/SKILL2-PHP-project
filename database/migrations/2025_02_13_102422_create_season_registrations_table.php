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
            // Define foreign keys
            $table->foreignId('user_id')->references('id')->on('users');
            $table->foreignId('season_id')->references('id')->on('seasons');
            // $table->integer('ranking_id')->nullable(); // some users don't have a rank assigned to them
            $table->foreignId('ranking_id')->nullable()->references('id')->on('rankings')->onDelete('set null');
            $table->foreignId('season_type_id')->references('id')->on('season_types')->onDelete('restrict');
            // Set combined primary key
            $table->primary(['user_id', 'season_id']);
            $table->string('description')->nullable();
            $table->boolean('paymentDate')->nullable();
            $table->date('registrationDate');
            $table->date('approvalDate')->nullable();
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
