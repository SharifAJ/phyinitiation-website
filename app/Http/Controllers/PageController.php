<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\GalleryItem;
use App\Models\LearningNote;
use App\Models\PhysicsQuiz;
use App\Models\RecordedClass;
use Illuminate\Contracts\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        return view('home', [
            'notes' => LearningNote::query()->where('is_published', true)->orderBy('sort_order')->take(4)->get(),
            'classes' => RecordedClass::query()->where('is_published', true)->latest()->take(4)->get(),
            'quizzes' => PhysicsQuiz::query()->where('is_published', true)->withCount('questions')->get(),
        ]);
    }

    public function about(): View
    {
        return view('about', ['academy' => config('academy')]);
    }

    public function gallery(): View
    {
        return view('gallery', [
            'items' => GalleryItem::query()->where('is_published', true)->orderBy('sort_order')->get(),
        ]);
    }

    public function blog(): View
    {
        return view('blog.index', [
            'posts' => BlogPost::query()->where('is_published', true)->whereNotNull('published_at')->latest('published_at')->paginate(9),
        ]);
    }

    public function post(BlogPost $post): View
    {
        abort_unless($post->is_published && $post->published_at?->isPast(), 404);

        return view('blog.show', compact('post'));
    }
}
