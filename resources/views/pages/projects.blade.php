@extends('layouts.app')

@section('title', 'Portfolio')

@section('content')
    <section class="page-hero section">
        <div class="container reveal">
            <p class="page-hero__eyebrow text-accent">&gt; portfolio.show()</p>
            <h1 class="page-hero__title">Portfolio</h1>
            <p class="page-hero__subtitle">
                Dokumentasi perjalanan pembelajaran.
            </p>
        </div>
    </section>

    <section class="section section--alt">
        <div class="container">
            <div class="projects-grid">
                @foreach ($projects as $project)
                    @include('components.project-card', ['project' => $project])
                @endforeach
            </div>
        </div>
    </section>
@endsection
