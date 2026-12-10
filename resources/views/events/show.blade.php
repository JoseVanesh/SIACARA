@php($user = Auth::user())

<x-app-layout>
    <div>
        <a href="{{ route('events.index') }}" class="link--muted inline-flex items-center gap-1.5 text-sm">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5M11 18l-6-6 6-6"/></svg>
            Semua acara
        </a>
    </div>

    @if ($event->status === \App\Enums\EventStatus::Closed)
        <x-alert type="error">Acara ini telah ditutup. Pendaftaran tidak lagi dibuka.</x-alert>
    @endif

    <x-page-header eyebrow="{{ $event->type->label() }} · {{ $event->start_at->translatedFormat('d F Y') }}"
                   title="{{ $event->title }}">
        <x-slot name="actions">
            <span class="{{ $event->status->badgeClass() }}">{{ $event->status->label() }}</span>
            @if ($event->end_at->isPast())
                <span class="badge badge--neutral">Selesai</span>
            @endif
        </x-slot>
    </x-page-header>

    <div class="grid gap-6 lg:grid-cols-3 lg:items-start">
        {{-- Konten utama --}}
        <div class="lg:col-span-2 space-y-6">
            @if ($event->posterUrl())
                <div class="panel overflow-hidden">
                    <img src="{{ $event->posterUrl() }}" alt="{{ $event->title }}"
                         class="w-full h-auto max-h-[440px] object-cover">
                </div>
            @endif

            <div class="panel">
                <div class="panel__head">
                    <h2 class="panel__title">Tentang acara</h2>
                </div>
                <div class="panel__body">
                    <div class="text-[0.94rem] leading-relaxed text-[var(--ink)]" style="white-space: pre-line;">
                        {{ $event->description ?? 'Deskripsi belum tersedia untuk acara ini.' }}
                    </div>

                    <div class="mt-6 pt-5 border-t border-[var(--line)] flex flex-wrap items-center gap-2 text-xs text-muted">
                        <span>Dipublikasikan oleh</span>
                        <span class="badge badge--neutral">{{ $event->creator?->name ?? 'Panitia' }}</span>
                    </div>
                </div>
            </div>

            @if ($event->type === \App\Enums\EventType::Webinar)
                <div class="panel">
                    <div class="panel__head">
                        <h2 class="panel__title">Akses webinar</h2>
                        <span class="badge badge--accent">Daring</span>
                    </div>
                    <div class="panel__body">
                        @if ($registration && $registration->isConfirmed())
                            <p class="text-sm text-muted">Anda terdaftar. Gunakan tautan berikut saat acara dimulai.</p>
                            <a href="{{ $event->meeting_link }}" target="_blank" rel="noopener noreferrer"
                               class="btn btn--primary mt-4">
                                <svg fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true"><path d="M14 4h6v6M20 4l-9 9M10 6H6a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-4"/></svg>
                                Buka tautan webinar
                            </a>
                        @elseif ($registration && $registration->status === \App\Enums\RegistrationStatus::Cancelled)
                            <x-alert type="warning">Pendaftaran Anda telah dibatalkan. Daftar ulang untuk mendapatkan akses tautan.</x-alert>
                        @else
                            <p class="text-sm text-muted">Tautan webinar hanya ditampilkan setelah Anda terdaftar pada acara ini.</p>
                        @endif
                    </div>
                </div>
            @endif
        </div>

        {{-- Sidebar --}}
        <aside class="space-y-4 lg:sticky lg:top-24">
            <div class="panel panel--pad">
                <div class="flex flex-wrap gap-2">
                    <span class="badge badge--accent">{{ $event->type->label() }}</span>
                    @if ($event->end_at->isPast())
                        <span class="badge badge--neutral">Acara selesai</span>
                    @endif
                </div>

                <dl class="mt-5 space-y-4 text-sm">
                    <div>
                        <dt class="text-xs uppercase tracking-wide text-muted" style="font-family: var(--font-mono); font-size: 0.62rem; letter-spacing: 0.09em;">Tanggal &amp; waktu</dt>
                        <dd class="mt-1 font-medium text-ink">
                            {{ $event->start_at->translatedFormat('l, d F Y') }}
                            <div class="text-muted font-normal text-xs mt-0.5">
                                @if ($event->start_at->isSameDay($event->end_at))
                                    {{ $event->start_at->format('H:i') }} – {{ $event->end_at->format('H:i') }} WIB
                                @else
                                    s.d. {{ $event->end_at->translatedFormat('d F Y, H:i') }} WIB
                                @endif
                            </div>
                        </dd>
                    </div>

                    <div>
                        <dt class="text-xs uppercase tracking-wide text-muted" style="font-family: var(--font-mono); font-size: 0.62rem; letter-spacing: 0.09em;">Lokasi</dt>
                        <dd class="mt-1 font-medium text-ink">
                            {{ $event->type->value === 'webinar' ? 'Online (webinar)' : ($event->location ?? 'Lokasi menyusul') }}
                        </dd>
                    </div>

                    <div>
                        <dt class="text-xs uppercase tracking-wide text-muted" style="font-family: var(--font-mono); font-size: 0.62rem; letter-spacing: 0.09em;">Batas pendaftaran</dt>
                        <dd class="mt-1 font-medium text-ink">
                            {{ $event->registration_deadline?->translatedFormat('d F Y, H:i') ?? 'Sampai kuota penuh' }}
                        </dd>
                    </div>

                    <div>
                        <dt class="text-xs uppercase tracking-wide text-muted" style="font-family: var(--font-mono); font-size: 0.62rem; letter-spacing: 0.09em;">Kuota</dt>
                        <dd class="mt-1">
                            @if ($event->quota)
                                @php($percent = min(100, (int) round($event->confirmedCount() / $event->quota * 100)))
                                <div class="flex items-center justify-between text-ink font-medium">
                                    <span>{{ $event->confirmedCount() }} / {{ $event->quota }} terisi</span>
                                    <span class="text-xs text-muted">{{ $percent }}%</span>
                                </div>
                                <div class="progress mt-2">
                                    <div class="progress__bar {{ $percent >= 100 ? 'progress__bar--full' : '' }}" style="width: {{ $percent }}%"></div>
                                </div>
                            @else
                                <span class="text-ink font-medium">Tanpa batas · {{ $event->confirmedCount() }} terdaftar</span>
                            @endif
                        </dd>
                    </div>
                </dl>

                <hr class="divider my-5">

                {{-- Aksi pendaftaran --}}
                <div>
                    @guest
                        <a href="{{ route('login') }}" class="btn btn--primary btn--block">Masuk untuk mendaftar</a>
                        <p class="mt-3 text-center text-sm text-muted">
                            Belum punya akun?
                            <a href="{{ route('register') }}" class="link">Daftar sekarang</a>
                        </p>
                    @elseif ($user->isStaff())
                        <x-alert type="info">Akun {{ $user->role?->label() }} tidak mendaftar sebagai peserta.</x-alert>
                        <a href="{{ route('admin.events.index') }}" class="btn btn--outline btn--block mt-3">Buka panel kelola acara</a>
                    @elseif ($registration && $registration->isConfirmed())
                        <x-alert type="success">
                            Anda sudah terdaftar. Kode registrasi:
                            <span class="mono font-semibold">{{ $registration->code }}</span>
                        </x-alert>
                        <a href="{{ route('peserta.my-events') }}" class="btn btn--primary btn--block mt-3">Lihat acara saya</a>
                    @elseif ($registration && $registration->status === \App\Enums\RegistrationStatus::Cancelled)
                        <form method="POST" action="{{ route('registrations.store', $event) }}">
                            @csrf
                            <button type="submit" class="btn btn--primary btn--block">Daftar ulang</button>
                        </form>
                    @elseif (! $event->isRegistrationOpen())
                        <button type="button" disabled class="btn btn--soft btn--block">
                            @if ($event->status === \App\Enums\EventStatus::Closed)
                                Acara ditutup
                            @elseif ($event->status !== \App\Enums\EventStatus::Published)
                                Pendaftaran belum dibuka
                            @elseif ($event->registration_deadline && now()->greaterThan($event->registration_deadline))
                                Pendaftaran ditutup
                            @else
                                Kuota penuh
                            @endif
                        </button>
                    @else
                        <form method="POST" action="{{ route('registrations.store', $event) }}">
                            @csrf
                            <button type="submit" class="btn btn--primary btn--block">Daftar sekarang</button>
                        </form>
                        <p class="mt-3 text-center text-xs text-muted">
                            Sisa kuota: {{ $event->remainingQuota() ?? 'tanpa batas' }}
                        </p>
                    @endguest
                </div>
            </div>

            @auth
                @if ($registration && $registration->isConfirmed())
                    @if ($registration->certificate)
                        <div class="panel panel--pad">
                            <h3 class="panel__title">E-sertifikat</h3>
                            <p class="mt-1 text-sm text-muted">Terima kasih sudah hadir. Sertifikat Anda siap diunduh.</p>
                            <a href="{{ route('peserta.certificate.download', $registration->certificate) }}" class="btn btn--primary btn--block mt-4">Unduh sertifikat</a>
                        </div>
                    @elseif ($registration->attendance)
                        <div class="panel panel--pad">
                            <h3 class="panel__title">Kehadiran tercatat</h3>
                            <p class="mt-1 text-sm text-muted">Sertifikat sedang disiapkan. Muat ulang halaman ini sebentar lagi.</p>
                        </div>
                    @else
                        <div class="panel panel--pad">
                            <h3 class="panel__title">Kode presensi</h3>
                            <p class="mt-1 text-sm text-muted">Tunjukkan QR ini kepada panitia saat acara berlangsung.</p>
                            <a href="{{ route('peserta.qr', $registration) }}" class="btn btn--outline btn--block mt-4">Lihat QR presensi</a>
                        </div>
                    @endif
                @endif
            @endauth
        </aside>
    </div>
</x-app-layout>
