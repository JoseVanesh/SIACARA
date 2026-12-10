<x-app-layout>
    <x-page-header eyebrow="Akun"
                   title="Profil"
                   description="Kelola informasi akun Anda." />

    <div class="grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_19rem]">
        <div class="space-y-6">
            <div class="panel panel--pad">
                @include('profile.partials.update-profile-information-form')
            </div>

            <div class="panel panel--pad">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        <aside class="space-y-6">
            <div class="panel panel--pad">
                <div class="flex items-center gap-3">
                    <span class="inline-flex h-12 w-12 items-center justify-center rounded-full bg-accent-soft font-semibold text-accent">
                        {{ \Illuminate\Support\Str::of($user->name)->substr(0, 1)->upper() }}
                    </span>
                    <div class="min-w-0">
                        <p class="truncate font-semibold text-ink">{{ $user->name }}</p>
                        <p class="truncate text-sm text-muted">{{ $user->class_name ?? 'Pengguna' }}</p>
                    </div>
                </div>

                <dl class="kv mt-5">
                    <div>
                        <dt>Peran</dt>
                        <dd>{{ $user->role?->label() ?? 'Peserta' }}</dd>
                    </div>
                    <div>
                        <dt>Tanggal lahir</dt>
                        <dd>{{ $user->birth_date?->translatedFormat('d M Y') ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt>Bergabung</dt>
                        <dd>{{ $user->created_at->translatedFormat('d M Y') }}</dd>
                    </div>
                </dl>
            </div>

            <div class="panel panel--pad">
                @include('profile.partials.delete-user-form')
            </div>
        </aside>
    </div>
</x-app-layout>
