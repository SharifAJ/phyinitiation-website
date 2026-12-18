@extends('layouts.site')

@section('title', 'My learning')

@section('content')
    <section class="dashboard-hero section-wrap">
        <div class="eyebrow"><span class="eyebrow-line"></span>YOUR STUDENT SPACE</div>
        <h1>Welcome back, {{ auth()->user()->name }}.</h1>
        <p>A little practice goes a long way. Pick up where you left off or try something new.</p>
        <a class="button button-orange" href="{{ route('quizzes.index') }}">Start a quiz <span aria-hidden="true">↗</span></a>
        @if (auth()->user()->is_admin)
            <a class="text-link" href="{{ route('admin.dashboard') }}">Open admin dashboard <span aria-hidden="true">→</span></a>
        @endif
    </section>
    <section class="dashboard-content section-wrap">
        <div class="section-heading-row"><div><div class="section-kicker">YOUR PROGRESS</div><h2>Recent quiz results</h2></div><a class="text-link" href="{{ route('quizzes.index') }}">Explore quizzes <span aria-hidden="true">→</span></a></div>
        @if ($attempts->isEmpty())
            <div class="empty-state"><span class="empty-symbol" aria-hidden="true">?</span><h3>Your first result is waiting.</h3><p>Choose a quiz to check your understanding. Your score and answer explanations will be saved here.</p><a class="button button-dark" href="{{ route('quizzes.index') }}">Browse quizzes <span aria-hidden="true">↗</span></a></div>
        @else
            <div class="results-list">
                @foreach ($attempts as $attempt)
                    <a class="result-row" href="{{ route('quizzes.result', $attempt) }}">
                        <span class="result-icon" aria-hidden="true">✳</span>
                        <span class="result-title">{{ $attempt->quiz?->title ?? 'Physics quiz' }}</span>
                        <span class="result-date">{{ $attempt->completed_at?->format('M j, Y') }}</span>
                        <span class="result-score">{{ $attempt->score }} / {{ $attempt->total_questions }} <span aria-hidden="true">→</span></span>
                    </a>
                @endforeach
            </div>
            {{ $attempts->links() }}
        @endif
    </section>
@endsection
