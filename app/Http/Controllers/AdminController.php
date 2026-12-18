<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\ContactInquiry;
use App\Models\GalleryItem;
use App\Models\LearningNote;
use App\Models\PhysicsQuiz;
use App\Models\QuizQuestion;
use App\Models\RecordedClass;
use App\Models\User;
use App\Support\YouTubeEmbed;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class AdminController extends Controller
{
    private const SECTIONS = ['notes', 'classes', 'quizzes', 'blog', 'gallery', 'enquiries', 'students'];

    public function dashboard(): View
    {
        return view('admin.dashboard', [
            'counts' => [
                'notes' => LearningNote::count(),
                'classes' => RecordedClass::count(),
                'quizzes' => PhysicsQuiz::count(),
                'posts' => BlogPost::count(),
                'gallery' => GalleryItem::count(),
                'enquiries' => ContactInquiry::count(),
                'students' => User::where('is_admin', false)->count(),
            ],
            'recentEnquiries' => ContactInquiry::query()->latest()->take(5)->get(),
        ]);
    }

    public function index(string $section): View
    {
        abort_unless(in_array($section, self::SECTIONS, true), 404);

        $items = match ($section) {
            'notes' => LearningNote::query()->orderBy('sort_order')->paginate(30),
            'classes' => RecordedClass::query()->latest()->paginate(30),
            'quizzes' => PhysicsQuiz::query()->withCount('questions')->latest()->paginate(30),
            'blog' => BlogPost::query()->latest()->paginate(30),
            'gallery' => GalleryItem::query()->orderBy('sort_order')->paginate(30),
            'enquiries' => ContactInquiry::query()->latest()->paginate(50),
            'students' => User::query()->where('is_admin', false)->latest()->paginate(50),
        };

        $quizzes = $section === 'quizzes' ? PhysicsQuiz::query()->orderBy('title')->get() : collect();

        return view('admin.section', compact('section', 'items', 'quizzes'));
    }

    public function store(Request $request, string $section): RedirectResponse
    {
        abort_unless(in_array($section, self::SECTIONS, true), 404);

        switch ($section) {
            case 'notes':
                $this->storeNote($request);
                break;
            case 'classes':
                $this->storeClass($request);
                break;
            case 'quizzes':
                if ($request->filled('physics_quiz_id')) {
                    $this->storeQuestion($request);
                } else {
                    $this->storeQuiz($request);
                }
                break;
            case 'blog':
                $this->storePost($request);
                break;
            case 'gallery':
                $this->storeGalleryItem($request);
                break;
            default:
                abort(404);
        }

        return redirect()->route('admin.section', $section)->with('status', 'Content saved.');
    }

    public function destroy(string $section, string $item): RedirectResponse
    {
        abort_unless(in_array($section, self::SECTIONS, true), 404);

        $record = match ($section) {
            'notes' => LearningNote::findOrFail($item),
            'classes' => RecordedClass::findOrFail($item),
            'quizzes' => PhysicsQuiz::findOrFail($item),
            'blog' => BlogPost::findOrFail($item),
            'gallery' => GalleryItem::findOrFail($item),
            'enquiries' => ContactInquiry::findOrFail($item),
            'students' => User::query()->where('is_admin', false)->findOrFail($item),
        };

        abort_if($record instanceof User && $record->is(auth()->user()), 403);

        foreach (['pdf_path', 'video_path', 'cover_path', 'image_path'] as $pathAttribute) {
            $path = $record->{$pathAttribute} ?? null;

            if ($path) {
                $disk = in_array($pathAttribute, ['pdf_path', 'video_path'], true) ? 'local' : 'public';
                Storage::disk($disk)->delete($path);
            }
        }

        $record->delete();

        return redirect()->route('admin.section', $section)->with('status', 'Item removed.');
    }

    public function resetPassword(Request $request, User $user): RedirectResponse
    {
        abort_if($user->is_admin, 403);

        $validated = $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user->forceFill(['password' => $validated['password']])->save();

        return redirect()->route('admin.section', 'students')->with('status', "Password updated for {$user->name}.");
    }

    private function storeNote(Request $request): void
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'grade' => ['required', 'in:11,12,entrance'],
            'summary' => ['required', 'string', 'max:500'],
            'body' => ['required', 'string', 'max:50000'],
            'pdf' => ['nullable', 'file', 'mimes:pdf', 'max:10240'],
            'is_published' => ['sometimes', 'boolean'],
        ]);

        $path = $request->hasFile('pdf') ? $this->storeUpload($request, 'pdf', 'notes', 'local') : null;

        LearningNote::create([
            ...$validated,
            'slug' => $this->uniqueSlug(LearningNote::class, $validated['title']),
            'pdf_path' => $path,
            'sort_order' => (int) LearningNote::max('sort_order') + 1,
            'is_published' => $request->boolean('is_published'),
        ]);
    }

    private function storeClass(Request $request): void
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'grade' => ['required', 'in:11,12,entrance'],
            'topic' => ['required', 'string', 'max:120'],
            'summary' => ['required', 'string', 'max:500'],
            'lesson_notes' => ['nullable', 'string', 'max:30000'],
            'video_url' => ['nullable', 'required_without:video', 'url', 'max:2000'],
            'video' => ['nullable', 'required_without:video_url', 'file', 'mimetypes:video/mp4', 'max:2048'],
            'members_only' => ['sometimes', 'boolean'],
            'is_published' => ['sometimes', 'boolean'],
        ]);

        if (! empty($validated['video_url']) && ! app(YouTubeEmbed::class)->url($validated['video_url'])) {
            throw ValidationException::withMessages(['video_url' => 'Use a valid YouTube video or unlisted YouTube URL.']);
        }

        $videoPath = $request->hasFile('video') ? $this->storeUpload($request, 'video', 'classes', 'local') : null;

        RecordedClass::create([
            ...$validated,
            'slug' => $this->uniqueSlug(RecordedClass::class, $validated['title']),
            'video_path' => $videoPath,
            'members_only' => $request->boolean('members_only'),
            'is_published' => $request->boolean('is_published'),
        ]);
    }

    private function storeQuiz(Request $request): void
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'grade' => ['required', 'in:11,12,entrance'],
            'duration_minutes' => ['required', 'integer', 'between:1,180'],
            'summary' => ['required', 'string', 'max:500'],
            'is_published' => ['sometimes', 'boolean'],
        ]);

        PhysicsQuiz::create([
            ...$validated,
            'slug' => $this->uniqueSlug(PhysicsQuiz::class, $validated['title']),
            'is_published' => $request->boolean('is_published'),
        ]);
    }

    private function storeQuestion(Request $request): void
    {
        $validated = $request->validate([
            'physics_quiz_id' => ['required', 'integer', 'exists:physics_quizzes,id'],
            'prompt' => ['required', 'string', 'max:2000'],
            'option_a' => ['required', 'string', 'max:500'],
            'option_b' => ['required', 'string', 'max:500'],
            'option_c' => ['required', 'string', 'max:500'],
            'option_d' => ['required', 'string', 'max:500'],
            'correct_option' => ['required', 'integer', 'between:0,3'],
            'explanation' => ['required', 'string', 'max:2000'],
        ]);

        $quiz = PhysicsQuiz::findOrFail($validated['physics_quiz_id']);
        $position = (int) $quiz->questions()->max('position') + 1;

        QuizQuestion::create([
            'physics_quiz_id' => $quiz->id,
            'position' => $position,
            'prompt' => $validated['prompt'],
            'options' => [
                $validated['option_a'],
                $validated['option_b'],
                $validated['option_c'],
                $validated['option_d'],
            ],
            'correct_option' => $validated['correct_option'],
            'explanation' => $validated['explanation'],
        ]);
    }

    private function storePost(Request $request): void
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'excerpt' => ['required', 'string', 'max:500'],
            'body' => ['required', 'string', 'max:50000'],
            'cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'is_published' => ['sometimes', 'boolean'],
        ]);

        $coverPath = $request->hasFile('cover') ? $this->storeUpload($request, 'cover', 'blog', 'public') : null;

        BlogPost::create([
            ...$validated,
            'slug' => $this->uniqueSlug(BlogPost::class, $validated['title']),
            'cover_path' => $coverPath,
            'published_at' => $request->boolean('is_published') ? now() : null,
            'is_published' => $request->boolean('is_published'),
        ]);
    }

    private function storeGalleryItem(Request $request): void
    {
        $validated = $request->validate([
            'caption' => ['required', 'string', 'max:180'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'is_published' => ['sometimes', 'boolean'],
        ]);

        GalleryItem::create([
            'caption' => $validated['caption'],
            'image_path' => $this->storeUpload($request, 'image', 'gallery', 'public'),
            'sort_order' => (int) GalleryItem::max('sort_order') + 1,
            'is_published' => $request->boolean('is_published'),
        ]);
    }

    private function storeUpload(Request $request, string $field, string $directory, string $disk): string
    {
        $path = $request->file($field)->store($directory, $disk);

        if (! is_string($path) || $path === '') {
            throw new RuntimeException("Unable to store uploaded {$field} file.");
        }

        return $path;
    }

    private function uniqueSlug(string $model, string $title): string
    {
        $slug = Str::slug($title) ?: 'physics-content';
        $candidate = $slug;
        $suffix = 2;

        while ($model::query()->where('slug', $candidate)->exists()) {
            $candidate = $slug.'-'.$suffix++;
        }

        return $candidate;
    }
}
