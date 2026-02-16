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
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders');
            $table->foreignId('match_id')->constrained('matches');
            $table->foreignId('user_id')->constrained('users');
            $table->integer('category'); // 1, 2, or 3
            $table->string('seat_number')->nullable();
            $table->string('section')->nullable();
            $table->decimal('price', 8, 2);
            $table->string('status')->default('confirmed'); // confirmed, cancelled, used
            $table->string('qr_code')->nullable();
            $table->string('fan_id')->unique()->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
