<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Portofolio Muhammad Aulia - Cybersecurity Enthusiast | IoT Explorer">
    <title>@yield('title', 'Portofolio') | Muhammad Aulia</title>

    {{-- Font JetBrains Mono dari Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600;700&display=swap" rel="stylesheet">

    {{-- CSS utama (bukan Vite, sesuai spesifikasi tugas) --}}
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    @stack('styles')
</head>
<body>
    {{-- Navbar fixed di atas --}}
    @include('components.navbar')

    {{-- Konten halaman --}}
    <main id="main-content">
        @yield('content')
    </main>

    {{-- Footer --}}
    @include('components.footer')

    {{-- JavaScript vanilla --}}
    <script src="{{ asset('js/script.js') }}" defer></script>
    @stack('scripts')
</body>
</html>
