<section>
    <header>
        <h2 class="text-lg font-semibold tracking-tight text-ink">Ganti kata sandi</h2>
        <p class="mt-1 text-sm text-muted">Kata sandi awal adalah tanggal lahir format DDMMYY (contoh 5 Februari 2008 → 050208).</p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-4">
        @csrf
        @method('put')

        <div>
            <x-input-label for="update_password_current_password" value="Kata sandi saat ini" />
            <x-text-input id="update_password_current_password" name="current_password" type="password" class="mt-1.5 w-full" autocomplete="current-password" />
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-1.5" />
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <x-input-label for="update_password_password" value="Kata sandi baru" />
                <x-text-input id="update_password_password" name="password" type="password" class="mt-1.5 w-full" autocomplete="new-password" />
                <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-1.5" />
            </div>
            <div>
                <x-input-label for="update_password_password_confirmation" value="Ulangi kata sandi" />
                <x-text-input id="update_password_password_confirmation" name="password_confirmation" type="password" class="mt-1.5 w-full" autocomplete="new-password" />
                <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-1.5" />
            </div>
        </div>

        <div class="flex items-center gap-3 pt-1">
            <x-primary-button>Simpan</x-primary-button>

            @if (session('status') === 'password-updated')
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
