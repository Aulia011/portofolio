{{-- Partial ikon SVG berdasarkan nama (dipakai di card) --}}
@php
    $iconName = $icon ?? 'code';
@endphp

@switch($iconName)
    @case('shield')
        <svg class="card-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
            <path d="M12 3l8 4v5c0 5-3.5 9-8 9s-8-4-8-9V7l8-4z"/>
            <path d="M9 12l2 2 4-4"/>
        </svg>
        @break
    @case('terminal')
        <svg class="card-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
            <rect x="3" y="4" width="18" height="16" rx="2"/>
            <path d="M7 9l3 3-3 3M13 15h4"/>
        </svg>
        @break
    @case('network')
        <svg class="card-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
            <circle cx="12" cy="5" r="2"/><circle cx="5" cy="19" r="2"/><circle cx="19" cy="19" r="2"/>
            <path d="M12 7v4M8.5 16.5L10 13M15.5 16.5L14 13"/>
        </svg>
        @break
    @case('chip')
        <svg class="card-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
            <rect x="7" y="7" width="10" height="10" rx="1"/>
            <path d="M9 3v4M15 3v4M9 17v4M15 17v4M3 9h4M3 15h4M17 9h4M17 15h4"/>
        </svg>
        @break
    @case('web')
        <svg class="card-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
            <circle cx="12" cy="12" r="9"/>
            <path d="M3 12h18M12 3a15 15 0 010 18M12 3a15 15 0 000 18"/>
        </svg>
        @break
    @case('html')
        <svg class="card-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
            <path d="M4 3l2 18 6 2 6-2 2-18H4z"/><path d="M8 8h8l-.5 4H9"/>
        </svg>
        @break
    @case('css')
        <svg class="card-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
            <path d="M4 3l2 18 6 2 6-2 2-18H4z"/><path d="M16 8H9l.5 3h6.5l-.5 5-3 1-3-1"/>
        </svg>
        @break
    @case('javascript')
        <svg class="card-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
            <rect x="3" y="3" width="18" height="18" rx="2"/>
            <path d="M9 17V9h2c2 0 3 1 3 3M15 17l-2-4"/>
        </svg>
        @break
    @case('php')
        <svg class="card-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
            <ellipse cx="12" cy="12" rx="9" ry="5"/>
            <path d="M7 10h2M15 10h2M10 14h4"/>
        </svg>
        @break
    @case('laravel')
        <svg class="card-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
            <path d="M4 18L12 6l8 12H4z"/>
        </svg>
        @break
    @case('python')
        <svg class="card-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
            <path d="M12 3c-3 0-4.5 1.5-4.5 3.5V9h9V6.5C16.5 4.5 15 3 12 3z"/>
            <path d="M12 21c3 0 4.5-1.5 4.5-3.5V15H8v2.5C8 19.5 9 21 12 21z"/>
            <circle cx="10" cy="5" r="1" fill="currentColor"/><circle cx="14" cy="19" r="1" fill="currentColor"/>
        </svg>
        @break
    @case('linux')
        <svg class="card-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
            <circle cx="12" cy="12" r="9"/>
            <path d="M8 14c.5 2 1.5 3 4 3s3.5-1 4-3"/>
            <circle cx="9" cy="10" r="1" fill="currentColor"/><circle cx="15" cy="10" r="1" fill="currentColor"/>
        </svg>
        @break
    @default
        <svg class="card-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
            <path d="M8 6l-4 6 4 6M16 6l4 6-4 6M14 4l-4 16"/>
        </svg>
@endswitch
