@php($event = $event ?? null)

<div class="grid gap-6 lg:grid-cols-3 lg:items-start">
    <div class="lg:col-span-2 space-y-6">
        {{-- Informasi utama --}}
        <div class="panel">
            <div class="panel__head">
                <h3 class="panel__title">Informasi acara</h3>
            </div>
            <div class="panel__body space-y-5">
                <div>
                    <label for="title" class="field-label">Judul acara <span class="req">*</span></label>
                    <input type="text" id="title" name="title" value="{{ old('title', $event?->title) }}" required
                           class="field @error('title') is-invalid @enderror">
                    @error('title') <p class="field-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="description" class="field-label">Deskripsi</label>
                    <textarea id="description" name="description" rows="6"
                              class="field @error('description') is-invalid @enderror">{{ old('description', $event?->description) }}</textarea>
                    @error('description') <p class="field-error">{{ $message }}</p> @enderror
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="type" class="field-label">Jenis acara <span class="req">*</span></label>
                        <select id="type" name="type" required class="field">
                            <option value="seminar" {{ old('type', $event?->type?->value ?? 'seminar') === 'seminar' ? 'selected' : '' }}>Seminar (offline)</option>
                            <option value="webinar" {{ old('type', $event?->type?->value) === 'webinar' ? 'selected' : '' }}>Webinar (online)</option>
                        </select>
                        @error('type') <p class="field-error">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="status" class="field-label">Status <span class="req">*</span></label>
                        <select id="status" name="status" required class="field">
                            @foreach (\App\Enums\EventStatus::cases() as $status)
                                <option value="{{ $status->value }}" {{ old('status', $event?->status?->value ?? 'draft') === $status->value ? 'selected' : '' }}>
                                    {{ $status->label() }}
                                </option>
                            @endforeach
                        </select>
                        @error('status') <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label for="location" class="field-label">Lokasi (offline)</label>
                    <input type="text" id="location" name="location" value="{{ old('location', $event?->location) }}"
                           placeholder="Contoh: Aula SMAN 3 Tangerang Selatan"
                           class="field @error('location') is-invalid @enderror">
                    @error('location') <p class="field-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="meeting_link" class="field-label">Tautan webinar (Zoom/Meet)</label>
                    <input type="url" id="meeting_link" name="meeting_link" value="{{ old('meeting_link', $event?->meeting_link) }}"
                           placeholder="https://zoom.us/j/..."
                           class="field @error('meeting_link') is-invalid @enderror">
                    @error('meeting_link') <p class="field-error">{{ $message }}</p> @enderror
                    <p class="field-hint">Hanya ditampilkan kepada peserta yang sudah terdaftar.</p>
                </div>
            </div>
        </div>

        {{-- Waktu & kuota --}}
        <div class="panel">
            <div class="panel__head">
                <h3 class="panel__title">Waktu &amp; kuota</h3>
            </div>
            <div class="panel__body grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="start_at" class="field-label">Mulai <span class="req">*</span></label>
                    <input type="datetime-local" id="start_at" name="start_at" required
                           value="{{ old('start_at', $event?->start_at?->format('Y-m-d\TH:i')) }}"
                           class="field @error('start_at') is-invalid @enderror">
                    @error('start_at') <p class="field-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="end_at" class="field-label">Selesai <span class="req">*</span></label>
                    <input type="datetime-local" id="end_at" name="end_at" required
                           value="{{ old('end_at', $event?->end_at?->format('Y-m-d\TH:i')) }}"
                           class="field @error('end_at') is-invalid @enderror">
                    @error('end_at') <p class="field-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="registration_deadline" class="field-label">Batas pendaftaran</label>
                    <input type="datetime-local" id="registration_deadline" name="registration_deadline"
                           value="{{ old('registration_deadline', $event?->registration_deadline?->format('Y-m-d\TH:i')) }}"
                           class="field @error('registration_deadline') is-invalid @enderror">
                    @error('registration_deadline') <p class="field-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="quota" class="field-label">Kuota peserta</label>
                    <input type="number" id="quota" name="quota" min="1" value="{{ old('quota', $event?->quota) }}"
                           placeholder="Kosongkan = tanpa batas"
                           class="field @error('quota') is-invalid @enderror">
                    @error('quota') <p class="field-error">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>
    </div>

    {{-- Poster & aksi --}}
    <div class="space-y-6">
        <div class="panel">
            <div class="panel__head">
                <h3 class="panel__title">Poster acara</h3>
            </div>
            <div class="panel__body space-y-4">
                @if ($event?->posterUrl())
                    <img src="{{ $event->posterUrl() }}" alt="Poster acara" class="w-full rounded-lg border border-[var(--line)]">
                @endif

                <input type="file" name="poster" accept="image/*" class="field">
                @error('poster') <p class="field-error">{{ $message }}</p> @enderror
                <p class="field-hint">Format JPG/PNG, maksimal 2 MB. Rasio lanskap paling sesuai.</p>
            </div>
        </div>

        <div class="panel panel--pad space-y-3">
            <button type="submit" class="btn btn--primary btn--block">
                {{ $event ? 'Simpan perubahan' : 'Buat acara' }}
            </button>
            <a href="{{ route('admin.events.index') }}" class="btn btn--outline btn--block">Kembali</a>
        </div>
    </div>
</div>
