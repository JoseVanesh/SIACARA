<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'SIACARA SMAN 3 Tangerang Selatan') }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wdth,wght@85..100,400..700&family=IBM+Plex+Mono:wght@400;500&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-ink antialiased bg-white">
        <div class="auth">
            <aside class="auth__aside">
                <div class="auth__aside-inner">
                    <a href="{{ route('events.index') }}" class="auth__brand-light">
                        <x-brand-mark size="w-9 h-9" class="!bg-white !text-ink" />
                        {{ config('app.name', 'SIACARA SMAN 3 Tangerang Selatan') }}
                    </a>

                    <h2 class="auth__statement mt-12">Satu alur untuk daftar kegiatan sekolah, presensi, dan e-sertifikat.</h2>

                    <div class="auth__points">
                        <div class="auth__point">
                            <span class="auth__point-num">01</span>
                            <span>Daftar kegiatan sekolah dalam satu menit.</span>
                        </div>
                        <div class="auth__point">
                            <span class="auth__point-num">02</span>
                            <span>Presensi cepat lewat pemindaian QR di lokasi.</span>
                        </div>
                        <div class="auth__point">
                            <span class="auth__point-num">03</span>
                            <span>E-sertifikat terbit otomatis dan siap diunduh.</span>
                        </div>
                    </div>
                </div>

                <p class="auth__foot">Pendaftaran &amp; Sertifikat · {{ date('Y') }}</p>
            </aside>

            <main class="auth__main">
                <div class="auth__form">
                    <a href="{{ route('events.index') }}" class="auth__brand-mobile">
                        <x-brand-mark size="w-8 h-8" />
                        <span class="font-semibold tracking-tight">{{ config('app.name', 'SIACARA SMAN 3 Tangerang Selatan') }}</span>
                    </a>

                    {{ $slot }}

                    <p class="auth__copyright">&copy; {{ date('Y') }} {{ config('app.name', 'SIACARA SMAN 3 Tangerang Selatan') }}</p>
                </div>
            </main>
        </div>
    </body>
</html>
