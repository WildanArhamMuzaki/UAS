<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::create('habit_trackings', function (Blueprint $table) {
        $table->id();
        $table->foreignId('habit_id')->constrained()->onDelete('cascade');
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->date('date');
        $table->timestamps();

        $table->unique(['habit_id', 'user_id', 'date']); // Hanya 1 tracking per hari
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('habit_trackings');
    }
};
