<?php

namespace App\Http\Controllers;

use App\Models\RecordedClass;
use App\Support\YouTubeEmbed;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class RecordedClassController extends Controller
{
    public function index(): View
    {
        return view('classes.index', [
            'classes' => RecordedClass::query()
                ->where('is_published', true)
                ->orderBy('grade')
                ->orderBy('title')
                ->paginate(12),
        ]);
    }

    public function show(RecordedClass $recordedClass): View
    {
        abort_unless($recordedClass->is_published, 404);

        return view('classes.show', [
            'lesson' => $recordedClass,
            'embedUrl' => app(YouTubeEmbed::class)->url($recordedClass->video_url),
        ]);
    }

    public function video(RecordedClass $recordedClass): StreamedResponse
    {
        abort_unless($recordedClass->is_published && $recordedClass->video_path, 404);
        abort_if($recordedClass->members_only && ! auth()->check(), 403);
        abort_unless(Storage::disk('local')->exists($recordedClass->video_path), 404);

        return Storage::disk('local')->response($recordedClass->video_path);
    }
}
