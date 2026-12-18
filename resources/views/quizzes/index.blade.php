@extends('layouts.site')

@section('title', 'Physics quizzes')

@section('content')
    <section class="page-hero section-wrap">
        <div class="eyebrow"><span class="eyebrow-line"></span>Test what you know</div>
        <h1>A little practice goes a long way.</h1>
        <p>Try a short quiz, check your understanding and keep a record of your result in your student space.</p>
    </section>
    <section class="quiz-list section-wrap">
        <article class="quiz-card">
            <div class="quiz-card-art" aria-hidden="true"><span>F = ma</span><span>✳</span><i></i></div>
            <div class="quiz-card-copy">
                <div class="feature-number">STARTER QUIZ · {{ $questionCount }} QUESTIONS · 10 MINUTES</div>
                <h2>Physics foundations</h2>
                <p>Warm up with motion, forces, waves and simple circuits. See explanations for every answer when you finish.</p>
                <a class="button button-dark" href="{{ route('quizzes.show') }}">Start this quiz <span aria-hidden="true">↗</span></a>
                @guest <p class="quiz-signin">You’ll need a free student account to save your result. <a href="{{ route('register') }}">Create one here.</a></p> @endguest
            </div>
        </article>
    </section>
@endsection
