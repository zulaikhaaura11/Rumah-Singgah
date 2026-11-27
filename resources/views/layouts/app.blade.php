@props([
    'title' => 'Beranda',
])

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} — Rumah Singgah</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500;1,600&family=Jost:wght@300;400;500;600&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @fluxAppearance
</head>
<body
    x-data="{ sidebarOpen: false }"
    class="min-h-screen overflow-x-hidden bg-cream text-espresso antialiased selection:bg-blush selection:text-espresso"
>
    <div class="min-h-screen flex">
        {{-- Mobile Backdrop Overlay --}}
        <div
            x-show="sidebarOpen"
            x-cloak
            x-transition:enter="transition-opacity ease-out duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition-opacity ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            @click="sidebarOpen = false"
            class="fixed inset-0 z-30 bg-espresso-950/45 backdrop-blur-[2px] lg:hidden"
        ></div>

        {{-- Espresso Sidebar --}}
        <aside
            :class="sidebarOpen ? 'max-lg:translate-x-0 max-lg:visible max-lg:pointer-events-auto' : 'max-lg:-translate-x-full max-lg:invisible max-lg:pointer-events-none'"
            class="fixed inset-y-0 left-0 z-40 w-72 bg-espresso text-cream flex flex-col justify-between transition-all duration-300 ease-out lg:translate-x-0 lg:visible lg:pointer-events-auto lg:sticky lg:top-0 lg:h-screen shrink-0 border-r border-espresso-950/40"
        >
            {{-- Top Brand & Navigation --}}
            <div class="p-6 overflow-y-auto">
                <div class="flex items-center justify-between mb-8">
                    <a href="{{ route('dashboard') }}" class="focus:outline-none">
                        <x-brand-logo variant="light" />
                    </a>
                    <button
                        type="button"
                        @click="sidebarOpen = false"
                        class="lg:hidden rounded-xl p-2 text-blush-200 hover:bg-espresso-700/60 transition cursor-pointer"
                        aria-label="Tutup menu"
                    >
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <p class="px-3 mb-3 text-[10px] uppercase tracking-[0.24em] text-blush-200/60 font-medium">
                    Navigasi Utama
                </p>

                <nav class="space-y-1.5" aria-label="Menu Utama">
                    <a
                        href="{{ route('dashboard') }}"
                        @click="sidebarOpen = false"
                        class="flex items-center gap-3 px-4 py-2.5 text-sm transition duration-200 {{ request()->routeIs('dashboard') ? 'rounded-full bg-blush text-espresso font-medium shadow-sm' : 'rounded-xl text-cream/80 hover:bg-espresso-700/60 hover:text-cream' }}"
                    >
                        <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                        </svg>
                        <span>Beranda</span>
                    </a>

                    <a
                        href="{{ route('rooms.index') }}"
                        @click="sidebarOpen = false"
                        class="flex items-center gap-3 px-4 py-2.5 text-sm transition duration-200 {{ request()->routeIs('rooms.index') ? 'rounded-full bg-blush text-espresso font-medium shadow-sm' : 'rounded-xl text-cream/80 hover:bg-espresso-700/60 hover:text-cream' }}"
                    >
                        <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25a3 3 0 013 3m3 0a6 6 0 01-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1121.75 8.25z" />
                        </svg>
                        <span>Daftar Kamar</span>
                    </a>

                    <a
                        href="{{ route('tenants.index') }}"
                        @click="sidebarOpen = false"
                        class="flex items-center gap-3 px-4 py-2.5 text-sm transition duration-200 {{ request()->routeIs('tenants.*') ? 'rounded-full bg-blush text-espresso font-medium shadow-sm' : 'rounded-xl text-cream/80 hover:bg-espresso-700/60 hover:text-cream' }}"
                    >
                        <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                        </svg>
                        <span>Penghuni</span>
                    </a>

                    <a
                        href="{{ route('rooms.trash') }}"
                        @click="sidebarOpen = false"
                        class="flex items-center gap-3 px-4 py-2.5 text-sm transition duration-200 {{ request()->routeIs('rooms.trash') ? 'rounded-full bg-blush text-espresso font-medium shadow-sm' : 'rounded-xl text-cream/80 hover:bg-espresso-700/60 hover:text-cream' }}"
                    >
                        <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5m8.25 3v6.75m0 0l-3-3m3 3l3-3M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                        </svg>
                        <span>Arsip Kamar</span>
                    </a>
                </nav>
            </div>

            {{-- Bottom Admin Profile & Logout --}}
            <div class="p-5 border-t border-blush/10 bg-espresso-900/40">
                <div class="flex items-center gap-3 mb-4">
                    <div class="h-10 w-10 rounded-full bg-blush text-espresso font-serif font-semibold text-base flex items-center justify-center shrink-0">
                        {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                    </div>
                    <div class="min-w-0">
                        <p class="text-sm font-medium text-cream truncate">
                            {{ auth()->user()->name ?? 'Pengelola' }}
                        </p>
                        <p class="text-xs text-blush-200/65 truncate">
                            {{ auth()->user()->email ?? '' }}
                        </p>
                    </div>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button
                        type="submit"
                        class="w-full flex items-center justify-center gap-2 rounded-xl border border-blush/20 bg-espresso-700/40 hover:bg-espresso-700 text-blush-100 text-xs uppercase tracking-[0.18em] py-2.5 px-4 transition cursor-pointer"
                    >
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                        </svg>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        {{-- Main Content Shell --}}
        <div class="flex-1 flex flex-col min-w-0">
            {{-- Mobile Top Bar --}}
            <header class="sticky top-0 z-20 flex items-center justify-between gap-4 border-b border-mocha/15 bg-cream/90 backdrop-blur-md px-5 py-3.5 lg:hidden">
                <button
                    type="button"
                    @click="sidebarOpen = true"
                    class="rounded-xl border border-mocha/20 bg-white p-2 text-espresso hover:bg-blush-50 transition cursor-pointer"
                    aria-label="Buka menu navigasi"
                >
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                </button>

                <x-brand-logo variant="dark" />

                <div class="h-8 w-8 rounded-full bg-blush text-espresso font-serif font-semibold text-sm flex items-center justify-center">
                    {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                </div>
            </header>

            <main class="flex-1 px-4 py-6 sm:px-8 sm:py-8 lg:px-12 lg:py-10 max-w-7xl w-full mx-auto">
                {{ $slot }}
            </main>
        </div>
    </div>

    <x-toast-notification />
    @fluxScripts
</body>
</html>
