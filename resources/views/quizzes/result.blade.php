@extends('layouts.site')

@section('title', 'Quiz results')

@section('content')
    <section class="result-hero section-wrap">
        <div class="eyebrow"><span class="eyebrow-line"></span>PHYSICS FOUNDATIONS · RESULTS</div>
        <div class="score-badge">{{ $attempt->score }}<span>/ {{ $attempt->total_questions }}</span></div>
        <h1>{{ $attempt->score === $attempt->total_questions ? 'Brilliant work.' : 'Good work showing up.' }}</h1>
        <p>You got {{ $attempt->score }} out of {{ $attempt->total_questions }} questions right. Review each explanation below, then try again whenever you’re ready.</p>
        <a class="button button-dark" href="{{ route('dashboard') }}">Back to my learning <span aria-hidden="true">↗</span></a>
    </section>
    <section class="review-section section-wrap">
        <div class="section-kicker">LEARN FROM EVERY ANSWER</div>
        <h2>Quick answer review</h2>
        @foreach ($review as $item)
            <article class="review-card">
                <div class="review-number">0{{ $loop->iteration }}</div>
                <div><h3>{{ $item['question'] }}</h3><p class="correct-answer"><span aria-hidden="true">✓</span> {{ $item['correct_answer'] }}</p><p>{{ $item['explanation'] }}</p></div>
            </article>
        @endforeach
    </section>
@endsection
