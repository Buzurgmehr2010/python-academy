<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sandbox2_awards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('context_key')->index();
            $table->string('title')->nullable();
            $table->integer('points')->default(10);
            $table->timestamps();

            $table->unique(['user_id', 'context_key']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sandbox2_awards');
    }
};
