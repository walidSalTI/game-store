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
        Schema::create('triage_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('game_version_id')->constrained('game_versions')->cascadeOnDelete();
            $table->foreignId('brain_tester_id')->nullable()->constrained('users')->nullOnDelete();
            $table->boolean('is_game')->nullable();
            $table->boolean('category_valid')->nullable();
            $table->integer('main_story_estimate_hours')->nullable();
            $table->tinyInteger('main_story_confidence')->nullable();
            $table->text('notes')->nullable();
            $table->enum('triage_status', ['pending','claimed','rejected','accepted'])->default('pending');
            $table->timestamp('claimed_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('triage_records');
    }
};
