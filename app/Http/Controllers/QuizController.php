<?php

namespace App\Http\Controllers;

use App\Models\PhysicsQuiz;
use App\Models\QuizAttempt;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    private const SUBMISSION_GRACE_SECONDS = 5;

    public function index(): View
    {
        $quizzes = PhysicsQuiz::query()
            ->where('is_published', true)
            ->withCount('questions')
            ->orderBy('grade')
            ->orderBy('title')
            ->get();

        $attempts = auth()->check()
            ? auth()->user()->quizAttempts()->with('quiz')->latest()->take(10)->get()
            : collect();

        return view('quizzes.index', compact('quizzes', 'attempts'));
    }

    public function show(PhysicsQuiz $quiz): View
    {
        abort_unless($quiz->is_published, 404);

        $questions = $quiz->questions()->get();
        abort_if($questions->isEmpty(), 404);

        $startedAt = now()->timestamp;
        request()->session()->put('active_physics_quiz', [
            'quiz_id' => $quiz->id,
            'started_at' => $startedAt,
        ]);

        return view('quizzes.show', [
            'quiz' => $quiz,
            'questions' => $questions->map(fn ($question) => [
                'id' => $question->id,
                'prompt' => $question->prompt,
                'options' => $question->options,
            ]),
            'startedAt' => $startedAt,
        ]);
    }

    public function submit(Request $request, PhysicsQuiz $quiz): RedirectResponse
    {
        abort_unless($quiz->is_published, 404);

        $activeQuiz = $request->session()->get('active_physics_quiz');
        abort_unless(
            is_array($activeQuiz)
                && ($activeQuiz['quiz_id'] ?? null) === $quiz->id
                && is_int($activeQuiz['started_at'] ?? null)
                && $activeQuiz['started_at'] <= now()->timestamp,
            419,
            'This quiz session has expired. Please start the quiz again.',
        );

        $validated = $request->validate([
            'answers' => ['nullable', 'array'],
            'answers.*' => ['nullable', 'integer', 'between:0,3'],
        ]);
        $request->session()->forget('active_physics_quiz');

        $questions = $quiz->questions()->get();
        $elapsed = now()->timestamp - $activeQuiz['started_at'];
        $expired = $elapsed > ($quiz->duration_minutes * 60) + self::SUBMISSION_GRACE_SECONDS;
        $submittedAnswers = $expired ? [] : ($validated['answers'] ?? []);
        $answers = [];
        $score = 0;

        foreach ($questions as $question) {
            $selected = $submittedAnswers[$question->id] ?? null;

            if ($selected === null) {
                continue;
            }

            $answers[$question->id] = (int) $selected;

            if ((int) $selected === $question->correct_option) {
                $score++;
            }
        }

        $attempt = QuizAttempt::create([
            'user_id' => $request->user()->id,
            'physics_quiz_id' => $quiz->id,
            'score' => $score,
            'total_questions' => $questions->count(),
            'completed_at' => now(),
            'started_at' => now()->setTimestamp($activeQuiz['started_at']),
            'duration_seconds' => $elapsed,
            'answers' => $answers,
        ]);

        return redirect()->route('quizzes.result', $attempt);
    }

    public function result(QuizAttempt $attempt): View
    {
        abort_unless($attempt->user_id === auth()->id(), 403);
        abort_if($attempt->quiz === null, 404);

        $questions = $attempt->quiz->questions;
        $review = $questions->map(fn ($question) => [
            'prompt' => $question->prompt,
            'options' => $question->options,
            'selected_option' => $attempt->answers[$question->id] ?? null,
            'correct_option' => $question->correct_option,
            'explanation' => $question->explanation,
        ]);

        return view('quizzes.result', [
            'attempt' => $attempt,
            'quiz' => $attempt->quiz,
            'review' => $review,
        ]);
    }
}
