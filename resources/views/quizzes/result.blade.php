@extends('layouts.site')

@section('title', 'Results: '.$quiz->title)

@section('content')
    <section class="result-hero section-wrap">
        <div class="eyebrow"><span class="eyebrow-line"></span>{{ $quiz->title }} · RESULTS</div>
        <div class="score-badge">{{ $attempt->score }}<span>/ {{ $attempt->total_questions }}</span></div>
        <h1>{{ $attempt->score === $attempt->total_questions ? 'Brilliant work.' : 'Good work showing up.' }}</h1>
        <p>You got {{ $attempt->score }} out of {{ $attempt->total_questions }} questions right. Review the explanations below and try again whenever you’re ready.</p>
        <a class="button button-dark" href="{{ route('dashboard') }}">Back to my learning <span aria-hidden="true">↗</span></a>
    </section>
    <section class="review-section section-wrap">
        <div class="section-kicker">LEARN FROM EVERY ANSWER</div>
        <h2>Answer review</h2>
        @foreach ($review as $item)
            <article class="review-card">
                <div class="review-number">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</div>
                <div>
                    <h3>{{ $item['prompt'] }}</h3>
                    @if ($item['selected_option'] === null)
                        <p class="incorrect-answer">Not answered</p>
                    @elseif ($item['selected_option'] === $item['correct_option'])
                        <p class="correct-answer"><span aria-hidden="true">✓</span> Your answer: {{ $item['options'][$item['correct_option']] }}</p>
                    @else
                        <p class="incorrect-answer">Your answer: {{ $item['options'][$item['selected_option']] }}</p>
                        <p class="correct-answer"><span aria-hidden="true">✓</span> Correct answer: {{ $item['options'][$item['correct_option']] }}</p>
                    @endif
                    <p>{{ $item['explanation'] }}</p>
                </div>
            </article>
        @endforeach
    </section>
@endsection
