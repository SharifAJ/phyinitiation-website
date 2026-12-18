@extends('layouts.site')

@section('title', 'Understand physics, one idea at a time')
@section('description', 'Clear explanations, thoughtful practice and a calmer way to learn physics.')

@section('content')
    <section class="hero">
        <div class="hero-copy">
            <div class="eyebrow"><span class="eyebrow-line"></span> Physics for classes 11 &amp; 12, JEE and NEET</div>
            <h1>Understand the world through <span class="highlight">physics.</span></h1>
            <p class="hero-intro">Build strong fundamentals with clear notes, structured lessons and focused practice designed for curious students.</p>
            <div class="hero-actions">
                <a class="button button-orange" href="{{ route('notes.index') }}">Explore study notes <span aria-hidden="true">↗</span></a>
                <a class="text-link" href="{{ route('about') }}">Our approach <span aria-hidden="true">→</span></a>
            </div>
            <div class="hero-footnote"><span class="tiny-orbit" aria-hidden="true">✳</span> Physics for the curious, at every level.</div>
        </div>
        <div class="hero-art" aria-label="Illustration of an orbiting planet">
            <div class="art-caption"><span class="caption-dot"></span> EVERYTHING IS CONNECTED</div>
            <div class="orbit orbit-one"></div>
            <div class="orbit orbit-two"></div>
            <div class="orbit orbit-three"></div>
            <div class="planet"><span class="planet-core"></span><span class="planet-ring"></span></div>
            <span class="art-star star-one">✳</span>
            <span class="art-star star-two">✦</span>
            <span class="art-star star-three">·</span>
            <span class="art-label label-one">F = ma</span>
            <span class="art-label label-two">E = mc²</span>
            <div class="art-note"><span class="note-icon">↗</span><span>Follow the<br>curiosity.</span></div>
            <span class="art-axis axis-x"></span><span class="art-axis axis-y"></span>
        </div>
        <div class="hero-bottom">
            <span>FROM THE VERY SMALL</span><span class="hero-bottom-line"></span><span>TO THE INFINITE</span>
        </div>
    </section>

    <section class="intro-section section-wrap">
        <div class="section-kicker">A COMPLETE PLACE TO LEARN</div>
        <div class="intro-grid">
            <h2>Understand the idea.<br><span>Then the equation.</span></h2>
            <div class="intro-text">
                <p>Learn at your pace with study notes, recorded lessons, quizzes and a growing collection of visual explanations.</p>
                <a class="text-link" href="{{ route('about') }}">Get to know us <span aria-hidden="true">→</span></a>
            </div>
        </div>
        <div class="feature-grid">
            <a class="feature-card" href="{{ route('notes.index') }}">
                <span class="feature-number">01 / REVISIT</span>
                <span class="feature-icon icon-notes" aria-hidden="true"><span></span><span></span><span></span></span>
                <h3>Notes that connect the dots</h3>
                <p>{{ $notes->count() }} structured topic guides with worked examples and revision points.</p>
                <span class="card-arrow" aria-hidden="true">↗</span>
            </a>
            <a class="feature-card" href="{{ route('classes.index') }}">
                <span class="feature-number">02 / LEARN</span>
                <span class="feature-icon icon-class" aria-hidden="true">∿</span>
                <h3>Classes built around clarity</h3>
                <p>{{ $classes->count() }} lesson guides for mechanics, waves, optics and electricity.</p>
                <span class="card-arrow" aria-hidden="true">↗</span>
            </a>
            <a class="feature-card" href="{{ route('quizzes.index') }}">
                <span class="feature-number">03 / PRACTISE</span>
                <span class="feature-icon icon-quiz" aria-hidden="true">?</span>
                <h3>Little quizzes, big insights</h3>
                <p>{{ $quizzes->count() }} timed quizzes with detailed answer explanations.</p>
                <span class="card-arrow" aria-hidden="true">↗</span>
            </a>
        </div>
    </section>

    <section class="quote-band">
        <div class="quote-mark" aria-hidden="true">“</div>
        <blockquote>Good physics starts with a good question.</blockquote>
        <div class="quote-attribution"><span></span> KEEP YOUR CURIOSITY CLOSE</div>
        <div class="quote-decoration" aria-hidden="true">?</div>
    </section>

    <section class="start-section section-wrap">
        <div class="start-copy">
            <div class="section-kicker">YOUR NEXT STEP</div>
            <h2>Curiosity looks good<br>on you.</h2>
            <p>Create a free student account to take quizzes, review explanations and keep your results together.</p>
            <a class="button button-dark" href="{{ route('register') }}">Create your account <span aria-hidden="true">↗</span></a>
        </div>
        <div class="start-card">
            <div class="start-card-top"><span>THE FIRST QUESTION</span><span class="start-spark">✳</span></div>
            <p>If you drop a ball, what pulls it toward the ground?</p>
            <div class="start-options"><span><i>A</i> Magnetism</span><span class="option-correct"><i>B</i> Gravity <b>✓</b></span><span><i>C</i> Friction</span></div>
            <a class="text-link" href="{{ route('quizzes.index') }}">Browse all quizzes <span aria-hidden="true">→</span></a>
        </div>
    </section>

    <section class="section-wrap content-preview">
        <div class="section-heading-row">
            <div><div class="section-kicker">START EXPLORING</div><h2>Learn something new today.</h2></div>
            <a class="text-link" href="{{ route('notes.index') }}">All study notes <span aria-hidden="true">→</span></a>
        </div>
        <div class="feature-grid">
            @forelse ($notes as $note)
                <a class="feature-card" href="{{ route('notes.show', $note) }}">
                    <span class="feature-number">CLASS {{ $note->grade }} · STUDY NOTE</span>
                    <h3>{{ $note->title }}</h3>
                    <p>{{ $note->summary }}</p>
                    <span class="card-arrow" aria-hidden="true">↗</span>
                </a>
            @empty
                <p>New learning notes are being prepared. Please check back soon.</p>
            @endforelse
        </div>
    </section>

    <section class="bottom-cta">
        <div class="cta-orbit" aria-hidden="true"><span></span></div>
        <div><div class="section-kicker">READY WHEN YOU ARE</div><h2>There’s a whole world<br>waiting to make sense.</h2></div>
        <a class="button button-orange" href="{{ route('notes.index') }}">Let’s get curious <span aria-hidden="true">↗</span></a>
    </section>
@endsection
