@props([
    'title' => 'Masuk',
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
<body class="min-h-screen bg-cream text-espresso antialiased selection:bg-blush selection:text-espresso">
    <div class="min-h-screen grid grid-cols-1 lg:grid-cols-12">
        {{-- Left Brand Panel --}}
        <aside class="relative lg:col-span-5 flex flex-col justify-between overflow-hidden bg-gradient-to-br from-blush-100 via-blush-50 to-cream px-8 py-10 lg:px-14 lg:py-14 border-b lg:border-b-0 lg:border-r border-mocha/15">
            <div class="relative z-10">
                <a href="{{ route('login') }}" class="inline-block focus:outline-none">
                    <x-brand-logo variant="dark" size="lg" />
                </a>
            </div>

            <div class="relative z-10 my-10 lg:my-0 max-w-md">
                <p class="text-[11px] uppercase tracking-[0.26em] text-mocha font-medium mb-4">
                    ✦ &nbsp; A Quiet Retreat
                </p>
                <h1 class="font-serif text-4xl sm:text-5xl font-semibold text-espresso leading-[1.12] tracking-tight">
                    Kelola kos, <span class="italic font-medium text-rose">tanpa ribet.</span>
                </h1>
                <p class="mt-4 text-sm sm:text-base text-espresso-500 leading-relaxed max-w-sm">
                    Tempat singgah, rasa pulang. Catat kamar, penghuni, dan hunian dengan ritme yang tenang dan tertata.
                </p>
            </div>

            <div class="relative z-10">
                <x-mountain-line-art class="w-full h-24 text-mocha/45 mb-4" />
                <div class="flex items-center justify-between text-xs text-mocha tracking-wide">
                    <span>Rumah Singgah · Manajemen Hunian</span>
                    <span>✦</span>
                </div>
            </div>

            {{-- Soft ambient radial accents --}}
            <div class="pointer-events-none absolute -top-24 -right-24 h-72 w-72 rounded-full bg-blush/40 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-24 -left-16 h-64 w-64 rounded-full bg-blush-300/20 blur-3xl"></div>
        </aside>

        {{-- Right Auth Card --}}
        <main class="lg:col-span-7 flex items-center justify-center px-5 py-10 sm:px-10 lg:px-16 bg-cream">
            <div class="w-full max-w-md">
                <div class="bg-white rounded-2xl border border-mocha/15 shadow-[var(--shadow-boutique)] p-7 sm:p-10">
                    {{ $slot }}
                </div>
            </div>
        </main>
    </div>

    <x-toast-notification />
    @fluxScripts
</body>
</html>
