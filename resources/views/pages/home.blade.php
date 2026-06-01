@extends('layouts.app')

@section('title', 'Home')

@section('content')
    {{-- Hero: terminal-style card dengan typing animation --}}
    <section class="hero section">
        <div class="container hero__grid">
            <div class="hero__content reveal">
                <p class="hero__eyebrow text-accent">// portfolio.init()</p>
                <h1 class="hero__title">Muhammad Aulia</h1>
                <p class="hero__tagline">{{ $profile['tagline'] }}</p>
                <p class="hero__desc">{{ $profile['description'] }}</p>
                <div class="hero__actions">
                    <a href="{{ route('projects') }}" class="btn btn--primary">View Portfolio</a>
                    <a href="{{ route('contact') }}" class="btn btn--outline">Contact Me</a>
                </div>
            </div>

            <div class="terminal-card reveal" id="terminal-card">
                <div class="terminal-card__header">
                    <span class="terminal-card__dot terminal-card__dot--red"></span>
                    <span class="terminal-card__dot terminal-card__dot--yellow"></span>
                    <span class="terminal-card__dot terminal-card__dot--green"></span>
                    <span class="terminal-card__title">aulia@portfolio ~</span>
                </div>
                <div class="terminal-card__body">
                    <p class="terminal-line"><span class="text-accent">&gt;</span> whoami</p>
                    <p class="terminal-line terminal-line--highlight" id="typing-name"></p>
                    <p class="terminal-line terminal-line--muted" id="typing-line-1"></p>
                    <p class="terminal-line terminal-line--muted" id="typing-line-2"></p>
                    <p class="terminal-line terminal-line--muted" id="typing-line-3"></p>
                    <p class="terminal-line terminal-cursor-line">
                        <span class="text-accent">&gt;</span> <span class="terminal-cursor" aria-hidden="true">_</span>
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Ringkasan singkat --}}
    <section class="section section--alt">
        <div class="container">
            <div class="section-header reveal">
                <h2 class="section-title">Focus Areas</h2>
                <p class="section-subtitle">Bidang yang sedang saya dalami sebagai mahasiswa semester 4.</p>
            </div>
            <div class="focus-grid">
                <div class="focus-item reveal">
                    <span class="focus-item__label">01</span>
                    <h3>Cybersecurity</h3>
                    <p>Fundamentals, risk management, dan keamanan jaringan.</p>
                </div>
                <div class="focus-item reveal">
                    <span class="focus-item__label">02</span>
                    <h3>Linux &amp; Networking</h3>
                    <p>Command line, administrasi sistem, dan konsep jaringan.</p>
                </div>
                <div class="focus-item reveal">
                    <span class="focus-item__label">03</span>
                    <h3>Web &amp; IoT</h3>
                    <p>Laravel, Python, serta eksplorasi perangkat pintar.</p>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    // Data untuk animasi ketik di halaman home (dipanggil dari script.js)
    window.portfolioTyping = {
        name: @json($profile['name']),
        lines: [
            'Informatics Student',
            'Cybersecurity Enthusiast',
            'IoT Explorer'
        ]
    };
</script>
@endpush
