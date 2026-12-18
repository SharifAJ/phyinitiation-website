@extends('layouts.site')

@section('title', 'Log in')

@section('content')
    <section class="auth-section section-wrap">
        <div class="auth-aside">
            <div class="eyebrow"><span class="eyebrow-line"></span>Good to have you back</div>
            <h1>Pick up<br>where you left off.</h1>
            <p>Your next bright idea could be just one question away.</p>
            <div class="auth-doodle" aria-hidden="true">∿ <span>✳</span> ↗</div>
        </div>
        <form class="form-card auth-card" action="{{ route('login.store') }}" method="POST">
            @csrf
            <div class="section-kicker">WELCOME BACK</div>
            <h2>Log in to your account</h2>
            <p class="form-intro">Your learning journey is right where you left it.</p>
            <label>Email address <input type="email" name="email" value="{{ old('email') }}" autocomplete="email" required></label>
            @error('email')<p class="field-error">{{ $message }}</p>@enderror
            <label>Password <input type="password" name="password" autocomplete="current-password" required></label>
            @error('password')<p class="field-error">{{ $message }}</p>@enderror
            <label class="checkbox-label"><input type="checkbox" name="remember" value="1"> Keep me logged in</label>
            <button class="button button-dark button-full" type="submit">Log in <span aria-hidden="true">↗</span></button>
            <p class="form-footnote">New here? <a href="{{ route('register') }}">Create a free account</a></p>
        </form>
    </section>
@endsection
