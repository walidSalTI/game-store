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
        Schema::create('game_versions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('game_id')->constrained('games')->cascadeOnDelete();
            $table->string('version_string');
            $table->string('file_path'); 
            $table->bigInteger('file_size_bytes')->nullable();
            // $table->string('sha256', 128)->nullable();
            $table->foreignId('platform_id')->nullable()->constrained('platforms')->nullOnDelete();
            // $table->json('manifest_json')->nullable();
            $table->enum('auto_check_status', ['pending','ok','failed'])->default('pending');
            $table->json('auto_check_report')->nullable();
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->cascadeOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gameversions');
    }
};
