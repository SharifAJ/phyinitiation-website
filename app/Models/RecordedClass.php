<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['title', 'slug', 'topic', 'grade', 'summary', 'lesson_notes', 'video_url', 'video_path', 'members_only', 'is_published'])]
class RecordedClass extends Model
{
    protected function casts(): array
    {
        return [
            'members_only' => 'boolean',
            'is_published' => 'boolean',
        ];
    }
}
