@extends('layouts.site')

@section('title', 'Admin dashboard')

@section('content')
    <section class="page-hero section-wrap admin-hero">
        <div class="eyebrow"><span class="eyebrow-line"></span>CONTENT ADMINISTRATION</div>
        <h1>Academy dashboard</h1>
        <p>Manage learning resources, student access and incoming enquiries.</p>
    </section>
    <section class="section-wrap admin-section">
        <div class="admin-count-grid">
            @foreach (['notes' => 'Study notes', 'classes' => 'Classes', 'quizzes' => 'Quizzes', 'blog' => 'Blog posts', 'gallery' => 'Gallery items', 'enquiries' => 'Enquiries', 'students' => 'Students'] as $section => $label)
                <a class="admin-count-card" href="{{ route('admin.section', $section) }}">
                    <span class="feature-number">{{ $label }}</span>
                    <strong>{{ $counts[$section === 'blog' ? 'posts' : $section] }}</strong>
                    <span class="text-link">Manage <span aria-hidden="true">→</span></span>
                </a>
            @endforeach
        </div>
        <div class="section-heading-row admin-list-heading"><div><div class="section-kicker">LATEST MESSAGES</div><h2>Recent enquiries</h2></div><a class="text-link" href="{{ route('admin.section', 'enquiries') }}">All enquiries <span aria-hidden="true">→</span></a></div>
        @forelse ($recentEnquiries as $enquiry)
            <article class="admin-enquiry">
                <div><strong>{{ $enquiry->name }}</strong><span>{{ $enquiry->created_at->format('M j, Y · g:i a') }}</span></div>
                <p>{{ $enquiry->message }}</p>
                <div class="admin-contact-details">
                    @if ($enquiry->phone)<a href="tel:{{ $enquiry->phone }}">{{ $enquiry->phone }}</a>@endif
                    @if ($enquiry->email)<a href="mailto:{{ $enquiry->email }}">{{ $enquiry->email }}</a>@endif
                </div>
            </article>
        @empty
            <div class="empty-state"><p>There are no enquiries yet.</p></div>
        @endforelse
    </section>
@endsection
