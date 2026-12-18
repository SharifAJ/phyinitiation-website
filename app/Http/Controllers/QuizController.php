<?php

namespace App\Http\Controllers;

use App\Models\QuizAttempt;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuizController extends Controller
{
    private const DURATION_SECONDS = 600;

    private const SUBMISSION_GRACE_SECONDS = 5;

    private const QUESTIONS = [
        [
            'question' => 'A cyclist travels 120 metres in 20 seconds. What is their average speed?',
            'choices' => ['4 m/s', '6 m/s', '20 m/s', '2 m/s'],
            'answer' => 1,
            'explanation' => 'Average speed is distance divided by time: 120 ÷ 20 = 6 m/s.',
        ],
        [
            'question' => 'Which quantity is measured in newtons?',
            'choices' => ['Energy', 'Power', 'Force', 'Pressure'],
            'answer' => 2,
            'explanation' => 'The newton (N) is the SI unit of force.',
        ],
        [
            'question' => 'A 2 kg object accelerates at 3 m/s². What is the resultant force?',
            'choices' => ['1.5 N', '5 N', '6 N', '9 N'],
            'answer' => 2,
            'explanation' => 'Newton’s second law gives F = ma = 2 × 3 = 6 N.',
        ],
        [
            'question' => 'What happens to the frequency of a wave when its speed and wavelength stay constant?',
            'choices' => ['It increases', 'It decreases', 'It stays the same', 'It becomes zero'],
            'answer' => 2,
            'explanation' => 'Wave speed is v = fλ. If v and λ are unchanged, f is unchanged.',
        ],
        [
            'question' => 'In a series circuit, which quantity is the same through every component?',
            'choices' => ['Current', 'Potential difference', 'Resistance', 'Power'],
            'answer' => 0,
            'explanation' => 'A series circuit has a single path, so the current is the same throughout.',
        ],
    ];

    public function index(): View
    {
        return view('quizzes.index', ['questionCount' => count(self::QUESTIONS)]);
    }

    public function show(): View
    {
        request()->session()->put('physics_quiz_started_at', now()->timestamp);

        $questions = array_map(
            fn (array $question): array => [
                'question' => $question['question'],
                'choices' => $question['choices'],
            ],
            self::QUESTIONS,
        );

        return view('quizzes.show', compact('questions'));
    }

    public function submit(Request $request): RedirectResponse
    {
        $startedAt = $request->session()->pull('physics_quiz_started_at');
        $now = now()->timestamp;
        abort_if(! is_int($startedAt) || $startedAt > $now, 419, 'This quiz session has expired. Please start again.');

        $validated = $request->validate([
            'answers' => ['nullable', 'array'],
            'answers.*' => ['nullable', 'integer', 'between:0,3'],
        ]);

        $expired = $now - $startedAt > self::DURATION_SECONDS + self::SUBMISSION_GRACE_SECONDS;
        $answers = $expired ? [] : ($validated['answers'] ?? []);
        $score = 0;

        foreach (self::QUESTIONS as $index => $question) {
            if (isset($answers[$index]) && (int) $answers[$index] === $question['answer']) {
                $score++;
            }
        }

        $attempt = QuizAttempt::create([
            'user_id' => Auth::id(),
            'score' => $score,
            'total_questions' => count(self::QUESTIONS),
            'completed_at' => now(),
        ]);

        return redirect()->route('quizzes.result', $attempt);
    }

    public function result(QuizAttempt $attempt): View
    {
        abort_unless($attempt->user_id === Auth::id(), 403);

        $review = array_map(
            fn (array $question, int $index): array => [
                'question' => $question['question'],
                'correct_answer' => $question['choices'][$question['answer']],
                'explanation' => $question['explanation'],
            ],
            self::QUESTIONS,
            array_keys(self::QUESTIONS),
        );

        return view('quizzes.result', compact('attempt', 'review'));
    }
}
