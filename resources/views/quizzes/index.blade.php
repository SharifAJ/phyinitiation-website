@extends('layouts.site')

@section('title', 'Physics quizzes')

@section('content')
    <section class="page-hero section-wrap">
        <div class="eyebrow"><span class="eyebrow-line"></span>Test what you know</div>
        <h1>A little practice goes a long way.</h1>
        <p>Choose a timed quiz, check your understanding and review explanations for every question. Sign in to save your results.</p>
    </section>
    <section class="quiz-list section-wrap">
        @forelse ($quizzes as $quiz)
            <article class="quiz-card">
                <div class="quiz-card-art" aria-hidden="true"><span>{{ $quiz->grade === 'entrance' ? 'JEE · NEET' : 'CLASS '.$quiz->grade }}</span><span>✳</span><i></i></div>
                <div class="quiz-card-copy">
                    <div class="feature-number">{{ $quiz->questions_count }} QUESTIONS · {{ $quiz->duration_minutes }} MINUTES</div>
                    <h2>{{ $quiz->title }}</h2>
                    <p>{{ $quiz->summary }}</p>
                    @if ($quiz->questions_count)
                        <a class="button button-dark" href="{{ route('quizzes.show', $quiz) }}">Start this quiz <span aria-hidden="true">↗</span></a>
                    @else
                        <span class="button button-dark" aria-disabled="true">Coming soon</span>
                    @endif
                    @guest <p class="quiz-signin">Sign in to save your score. <a href="{{ route('login') }}">Log in</a> or <a href="{{ route('register') }}">create a free account</a>.</p> @endguest
                </div>
            </article>
        @empty
            <div class="empty-state"><h2>New quizzes are on the way.</h2><p>Please check back soon for practice questions and explanations.</p></div>
        @endforelse
        @auth
            @if ($attempts->isNotEmpty())
                <div class="section-heading-row quiz-history-heading"><div><div class="section-kicker">YOUR HISTORY</div><h2>Recent attempts</h2></div></div>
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
            @endif
        @endauth
    </section>
@endsection
