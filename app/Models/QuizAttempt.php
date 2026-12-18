<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['user_id', 'physics_quiz_id', 'score', 'total_questions', 'completed_at', 'answers', 'started_at', 'duration_seconds'])]
class QuizAttempt extends Model
{
    protected function casts(): array
    {
        return [
            'completed_at' => 'datetime',
            'started_at' => 'datetime',
            'answers' => 'array',
        ];
    }

    public function quiz(): BelongsTo
    {
        return $this->belongsTo(PhysicsQuiz::class, 'physics_quiz_id');
    }
}
