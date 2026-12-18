@extends('layouts.site')

@section('title', $lesson->title)
@section('description', $lesson->summary)

@section('content')
    <article class="section-wrap article-page">
        <div class="eyebrow"><span class="eyebrow-line"></span>{{ $lesson->grade === 'entrance' ? 'JEE · NEET' : 'CLASS '.$lesson->grade }} · {{ $lesson->topic }}</div>
        <h1>{{ $lesson->title }}</h1>
        <p class="article-lead">{{ $lesson->summary }}</p>
        @if ($embedUrl && (! $lesson->members_only || auth()->check()))
            <div class="video-frame"><iframe src="{{ $embedUrl }}" title="{{ $lesson->title }} video" loading="lazy" referrerpolicy="strict-origin-when-cross-origin" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe></div>
        @elseif ($lesson->video_path && (! $lesson->members_only || auth()->check()))
            <video class="uploaded-video" controls preload="metadata">
                <source src="{{ route('classes.video', $lesson) }}" type="video/mp4">
                Your browser does not support video playback.
            </video>
        @elseif ($lesson->members_only && auth()->guest())
            <div class="notice-panel"><h2>Student access</h2><p>Sign in to access this class recording.</p><a class="button button-dark" href="{{ route('login') }}">Log in <span aria-hidden="true">↗</span></a></div>
        @else
            <div class="notice-panel"><h2>Lesson recording coming soon</h2><p>This lesson guide is ready to study; its recorded video will be added when available.</p></div>
        @endif
        @if ($lesson->lesson_notes)
            <div class="prose-content"><h2>Lesson guide</h2>{!! \Illuminate\Support\Str::markdown($lesson->lesson_notes, ['html_input' => 'strip', 'allow_unsafe_links' => false]) !!}</div>
        @endif
        <a class="text-link back-link" href="{{ route('classes.index') }}">All classes <span aria-hidden="true">←</span></a>
    </article>
@endsection
