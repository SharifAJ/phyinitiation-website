<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['physics_quiz_id', 'position', 'prompt', 'options', 'correct_option', 'explanation'])]
class QuizQuestion extends Model
{
    protected function casts(): array
    {
        return ['options' => 'array'];
    }

    public function quiz(): BelongsTo
    {
        return $this->belongsTo(PhysicsQuiz::class, 'physics_quiz_id');
    }
}
