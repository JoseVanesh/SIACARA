<x-landing-layout>
    {{-- HERO: triptych — headline kiri, kolase tengah, CTA kanan --}}
    <section class="hero hero--triptych" data-enter aria-labelledby="hero-h">
        <div class="wrap">
            <div class="hero-text grid hero__grid">
                <div class="span-3">
                    <p class="hero-notice">{{ $stats['events'] }} acara terbit · {{ $stats['participants'] }} pendaftaran</p>
                    <h1 id="hero-h">Pendaftaran kegiatan sekolah</h1>
                    <p class="hero__lead">Temukan kegiatan sekolah, daftar dalam 1 menit, hadir dengan QR, unduh e-sertifikat resmi.</p>
                </div>
                <div class="ly-collage span-6 start-4" role="img" aria-label="Poster acara, kartu pendaftaran, dan sertifikat digital dari sistem">
                    <div class="ly-collage__set is-on">
                        <div class="ly-piece" style="left: 4%; top: 6%; width: 52%; height: 62%">
                            <div class="pc-poster" style="width:100%;height:100%">
                                <img src="https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=900&q=80" alt="">
                                <div>
                                    <strong>Seminar literasi digital</strong>
                                    <small>Auditorium utama · 09:00</small>
                                </div>
                            </div>
                        </div>
                        <div class="ly-piece pc-card" style="left: 52%; top: 10%; width: 44%; height: 48%">
                            <span class="lbl">Pendaftaran</span>
                            <div class="row"><strong>Webinar karier</strong><span class="chip">Terdaftar</span></div>
                            <div class="field"><span>Kuota</span><span><i>42/50</i></span></div>
                            <div class="row"><span class="chip chip--muted">Online</span><span>12 Mei</span></div>
                        </div>
                        <div class="ly-piece pc-cert" style="left: 38%; top: 58%; width: 48%; height: 34%">
                            <b>E-Sertifikat</b>
                            <div class="ln"><span>No.</span><em>CERT-2026-0142</em></div>
                            <div class="ln"><span>Status</span><em>Terbit</em></div>
                        </div>
                    </div>
                    <div class="ly-collage__set" aria-hidden="true">
                        <div class="ly-piece" style="left: 6%; top: 8%; width: 56%; height: 54%">
                            <div class="pc-poster" style="width:100%;height:100%">
                                <img src="https://images.unsplash.com/photo-1505373877841-8d25f7d46678?w=900&q=80" alt="">
                                <div>
                                    <strong>Lokakarya riset</strong>
                                    <small>Aula sekolah · 13:30</small>
                                </div>
                            </div>
                        </div>
                        <div class="ly-piece pc-card" style="left: 54%; top: 12%; width: 42%; height: 40%">
                            <span class="lbl">Acara saya</span>
                            <div class="row"><strong>Presensi QR</strong><span class="chip">Hadir</span></div>
                            <div class="field"><span>Unduh</span><span><i>Sertifikat</i></span></div>
                        </div>
                        <div class="ly-piece pc-phone" style="left: 58%; top: 56%; width: 34%; height: 38%">
                            <div>
                                <img src="https://images.unsplash.com/photo-1475721027785-f74eccf877e2?w=600&q=80" alt="">
                                <p>Webinar karier</p>
                            </div>
                        </div>
                    </div>
                    <div class="ly-collage__set" aria-hidden="true">
                        <div class="ly-piece" style="left: 4%; top: 6%; width: 50%; height: 46%">
                            <div class="pc-poster" style="width:100%;height:100%">
                                <img src="https://images.unsplash.com/photo-1591115765373-5207764f72e7?w=900&q=80" alt="">
                                <div>
                                    <strong>Kuliah umum teknologi</strong>
                                    <small>Aula Fakultas · 10:00</small>
                                </div>
                            </div>
                        </div>
                        <div class="ly-piece pc-card" style="left: 50%; top: 8%; width: 46%; height: 44%">
                            <span class="lbl">Cari acara</span>
                            <div class="field"><span>Seminar</span><span><i>Semua jenis</i></span></div>
                            <div class="row"><span class="chip">Cari</span><span>9 acara</span></div>
                        </div>
                        <div class="ly-piece pc-cert" style="left: 10%; top: 58%; width: 52%; height: 34%">
                            <b>Langkah 3</b>
                            <div class="ln"><span>Presensi</span><em>Selesai</em></div>
                            <div class="ln"><span>Sertifikat</span><em>Siap unduh</em></div>
                        </div>
                    </div>
                </div>
                <div class="span-3 start-10 hero__cta">
                    <a class="btn btn--primary" href="#acara">Daftar acara</a>
                </div>
            </div>
        </div>
    </section>

    {{-- DAFTAR ACARA: two screens as two groups --}}
    <section class="section g2" id="acara" aria-labelledby="acara-h" style="--hm: 1">
        <div class="wrap">
            <div class="group">
                <div class="section-head">
                    <h2 id="acara-h">Kegiatan sekolah berikutnya. <span class="muted">Terbuka untuk pendaftaran.</span></h2>
                </div>
                <form method="GET" action="{{ route('events.index') }}" class="search-bar" role="search">
                    <div class="field">
                        <label for="search-q">Judul acara</label>
                        <input type="text" id="search-q" name="q" value="{{ $keyword }}" placeholder="Cari judul acara" autocomplete="off">
                    </div>
                    <div class="field">
                        <label for="search-type">Jenis acara</label>
                        <select id="search-type" name="type">
                            <option value="all" {{ $activeType === 'all' ? 'selected' : '' }}>Semua jenis</option>
                            @foreach ($types as $type)
                                <option value="{{ $type->value }}" {{ $activeType === $type->value ? 'selected' : '' }}>
                                    {{ $type->label() }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn btn--primary">Cari acara</button>
                    <p class="form__status" role="status" data-form-status></p>
                </form>
            </div>
            <div class="group">
                @if ($events->isEmpty())
                    <p class="empty-state">Tidak ada acara yang cocok dengan pencarian Anda.</p>
                @else
                    <div class="grid tiles3">
                        @foreach ($events as $event)
                            <a class="tile span-4" href="{{ route('events.show', $event) }}">
                                <div class="tile__media">
                                    <span class="tile__badge">{{ $event->type->label() }}</span>
                                    @if ($event->end_at->isPast())
                                        <span class="tile__badge tile__badge--end">Selesai</span>
                                    @endif
                                    @if ($event->posterUrl())
                                        <img src="{{ $event->posterUrl() }}" alt="{{ $event->title }}" loading="lazy">
                                    @endif
                                </div>
                                <div class="tile__head">
                                    <h3>{{ $event->title }}</h3>
                                </div>
                                <div class="tile__facts">
                                    <span>{{ $event->start_at->translatedFormat('d M Y, H:i') }}</span>
                                    <span>{{ $event->type->value === 'webinar' ? 'Online (webinar)' : ($event->location ?? 'Lokasi menyusul') }}</span>
                                    <span>{{ $event->quota ? 'Kuota '.$event->confirmedCount().'/'.$event->quota : $event->confirmedCount().' peserta' }}</span>
                                </div>
                                <span class="tile__cta">Lihat detail</span>
                            </a>
                        @endforeach
                    </div>
                    <div class="page-links">
                        {{ $events->links() }}
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- CARA KERJA: surface-pairs band + counter-rolls --}}
    <section class="section ground-surface" id="cara-kerja" aria-labelledby="kerja-h">
        <div class="wrap">
            <div class="section-head">
                <h2 id="kerja-h">Proses pendaftaran kegiatan. <span class="muted">Tiga langkah dari akun sampai e-sertifikat.</span></h2>
            </div>
            <div class="grid">
                <div class="span-6">
                    <div class="steps-list">
                        <div class="step-item">
                            <span class="step-num">01</span>
                            <h3>Daftar akun dan pilih kegiatan</h3>
                            <p>Buat akun peserta, telusuri daftar kegiatan sekolah, lalu kirim pendaftaran. Kuota dikunci saat Anda terdaftar.</p>
                        </div>
                        <div class="step-item">
                            <span class="step-num">02</span>
                            <h3>Hadir dan pindai QR</h3>
                            <p>Di hari acara, buka kode presensi di halaman Acara saya. Panitia memindai QR; status hadir tercatat seketika.</p>
                        </div>
                        <div class="step-item">
                            <span class="step-num">03</span>
                            <h3>Unduh sertifikat kegiatan PDF</h3>
                            <p>Setelah presensi tercatat, sertifikat diterbitkan otomatis dan bisa diunduh sebagai PDF dari halaman yang sama.</p>
                        </div>
                    </div>
                </div>
                <div class="span-5 start-8">
                    <div class="panel" style="--p-h: 320px">
                        <div class="stage">
                            <div class="ui ui-panel" style="padding: 0; height: 100%; background: #fff; border-color: #f0cdd9; position: absolute; inset: 0;">
                                <div class="solid-card" style="border: 0; border-radius: 0; height: 100%; background: #fff;">
                                    <div class="t-label">Acara saya · Webinar karier</div>
                                    <div style="display:grid; gap:10px">
                                        <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;padding:12px 14px;border:1px solid var(--line);border-radius:var(--r-md)">
                                            <span class="t-card">Kode presensi</span>
                                            <span class="t-label" style="font-family:var(--font-mono); color: var(--ink)">QR aktif</span>
                                        </div>
                                        <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;padding:12px 14px;border:1px solid var(--line);border-radius:var(--r-md);background:var(--surface)">
                                            <span class="t-card">Status</span>
                                            <span class="t-label" style="color:var(--action)">Hadir</span>
                                        </div>
                                        <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;padding:12px 14px;border:1px solid var(--line);border-radius:var(--r-md)">
                                            <span class="t-card">Sertifikat</span>
                                            <span class="t-label" style="font-family:var(--font-mono); color: var(--ink)">CERT-2026-0142</span>
                                        </div>
                                    </div>
                                    <div class="btn-row" style="margin-top:auto">
                                        <span class="btn btn--primary" aria-hidden="true">Unduh sertifikat</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid proof-row" data-moment="counter-rolls" style="margin-top: var(--s-5)">
                <div class="span-4">
                    <p class="t-stat">{{ $stats['events'] }}</p>
                    <p class="t-small">kegiatan sekolah terbit</p>
                </div>
                <div class="span-4">
                    <p class="t-stat">{{ $stats['participants'] }}</p>
                    <p class="t-small">pendaftaran kegiatan terkonfirmasi</p>
                </div>
                <div class="span-4">
                    <p class="t-stat">{{ $stats['certificates'] }}</p>
                    <p class="t-small">sertifikat kegiatan diterbitkan</p>
                </div>
            </div>
        </div>
    </section>

    {{-- FAQ --}}
    <section class="section" id="faq" aria-labelledby="faq-h">
        <div class="wrap">
            <div class="section-head">
                <h2 id="faq-h">Pertanyaan pendaftaran kegiatan</h2>
            </div>
            <div class="grid">
                <div class="span-6">
                    <div class="faq">
                        <details open>
                            <summary>Siapa yang boleh mendaftar kegiatan sekolah?</summary>
                            <p>Akun dengan peran peserta. Admin dan panitia mengelola acara dan tidak mendaftar sebagai peserta.</p>
                        </details>
                        <details open>
                            <summary>Bagaimana presensi di hari kegiatan?</summary>
                            <p>Buka halaman Acara saya, tampilkan kode QR, lalu panitia memindai di panel presensi. Status hadir tercatat seketika.</p>
                        </details>
                        <details open>
                            <summary>Kapan sertifikat kegiatan terbit?</summary>
                            <p>Otomatis setelah presensi tercatat. Unduh PDF dari halaman Acara saya; nomor sertifikat unik tiap pendaftar.</p>
                        </details>
                        <details open>
                            <summary>Apakah webinar punya tautan khusus?</summary>
                            <p>Ya. Tautan webinar hanya tampil bagi peserta yang pendaftarannya terkonfirmasi.</p>
                        </details>
                    </div>
                </div>
                <div class="span-5 start-8 faq-visual">
                    <figure style="margin:0">
                        <div class="panel" style="--p-h: 240px">
                            <div class="faq-mock">
                                <div class="t-label">Panel presensi panitia</div>
                                <div style="display:flex;justify-content:space-between;gap:12px;padding:12px 14px;border:1px solid var(--line);border-radius:var(--r-md);background:var(--surface)">
                                    <span class="t-card">Peserta</span>
                                    <span class="t-label" style="color:var(--action)">Hadir</span>
                                </div>
                                <div style="display:flex;justify-content:space-between;gap:12px;padding:12px 14px;border:1px solid var(--line);border-radius:var(--r-md)">
                                    <span class="t-card">Sertifikat</span>
                                    <span class="t-label" style="font-family:var(--font-mono); color:var(--ink)">Siap unduh</span>
                                </div>
                            </div>
                        </div>
                        <figcaption>Panel presensi: status hadir dan sertifikat kegiatan tercatat seketika.</figcaption>
                    </figure>
                </div>
            </div>
        </div>
    </section>
</x-landing-layout>
