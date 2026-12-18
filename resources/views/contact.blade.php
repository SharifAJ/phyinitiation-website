@extends('layouts.site')

@section('title', 'Contact')

@section('content')
    <section class="page-hero section-wrap">
        <div class="eyebrow"><span class="eyebrow-line"></span>We’d love to hear from you</div>
        <h1>Questions are always welcome.</h1>
        <p>Ask about classes, learning resources or anything physics. Send a note and we’ll be in touch.</p>
    </section>
    <section class="contact-section section-wrap">
        <div class="contact-aside">
            <div class="contact-orbit" aria-hidden="true">✳</div>
            <h2>What’s on your mind?</h2>
            <p>Share a question, tell us what you’re learning, or ask about upcoming classes.</p>
            <div class="contact-aside-note"><span>✦</span> We usually reply as soon as we can.</div>
        </div>
        <form class="form-card" action="{{ route('contact.store') }}" method="POST">
            @csrf
            <div class="form-row">
                <label>Name <input name="name" value="{{ old('name') }}" autocomplete="name" required maxlength="120"></label>
                <label>Email <input type="email" name="email" value="{{ old('email') }}" autocomplete="email" required maxlength="255"></label>
            </div>
            @error('name')<p class="field-error">{{ $message }}</p>@enderror
            @error('email')<p class="field-error">{{ $message }}</p>@enderror
            <label>Subject <input name="subject" value="{{ old('subject') }}" required maxlength="160"></label>
            @error('subject')<p class="field-error">{{ $message }}</p>@enderror
            <label>Your message <textarea name="message" rows="5" required maxlength="3000">{{ old('message') }}</textarea></label>
            @error('message')<p class="field-error">{{ $message }}</p>@enderror
            <button class="button button-dark" type="submit">Send your message <span aria-hidden="true">↗</span></button>
        </form>
    </section>
@endsection
