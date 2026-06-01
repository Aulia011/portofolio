{{-- Navbar responsif dengan smooth scroll ke section (jika ada anchor) --}}
<header class="site-header" id="site-header">
    <nav class="navbar container" aria-label="Navigasi utama">
        <a href="{{ route('home') }}" class="navbar__brand">
            <span class="navbar__prompt">&gt;</span>
            <span class="navbar__name">aulia.dev</span>
        </a>

        <button type="button" class="navbar__toggle" id="nav-toggle" aria-label="Buka menu" aria-expanded="false">
            <span></span>
            <span></span>
            <span></span>
        </button>

        <ul class="navbar__menu" id="nav-menu">
            <li><a href="{{ route('home') }}" class="navbar__link {{ request()->routeIs('home') ? 'is-active' : '' }}">Home</a></li>
            <li><a href="{{ route('about') }}" class="navbar__link {{ request()->routeIs('about') ? 'is-active' : '' }}">About</a></li>
            <li><a href="{{ route('skills') }}" class="navbar__link {{ request()->routeIs('skills') ? 'is-active' : '' }}">Skills</a></li>
            <li><a href="{{ route('projects') }}" class="navbar__link {{ request()->routeIs('projects') ? 'is-active' : '' }}">Portfolio</a></li>
            <li><a href="{{ route('contact') }}" class="navbar__link {{ request()->routeIs('contact') ? 'is-active' : '' }}">Contact</a></li>
        </ul>
    </nav>
</header>
