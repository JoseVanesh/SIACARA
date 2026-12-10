<!DOCTYPE html>
<html lang="id" data-type="software" data-radius="soft" data-buttons="tonal" data-motion>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? config('app.name', 'SIACARA SMAN 3 Tangerang Selatan') . ': pendaftaran kegiatan sekolah' }}</title>
    <meta name="description" content="{{ $description ?? 'Temukan kegiatan sekolah, daftar dalam satu menit, hadir dengan QR, dan unduh e-sertifikat resmi.' }}">
    <meta name="site-kind" content="software">
    <meta name="page-type" content="software">
    <meta name="theme-color" content="#fff5f8">
    <meta property="og:title" content="{{ $title ?? config('app.name', 'SIACARA SMAN 3 Tangerang Selatan') . ': pendaftaran kegiatan sekolah' }}">
    <meta property="og:description" content="{{ $description ?? 'Temukan kegiatan sekolah, daftar dalam satu menit, hadir dengan QR, dan unduh e-sertifikat resmi.' }}">
    <meta property="og:type" content="website">
    <meta property="og:image" content="https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=1200&q=80">
    <meta name="twitter:card" content="summary_large_image">
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'><circle cx='8' cy='16' r='3' fill='%23c62f63'/><circle cx='16' cy='16' r='3' fill='%23c62f63'/><circle cx='24' cy='16' r='3' fill='%23c62f63'/></svg>">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wdth,wght@85..100,400..700&family=IBM+Plex+Mono:wght@400;500&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('taste/system.css') }}">
    <link rel="stylesheet" href="{{ asset('taste/ui/cards.css') }}">
    <link rel="stylesheet" href="{{ asset('taste/motion/motion.css') }}">
    <link rel="stylesheet" href="{{ asset('taste/backgrounds/backgrounds.css') }}">
    <link rel="stylesheet" href="{{ asset('taste/layout/layout.css') }}">
    <link rel="stylesheet" href="{{ asset('taste/icons/icon.css') }}">
    <style>
        :root {
            --p-bg: #fff5f8; --p-surface: #ffe3ee; --p-ink: #361a26; --p-muted: #85616f;
            --p-accent: #e0567f; --p-accent-ink: #ffffff; --p-action: #c62f63; --p-action-ink: #ffffff;
            --p-inv-bg: #2a0f1d; --p-inv-surface: #3a1730; --p-inv-ink: #fff4f8; --p-inv-muted: #d7b3c2;
            --p-inv-accent: #ffd43b; --p-inv-accent-ink: #2a0f1d; --p-inv-action: #ffd43b; --p-inv-action-ink: #2a0f1d;
            --p-yellow: #ffd43b; --p-yellow-ink: #3a2410;
            --font-display: "IBM Plex Sans", system-ui, sans-serif;
            --font-text: "IBM Plex Sans", system-ui, sans-serif;
            --font-mono: "IBM Plex Mono", ui-monospace, "SFMono-Regular", Menlo, Consolas, monospace;
            --display-weight: 500;
            --display-tracking: -0.025em;
            --display-tracking-xl: -0.035em;
            --ly-scale: 0.98;
        }
        .ly-collage { container-type: inline-size; }
        .hero-text .hero-notice + h1 { margin-top: var(--s-5); }
        .ly-collage .ly-piece { box-shadow: 0 1px 2px rgb(0 0 0 / .1), 0 22px 48px -22px rgb(0 0 0 / .4); overflow: hidden; }
        .ly-collage .pc-poster { background: #2a0f1d; color: #fff; display: grid; grid-template-rows: 58% 1fr; overflow: hidden; }
        .pc-poster img { width: 100%; height: 100%; object-fit: cover; }
        .pc-poster strong { font: 500 4.8cqw/1.05 var(--font-display); letter-spacing: var(--display-tracking); }
        .pc-poster small { font: 400 max(12px, 1.7cqw)/1.25 var(--font-text); opacity: .85; }
        .pc-poster div { padding: 2.8cqw 3.2cqw; display: grid; align-content: space-between; gap: .8cqw; min-height: 0; overflow: hidden; }
        .ly-collage .pc-card { background: #fff; color: #361a26; padding: 3cqw 3.4cqw; display: grid; gap: 1.6cqw; font: 400 max(13px, 2cqw)/1.35 var(--font-text); border: 1px solid #f0cdd9; overflow: hidden; align-content: start; }
        .pc-card .lbl { color: #85616f; font-size: max(13px, 1.7cqw); }
        .pc-card .row { display: flex; align-items: center; justify-content: space-between; gap: 2cqw; }
        .pc-card .row strong { font-weight: 500; }
        .pc-card .chip { background: var(--p-yellow); color: var(--p-yellow-ink); font-size: max(12px, 1.6cqw); font-weight: 600; padding: .4cqw 1.2cqw; border-radius: 99px; white-space: nowrap; }
        .pc-card .chip--muted { background: #fff3bf; color: #3a2410; }
        .pc-card .field { display: flex; align-items: center; justify-content: space-between; border: 1px solid #f0cdd9; border-radius: 1.4cqw; padding: 1.4cqw 2cqw; font-size: max(13px, 2.2cqw); font-weight: 500; }
        .pc-card .field i { font-style: normal; color: #a86b00; }
        .ly-collage .pc-cert { background: #ffe7f0; color: #361a26; padding: 3.4cqw; display: grid; gap: 1.4cqw; align-content: start; border: 1px solid #f0cdd9; overflow: hidden; }
        .pc-cert b { font: 500 max(13px, 2.2cqw)/1.2 var(--font-display); letter-spacing: -0.01em; }
        .pc-cert .ln { display: flex; justify-content: space-between; gap: 2cqw; padding-top: 1.2cqw; border-top: 1px solid #ecc1d0; font-size: max(13px, 1.8cqw); }
        .pc-cert .ln em { font-style: normal; color: #a86b00; font-weight: 500; }
        .ly-collage .pc-phone { background: #2a0f1d; border-radius: 4.6cqw; padding: 1.4cqw; overflow: hidden; }
        .pc-phone > div { width: 100%; height: 100%; border-radius: 3.4cqw; overflow: hidden; background: #3a1730; display: grid; grid-template-rows: 1fr auto; min-height: 0; }
        .pc-phone img { width: 100%; height: 100%; object-fit: cover; min-height: 0; }
        .pc-phone p { margin: 0; padding: 2.4cqw 9cqw 2.4cqw 2.4cqw; font: 500 3.4cqw/1.1 var(--font-display); color: #fff; }
        .steps-list { display: grid; gap: var(--s-5); }
        .step-item { display: grid; gap: var(--s-2); align-content: start; }
        .step-num { font: 500 13px/1 var(--font-mono); color: var(--muted); font-variant-numeric: tabular-nums; }
        .step-item h3 { font: 500 var(--t-card)/1.3 var(--font-text); letter-spacing: -0.01em; margin: 0; }
        .step-item p { margin: 0; color: var(--ink); font-size: var(--t-body); line-height: 1.55; max-width: 52ch; }
        .search-bar { display: grid; grid-template-columns: 1fr 1fr auto; gap: var(--s-3); align-items: end; margin-bottom: var(--s-5); width: 100%; }
        .search-bar .field { display: grid; gap: 6px; min-width: 0; }
        .search-bar label { font: 500 14px/1.3 var(--font-text); color: var(--ink); }
        .search-bar input[type="text"], .search-bar select {
            height: 48px; padding: 0 var(--s-4); border: 1px solid var(--line); border-radius: var(--r-sm);
            background: var(--bg); color: var(--ink); font: 400 16px/1 var(--font-text); min-width: 0; width: 100%;
        }
        .search-bar .btn { height: 48px; align-self: end; }
        .form__status { margin: 0; font-size: var(--t-small); color: var(--muted); min-height: 1.2em; grid-column: 1 / -1; }
        .tile__facts { color: var(--muted); font-size: var(--t-small); display: grid; gap: .35em; margin-top: var(--s-2); }
        .tile__badge { position: absolute; top: 12px; left: 12px; z-index: 1; background: var(--bg); color: var(--ink); font: 500 13px/1 var(--font-text); padding: .45em .8em; border-radius: 99px; border: 1px solid var(--line); }
        .tile__badge--end { left: auto; right: 12px; background: var(--ink); color: var(--bg); border-color: transparent; }
        .tile { position: relative; display: flex; flex-direction: column; gap: var(--s-3); color: inherit; text-decoration: none; }
        .tile h3 { transition: color 150ms; }
        a.tile:hover h3 { color: var(--action); }
        .tile__cta { margin-top: auto; font: 500 15px/1 var(--font-text); color: var(--action); padding-top: var(--s-3); }
        .proof-row .t-stat { font: var(--display-weight) var(--t-stat)/1 var(--font-display); letter-spacing: var(--display-tracking); font-variant-numeric: tabular-nums; margin: 0; }
        .proof-row p.t-small { color: var(--muted); margin-top: var(--s-3); max-width: 22ch; }
        .faq-visual { display: grid; gap: var(--s-4); align-content: start; }
        .faq-visual .panel { --p-h: 240px; }
        .faq-mock {
            height: 100%; display: grid; align-content: center; gap: 12px; padding: 24px;
            background: #fff; border: 1px solid #f0cdd9; border-radius: var(--p-r, var(--r-md));
        }
        .faq-visual figcaption { font-size: var(--t-small); color: var(--muted); }
        .solid-card { background: var(--bg); border: 1px solid var(--line); border-radius: var(--r-md); padding: var(--s-5); display: grid; gap: var(--s-3); align-content: start; }
        .solid-card .t-label { color: var(--ink); }
        .solid-card .muted { color: var(--muted); }
        @media (max-width: 639px) {
            .search-bar { grid-template-columns: 1fr; }
            .search-bar .btn { width: 100%; }
            .hero__cta { width: 100%; }
            .hero__cta .btn { width: 100%; }
            .nav__logo { font-size: clamp(14px, 4vw, 18px); max-width: 42vw; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
            .nav__bar { gap: var(--s-2); min-width: 0; }
            .nav__bar > * { min-width: 0; }
            .tiles3 .tile__media { aspect-ratio: 4 / 3; }
        }
        @media (max-width: 360px) {
            .nav__logo .mark { display: none; }
            .nav__logo { font-size: 14px; }
        }
        .page-links { margin-top: var(--s-7); }
        .page-links nav { display: flex; flex-wrap: wrap; gap: var(--s-2); align-items: center; }
        .page-links a, .page-links span {
            display: inline-flex; align-items: center; justify-content: center; min-width: 40px; height: 40px;
            padding: 0 var(--s-3); border: 1px solid var(--line); border-radius: var(--r-sm);
            font: 500 14px/1 var(--font-text); color: var(--ink); text-decoration: none; background: var(--bg);
        }
        .page-links a:hover { border-color: var(--ink); }
        .page-links [aria-current="page"] { background: var(--ink); color: var(--bg); border-color: var(--ink); }
        .page-links .page-item.disabled span { opacity: .4; }
        .empty-state { padding: var(--s-8) 0; color: var(--muted); text-align: left; border-top: 1px solid var(--line); }
        /* incomplete last row of span-4 tiles fills the container */
        .grid.tiles3:has(> .tile.span-4:last-child:nth-child(3n+2)) > .tile.span-4:nth-last-child(-n+2) { grid-column: span 6; }
        .grid.tiles3:has(> .tile.span-4:last-child:nth-child(3n+1)) > .tile.span-4:last-child { grid-column: 1 / -1; }
        @media (max-width: 1023px) {
            .hero--triptych .hero__grid > :first-child { order: 1; }
            .hero--triptych .hero__cta { order: 2; }
            .hero--triptych .ly-collage { order: 3; }
        }

        /* ---- Warna hangat: pink lembut + kuning ---- */
        .hero-notice {
            display: inline-block;
            padding: .32em .7em;
            border-radius: 99px;
            background: color-mix(in oklab, var(--p-yellow) 55%, #fff);
            color: var(--ink);
        }
        .step-num {
            justify-self: start;
            margin-bottom: .1rem;
            padding: .14em .58em;
            border-radius: 99px;
            background: var(--p-action);
            color: #fff;
            font-weight: 600;
        }
        #cara-kerja { --bg: #fff4c2; --surface: #fff9df; --card: #fff9df; }
        .tile__badge--end { background: var(--p-action); color: #fff; border-color: transparent; }

        /* ---- Ritme vertikal: halaman mengalir, bukan satu layar per section ---- */
        main > :is(section, .section):not(.hero, .section--hero) {
            height: auto !important;
            min-height: 0 !important;
            padding-block: clamp(3.75rem, 7vw, 6.5rem) !important;
        }
        main > :is(section, .section):not(.hero, .section--hero) > :is(.wrap, .container) {
            height: auto !important;
            display: flex;
            flex-direction: column;
            gap: clamp(2rem, 4vw, 3rem);
        }
        main > section.g2 > :is(.wrap, .container) {
            display: flex !important;
            flex-direction: column;
            gap: clamp(2rem, 4vw, 3.25rem) !important;
            grid-template-rows: none !important;
            row-gap: clamp(2rem, 4vw, 3.25rem) !important;
        }
        main > section.g2 > :is(.wrap, .container) > * { align-self: stretch !important; }
        main > section.g2 > :is(.wrap, .container) > :last-child { margin-block: 0 !important; }
        #cara-kerja .proof-row { margin-top: 0 !important; }
        #acara .search-bar { margin-bottom: 0; }
        footer.closing {
            height: auto !important;
            min-height: 0 !important;
            padding-block: clamp(3.5rem, 6vw, 5.5rem) !important;
        }
        footer.closing > .wrap { height: auto !important; }

        /* ---- Judul dan paragraf: jarak konsisten, tidak berdesakan ---- */
        main > section.section .section-head { gap: .6rem; margin-bottom: clamp(1.5rem, 3vw, 2.25rem); }
        .section-head h2 { line-height: 1.18; text-wrap: balance; }
        .section-head h2 .muted {
            display: block;
            margin-top: .55rem;
            font-size: .68em;
            line-height: 1.35;
            letter-spacing: -.01em;
        }
        .step-item { gap: .45rem; }
        .step-item h3 { line-height: 1.35; }
        .step-item p { line-height: 1.6; }
        .faq { display: grid; }
        #faq .faq > details { padding-block: 1.15rem; gap: .45rem; }
        #faq .faq > details:first-child { padding-top: 0; }
        #faq .faq > details > p { margin: 0; line-height: 1.65; color: var(--muted); max-width: 62ch; }
        .tile__facts { gap: .5em; }
    </style>
    <script>document.documentElement.classList.add('m-enter');setTimeout(()=>document.documentElement.classList.add('m-enter-done'),700)</script>
    <script>document.documentElement.classList.add('mo-js');setTimeout(()=>document.documentElement.classList.add('mo-safe'),2500)</script>
</head>
<body>
@php $user = auth()->user(); @endphp
<header class="nav">
    <div class="wrap nav__bar">
        <a class="skip-link" href="#top">Lewati ke konten</a>
        <a class="nav__logo" href="{{ route('events.index') }}"><span class="mark" data-mark="dots" aria-hidden="true"></span>{{ config('app.name', 'SIACARA SMAN 3 Tangerang Selatan') }}</a>
        <nav class="nav__links" aria-label="Utama">
            <div class="nav__item"><a class="nav__link" href="#acara">Acara</a></div>
            <div class="nav__item"><a class="nav__link" href="#cara-kerja">Proses pendaftaran</a></div>
            <div class="nav__item"><a class="nav__link" href="#faq">Pertanyaan pendaftaran</a></div>
            @auth
                @if ($user->isStaff())
                    <div class="nav__item"><a class="nav__link" href="{{ route('admin.events.index') }}">Kelola acara</a></div>
                @endif
                @if ($user->isAdmin())
                    <div class="nav__item"><a class="nav__link" href="{{ route('admin.users.index') }}">Pengguna</a></div>
                @endif
                @if ($user->isPeserta())
                    <div class="nav__item"><a class="nav__link" href="{{ route('peserta.my-events') }}">Acara saya</a></div>
                @endif
            @endauth
        </nav>
        <div class="nav__actions">
            @auth
                <a class="nav__link" href="{{ route('dashboard') }}">Dashboard</a>
                <form method="POST" action="{{ route('logout') }}" style="display:inline">
                    @csrf
                    <button type="submit" class="nav__link" style="background:none;border:0;padding:0;cursor:pointer;font:inherit;color:inherit">Keluar</button>
                </form>
            @else
                <a class="nav__link" href="{{ route('login') }}">Masuk</a>
                <a class="btn btn--primary" href="{{ route('register') }}">Daftar</a>
            @endauth
        </div>
        <button class="nav__toggle" type="button" aria-expanded="false" aria-label="Menu">
            <svg width="18" height="18" viewBox="0 0 18 18" aria-hidden="true"><path d="M2 5h14M2 13h14" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
        </button>
    </div>
</header>

<main id="top">
    {{ $slot }}
</main>

<footer class="footer closing footer--statement" aria-labelledby="close-h">
    <div class="wrap">
        <div class="closing__cta close--type">
            <div class="section-head">
                <h2 id="close-h">Pendaftaran kegiatan berikutnya</h2>
                <p class="t-small muted">Pilih acara, daftar, hadir, unduh sertifikat.</p>
            </div>
            <a class="btn btn--primary btn--xl btn--wide" href="#acara">Daftar acara<svg class="m-arrow" viewBox="0 0 12 12" aria-hidden="true"><path class="m-arrow__stem" d="M1 6h8"/><path class="m-arrow__head" d="M4.5 2.5 8 6l-3.5 3.5"/></svg></a>
        </div>
        <div class="closing__links">
            <div class="grid">
                <div class="span-6 stack-5">
                    <a class="nav__logo" href="#top"><span class="mark" data-mark="dots" aria-hidden="true"></span>{{ config('app.name', 'SIACARA SMAN 3 Tangerang Selatan') }}</a>
                    <p class="footer__lede">Pendaftaran kegiatan sekolah SMAN 3 Tangerang Selatan.</p>
                </div>
                <div class="span-3 start-7 footer__col">
                    <h3>Halaman</h3>
                    <ul>
                        <li><a href="#acara">Acara</a></li>
                        <li><a href="#cara-kerja">Proses pendaftaran</a></li>
                        <li><a href="#faq">Pertanyaan pendaftaran</a></li>
                    </ul>
                </div>
                <div class="span-3 footer__col">
                    <h3>Akun</h3>
                    <ul>
                        <li><a href="{{ route('login') }}">Masuk</a></li>
                        <li><a href="{{ route('register') }}">Daftar akun</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer__legal">
                <span>&copy; {{ date('Y') }} {{ config('app.name', 'SIACARA SMAN 3 Tangerang Selatan') }}</span>
            </div>
        </div>
    </div>
</footer>

<script type="module" src="{{ asset('taste/system.js') }}"></script>
<script type="module" src="{{ asset('taste/layout/layout.js') }}"></script>
</body>
</html>
