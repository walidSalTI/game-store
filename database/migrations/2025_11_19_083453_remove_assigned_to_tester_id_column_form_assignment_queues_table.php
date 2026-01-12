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
        Schema::table('assignment_queues', function (Blueprint $table) {
                $table->dropForeign('assignment_queues_assigned_to_tester_id_foreign');
                $table->dropColumn('assigned_to_tester_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('assignment_queues', function (Blueprint $table) {
            //
        });
    }
};
