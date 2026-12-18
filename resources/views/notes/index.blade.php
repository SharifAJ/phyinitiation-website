@extends('layouts.site')

@section('title', 'Physics study notes')

@section('content')
    <section class="page-hero section-wrap">
        <div class="eyebrow"><span class="eyebrow-line"></span>Free physics study notes</div>
        <h1>Clear notes for the topics that matter.</h1>
        <p>Read topic guides online, work through examples and use your free student account to download a printable PDF.</p>
    </section>
    <section class="section-wrap resource-section">
        <form class="filter-form" method="GET" action="{{ route('notes.index') }}">
            <label for="grade-filter">Filter by learning level</label>
            <select id="grade-filter" name="grade">
                <option value="">All levels</option>
                <option value="11" @selected($grade === '11')>Class 11</option>
                <option value="12" @selected($grade === '12')>Class 12</option>
                <option value="entrance" @selected($grade === 'entrance')>JEE / NEET</option>
            </select>
            <button class="button button-small button-dark" type="submit">Apply filter</button>
            @if ($grade)
                <a class="text-link" href="{{ route('notes.index') }}">Clear filter <span aria-hidden="true">×</span></a>
            @endif
        </form>
        <div class="resource-grid">
            @forelse ($notes as $note)
                <article class="resource-card">
                    <span class="feature-number">{{ $note->grade === 'entrance' ? 'JEE · NEET' : 'CLASS '.$note->grade }} · STUDY NOTE</span>
                    <h2><a href="{{ route('notes.show', $note) }}">{{ $note->title }}</a></h2>
                    <p>{{ $note->summary }}</p>
                    <a class="text-link" href="{{ route('notes.show', $note) }}">Read the notes <span aria-hidden="true">→</span></a>
                </article>
            @empty
                <div class="empty-state"><h2>No notes match this filter yet.</h2><p>Choose another level or return to all study notes.</p><a class="text-link" href="{{ route('notes.index') }}">View all notes <span aria-hidden="true">→</span></a></div>
            @endforelse
        </div>
        {{ $notes->links() }}
    </section>
@endsection
