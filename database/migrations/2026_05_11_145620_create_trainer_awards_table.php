<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up()
{
    Schema::create('trainer_awards', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->unsignedSmallInteger('task_id');
        $table->boolean('awarded')->default(false);
        $table->unsignedSmallInteger('points')->default(10);
        $table->unsignedInteger('attempt_count')->default(0);
        $table->unsignedInteger('execution_time_ms')->nullable();
        $table->timestamps();

        $table->unique(['user_id', 'task_id']);
        
        $table->index(['user_id', 'awarded']);
        $table->index(['task_id', 'awarded']);
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trainer_awards');
    }
};
