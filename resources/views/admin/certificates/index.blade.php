<x-app-layout>
    <x-page-header eyebrow="Sertifikat panitia"
                   title="Sertifikat"
                   description="{{ $event->title }}">
        <x-slot name="actions">
            <form method="POST" action="{{ route('admin.certificates.storeAll', $event) }}"
                  onsubmit="return confirm('Terbitkan sertifikat untuk semua peserta yang hadir dan belum punya sertifikat?')">
                @csrf
                <button type="submit" class="btn btn--primary btn--sm">Terbitkan semua</button>
            </form>
            <a href="{{ route('admin.events.index') }}" class="btn btn--outline btn--sm">Kembali</a>
        </x-slot>
    </x-page-header>

    @if (session('success'))
        <x-alert type="success">{{ session('success') }}</x-alert>
    @endif
    @if ($errors->any())
        <x-alert type="error">{{ $errors->first() }}</x-alert>
    @endif

    <div class="stat-grid stat-grid--3">
        <div class="stat">
            <p class="stat__label"><span class="stat__dot" style="background: var(--ok);"></span>Hadir</p>
            <p class="stat__value">{{ $attendedCount }}</p>
            <p class="stat__meta">Peserta tercatat hadir</p>
        </div>
        <div class="stat">
            <p class="stat__label"><span class="stat__dot"></span>Sertifikat terbit</p>
            <p class="stat__value">{{ $issuedCount }}</p>
            <p class="stat__meta">Siap diunduh</p>
        </div>
        <div class="stat">
            <p class="stat__label"><span class="stat__dot" style="background: var(--warn);"></span>Belum terbit</p>
            <p class="stat__value">{{ $attendedCount - $issuedCount }}</p>
            <p class="stat__meta">Menunggu penerbitan</p>
        </div>
    </div>

    <div class="panel">
        <div class="table-wrap">
            <table class="data">
                <thead>
                    <tr>
                        <th>Peserta</th>
                        <th>Kehadiran</th>
                        <th>Sertifikat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($registrations as $registration)
                        <tr>
                            <td>
                                <div class="data__title">{{ $registration->user->name }}</div>
                                <div class="data__sub">{{ $registration->user->email }}</div>
                            </td>
                            <td>
                                @if ($registration->attendance)
                                    <span class="badge badge--success">
                                        <span class="badge__dot"></span>Hadir · {{ $registration->attendance->checked_in_at->format('H:i') }}
                                    </span>
                                @else
                                    <span class="badge badge--warning">Belum hadir</span>
                                @endif
                            </td>
                            <td>
                                @if ($registration->certificate)
                                    <span class="mono text-sm text-ink">{{ $registration->certificate->certificate_no }}</span>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td>
                                <div class="flex items-center justify-end gap-3 whitespace-nowrap text-sm">
                                    @if ($registration->certificate)
                                        <a href="{{ route('admin.certificates.download', [$event, $registration->certificate]) }}" class="link font-medium">Unduh</a>
                                    @elseif ($registration->attendance)
                                        <form method="POST" action="{{ route('admin.certificates.store', [$event, $registration]) }}" class="inline">
                                            @csrf
                                            <button type="submit" class="link font-medium">Terbitkan</button>
                                        </form>
                                    @else
                                        <span class="text-xs text-muted">Belum hadir</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">
                                <div class="empty">
                                    <p class="empty__title">Belum ada peserta</p>
                                    <p class="empty__desc">Peserta yang mendaftar akan tampil di sini.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
