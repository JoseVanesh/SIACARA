<section>
    <header>
        <h2 class="text-lg font-semibold tracking-tight text-ink">Informasi profil</h2>
        <p class="mt-1 text-sm text-muted">Perbarui nama, tanggal lahir, dan kelas akun Anda.</p>
    </header>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-4">
        @csrf
        @method('patch')

        <div>
            <x-input-label for="name" value="Nama lengkap" />
            <x-text-input id="name" name="name" type="text" class="mt-1.5 w-full" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="mt-1.5" :messages="$errors->get('name')" />
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <x-input-label for="birth_date" value="Tanggal lahir" />
                <x-text-input id="birth_date" name="birth_date" type="date" class="mt-1.5 w-full" :value="old('birth_date', $user->birth_date?->format('Y-m-d'))" required autocomplete="bday" />
                <x-input-error class="mt-1.5" :messages="$errors->get('birth_date')" />
            </div>

            <div>
                <x-input-label for="class_name" value="Kelas" />
                <x-text-input id="class_name" name="class_name" type="text" class="mt-1.5 w-full" :value="old('class_name', $user->class_name)" placeholder="Contoh: XI IPA 2" />
                <x-input-error class="mt-1.5" :messages="$errors->get('class_name')" />
            </div>
        </div>

        <p class="text-xs text-muted">
            Nama lengkap dipakai untuk masuk. Mengubah tanggal lahir tidak mengubah kata sandi Anda.
        </p>

        <div class="flex items-center gap-3 pt-1">
            <x-primary-button>Simpan</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm font-medium text-[color:var(--ok)]"
                >Tersimpan.</p>
            @endif
        </div>
    </form>
</section>
