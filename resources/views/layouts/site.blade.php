<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f8f7f2">
    <meta name="description" content="@yield('description', 'Clear explanations, useful practice and a more intuitive way to learn physics.')">
    <title>@yield('title', 'Initiation of Physics') — Initiation of Physics</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/site.css') }}">
    <script src="{{ asset('js/site.js') }}" defer></script>
</head>
<body>
    <a class="skip-link" href="#main">Skip to content</a>
    <header class="site-header">
        <div class="header-inner">
            <a class="brand" href="{{ route('home') }}" aria-label="Initiation of Physics home">
                <span class="brand-mark" aria-hidden="true"><span></span><span></span><span></span></span>
                <span class="brand-name">initiation<span>of physics</span></span>
            </a>
            <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="primary-nav">
                <span class="sr-only">Toggle navigation</span><span></span><span></span>
            </button>
            <nav class="primary-nav" id="primary-nav" aria-label="Main navigation">
                <a href="{{ route('home') }}" @class(['active' => request()->routeIs('home')])>Home</a>
                <a href="{{ route('pages.show', 'about') }}" @class(['active' => request()->route('page') === 'about'])>About</a>
                <a href="{{ route('pages.show', 'notes') }}" @class(['active' => request()->route('page') === 'notes'])>Notes</a>
                <a href="{{ route('pages.show', 'classes') }}" @class(['active' => request()->route('page') === 'classes'])>Classes</a>
                <a href="{{ route('quizzes.index') }}" @class(['active' => request()->routeIs('quizzes.*')])>Quiz</a>
                <a href="{{ route('pages.show', 'blog') }}" @class(['active' => request()->route('page') === 'blog'])>Blog</a>
                <a href="{{ route('contact') }}" @class(['active' => request()->routeIs('contact*')])>Contact</a>
            </nav>
            <div class="header-actions">
                @auth
                    <a class="login-link" href="{{ route('dashboard') }}">My learning</a>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="button button-small button-dark" type="submit">Log out</button>
                    </form>
                @else
                    <a class="login-link" href="{{ route('login') }}">Log in</a>
                    <a class="button button-small button-dark" href="{{ route('register') }}">Join for free <span aria-hidden="true">↗</span></a>
                @endauth
            </div>
        </div>
    </header>

    <main id="main">
        @if (session('status'))
            <div class="flash-message" role="status">{{ session('status') }}</div>
        @endif
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="footer-main">
            <div class="footer-brand">
                <a class="brand brand-light" href="{{ route('home') }}">
                    <span class="brand-mark" aria-hidden="true"><span></span><span></span><span></span></span>
                    <span class="brand-name">initiation<span>of physics</span></span>
                </a>
                <p>Making the ideas behind the universe a little easier to understand.</p>
            </div>
            <div class="footer-links">
                <span class="footer-heading">Explore</span>
                <a href="{{ route('pages.show', 'notes') }}">Study notes</a>
                <a href="{{ route('pages.show', 'classes') }}">Classes</a>
                <a href="{{ route('quizzes.index') }}">Quizzes</a>
            </div>
            <div class="footer-links">
                <span class="footer-heading">Get in touch</span>
                <a href="{{ route('pages.show', 'about') }}">About us</a>
                <a href="{{ route('pages.show', 'blog') }}">From the notebook</a>
                <a href="{{ route('contact') }}">Contact</a>
            </div>
            <div class="footer-note">
                <span class="footer-heading">Keep wondering.</span>
                <p>One question at a time, the world starts to make sense.</p>
                <a class="text-link text-link-light" href="{{ route('register') }}">Start learning <span aria-hidden="true">↗</span></a>
            </div>
        </div>
        <div class="footer-bottom">
            <span>© {{ date('Y') }} Initiation of Physics</span>
            <span>Built for curious minds.</span>
        </div>
    </footer>
</body>
</html>
