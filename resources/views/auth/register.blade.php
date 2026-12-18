@extends('layouts.site')

@section('title', 'Create your student account')

@section('content')
    <section class="auth-section section-wrap">
        <div class="auth-aside">
            <div class="eyebrow"><span class="eyebrow-line"></span>Your learning, in one place</div>
            <h1>Make room<br>for wonder.</h1>
            <p>Create an account to take quizzes and keep track of your scores.</p>
            <div class="auth-doodle" aria-hidden="true">∿ <span>✳</span> ↗</div>
        </div>
        <form class="form-card auth-card" action="{{ route('register.store') }}" method="POST">
            @csrf
            <div class="section-kicker">GET STARTED</div>
            <h2>Create your account</h2>
            <p class="form-intro">A few details and you’re ready to go.</p>
            <label>Your name <input name="name" value="{{ old('name') }}" autocomplete="name" required maxlength="120"></label>
            @error('name')<p class="field-error">{{ $message }}</p>@enderror
            <label>Email address <input type="email" name="email" value="{{ old('email') }}" autocomplete="email" required maxlength="255"></label>
            @error('email')<p class="field-error">{{ $message }}</p>@enderror
            <label>Password <input type="password" name="password" autocomplete="new-password" required minlength="8"></label>
            @error('password')<p class="field-error">{{ $message }}</p>@enderror
            <label>Confirm password <input type="password" name="password_confirmation" autocomplete="new-password" required minlength="8"></label>
            <button class="button button-orange button-full" type="submit">Create account <span aria-hidden="true">↗</span></button>
            <p class="form-footnote">Already have an account? <a href="{{ route('login') }}">Log in</a></p>
        </form>
    </section>
@endsection
