@extends('layouts.site')

@section('title', $note->title)
@section('description', $note->summary)

@section('content')
    <article class="section-wrap article-page">
        <div class="eyebrow"><span class="eyebrow-line"></span>{{ $note->grade === 'entrance' ? 'JEE · NEET' : 'CLASS '.$note->grade }} · STUDY NOTE</div>
        <h1>{{ $note->title }}</h1>
        <p class="article-lead">{{ $note->summary }}</p>
        <div class="article-actions">
            @auth
                <a class="button button-orange" href="{{ route('notes.download', $note) }}">Download printable PDF <span aria-hidden="true">↓</span></a>
            @else
                <a class="button button-dark" href="{{ route('notes.download', $note) }}">Log in to download PDF <span aria-hidden="true">↗</span></a>
                <span class="resource-hint">Reading these notes is free. Sign in to download a copy.</span>
            @endauth
        </div>
        <div class="prose-content">{!! $bodyHtml !!}</div>
        <a class="text-link back-link" href="{{ route('notes.index') }}">All study notes <span aria-hidden="true">←</span></a>
    </article>
@endsection
