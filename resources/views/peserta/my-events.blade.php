<x-app-layout>
    <x-page-header eyebrow="Peserta"
                   title="Acara saya"
                   description="Semua pendaftaran Anda, kode presensi, dan sertifikat dalam satu tempat.">
        <x-slot name="actions">
            <a href="{{ route('events.index') }}" class="btn btn--outline btn--sm">Jelajahi acara</a>
        </x-slot>
    </x-page-header>

    @if (session('success'))
        <x-alert type="success">{{ session('success') }}</x-alert>
    @endif
    @if ($errors->any())
        <x-alert type="error">{{ $errors->first() }}</x-alert>
    @endif

    {{-- Pendaftaran aktif --}}
    <section class="space-y-4">
        <div class="section-head">
            <h2 class="section-title">Pendaftaran aktif</h2>
            <span class="badge badge--neutral">{{ $active->count() }} acara</span>
        </div>

        @if ($active->isEmpty())
            <div class="panel">
                <div class="empty">
                    <p class="empty__title">Belum ada pendaftaran aktif</p>
                    <p class="empty__desc">Telusuri kegiatan sekolah yang dibuka, lalu daftar dengan satu klik.</p>
                    <div class="mt-4">
                        <a href="{{ route('events.index') }}" class="btn btn--primary btn--sm">Cari acara</a>
                    </div>
                </div>
            </div>
        @else
            <div class="space-y-3">
                @foreach ($active as $registration)
                    @php($event = $registration->event)
                    <div class="panel panel--pad flex flex-col sm:flex-row sm:items-center gap-4">
                        <div class="flex-1 min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="badge badge--accent">{{ $event->type->label() }}</span>
                                <span class="badge badge--success">{{ $registration->status->label() }}</span>
                                @if ($event->status === \App\Enums\EventStatus::Closed)
                                    <span class="badge badge--danger">Acara ditutup</span>
                                @endif
                                @if ($registration->attendance)
                                    <span class="badge badge--success"><span class="badge__dot"></span>Hadir</span>
                                @endif
                            </div>

                            <a href="{{ route('events.show', $event) }}" class="mt-3 block text-base font-semibold text-ink hover:text-accent">
                                {{ $event->title }}
                            </a>

                            <div class="mt-1 text-sm text-muted">
                                {{ $event->start_at->translatedFormat('d M Y, H:i') }} WIB
                                · Kode <span class="mono font-semibold text-ink">{{ $registration->code }}</span>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center gap-2 shrink-0">
                            @if ($registration->certificate)
                                <a href="{{ route('peserta.certificate.download', $registration->certificate) }}" class="btn btn--primary btn--sm">
                                    Unduh sertifikat
                                </a>
                            @elseif ($registration->attendance)
                                <span class="badge badge--neutral">Sertifikat disiapkan</span>
                            @else
                                <a href="{{ route('peserta.qr', $registration) }}" class="btn btn--outline btn--sm">QR presensi</a>
                            @endif

                            @if ($event->start_at->isFuture())
                                <form method="POST" action="{{ route('peserta.cancel', $registration) }}"
                                      onsubmit="return confirm('Batalkan pendaftaran untuk acara ini?')">
                                    @csrf
                                    <button type="submit" class="btn btn--danger btn--sm">Batalkan</button>
                                </form>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </section>

    {{-- Pendaftaran dibatalkan --}}
    @if ($cancelled->isNotEmpty())
        <section class="space-y-4">
            <div class="section-head">
                <h2 class="section-title">Dibatalkan</h2>
                <span class="badge badge--neutral">{{ $cancelled->count() }}</span>
            </div>
            <div class="space-y-3">
                @foreach ($cancelled as $registration)
                    <div class="panel panel--pad flex flex-col sm:flex-row sm:items-center gap-4" style="opacity: 0.75;">
                        <div class="flex-1 min-w-0">
                            <span class="badge badge--danger">{{ $registration->status->label() }}</span>
                            <a href="{{ route('events.show', $registration->event) }}" class="mt-3 block text-base font-semibold text-ink hover:text-accent">
                                {{ $registration->event->title }}
                            </a>
                            <div class="mt-1 text-sm text-muted">
                                {{ $registration->event->start_at->translatedFormat('d M Y, H:i') }} WIB
                            </div>
                        </div>

                        @if ($registration->event->isRegistrationOpen())
                            <form method="POST" action="{{ route('registrations.store', $registration->event) }}" class="shrink-0">
                                @csrf
                                <button type="submit" class="btn btn--outline btn--sm">Daftar ulang</button>
                            </form>
                        @endif
                    </div>
                @endforeach
            </div>
        </section>
    @endif
</x-app-layout>
