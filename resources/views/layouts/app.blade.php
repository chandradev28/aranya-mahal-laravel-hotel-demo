<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#183d34">
    <meta name="description" content="An intimate fictional heritage resort concept in Jaipur, Rajasthan. Explore considered stays, courtyard dining and a slower kind of royal escape.">
    <title>@yield('title', 'Aranya Mahal — A quieter kind of royal')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="@yield('body-class')">
<header class="site-header {{ request()->routeIs('home') ? 'site-header--overlay' : 'site-header--solid' }}">
    <a class="brand" href="{{ route('home') }}" aria-label="Aranya Mahal home">
        <span class="brand-mark" aria-hidden="true">A</span>
        <span class="brand-copy"><strong>ARANYA MAHAL</strong><small>JAIPUR · RAJASTHAN</small></span>
    </a>
    <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="primary-navigation" aria-label="Open menu">
        <span></span><span></span>
    </button>
    <nav class="primary-nav" id="primary-navigation" aria-label="Primary navigation">
        <a href="{{ route('home') }}#stays">The stays</a>
        <a href="{{ route('home') }}#experience">The experience</a>
        <a href="{{ route('home') }}#story">Our story</a>
        <a class="nav-cta" href="{{ route('home') }}#availability">Plan your stay</a>
    </nav>
</header>

<main>
    @if (session('status'))
        <div class="flash-message" role="status">{{ session('status') }}</div>
    @endif
    @yield('content')
</main>

<footer class="site-footer">
    <div class="footer-main wrap">
        <div class="footer-brand">
            <a class="brand brand--footer" href="{{ route('home') }}">
                <span class="brand-mark" aria-hidden="true">A</span>
                <span class="brand-copy"><strong>ARANYA MAHAL</strong><small>JAIPUR · RAJASTHAN</small></span>
            </a>
            <p>A little more stillness.<br>A little more wonder.</p>
        </div>
        <div class="footer-links">
            <span class="footer-label">Explore</span>
            <a href="{{ route('home') }}#stays">Our stays</a>
            <a href="{{ route('home') }}#experience">Experiences</a>
            <a href="{{ route('home') }}#faq">Guest questions</a>
        </div>
        <div class="footer-links">
            <span class="footer-label">Plan</span>
            <a href="{{ route('home') }}#availability">Check availability</a>
            <a href="mailto:stay@aranyamahal.example">stay@aranyamahal.example</a>
            <a href="{{ route('admin.login') }}">Stay desk</a>
        </div>
        <div class="footer-note">
            <span class="footer-label">A note</span>
            <p>This is an independent portfolio concept. Room names, rates and property details are illustrative.</p>
        </div>
    </div>
    <div class="footer-bottom wrap">
        <span>© {{ now()->year }} Aranya Mahal concept</span>
        <span>Made for a more considered stay.</span>
    </div>
</footer>
</body>
</html>
