<x-app-layout>
    <div class="mx-auto w-full max-w-lg space-y-6">
        <div class="no-print">
            <x-page-header eyebrow="Presensi"
                           title="QR presensi"
                           description="{{ $registration->event->title }}">
                <x-slot name="actions">
                    <a href="{{ route('peserta.my-events') }}" class="btn btn--outline btn--sm">Kembali</a>
                </x-slot>
            </x-page-header>
        </div>

        <div class="panel panel--pad text-center">
            <span class="badge badge--success"><span class="badge__dot"></span>Terdaftar · {{ $registration->status->label() }}</span>

            <div class="mt-6 inline-block rounded-2xl border border-[var(--line)] bg-white p-4">
                <img src="{{ $qrDataUri }}" alt="QR presensi {{ $registration->code }}" class="h-64 w-64">
            </div>

            <div class="mt-5">
                <p class="eyebrow">Kode presensi</p>
                <p class="mono mt-1 text-2xl font-semibold tracking-[0.28em] text-ink">{{ $registration->code }}</p>
            </div>

            <div class="alert alert--info mt-6 text-start">
                <svg fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 11v5m0-8h.01"/></svg>
                <div class="space-y-1">
                    <p class="font-medium">Cara presensi</p>
                    <p>1. Datang tepat waktu pada hari acara.</p>
                    <p>2. Tunjukkan QR ini kepada panitia untuk dipindai.</p>
                    <p>3. Setelah hadir, e-sertifikat dapat diunduh dari halaman Acara saya.</p>
                </div>
            </div>

            <div class="no-print mt-6 flex flex-col sm:flex-row gap-3 justify-center">
                <a href="{{ route('peserta.my-events') }}" class="btn btn--outline">Kembali</a>
                <button type="button" onclick="window.print()" class="btn btn--primary">Cetak QR</button>
            </div>
        </div>

        @if ($registration->event->type === \App\Enums\EventType::Webinar && $registration->event->meeting_link)
            <div class="panel panel--pad no-print">
                <h3 class="panel__title">Tautan webinar</h3>
                <p class="mt-1 text-sm text-muted">Khusus peserta terdaftar:</p>
                <a href="{{ $registration->event->meeting_link }}" target="_blank" rel="noopener noreferrer"
                   class="link mt-3 block break-all">
                    {{ $registration->event->meeting_link }}
                </a>
            </div>
        @endif
    </div>
</x-app-layout>
