@extends('layouts.app')

@section('title', 'About')

@section('content')
    <section class="page-hero section">
        <div class="container reveal">
            <p class="page-hero__eyebrow text-accent">&gt; about.me</p>
            <h1 class="page-hero__title">Tentang Saya</h1>
            <p class="page-hero__subtitle">{{ $profile['profession'] }} — {{ $profile['tagline'] }}</p>
        </div>
    </section>

    <section class="section">
        <div class="container about-grid">
            <div class="about-profile reveal">
                <div class="about-profile__photo" role="img" aria-label="Foto profil placeholder">
                    <span class="about-profile__initials">MA</span>
                </div>
                <p class="about-profile__name">{{ $profile['name'] }}</p>
                <p class="about-profile__role text-accent">{{ $profile['profession'] }}</p>
            </div>

            <div class="about-content reveal">
                <h2 class="section-title section-title--left">Perkenalan</h2>
                <p class="about-text">{{ $profile['description'] }}</p>
                <p class="about-text">
                    Sebagai mahasiswa yang masih dalam tahap pembelajaran, saya fokus membangun fondasi yang kuat
                    sebelum mengambil proyek skala besar. Setiap eksplorasi teknologi saya dokumentasikan sebagai
                    bagian dari perjalanan belajar.
                </p>
            </div>
        </div>
    </section>

    {{-- Minat teknologi --}}
    <section class="section section--alt">
        <div class="container">
            <div class="section-header reveal">
                <h2 class="section-title">Minat Teknologi</h2>
                <p class="section-subtitle">Area yang menjadi fokus eksplorasi saya saat ini.</p>
            </div>
            <div class="interest-grid">
                @foreach ($interests as $interest)
                    <article class="interest-card reveal">
                        <div class="interest-card__icon">
                            @include('components.icons', ['icon' => $interest['icon']])
                        </div>
                        <h3>{{ $interest['title'] }}</h3>
                        <p>{{ $interest['description'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Timeline perjalanan belajar --}}
    <section class="section">
        <div class="container">
            <div class="section-header reveal">
                <h2 class="section-title">Learning Timeline</h2>
                <p class="section-subtitle">Tahapan penting dalam perjalanan belajar saya.</p>
            </div>
            <div class="timeline">
                @foreach ($timeline as $item)
                    <div class="timeline__group reveal">
                        <div class="timeline__year">{{ $item['year'] }}</div>
                        <ul class="timeline__events">
                            @foreach ($item['events'] as $event)
                                <li class="timeline__event">
                                    <span class="timeline__marker"></span>
                                    {{ $event }}
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
