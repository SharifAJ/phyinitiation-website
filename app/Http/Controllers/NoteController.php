<?php

namespace App\Http\Controllers;

use App\Models\LearningNote;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class NoteController extends Controller
{
    public function index(Request $request): View
    {
        $grade = $request->query('grade');

        abort_if($grade !== null && ! in_array($grade, ['11', '12', 'entrance'], true), 404);

        $notes = LearningNote::query()
            ->where('is_published', true)
            ->when($grade, fn ($query) => $query->where('grade', $grade))
            ->orderBy('sort_order')
            ->orderBy('title')
            ->paginate(12)
            ->withQueryString();

        return view('notes.index', compact('notes', 'grade'));
    }

    public function show(LearningNote $note): View
    {
        abort_unless($note->is_published, 404);

        return view('notes.show', [
            'note' => $note,
            'bodyHtml' => Str::markdown($note->body, [
                'html_input' => 'strip',
                'allow_unsafe_links' => false,
            ]),
        ]);
    }

    public function download(LearningNote $note): StreamedResponse|Response
    {
        abort_unless($note->is_published, 404);

        if ($note->pdf_path && Storage::disk('local')->exists($note->pdf_path)) {
            return Storage::disk('local')->download($note->pdf_path, Str::slug($note->title).'.pdf');
        }

        $bodyHtml = Str::markdown($note->body, [
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
        ]);

        return Pdf::loadView('notes.pdf', compact('note', 'bodyHtml'))
            ->setPaper('a4')
            ->download(Str::slug($note->title).'.pdf');
    }
}
