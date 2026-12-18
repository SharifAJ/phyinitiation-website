@extends('layouts.site')

@section('title', 'Understand physics, one idea at a time')
@section('description', 'Clear explanations, thoughtful practice and a calmer way to learn physics.')

@section('content')
    <section class="hero">
        <div class="hero-copy">
            <div class="eyebrow"><span class="eyebrow-line"></span> A brighter way to learn</div>
            <h1>The universe is full of <span class="highlight">questions.</span><br>Let’s make sense of them.</h1>
            <p class="hero-intro">Physics is all around you. Start with a clear explanation, follow your curiosity, and build understanding that sticks.</p>
            <div class="hero-actions">
                <a class="button button-orange" href="{{ route('pages.show', 'notes') }}">Explore study notes <span aria-hidden="true">↗</span></a>
                <a class="text-link" href="{{ route('pages.show', 'about') }}">Our approach <span aria-hidden="true">→</span></a>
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
        <div class="section-kicker">PHYSICS, WITHOUT THE MYSTERY</div>
        <div class="intro-grid">
            <h2>Understand the idea.<br><span>Then the equation.</span></h2>
            <div class="intro-text">
                <p>Physics isn’t just a collection of formulas. It’s a way of seeing how things move, change and fit together.</p>
                <a class="text-link" href="{{ route('pages.show', 'about') }}">Get to know us <span aria-hidden="true">→</span></a>
            </div>
        </div>
        <div class="feature-grid">
            <a class="feature-card" href="{{ route('pages.show', 'notes') }}">
                <span class="feature-number">01 / REVISIT</span>
                <span class="feature-icon icon-notes" aria-hidden="true"><span></span><span></span><span></span></span>
                <h3>Notes that connect the dots</h3>
                <p>Clear topic guides to help you revise and make the bigger picture click.</p>
                <span class="card-arrow" aria-hidden="true">↗</span>
            </a>
            <a class="feature-card" href="{{ route('pages.show', 'classes') }}">
                <span class="feature-number">02 / LEARN</span>
                <span class="feature-icon icon-class" aria-hidden="true">∿</span>
                <h3>Classes built around clarity</h3>
                <p>Take the time to understand the why, then practise applying what you know.</p>
                <span class="card-arrow" aria-hidden="true">↗</span>
            </a>
            <a class="feature-card" href="{{ route('quizzes.index') }}">
                <span class="feature-number">03 / PRACTISE</span>
                <span class="feature-icon icon-quiz" aria-hidden="true">?</span>
                <h3>Little quizzes, big insights</h3>
                <p>Check your understanding and see what to focus on next.</p>
                <span class="card-arrow" aria-hidden="true">↗</span>
            </a>
        </div>
    </section>

    <section class="quote-band">
        <div class="quote-mark" aria-hidden="true">“</div>
        <blockquote>The important thing is to never stop questioning.</blockquote>
        <div class="quote-attribution"><span></span> KEEP YOUR CURIOSITY CLOSE</div>
        <div class="quote-decoration" aria-hidden="true">?</div>
    </section>

    <section class="start-section section-wrap">
        <div class="start-copy">
            <div class="section-kicker">YOUR NEXT STEP</div>
            <h2>Curiosity looks good<br>on you.</h2>
            <p>Make a free student account to try a quiz and keep your results together.</p>
            <a class="button button-dark" href="{{ route('register') }}">Create your account <span aria-hidden="true">↗</span></a>
        </div>
        <div class="start-card">
            <div class="start-card-top"><span>THE FIRST QUESTION</span><span class="start-spark">✳</span></div>
            <p>If you drop a ball, what pulls it toward the ground?</p>
            <div class="start-options"><span><i>A</i> Magnetism</span><span class="option-correct"><i>B</i> Gravity <b>✓</b></span><span><i>C</i> Friction</span></div>
            <a class="text-link" href="{{ route('quizzes.index') }}">Try a quick quiz <span aria-hidden="true">→</span></a>
        </div>
    </section>

    <section class="bottom-cta">
        <div class="cta-orbit" aria-hidden="true"><span></span></div>
        <div><div class="section-kicker">READY WHEN YOU ARE</div><h2>There’s a whole world<br>waiting to make sense.</h2></div>
        <a class="button button-orange" href="{{ route('pages.show', 'notes') }}">Let’s get curious <span aria-hidden="true">↗</span></a>
    </section>
@endsection
