<x-guest-layout>
    <div class="mb-7">
        <p class="eyebrow">Akun</p>
        <h1 class="text-2xl font-semibold tracking-tight text-ink">Masuk</h1>
        <p class="mt-1.5 text-sm text-muted">Gunakan nama lengkap dan kata sandi akun Anda.</p>
    </div>

    <x-auth-session-status class="mb-5" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <div>
            <x-input-label for="name" value="Nama lengkap" />
            <x-text-input id="name" class="mt-1.5 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="username" placeholder="Nama sesuai akun" />
            <x-input-error :messages="$errors->get('name')" class="mt-1.5" />
        </div>

        <div>
            <x-input-label for="password" value="Kata sandi" />
            <x-text-input id="password" class="mt-1.5 w-full" type="password" name="password" required autocomplete="current-password" placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>

        <label for="remember_me" class="flex items-center gap-2.5 pt-1 select-none">
            <input id="remember_me" type="checkbox" class="h-4 w-4 rounded border-black/20 text-accent focus:ring-accent" name="remember">
            <span class="text-sm text-muted">Ingat saya di perangkat ini</span>
        </label>

        <x-primary-button class="btn--block mt-2">Masuk</x-primary-button>
    </form>

    <p class="mt-6 text-center text-sm text-muted">
        Belum punya akun?
        <a href="{{ route('register') }}" class="link font-medium">Daftar sekarang</a>
    </p>

    <p class="mt-3 text-center text-xs text-muted">
        Kata sandi awal adalah tanggal lahir format DDMMYY. Lupa kata sandi? Hubungi admin atau panitia.
    </p>

    <p class="mt-1 text-center text-xs text-muted">
        Akun demo: <span class="font-medium text-ink">Administrator</span> · 010175
    </p>
</x-guest-layout>
