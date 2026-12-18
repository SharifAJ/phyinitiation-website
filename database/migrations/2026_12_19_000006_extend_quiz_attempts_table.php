<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('quiz_attempts', function (Blueprint $table) {
            $table->foreignId('physics_quiz_id')->nullable()->after('user_id')->constrained()->nullOnDelete();
            $table->json('answers')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->unsignedInteger('duration_seconds')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('quiz_attempts', function (Blueprint $table) {
            $table->dropConstrainedForeignId('physics_quiz_id');
            $table->dropColumn(['answers', 'started_at', 'duration_seconds']);
        });
    }
};
