<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['caption', 'image_path', 'illustration_key', 'is_published', 'sort_order'])]
class GalleryItem extends Model
{
    protected function casts(): array
    {
        return ['is_published' => 'boolean'];
    }
}
