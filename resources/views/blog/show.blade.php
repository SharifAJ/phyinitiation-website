@extends('layouts.site')

@section('title', $post->title)
@section('description', $post->excerpt)

@section('content')
    <article class="section-wrap article-page">
        <div class="eyebrow"><span class="eyebrow-line"></span>FROM THE PHYSICS NOTEBOOK · {{ $post->published_at?->format('M j, Y') }}</div>
        <h1>{{ $post->title }}</h1>
        <p class="article-lead">{{ $post->excerpt }}</p>
        @if ($post->cover_path)
            <img class="article-cover" src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($post->cover_path) }}" alt="">
        @endif
        <div class="prose-content">{!! \Illuminate\Support\Str::markdown($post->body, ['html_input' => 'strip', 'allow_unsafe_links' => false]) !!}</div>
        <a class="text-link back-link" href="{{ route('blog.index') }}">All articles <span aria-hidden="true">←</span></a>
    </article>
@endsection
