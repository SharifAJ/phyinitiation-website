@extends('layouts.site')

@section('title', 'Recorded physics classes')

@section('content')
    <section class="page-hero section-wrap">
        <div class="eyebrow"><span class="eyebrow-line"></span>Recorded classes and lesson guides</div>
        <h1>Take a closer look at each concept.</h1>
        <p>Explore lesson notes for physics topics. When a recording is available, you can watch it from the lesson page.</p>
    </section>
    <section class="section-wrap resource-section">
        <div class="resource-grid">
            @forelse ($classes as $lesson)
                <article class="resource-card">
                    <span class="feature-number">{{ $lesson->grade === 'entrance' ? 'JEE · NEET' : 'CLASS '.$lesson->grade }} · {{ $lesson->topic }}</span>
                    <h2><a href="{{ route('classes.show', $lesson) }}">{{ $lesson->title }}</a></h2>
                    <p>{{ $lesson->summary }}</p>
                    @if ($lesson->members_only)
                        <span class="resource-hint">Student access</span>
                    @endif
                    <a class="text-link" href="{{ route('classes.show', $lesson) }}">Open lesson <span aria-hidden="true">→</span></a>
                </article>
            @empty
                <div class="empty-state"><h2>New lessons are being prepared.</h2><p>Please check back soon for physics class guides and recordings.</p></div>
            @endforelse
        </div>
        {{ $classes->links() }}
    </section>
@endsection
