<?php
// Alex Hendrickx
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
        Schema::create('person_group_purchases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('person_id')->constrained();
            $table->foreignId('group_purchase_id')->constrained();
            $table->foreignId('material_id')->constrained();
            $table->integer('quantity')->nullable(false);
            $table->boolean('paid')->nullable(false);
            $table->double('price')->nullable();
            $table->timestamps();

            $table->primary(['person_id', 'group_purchase_id', 'material_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('person_group_purchases');
    }
};
