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
        Schema::create('assignment_queues', function (Blueprint $table) {
            $table->id();
            $table->foreignId('game_version_id')->constrained('game_versions')->cascadeOnDelete();
            $table->foreignId('triage_record_id')->nullable()->constrained('triage_records')->nullOnDelete();
            $table->enum('status', ['waiting','assigned','in_progress','completed'])->default('waiting');
            $table->foreignId('assigned_to_tester_id')->nullable()->constrained('users')->nullOnDelete();
            $table->integer('priority')->default(0);
            $table->timestamp('assigned_at')->nullable();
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
        Schema::dropIfExists('assignment_queues');
    }
};
