@extends('layouts.app')

@section('title', 'Contact')

@section('content')
    <section class="page-hero section">
        <div class="container reveal">
            <p class="page-hero__eyebrow text-accent">&gt; contact.send()</p>
            <h1 class="page-hero__title">Contact</h1>
            <p class="page-hero__subtitle">Hubungi saya untuk kolaborasi, diskusi teknologi, atau pertanyaan terkait portofolio ini.</p>
        </div>
    </section>

    <section class="section">
        <div class="container contact-grid">
            {{-- Informasi kontak --}}
            <div class="contact-info reveal">
                <h2 class="section-title section-title--left">Informasi</h2>
                <ul class="contact-list">
                    <li class="contact-list__item">
                        <span class="contact-list__label">Email</span>
                        <a href="mailto:{{ $profile['email'] }}" class="contact-list__value">{{ $profile['email'] }}</a>
                    </li>
                    <li class="contact-list__item">
                        <span class="contact-list__label">Telepon</span>
                        <span class="contact-list__value">{{ $profile['phone'] }}</span>
                    </li>
                </ul>
                <p class="contact-note">
                    <span class="text-accent">*</span> Nomor telepon bersifat placeholder untuk keperluan tugas akademik.
                </p>
            </div>

            {{-- Form dummy (tanpa backend) --}}
            <form class="contact-form reveal" id="contact-form" novalidate>
                <h2 class="section-title section-title--left">Kirim Pesan</h2>
                <p class="contact-form__hint">Form ini bersifat demonstrasi — data tidak dikirim ke server.</p>

                <div class="form-group">
                    <label for="name">Nama</label>
                    <input type="text" id="name" name="name" placeholder="Nama lengkap Anda" required>
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="email@example.com" required>
                </div>

                <div class="form-group">
                    <label for="message">Pesan</label>
                    <textarea id="message" name="message" rows="5" placeholder="Tulis pesan Anda..." required></textarea>
                </div>

                <button type="submit" class="btn btn--primary">Kirim Pesan</button>
                <p class="form-feedback" id="form-feedback" hidden role="status"></p>
            </form>
        </div>
    </section>
@endsection
