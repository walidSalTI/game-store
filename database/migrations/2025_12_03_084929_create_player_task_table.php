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
        Schema::create('player_task', function (Blueprint $table) {
            // 1. Define the Primary Key first
            $table->id(); // Creates the 'id' column

            // 2. Define Foreign Keys and other columns after the Primary Key
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('task_id')->constrained()->cascadeOnDelete();

            // 3. Define all other simple columns
            $table->boolean('achieved')->default(0);
            $table->timestamp('achieved_at')->nullable();

            // 4. Define the timestamps (always last by convention)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('task_player');
    }
};
