<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['title', 'slug', 'grade', 'duration_minutes', 'summary', 'is_published'])]
class PhysicsQuiz extends Model
{
    protected function casts(): array
    {
        return ['is_published' => 'boolean'];
    }

    public function questions(): HasMany
    {
        return $this->hasMany(QuizQuestion::class)->orderBy('position');
    }
}
