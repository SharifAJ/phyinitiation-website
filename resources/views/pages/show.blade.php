@extends('layouts.site')

@section('title', ucfirst($slug))

@section('content')
    <section class="page-hero section-wrap">
        <div class="eyebrow"><span class="eyebrow-line"></span>{{ $page['eyebrow'] }}</div>
        <h1>{{ $page['title'] }}</h1>
        <p>{{ $page['intro'] }}</p>
    </section>
    <section class="page-cards section-wrap">
        @foreach ($page['cards'] as $card)
            <article class="page-card">
                <span class="feature-number">{{ $card['number'] }} / {{ strtoupper($slug) }}</span>
                <span class="page-card-symbol" aria-hidden="true">{{ ['✳', '∿', '↗'][$loop->index] }}</span>
                <h2>{{ $card['title'] }}</h2>
                <p>{{ $card['copy'] }}</p>
            </article>
        @endforeach
    </section>
    <section class="page-cta section-wrap">
        <div><div class="section-kicker">KEEP GOING</div><h2>There’s always another question.</h2></div>
        <a class="button button-orange" href="{{ $slug === 'classes' ? route('contact') : route('quizzes.index') }}">
            {{ $slug === 'classes' ? 'Ask about classes' : 'Try a quiz' }} <span aria-hidden="true">↗</span>
        </a>
    </section>
@endsection
