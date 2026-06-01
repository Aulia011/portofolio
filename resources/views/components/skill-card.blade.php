{{--
    Komponen kartu skill (dipanggil dari halaman Skills).
    Variabel: $skill = ['name', 'level', 'icon']
--}}
<article class="skill-card reveal">
    <div class="skill-card__icon">
        @include('components.icons', ['icon' => $skill['icon']])
    </div>
    <h3 class="skill-card__title">{{ $skill['name'] }}</h3>
    <div class="skill-card__bar" role="progressbar" aria-valuenow="{{ $skill['level'] }}" aria-valuemin="0" aria-valuemax="100" aria-label="{{ $skill['name'] }} proficiency">
        <div class="skill-card__fill" data-level="{{ $skill['level'] }}" style="width: 0%"></div>
    </div>
    <span class="skill-card__percent">{{ $skill['level'] }}%</span>
</article>
