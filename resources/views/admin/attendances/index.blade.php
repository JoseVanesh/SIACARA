<x-app-layout>
    <x-page-header eyebrow="Presensi panitia"
                   title="Presensi"
                   description="{{ $event->title }}">
        <x-slot name="actions">
            <a href="{{ route('admin.events.index') }}" class="btn btn--outline btn--sm">Kembali</a>
        </x-slot>
    </x-page-header>

    <div x-data="presensiApp()">
        @if (session('success'))
            <x-alert type="success">{{ session('success') }}</x-alert>
        @endif

        {{-- Statistik --}}
        <div class="stat-grid stat-grid--3">
            <div class="stat">
                <p class="stat__label"><span class="stat__dot"></span>Terdaftar</p>
                <p class="stat__value" x-text="total"></p>
            </div>
            <div class="stat">
                <p class="stat__label"><span class="stat__dot" style="background: var(--ok);"></span>Hadir</p>
                <p class="stat__value" x-text="attended"></p>
            </div>
            <div class="stat">
                <p class="stat__label"><span class="stat__dot" style="background: var(--warn);"></span>Belum hadir</p>
                <p class="stat__value" x-text="total - attended"></p>
            </div>
        </div>

        <div class="grid gap-6 lg:grid-cols-5 lg:items-start">
            {{-- Panel scan --}}
            <div class="lg:col-span-2 space-y-6">
                <div class="panel">
                    <div class="panel__head">
                        <div>
                            <h3 class="panel__title">Scan QR peserta</h3>
                            <p class="panel__hint">Kamera atau input manual</p>
                        </div>
                    </div>
                    <div class="panel__body space-y-4">
                        <div id="qr-reader" class="rounded-xl overflow-hidden bg-[#111] min-h-[220px] flex items-center justify-center">
                            <p class="text-sm text-[#9a9a9a] p-4 text-center" x-show="!cameraOn">Kamera belum aktif.</p>
                        </div>

                        <button type="button" @click="toggleCamera()" class="btn btn--block"
                                :class="cameraOn ? 'btn--danger' : 'btn--primary'">
                            <span x-show="!cameraOn">Aktifkan kamera</span>
                            <span x-show="cameraOn">Matikan kamera</span>
                        </button>

                        <form @submit.prevent="manualCheck()">
                            <label class="field-label">Input manual kode presensi</label>
                            <div class="flex gap-2">
                                <input type="text" x-model="manualCode" placeholder="Contoh: A8EA6BA7"
                                       class="field mono uppercase" autocomplete="off">
                                <button type="submit" class="btn btn--soft">Proses</button>
                            </div>
                        </form>

                        <div x-show="result" x-cloak class="alert" :class="resultOk ? 'alert--success' : 'alert--error'">
                            <span x-text="result"></span>
                        </div>
                    </div>
                </div>

                <div class="panel panel--pad">
                    <h3 class="panel__title">Petunjuk</h3>
                    <ol class="mt-3 space-y-2 text-sm text-muted" style="list-style: decimal; padding-left: 1.1rem;">
                        <li>Minta peserta menunjukkan QR dari halaman “Acara saya”.</li>
                        <li>Arahkan kamera atau ketik kode secara manual.</li>
                        <li>Presensi ganda otomatis ditolak oleh sistem.</li>
                    </ol>
                </div>
            </div>

            {{-- Tabel kehadiran --}}
            <div class="lg:col-span-3">
                <div class="panel">
                    <div class="panel__head">
                        <h3 class="panel__title">Daftar kehadiran</h3>
                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.events.export', $event) }}" class="btn btn--outline btn--sm">Export Excel</a>
                            <button type="button" onclick="location.reload()" class="btn btn--ghost btn--sm">Muat ulang</button>
                        </div>
                    </div>
                    <div class="table-wrap">
                        <table class="data">
                            <thead>
                                <tr>
                                    <th>Peserta</th>
                                    <th>Kode</th>
                                    <th>Status</th>
                                    <th>Jam</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($registrations as $registration)
                                    <tr data-code="{{ $registration->code }}" class="{{ $registration->attendance ? 'row-present' : '' }}">
                                        <td>
                                            <div class="data__title">{{ $registration->user->name }}</div>
                                            <div class="data__sub">{{ $registration->user->email }}</div>
                                        </td>
                                        <td class="mono text-muted">{{ $registration->code }}</td>
                                        <td class="status-cell">
                                            @if ($registration->attendance)
                                                <span class="badge badge--success"><span class="badge__dot"></span>Hadir</span>
                                            @else
                                                <span class="badge badge--warning">Belum</span>
                                            @endif
                                        </td>
                                        <td class="text-muted time-cell">
                                            {{ $registration->attendance?->checked_in_at->format('H:i') ?? '-' }}
                                        </td>
                                        <td class="action-cell">
                                            @if ($registration->attendance)
                                                <form method="POST" action="{{ route('admin.attendances.destroy', [$event, $registration->attendance]) }}"
                                                      onsubmit="return confirm('Batalkan presensi {{ $registration->user->name }}?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="link" style="color: var(--danger);">Batalkan</button>
                                                </form>
                                            @else
                                                <span class="text-muted">—</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5">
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
            </div>
        </div>
    </div>

    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
    <script>
        function presensiApp() {
            return {
                cameraOn: false,
                scanner: null,
                manualCode: '',
                result: '',
                resultOk: false,
                total: {{ $registrations->count() }},
                attended: {{ $attendedCount }},
                lastCode: '',
                lastCodeAt: 0,

                async toggleCamera() {
                    if (this.cameraOn) {
                        if (this.scanner) {
                            await this.scanner.stop().catch(() => {});
                            this.scanner.clear();
                            this.scanner = null;
                        }
                        this.cameraOn = false;
                        return;
                    }

                    if (typeof Html5Qrcode === 'undefined') {
                        this.showResult(false, 'Library kamera gagal dimuat. Gunakan input manual.');
                        return;
                    }

                    this.scanner = new Html5Qrcode('qr-reader');
                    try {
                        await this.scanner.start(
                            { facingMode: 'environment' },
                            { fps: 10, qrbox: { width: 220, height: 220 } },
                            (decodedText) => this.handleCode(decodedText),
                            () => {}
                        );
                        this.cameraOn = true;
                    } catch (e) {
                        this.showResult(false, 'Kamera tidak dapat diakses: ' + (e.message || e));
                    }
                },

                manualCheck() {
                    const code = this.manualCode.trim();
                    if (!code) return;
                    this.handleCode(code);
                    this.manualCode = '';
                },

                async handleCode(rawCode) {
                    const code = String(rawCode).trim().toUpperCase();
                    const now = Date.now();
                    if (code === this.lastCode && now - this.lastCodeAt < 4000) return;
                    this.lastCode = code;
                    this.lastCodeAt = now;

                    try {
                        const resp = await fetch('{{ route('admin.attendances.checkIn', $event) }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            },
                            body: JSON.stringify({ code }),
                        });
                        const data = await resp.json();
                        this.showResult(data.success, data.message);

                        if (data.success) {
                            this.attended++;
                            this.updateRow(code, data.time);
                        }
                    } catch (e) {
                        this.showResult(false, 'Gagal menghubungi server.');
                    }
                },

                updateRow(code, time) {
                    const row = document.querySelector('tr[data-code="' + code + '"]');
                    if (!row) return;
                    row.classList.add('row-present');
                    row.querySelector('.status-cell').innerHTML =
                        '<span class="badge badge--success"><span class="badge__dot"></span>Hadir</span>';
                    row.querySelector('.time-cell').textContent = time;
                    row.querySelector('.action-cell').innerHTML = '<span class="text-muted">—</span>';
                },

                showResult(ok, message) {
                    this.resultOk = ok;
                    this.result = message;
                    setTimeout(() => { this.result = ''; }, 6000);
                },
            };
        }
    </script>
</x-app-layout>
