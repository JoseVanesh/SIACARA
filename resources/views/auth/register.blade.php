<x-guest-layout>
    <div class="mb-7">
        <p class="eyebrow">Akun baru</p>
        <h1 class="text-2xl font-semibold tracking-tight text-ink">Daftar akun</h1>
        <p class="mt-1.5 text-sm text-muted">Buat akun untuk mengikuti kegiatan SMAN 3 Tangerang Selatan.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <div>
            <x-input-label for="name" value="Nama lengkap" />
            <x-text-input id="name" class="mt-1.5 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="Nama sesuai data sekolah" />
            <x-input-error :messages="$errors->get('name')" class="mt-1.5" />
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <x-input-label for="birth_date" value="Tanggal lahir" />
                <x-text-input id="birth_date" class="mt-1.5 w-full" type="date" name="birth_date" :value="old('birth_date')" required autocomplete="bday" />
                <x-input-error :messages="$errors->get('birth_date')" class="mt-1.5" />
            </div>
            <div>
                <x-input-label for="class_name" value="Kelas" />
                <x-text-input id="class_name" class="mt-1.5 w-full" type="text" name="class_name" :value="old('class_name')" required placeholder="Contoh: XI IPA 2" />
                <x-input-error :messages="$errors->get('class_name')" class="mt-1.5" />
            </div>
        </div>

        <p class="text-xs text-muted">
            Kata sandi awal otomatis dibuat dari tanggal lahir (format DDMMYY, contoh 5 Februari 2008 → 050208).
            Anda dapat menggantinya setelah masuk.
        </p>

        <x-primary-button class="btn--block mt-2">Buat akun</x-primary-button>
    </form>

    <p class="mt-6 text-center text-sm text-muted">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="link font-medium">Masuk</a>
    </p>
</x-guest-layout>
