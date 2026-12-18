@extends('layouts.site')

@section('title', 'Contact')

@section('content')
    <section class="page-hero section-wrap">
        <div class="eyebrow"><span class="eyebrow-line"></span>We’d love to hear from you</div>
        <h1>Questions are always welcome.</h1>
        <p>Ask about classes, learning resources or anything physics. Your message is saved securely so the team can follow up.</p>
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
            <label>Name <input name="name" value="{{ old('name') }}" autocomplete="name" required maxlength="120"></label>
            @error('name')<p class="field-error">{{ $message }}</p>@enderror
            <label>Phone number <input type="tel" name="phone" value="{{ old('phone') }}" autocomplete="tel" required maxlength="32"></label>
            @error('phone')<p class="field-error">{{ $message }}</p>@enderror
            <label>Email address <input type="email" name="email" value="{{ old('email') }}" autocomplete="email" maxlength="255"></label>
            @error('email')<p class="field-error">{{ $message }}</p>@enderror
            <label>Your message <textarea name="message" rows="5" required maxlength="3000">{{ old('message') }}</textarea></label>
            @error('message')<p class="field-error">{{ $message }}</p>@enderror
            <button class="button button-dark" type="submit">Send your message <span aria-hidden="true">↗</span></button>
        </form>
    </section>
@endsection
