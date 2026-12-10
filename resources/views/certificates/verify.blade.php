<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>Verifikasi Sertifikat · {{ config('app.name') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wdth,wght@85..100,400..700&family=IBM+Plex+Mono:wght@400;500&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-surface min-h-screen flex flex-col">
    <main class="flex-1 flex items-center justify-center px-4 py-12">
        <div class="w-full max-w-lg">
            <a href="{{ route('events.index') }}" class="mb-8 flex items-center justify-center gap-2.5 no-underline">
                <x-brand-mark size="w-9 h-9" />
                <span class="font-semibold tracking-tight text-ink">{{ config('app.name') }}</span>
            </a>

            <div class="panel panel--pad">
                <div class="text-center">
                    @if ($certificate)
                        <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-[color:var(--ok-soft)] text-[color:var(--ok)]">
                            <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                            </svg>
                        </span>
                        <div class="mt-4 flex justify-center">
                            <span class="badge badge--success"><span class="badge__dot"></span>Sertifikat valid</span>
                        </div>
                        <h1 class="mt-3 text-xl font-semibold tracking-tight text-ink">Sertifikat terverifikasi</h1>
                        <p class="mt-1.5 text-sm text-muted">Sertifikat ini terdaftar dan sah dalam sistem kami.</p>
                    @else
                        <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-[color:var(--danger-soft)] text-[color:var(--danger)]">
                            <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </span>
                        <div class="mt-4 flex justify-center">
                            <span class="badge badge--danger"><span class="badge__dot"></span>Tidak ditemukan</span>
                        </div>
                        <h1 class="mt-3 text-xl font-semibold tracking-tight text-ink">Sertifikat tidak ditemukan</h1>
                        <p class="mt-1.5 text-sm text-muted">
                            Nomor <span class="mono font-semibold text-ink">{{ $certificateNo }}</span> tidak terdaftar dalam sistem kami.
                        </p>
                    @endif
                </div>

                @if ($certificate)
                    <dl class="kv mt-6 border-t border-black/[0.07] pt-5">
                        <div>
                            <dt>Nomor sertifikat</dt>
                            <dd class="mono font-semibold">{{ $certificate->certificate_no }}</dd>
                        </div>
                        <div>
                            <dt>Nama peserta</dt>
                            <dd class="font-semibold">{{ $certificate->registration->user->name }}</dd>
                        </div>
                        <div>
                            <dt>Acara</dt>
                            <dd>{{ $certificate->registration->event->title }}</dd>
                        </div>
                        <div>
                            <dt>Tanggal acara</dt>
                            <dd>{{ $certificate->registration->event->start_at->translatedFormat('d F Y') }}</dd>
                        </div>
                        <div>
                            <dt>Diterbitkan</dt>
                            <dd>{{ $certificate->issued_at->translatedFormat('d F Y') }}</dd>
                        </div>
                    </dl>
                @endif
            </div>

            <a href="{{ route('events.index') }}" class="btn btn--outline btn--block mt-6">Kembali ke beranda</a>
        </div>
    </main>

    <footer class="pb-8 text-center text-xs text-muted">
        &copy; {{ date('Y') }} {{ config('app.name') }} · Verifikasi keaslian sertifikat
    </footer>
</body>
</html>
