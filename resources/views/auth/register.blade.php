<x-auth-layout title="Daftar">
    <div class="mb-7">
        <p class="text-[11px] uppercase tracking-[0.24em] text-mocha font-medium mb-2">
            Akun Pengelola Baru
        </p>
        <h2 class="font-serif text-3xl font-semibold text-espresso tracking-tight">
            Mulai kelola rumah singgahmu.
        </h2>
        <p class="mt-1.5 text-sm text-espresso-400">
            Buat akun pengelola untuk mengatur kamar dan penghuni dengan tenang.
        </p>
    </div>

    <form method="POST" action="{{ route('register.store') }}" class="space-y-4">
        @csrf

        <div>
            <label for="name" class="block text-[11px] uppercase tracking-[0.18em] text-espresso-500 font-medium mb-2">
                Nama Lengkap
            </label>
            <input
                id="name"
                type="text"
                name="name"
                value="{{ old('name') }}"
                required
                autofocus
                autocomplete="name"
                placeholder="Mis. Aura Putri Zulaikha"
                class="w-full rounded-xl border border-mocha/25 bg-cream-50 px-4 py-3 text-sm text-espresso placeholder:text-mocha/50 transition focus:border-rose focus:bg-white focus:outline-none focus:ring-2 focus:ring-blush/60"
            >
            @error('name')
                <p class="mt-1.5 text-xs text-rose-hover">{{ $message }}</p>
            @enderror
        </div>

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
                autocomplete="new-password"
                placeholder="Minimal 8 karakter"
                class="w-full rounded-xl border border-mocha/25 bg-cream-50 px-4 py-3 text-sm text-espresso placeholder:text-mocha/50 transition focus:border-rose focus:bg-white focus:outline-none focus:ring-2 focus:ring-blush/60"
            >
            @error('password')
                <p class="mt-1.5 text-xs text-rose-hover">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password_confirmation" class="block text-[11px] uppercase tracking-[0.18em] text-espresso-500 font-medium mb-2">
                Konfirmasi Kata Sandi
            </label>
            <input
                id="password_confirmation"
                type="password"
                name="password_confirmation"
                required
                autocomplete="new-password"
                placeholder="Ulangi kata sandi"
                class="w-full rounded-xl border border-mocha/25 bg-cream-50 px-4 py-3 text-sm text-espresso placeholder:text-mocha/50 transition focus:border-rose focus:bg-white focus:outline-none focus:ring-2 focus:ring-blush/60"
            >
        </div>

        <button
            type="submit"
            class="w-full rounded-xl bg-rose hover:bg-rose-hover text-white text-sm font-medium py-3 px-5 transition duration-200 shadow-sm cursor-pointer mt-2"
        >
            Daftar
        </button>
    </form>

    <div class="mt-7 pt-6 border-t border-mocha/15 text-center text-sm text-espresso-400">
        Sudah memiliki akun?
        <a href="{{ route('login') }}" class="font-medium text-rose hover:text-rose-hover transition ml-1">
            Masuk di sini
        </a>
    </div>
</x-auth-layout>
