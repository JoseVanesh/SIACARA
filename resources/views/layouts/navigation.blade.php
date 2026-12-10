@php
    $user = auth()->user();
    $initials = $user
        ? collect(explode(' ', trim($user->name)))->filter()->take(2)
            ->map(fn ($word) => mb_strtoupper(mb_substr($word, 0, 1)))->implode('')
        : '';

    $links = [];

    $links[] = [
        'href' => route('events.index'),
        'label' => 'Acara',
        'active' => request()->routeIs('events.*'),
        'icon' => '<path d="M4 7a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2z"/><path d="M8 3v4M16 3v4M4 11h16"/>',
    ];

    if ($user) {
        $links[] = [
            'href' => route('dashboard'),
            'label' => 'Dashboard',
            'active' => request()->routeIs('dashboard'),
            'icon' => '<path d="M4 4h7v7H4zM13 4h7v7h-7zM4 13h7v7H4zM13 13h7v7h-7z"/>',
        ];

        if ($user->isStaff()) {
            $links[] = [
                'href' => route('admin.events.index'),
                'label' => 'Kelola acara',
                'active' => request()->routeIs('admin.events.*', 'admin.attendances.*', 'admin.certificates.*'),
                'icon' => '<path d="M4 7a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2z"/><path d="M8 3v4M16 3v4M4 11h16M12 14v5M9.5 16.5h5"/>',
            ];
        }

        if ($user->isAdmin()) {
            $links[] = [
                'href' => route('admin.users.index'),
                'label' => 'Pengguna',
                'active' => request()->routeIs('admin.users.*'),
                'icon' => '<circle cx="9" cy="8" r="3.2"/><path d="M3.5 20a5.5 5.5 0 0 1 11 0"/><path d="M16.5 5.2a3.2 3.2 0 0 1 0 5.6M18 20a5.5 5.5 0 0 0-2.2-4.4"/>',
            ];
        }

        if ($user->isPeserta()) {
            $links[] = [
                'href' => route('peserta.my-events'),
                'label' => 'Acara saya',
                'active' => request()->routeIs('peserta.*'),
                'icon' => '<path d="M6 4h12a1 1 0 0 1 1 1v15l-7-4.2L5 20V5a1 1 0 0 1 1-1z"/>',
            ];
        }
    }
@endphp

<svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false">
    <symbol id="i-arrow" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></symbol>
</svg>

{{-- Mobile top bar + drawer --}}
<div class="mobilebar" x-data="{ open: false }" x-on:keydown.escape.window="open = false">
    <div class="shell mobilebar__inner">
        <a class="brand" href="{{ route('events.index') }}">
            <span class="brand__mark" aria-hidden="true">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor">
                    <circle cx="8" cy="8" r="2.4"/><circle cx="16" cy="8" r="2.4"/>
                    <circle cx="8" cy="16" r="2.4"/><circle cx="16" cy="16" r="2.4"/>
                </svg>
            </span>
            <span class="brand__name">{{ config('app.name', 'SIACARA SMAN 3 Tangerang Selatan') }}</span>
        </a>

        <button type="button" class="nav-toggle" @click="open = ! open"
                :aria-expanded="open.toString()" aria-controls="mobile-drawer" aria-label="Menu">
            <svg x-show="! open" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                <path d="M4 7h16M4 12h16M4 17h16"/>
            </svg>
            <svg x-show="open" x-cloak width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                <path d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    <template x-teleport="body">
        <div class="mobile-drawer" x-show="open" x-cloak id="mobile-drawer">
            <div class="mobile-drawer__panel" @click.outside="open = false">
            <p class="side-label">Menu</p>
            <nav class="side-nav" aria-label="Navigasi">
                @foreach ($links as $link)
                    <a href="{{ $link['href'] }}" class="side-link {{ $link['active'] ? 'is-active' : '' }}">
                        <svg class="side-link__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $link['icon'] !!}</svg>
                        <span>{{ $link['label'] }}</span>
                    </a>
                @endforeach
            </nav>

            <div class="side-foot">
                @auth
                    <a href="{{ route('profile.edit') }}" class="side-user">
                        <span class="side-user__avatar">{{ $initials }}</span>
                        <span class="side-user__meta">
                            <span class="side-user__name">{{ $user->name }}</span>
                            <span class="side-user__role">{{ $user->role?->label() ?? 'Peserta' }}</span>
                        </span>
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="side-out" aria-label="Keluar">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/></svg>
                        </button>
                    </form>
                @else
                    <div class="side-guest">
                        <a href="{{ route('login') }}" class="side-link">Masuk</a>
                        <a href="{{ route('register') }}" class="btn btn--light btn--block btn--sm">Daftar akun</a>
                    </div>
                @endauth
            </div>
        </div>
        </div>
    </template>
</div>

{{-- Desktop sidebar --}}
<aside class="sidebar" aria-label="Navigasi utama">
    <a class="side-brand" href="{{ route('events.index') }}">
        <span class="side-brand__mark" aria-hidden="true">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                <circle cx="8" cy="8" r="2.4"/><circle cx="16" cy="8" r="2.4"/>
                <circle cx="8" cy="16" r="2.4"/><circle cx="16" cy="16" r="2.4"/>
            </svg>
        </span>
        <span class="side-brand__text">
            <span class="side-brand__name">{{ config('app.name', 'SIACARA SMAN 3 Tangerang Selatan') }}</span>
            <span class="side-brand__sub">Kegiatan &amp; sertifikat</span>
        </span>
    </a>

    <div class="side-body">
        <p class="side-label">Menu</p>
        <nav class="side-nav" aria-label="Navigasi">
            @foreach ($links as $link)
                <a href="{{ $link['href'] }}" class="side-link {{ $link['active'] ? 'is-active' : '' }}">
                    <svg class="side-link__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $link['icon'] !!}</svg>
                    <span>{{ $link['label'] }}</span>
                </a>
            @endforeach
        </nav>

        @auth
            <p class="side-label mt-8">Akun</p>
            <nav class="side-nav" aria-label="Akun">
                <a href="{{ route('profile.edit') }}" class="side-link {{ request()->routeIs('profile.*') ? 'is-active' : '' }}">
                    <svg class="side-link__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="3.4"/><path d="M5 20a7 7 0 0 1 14 0"/></svg>
                    <span>Profil</span>
                </a>
            </nav>
        @endauth
    </div>

    <div class="side-foot">
        @auth
            <a href="{{ route('profile.edit') }}" class="side-user">
                <span class="side-user__avatar">{{ $initials }}</span>
                <span class="side-user__meta">
                    <span class="side-user__name">{{ $user->name }}</span>
                    <span class="side-user__role">{{ $user->role?->label() ?? 'Peserta' }}</span>
                </span>
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="side-out" aria-label="Keluar" title="Keluar">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/></svg>
                </button>
            </form>
        @else
            <a href="{{ route('login') }}" class="side-link">Masuk</a>
            <a href="{{ route('register') }}" class="btn btn--light btn--block btn--sm">Daftar akun</a>
        @endauth
    </div>
</aside>
