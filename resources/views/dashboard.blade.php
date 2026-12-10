<x-app-layout>
    @if ($mode === 'staff')
        <x-page-header eyebrow="Ringkasan panitia"
                       title="Dashboard"
                       description="Pantau acara, kehadiran, dan penerbitan sertifikat dari satu tempat.">
            <x-slot name="actions">
                @can('create', \App\Models\Event::class)
                    <a href="{{ route('admin.events.create') }}" class="btn btn--primary btn--sm">
                        <svg fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                        Buat acara
                    </a>
                @endcan
                <a href="{{ route('admin.events.index') }}" class="btn btn--outline btn--sm">Kelola acara</a>
            </x-slot>
        </x-page-header>

        <div class="stat-grid">
            <div class="stat">
                <p class="stat__label"><span class="stat__dot"></span>Total acara</p>
                <p class="stat__value">{{ $stats['totalEvents'] }}</p>
                <p class="stat__meta">{{ $stats['publishedEvents'] }} dipublikasikan</p>
            </div>
            <div class="stat">
                <p class="stat__label"><span class="stat__dot"></span>Pendaftaran</p>
                <p class="stat__value">{{ $stats['totalRegistrations'] }}</p>
                <p class="stat__meta">{{ $stats['totalPeserta'] }} akun peserta</p>
            </div>
            <div class="stat">
                <p class="stat__label"><span class="stat__dot" style="background: var(--ok);"></span>Kehadiran</p>
                <p class="stat__value">{{ $stats['totalAttended'] }}</p>
                <p class="stat__meta">{{ $stats['attendanceRate'] }}% dari pendaftar</p>
            </div>
            <div class="stat">
                <p class="stat__label"><span class="stat__dot"></span>Sertifikat terbit</p>
                <p class="stat__value">{{ $stats['totalCertificates'] }}</p>
                <p class="stat__meta">Siap diunduh peserta</p>
            </div>
        </div>

        <div class="grid gap-6 lg:grid-cols-2">
            <div class="panel">
                <div class="panel__head">
                    <div>
                        <h3 class="panel__title">Pendaftaran per acara</h3>
                        <p class="panel__hint">Enam acara terbaru</p>
                    </div>
                    <span class="badge badge--neutral"><span class="badge__dot" style="background: var(--accent);"></span>Terdaftar</span>
                </div>
                <div class="panel__body">
                    @if ($eventStats->isEmpty())
                        <div class="empty">
                            <p class="empty__title">Belum ada acara</p>
                            <p class="empty__desc">Acara yang Anda buat akan tampil di sini.</p>
                        </div>
                    @else
                        <div class="space-y-4">
                            @foreach ($eventStats as $stat)
                                @php($percent = (int) round($stat['count'] / $maxCount * 100))
                                <div>
                                    <div class="row-between" style="margin-bottom: 0.45rem;">
                                        <span class="text-sm font-medium text-ink truncate pe-3">{{ $stat['event']->title }}</span>
                                        <span class="mono text-xs text-muted shrink-0">{{ $stat['count'] }} daftar � {{ $stat['attended'] }} hadir</span>
                                    </div>
                                    <div class="bar-track">
                                        <div class="bar-fill bar-fill--accent" style="width: {{ max($percent, $stat['count'] > 0 ? 4 : 0) }}%"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <div class="panel">
                <div class="panel__head">
                    <h3 class="panel__title">Acara terbaru</h3>
                    <a href="{{ route('admin.events.index') }}" class="section-link">Semua acara</a>
                </div>
                <div class="panel__body--flush">
                    @forelse ($recentEvents as $event)
                        <a href="{{ route('admin.events.edit', $event) }}"
                           class="flex items-center justify-between gap-4 px-6 py-4 border-b border-[var(--line)] last:border-b-0 hover:bg-surface transition-colors">
                            <div class="min-w-0">
                                <div class="text-sm font-medium text-ink truncate">{{ $event->title }}</div>
                                <div class="text-xs text-muted mt-0.5">
                                    {{ $event->start_at->translatedFormat('d M Y') }} � {{ $event->registrations_count }} pendaftar
                                </div>
                            </div>
                            <span class="{{ $event->status->badgeClass() }} shrink-0">{{ $event->status->label() }}</span>
                        </a>
                    @empty
                        <div class="empty">
                            <p class="empty__title">Belum ada acara</p>
                            <p class="empty__desc">Mulai dengan membuat acara pertama Anda.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    @else
        @php($firstName = explode(' ', trim(auth()->user()->name))[0])
        <x-page-header eyebrow="Ringkasan peserta"
                       title="Halo, {{ $firstName }}"
                       description="Kelola pendaftaran acara, kode presensi, dan sertifikat Anda.">
            <x-slot name="actions">
                <a href="{{ route('events.index') }}" class="btn btn--outline btn--sm">Jelajahi acara</a>
            </x-slot>
        </x-page-header>

        <div class="stat-grid stat-grid--3">
            <div class="stat">
                <p class="stat__label"><span class="stat__dot"></span>Acara diikuti</p>
                <p class="stat__value">{{ $stats['totalRegistrations'] }}</p>
                <p class="stat__meta">Pendaftaran terkonfirmasi</p>
            </div>
            <div class="stat">
                <p class="stat__label"><span class="stat__dot" style="background: var(--ok);"></span>Sudah hadir</p>
                <p class="stat__value">{{ $stats['totalAttended'] }}</p>
                <p class="stat__meta">Presensi tercatat</p>
            </div>
            <div class="stat">
                <p class="stat__label"><span class="stat__dot"></span>Sertifikat</p>
                <p class="stat__value">{{ $stats['totalCertificates'] }}</p>
                <p class="stat__meta">Siap diunduh</p>
            </div>
        </div>

        <div class="grid gap-6 lg:grid-cols-3">
            <div class="lg:col-span-2">
                @if ($nextEvent)
                    <div class="feature h-full">
                        <p class="eyebrow">Acara berikutnya</p>
                        <h2 class="feature__title">{{ $nextEvent->event->title }}</h2>
                        <p class="feature__meta">
                            {{ $nextEvent->event->start_at->translatedFormat('l, d F Y � H:i') }} WIB
                            � {{ $nextEvent->event->type->value === 'webinar' ? 'Webinar daring' : ($nextEvent->event->location ?? 'Lokasi menyusul') }}
                        </p>
                        <div class="feature__actions">
                            <a href="{{ route('peserta.qr', $nextEvent) }}" class="btn btn--light btn--sm">
                                <svg fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7V4h3M17 4h3v3M20 17v3h-3M7 20H4v-3M4 12h16"/></svg>
                                QR presensi
                            </a>
                            <a href="{{ route('events.show', $nextEvent->event) }}" class="btn btn--on-dark btn--sm">Detail acara</a>
                        </div>
                    </div>
                @else
                    <div class="panel panel--pad h-full flex flex-col justify-center">
                        <p class="eyebrow">Acara berikutnya</p>
                        <h2 class="page-title" style="font-size: 1.5rem; margin-top: 0.6rem;">Belum ada acara mendatang</h2>
                        <p class="page-desc">Telusuri kegiatan sekolah yang sedang dibuka, lalu daftar dalam satu menit.</p>
                        <div class="mt-4">
                            <a href="{{ route('events.index') }}" class="btn btn--primary btn--sm">Cari acara</a>
                        </div>
                    </div>
                @endif
            </div>

            <div class="panel">
                <div class="panel__head">
                    <h3 class="panel__title">Tautan cepat</h3>
                </div>
                <div class="panel__body" style="display: grid; gap: 0.55rem;">
                    <a href="{{ route('peserta.my-events') }}" class="quick-link">
                        <span class="quick-link__main">
                            <span class="quick-link__icon">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2zM8 3v4M16 3v4M4 11h16"/></svg>
                            </span>
                            <span class="quick-link__text">
                                <span class="quick-link__title">Acara saya</span>
                                <span class="quick-link__hint">Pendaftaran &amp; QR presensi</span>
                            </span>
                        </span>
                        <svg class="quick-link__arrow" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                    </a>
                    <a href="{{ route('events.index') }}" class="quick-link">
                        <span class="quick-link__main">
                            <span class="quick-link__icon">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                            </span>
                            <span class="quick-link__text">
                                <span class="quick-link__title">Jelajahi acara</span>
                                <span class="quick-link__hint">Kegiatan sekolah terbaru</span>
                            </span>
                        </span>
                        <svg class="quick-link__arrow" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                    </a>
                    <a href="{{ route('profile.edit') }}" class="quick-link">
                        <span class="quick-link__main">
                            <span class="quick-link__icon">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="3.5"/><path d="M5 20a7 7 0 0 1 14 0"/></svg>
                            </span>
                            <span class="quick-link__text">
                                <span class="quick-link__title">Perbarui profil</span>
                                <span class="quick-link__hint">Data akun</span>
                            </span>
                        </span>
                        <svg class="quick-link__arrow" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                    </a>
                </div>
            </div>
        </div>

        <div class="panel">
            <div class="panel__head">
                <div>
                    <h3 class="panel__title">Acara mendatang saya</h3>
                    <p class="panel__hint">Pendaftaran yang masih aktif</p>
                </div>
                <a href="{{ route('peserta.my-events') }}" class="section-link">Lihat semua</a>
            </div>
            <div class="panel__body--flush">
                @forelse ($upcoming as $registration)
                    <div class="flex items-center justify-between gap-4 px-6 py-4 border-b border-[var(--line)] last:border-b-0">
                        <div class="min-w-0">
                            <a href="{{ route('events.show', $registration->event) }}" class="text-sm font-medium text-ink hover:text-accent truncate block">
                                {{ $registration->event->title }}
                            </a>
                            <div class="text-xs text-muted mt-0.5">
                                {{ $registration->event->start_at->translatedFormat('d M Y, H:i') }} WIB
                            </div>
                        </div>
                        <a href="{{ route('peserta.qr', $registration) }}" class="btn btn--outline btn--sm shrink-0">QR</a>
                    </div>
                @empty
                    <div class="empty">
                        <p class="empty__title">Belum ada acara mendatang</p>
                        <p class="empty__desc">Acara yang Anda daftari akan tampil di sini.</p>
                        <div class="mt-4">
                            <a href="{{ route('events.index') }}" class="btn btn--primary btn--sm">Jelajahi acara</a>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    @endif
</x-app-layout>
