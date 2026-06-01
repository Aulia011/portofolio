{{--
    Komponen kartu portofolio / pembelajaran.
    Variabel: $project = ['title', 'description', 'icon']
--}}
<article class="project-card reveal">
    <div class="project-card__icon">
        @include('components.icons', ['icon' => $project['icon']])
    </div>
    <h3 class="project-card__title">{{ $project['title'] }}</h3>
    <p class="project-card__desc">{{ $project['description'] }}</p>
</article>
