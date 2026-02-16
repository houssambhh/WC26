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
        Schema::create('matches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('team1_id')->constrained('teams');
            $table->foreignId('team2_id')->constrained('teams');
            $table->foreignId('stadium_id')->constrained('stadiums');
            $table->foreignId('phase_id')->constrained('phases');
            $table->dateTime('match_date');
            $table->integer('team1_score')->nullable();
            $table->integer('team2_score')->nullable();
            $table->string('status')->default('upcoming'); // upcoming, live, completed
            $table->decimal('price_category_1', 8, 2)->nullable();
            $table->decimal('price_category_2', 8, 2)->nullable();
            $table->decimal('price_category_3', 8, 2)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('matches');
    }
};
