<x-app-layout>
    <x-page-header eyebrow="Panitia"
                   title="Kelola acara"
                   description="Buat, ubah, dan pantau seluruh kegiatan sekolah.">
        <x-slot name="actions">
            @can('create', \App\Models\Event::class)
                <a href="{{ route('admin.events.create') }}" class="btn btn--primary btn--sm">
                    <svg fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                    Buat acara
                </a>
            @endcan
        </x-slot>
    </x-page-header>

    @if (session('success'))
        <x-alert type="success">{{ session('success') }}</x-alert>
    @endif

    <form method="GET" action="{{ route('admin.events.index') }}" class="flex gap-2 max-w-md" role="search">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari acara..." class="field" autocomplete="off">
        <button type="submit" class="btn btn--outline">Cari</button>
    </form>

    <div class="panel">
        <div class="table-wrap">
            <table class="data">
                <thead>
                    <tr>
                        <th>Acara</th>
                        <th>Waktu</th>
                        <th>Peserta</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($events as $event)
                        <tr>
                            <td>
                                <div class="data__title">{{ $event->title }}</div>
                                <div class="data__sub">{{ $event->type->label() }} · {{ $event->creator?->name ?? '-' }}</div>
                            </td>
                            <td class="text-muted">{{ $event->start_at->translatedFormat('d M Y, H:i') }}</td>
                            <td class="text-muted">
                                {{ $event->registrations_count }}{{ $event->quota ? ' / '.$event->quota : '' }}
                            </td>
                            <td>
                                <span class="{{ $event->status->badgeClass() }}">{{ $event->status->label() }}</span>
                            </td>
                            <td>
                                <div class="flex items-center justify-end gap-3 whitespace-nowrap text-sm">
                                    <a href="{{ route('events.show', $event) }}" target="_blank" class="link--muted">Lihat</a>
                                    @can('manage', $event)
                                        <a href="{{ route('admin.attendances.index', $event) }}" class="link--muted">Presensi</a>
                                        <a href="{{ route('admin.certificates.index', $event) }}" class="link--muted">Sertifikat</a>
                                    @endcan
                                    @can('update', $event)
                                        <a href="{{ route('admin.events.edit', $event) }}" class="link font-medium">Edit</a>
                                    @endcan
                                    @can('delete', $event)
                                        <form method="POST" action="{{ route('admin.events.destroy', $event) }}" class="inline"
                                              onsubmit="return confirm('Hapus acara {{ $event->title }} beserta semua data pendaftarannya?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="link" style="color: var(--danger);">Hapus</button>
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="empty">
                                    <p class="empty__title">Belum ada acara</p>
                                    <p class="empty__desc">Klik "Buat acara" untuk menerbitkan kegiatan pertama.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($events->hasPages())
        <div>{{ $events->links() }}</div>
    @endif
</x-app-layout>
