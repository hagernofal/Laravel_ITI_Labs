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
        Schema::table('tasks', function (Blueprint $table) {
        $table->enum('priority', ['low', 'medium', 'high', 'urgent']);
        $table->enum('status', ['to-do', 'in_progress', 'done'])->default('to-do');
        $table->unsignedBigInteger('assignee_id');
        $table->foreign('assignee_id')->references('id')->on('users');
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->dropForeign(['assignee_id']);
            $table->dropColumn(['priority', 'status', 'assignee_id']);
        });
    }
};
