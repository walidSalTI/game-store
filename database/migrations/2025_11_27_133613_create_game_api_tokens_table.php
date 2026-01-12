<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('game_api_tokens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('game_id')->index()->constrained('games')->cascadeOnDelete();
            $table->string('name')->nullable();
            $table->string('token')->unique();
            $table->timestamp('last_used_at')->nullable();
            $table->timestamps();
        });
    }
    public function down() {
        Schema::dropIfExists('game_api_tokens');
    }  
};
