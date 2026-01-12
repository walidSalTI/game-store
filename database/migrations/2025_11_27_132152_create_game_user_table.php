<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('game_user', function (Blueprint $table) {
            $table->id();

            // Foreign keys using foreignId()
            $table->foreignId('game_id')
                ->constrained('games')
                ->cascadeOnDelete();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Pivot fields
            $table->string('status')->default('playing');
            $table->unsignedInteger('progress_percent')->default(0);

            $table->timestamp('joined_at')->useCurrent();
            $table->timestamp('last_played_at')->nullable();

            $table->timestamps();

            $table->unique(['game_id', 'user_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('game_user');
    }
};
