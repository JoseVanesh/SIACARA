<x-app-layout>
    <x-page-header eyebrow="Administrator"
                   title="Pengguna"
                   description="Kelola akun, peran, dan akses peserta maupun panitia." />

    @if (session('success'))
        <x-alert type="success">{{ session('success') }}</x-alert>
    @endif
    @if ($errors->any())
        <x-alert type="error">{{ $errors->first() }}</x-alert>
    @endif

    <form method="GET" action="{{ route('admin.users.index') }}" class="flex gap-2 max-w-md" role="search">
        <input type="text" name="q" value="{{ $keyword }}" placeholder="Cari nama atau kelas…" class="field" autocomplete="off">
        <button type="submit" class="btn btn--outline">Cari</button>
    </form>

    <div class="panel">
        <div class="table-wrap">
            <table class="data">
                <thead>
                    <tr>
                        <th>Pengguna</th>
                        <th>Peran</th>
                        <th>Pendaftaran</th>
                        <th>Bergabung</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td>
                                <div class="data__title">{{ $user->name }}</div>
                                <div class="data__sub">
                                    {{ $user->class_name ?? 'Panitia/Administrator' }}
                                    · {{ $user->birth_date?->translatedFormat('d M Y') ?? 'Tanggal lahir belum diisi' }}
                                </div>
                            </td>
                            <td>
                                @php
                                    $roleBadge = match ($user->role?->value) {
                                        'admin' => 'badge badge--ink',
                                        'panitia' => 'badge badge--accent',
                                        default => 'badge badge--neutral',
                                    };
                                @endphp
                                <span class="{{ $roleBadge }}">{{ $user->role?->label() ?? 'Peserta' }}</span>
                            </td>
                            <td class="text-muted">{{ $user->registrations_count }} acara</td>
                            <td class="text-muted">{{ $user->created_at->translatedFormat('d M Y') }}</td>
                            <td>
                                <div class="flex items-center justify-end whitespace-nowrap text-sm">
                                    @if (! $user->is(auth()->user()) && $user->role !== \App\Enums\Role::Admin)
                                        @if ($user->isPeserta())
                                            <form method="POST" action="{{ route('admin.users.updateRole', $user) }}" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="role" value="panitia">
                                                <button type="submit" class="link font-medium"
                                                        onclick="return confirm('Angkat {{ $user->name }} menjadi panitia?')">
                                                    Jadikan panitia
                                                </button>
                                            </form>
                                        @elseif ($user->isPanitia())
                                            <form method="POST" action="{{ route('admin.users.updateRole', $user) }}" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="role" value="peserta">
                                                <button type="submit" class="link font-medium"
                                                        onclick="return confirm('Turunkan {{ $user->name }} menjadi peserta? Acara miliknya tetap tersimpan.')">
                                                    Jadikan peserta
                                                </button>
                                            </form>
                                        @endif
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="empty">
                                    <p class="empty__title">Tidak ada pengguna</p>
                                    <p class="empty__desc">Tidak ada akun yang cocok dengan pencarian Anda.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($users->hasPages())
        <div>{{ $users->links() }}</div>
    @endif
</x-app-layout>
