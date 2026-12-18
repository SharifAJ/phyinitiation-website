<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recorded_classes', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('topic', 120);
            $table->string('grade', 20);
            $table->string('summary', 500);
            $table->text('lesson_notes')->nullable();
            $table->text('video_url')->nullable();
            $table->string('video_path')->nullable();
            $table->boolean('members_only')->default(false);
            $table->boolean('is_published')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recorded_classes');
    }
};
