<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['title', 'slug', 'grade', 'summary', 'body', 'pdf_path', 'sort_order', 'is_published'])]
class LearningNote extends Model
{
}
