@extends('layouts.site')

@section('title', 'About the academy')

@section('content')
    <section class="page-hero section-wrap">
        <div class="eyebrow"><span class="eyebrow-line"></span>About {{ $academy['name'] }}</div>
        <h1>Physics made clearer, one concept at a time.</h1>
        <p>{{ $academy['name'] }} supports students in classes 11 and 12, along with learners preparing for JEE and NEET. The focus is on understanding concepts, practising carefully and building confidence with the subject.</p>
    </section>
    <section class="section-wrap about-grid">
        <article class="page-card"><span class="feature-number">THE APPROACH</span><h2>Start with the concept</h2><p>Lessons connect diagrams, physical intuition and equations so students can understand when a method applies, not just memorise a formula.</p></article>
        <article class="page-card"><span class="feature-number">THE RESOURCES</span><h2>Learn, practise, review</h2><p>Topic notes, class lesson guides, timed quizzes and worked explanations provide several ways to revisit each idea.</p></article>
        <article class="page-card"><span class="feature-number">THE STUDENTS</span><h2>Class 11, 12, JEE and NEET</h2><p>Materials are organised for senior secondary physics and entrance-exam preparation. Students can keep quiz scores in a free account.</p></article>
    </section>
    <section class="section-wrap teacher-panel">
        <div>
            <div class="section-kicker">YOUR PHYSICS LEARNING SPACE</div>
            <h2>{{ $academy['teacher']['name'] ?: 'Teaching team' }}</h2>
            @if ($academy['teacher']['credentials'])
                <p class="teacher-credentials">{{ $academy['teacher']['credentials'] }}</p>
            @endif
            <p>{{ $academy['teacher']['bio'] ?: 'The academy provides clear, structured learning resources for students studying physics in Raipur and beyond.' }}</p>
            <a class="button button-dark" href="{{ route('contact') }}">Ask about learning with us <span aria-hidden="true">↗</span></a>
        </div>
        <aside class="academy-details">
            <div class="section-kicker">ACADEMY DETAILS</div>
            <p><strong>Location</strong><br>{{ $academy['city'] }}, {{ $academy['state'] }}</p>
            @if ($academy['contact']['class_times'])
                <p><strong>Class times</strong><br>{{ $academy['contact']['class_times'] }}</p>
            @endif
            @if ($academy['contact']['phone'])
                <p><strong>Phone</strong><br><a href="tel:{{ preg_replace('/[^0-9+]/', '', $academy['contact']['phone']) }}">{{ $academy['contact']['phone'] }}</a></p>
            @endif
            @if ($academy['contact']['email'])
                <p><strong>Email</strong><br><a href="mailto:{{ $academy['contact']['email'] }}">{{ $academy['contact']['email'] }}</a></p>
            @endif
            @if ($academy['contact']['address'])
                <p><strong>Address</strong><br>{{ $academy['contact']['address'] }}</p>
            @endif
            @if ($academy['contact']['maps_url'])
                <a class="text-link" href="{{ $academy['contact']['maps_url'] }}" target="_blank" rel="noopener noreferrer">Open map <span aria-hidden="true">↗</span></a>
            @endif
        </aside>
    </section>
@endsection
