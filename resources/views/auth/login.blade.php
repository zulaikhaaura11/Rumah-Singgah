<x-auth-layout title="Masuk">
    <div class="mb-7">
        <p class="text-[11px] uppercase tracking-[0.24em] text-mocha font-medium mb-2">
            Ruang Pengelola
        </p>
        <h2 class="font-serif text-3xl font-semibold text-espresso tracking-tight">
            Selamat datang kembali.
        </h2>
        <p class="mt-1.5 text-sm text-espresso-400">
            Masuk untuk melanjutkan pengelolaan kamar dan penghuni.
        </p>
    </div>

    <form method="POST" action="{{ route('login.attempt') }}" class="space-y-5">
        @csrf

        <div>
            <label for="email" class="block text-[11px] uppercase tracking-[0.18em] text-espresso-500 font-medium mb-2">
                Email
            </label>
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
                autofocus
                autocomplete="email"
                placeholder="nama@rumahsinggah.id"
                class="w-full rounded-xl border border-mocha/25 bg-cream-50 px-4 py-3 text-sm text-espresso placeholder:text-mocha/50 transition focus:border-rose focus:bg-white focus:outline-none focus:ring-2 focus:ring-blush/60"
            >
            @error('email')
                <p class="mt-1.5 text-xs text-rose-hover">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="block text-[11px] uppercase tracking-[0.18em] text-espresso-500 font-medium mb-2">
                Kata Sandi
            </label>
            <input
                id="password"
                type="password"
                name="password"
                required
                autocomplete="current-password"
                placeholder="Masukkan kata sandi"
                class="w-full rounded-xl border border-mocha/25 bg-cream-50 px-4 py-3 text-sm text-espresso placeholder:text-mocha/50 transition focus:border-rose focus:bg-white focus:outline-none focus:ring-2 focus:ring-blush/60"
            >
            @error('password')
                <p class="mt-1.5 text-xs text-rose-hover">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center justify-between pt-1">
            <label class="inline-flex items-center gap-2.5 text-xs text-espresso-500 cursor-pointer select-none">
                <input
                    type="checkbox"
                    name="remember"
                    value="1"
                    {{ old('remember') ? 'checked' : '' }}
                    class="h-4 w-4 rounded border-mocha/35 text-rose focus:ring-blush"
                >
                <span>Ingat sesi saya</span>
            </label>
        </div>

        <button
            type="submit"
            class="w-full rounded-xl bg-rose hover:bg-rose-hover text-white text-sm font-medium py-3 px-5 transition duration-200 shadow-sm cursor-pointer"
        >
            Masuk
        </button>
    </form>

    <div class="mt-7 pt-6 border-t border-mocha/15 text-center text-sm text-espresso-400">
        Baru mengelola rumah singgah?
        <a href="{{ route('register') }}" class="font-medium text-rose hover:text-rose-hover transition ml-1">
            Daftar akun
        </a>
    </div>
</x-auth-layout>
