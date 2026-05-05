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
        Schema::create('goals', function (Blueprint $table) {
            $table->id();
            $table->string("name");
            $table->string("description");


            $table->unsignedBigInteger("player_id")->unique();
            $table->foreign('player_id')->references('id')->on('players')->onDelete('cascade');

             $table->unsignedBigInteger("game_id")->unique();
            $table->foreign('game_id')->references('id')->on('games')->onDelete('cascade');




            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('goals');
    }
};
