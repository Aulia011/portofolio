@extends('layouts.app')

@section('title', 'Skills')

@section('content')
    <section class="page-hero section">
        <div class="container reveal">
            <p class="page-hero__eyebrow text-accent">&gt; skills.list()</p>
            <h1 class="page-hero__title">Skills</h1>
            <p class="page-hero__subtitle">Kemampuan teknis yang sedang saya kembangkan — tingkat berdasarkan pembelajaran mandiri &amp; praktik.</p>
        </div>
    </section>

    <section class="section section--alt">
        <div class="container">
            <div class="skills-grid">
                @foreach ($skills as $skill)
                    @include('components.skill-card', ['skill' => $skill])
                @endforeach
            </div>
        </div>
    </section>
@endsection
