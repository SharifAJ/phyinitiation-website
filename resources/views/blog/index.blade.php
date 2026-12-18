@extends('layouts.site')

@section('title', 'Physics learning blog')

@section('content')
    <section class="page-hero section-wrap">
        <div class="eyebrow"><span class="eyebrow-line"></span>From the physics notebook</div>
        <h1>Ideas, explanations and study advice.</h1>
        <p>Short reads to help you build effective study habits and make sense of the physics you meet every day.</p>
    </section>
    <section class="section-wrap resource-section">
        <div class="resource-grid">
            @forelse ($posts as $post)
                <article class="resource-card blog-card">
                    <span class="feature-number">{{ $post->published_at?->format('M j, Y') }}</span>
                    <h2><a href="{{ route('blog.show', $post) }}">{{ $post->title }}</a></h2>
                    <p>{{ $post->excerpt }}</p>
                    <a class="text-link" href="{{ route('blog.show', $post) }}">Read article <span aria-hidden="true">→</span></a>
                </article>
            @empty
                <div class="empty-state"><h2>New articles are on the way.</h2><p>Please check back soon for physics learning tips and explanations.</p></div>
            @endforelse
        </div>
        {{ $posts->links() }}
    </section>
@endsection
