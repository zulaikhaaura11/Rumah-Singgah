<x-layouts::app title="Beranda">
    {{-- Editorial Header Banner with Subtle Mountain Line Art --}}
    <section class="relative overflow-hidden rounded-2xl border border-mocha/15 bg-gradient-to-br from-blush-50 via-white to-cream-200/70 px-6 py-7 sm:px-9 sm:py-8 shadow-[var(--shadow-card)] mb-7">
        <div class="relative z-10 flex flex-col md:flex-row md:items-end justify-between gap-5">
            <div>
                <p class="text-[11px] uppercase tracking-[0.24em] text-mocha font-medium mb-2">
                    ✦ &nbsp; Ringkasan Hunian
                </p>
                <h1 class="font-serif text-3xl sm:text-4xl font-semibold text-espresso tracking-tight">
                    {{ $greeting }}, <span class="italic font-medium text-rose">{{ $firstName }}.</span>
                </h1>
                <p class="mt-1.5 text-sm text-espresso-400">
                    Semoga harimu berjalan tenang. Berikut kondisi Rumah Singgah hari ini.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <a
                    href="{{ route('rooms.index') }}"
                    class="inline-flex items-center gap-2 rounded-xl border border-mocha/25 bg-white/90 hover:bg-white px-4 py-2.5 text-xs uppercase tracking-[0.16em] text-espresso font-medium transition shadow-2xs"
                >
                    <svg class="w-4 h-4 text-mocha" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 9.776c.112-.017.227-.026.344-.026h15.812c.117 0 .232.009.344.026m-16.5 0a2.25 2.25 0 00-1.883 2.542l.857 6a2.25 2.25 0 002.227 1.932H19.05a2.25 2.25 0 002.227-1.932l.857-6a2.25 2.25 0 00-1.883-2.542m-16.5 0V6A2.25 2.25 0 016 3.75h3.879a1.5 1.5 0 011.06.44l2.122 2.12a1.5 1.5 0 001.06.44H18A2.25 2.25 0 0120.25 9v.776" />
                    </svg>
                    Kelola Kamar
                </a>
                <a
                    href="{{ route('tenants.index') }}"
                    class="inline-flex items-center gap-2 rounded-xl bg-rose hover:bg-rose-hover px-4 py-2.5 text-xs uppercase tracking-[0.16em] text-white font-medium transition shadow-sm"
                >
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    Catat Penghuni
                </a>
            </div>
        </div>

        <x-mountain-line-art class="pointer-events-none absolute -bottom-3 right-0 w-72 sm:w-96 h-24 text-mocha/20" />
    </section>

    {{-- Low Vacancy Alert (Available Rooms <= 3) --}}
    @if ($stats['low_vacancy'])
        <div class="mb-7 rounded-2xl border border-rose/30 bg-gradient-to-r from-blush-100/80 via-blush-50 to-cream px-5 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-2xs">
            <div class="flex items-start sm:items-center gap-3.5">
                <div class="h-10 w-10 rounded-xl bg-white/90 border border-rose/25 flex items-center justify-center shrink-0 text-rose">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                    </svg>
                </div>
                <div>
                    <p class="text-xs uppercase tracking-[0.2em] text-rose font-semibold">
                        Perhatian · Kamar Kosong Menipis
                    </p>
                    <p class="text-sm text-espresso mt-0.5">
                        @if ($stats['available_rooms'] === 0)
                            Semua kamar saat ini telah terisi atau dalam perbaikan.
                        @else
                            Tersisa <span class="font-semibold">{{ $stats['available_rooms'] }} kamar kosong</span> yang siap ditempati saat ini.
                        @endif
                    </p>
                </div>
            </div>
            <a
                href="{{ route('rooms.index', ['status' => 'available']) }}"
                class="self-start sm:self-center shrink-0 text-xs font-medium text-rose hover:text-rose-hover underline underline-offset-4 transition"
            >
                Lihat kamar kosong →
            </a>
        </div>
    @endif

    {{-- 4 Pastel Stat Cards --}}
    <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-8">
        {{-- Card 1: White with Mocha Accent --}}
        <div class="rounded-2xl border border-mocha/15 bg-white p-6 shadow-[var(--shadow-card)] transition hover:-translate-y-0.5">
            <div class="flex items-center justify-between mb-4">
                <span class="text-[11px] uppercase tracking-[0.2em] text-mocha font-medium">Total Kamar</span>
                <span class="h-9 w-9 rounded-xl bg-cream flex items-center justify-center text-mocha">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21" />
                    </svg>
                </span>
            </div>
            <p class="font-serif text-4xl font-semibold text-espresso">{{ $stats['total_rooms'] }}</p>
            <p class="mt-1.5 text-xs text-espresso-400">Unit terdaftar di Rumah Singgah</p>
        </div>

        {{-- Card 2: Blush Pastel --}}
        <div class="rounded-2xl border border-blush-300/60 bg-blush-50/90 p-6 shadow-[var(--shadow-card)] transition hover:-translate-y-0.5">
            <div class="flex items-center justify-between mb-4">
                <span class="text-[11px] uppercase tracking-[0.2em] text-espresso-500 font-medium">Kamar Kosong</span>
                <span class="h-9 w-9 rounded-xl bg-white/80 flex items-center justify-center text-rose">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25a3 3 0 013 3m3 0a6 6 0 01-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1121.75 8.25z" />
                    </svg>
                </span>
            </div>
            <p class="font-serif text-4xl font-semibold text-espresso">{{ $stats['available_rooms'] }}</p>
            <p class="mt-1.5 text-xs text-espresso-500">Siap disewakan · {{ $stats['low_vacancy'] ? 'Stok menipis' : 'Tersedia baik' }}</p>
        </div>

        {{-- Card 3: Cream-Mocha --}}
        <div class="rounded-2xl border border-mocha/20 bg-cream-200/65 p-6 shadow-[var(--shadow-card)] transition hover:-translate-y-0.5">
            <div class="flex items-center justify-between mb-4">
                <span class="text-[11px] uppercase tracking-[0.2em] text-espresso-500 font-medium">Kamar Terisi</span>
                <span class="h-9 w-9 rounded-xl bg-white/80 flex items-center justify-center text-espresso">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </span>
            </div>
            <p class="font-serif text-4xl font-semibold text-espresso">{{ $stats['occupied_rooms'] }}</p>
            <p class="mt-1.5 text-xs text-espresso-500">{{ $stats['active_tenants'] }} penghuni menetap</p>
        </div>

        {{-- Card 4: Soft Rose --}}
        <div class="rounded-2xl border border-rose/25 bg-rose-soft/70 p-6 shadow-[var(--shadow-card)] transition hover:-translate-y-0.5">
            <div class="flex items-center justify-between mb-4">
                <span class="text-[11px] uppercase tracking-[0.2em] text-espresso-500 font-medium">Perbaikan</span>
                <span class="h-9 w-9 rounded-xl bg-white/80 flex items-center justify-center text-rose">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17L17.25 21A2.652 2.652 0 0021 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 11-3.586-3.586l6.837-5.63m5.108-.233c.55-.164 1.163-.188 1.743-.14a4.5 4.5 0 004.486-6.336l-3.276 3.277a3.004 3.004 0 01-2.25-2.25l3.276-3.276a4.5 4.5 0 00-6.336 4.486c.091 1.076-.071 2.264-.904 2.95l-.102.085m-1.745 1.437L5.909 7.5H4.5L2.25 3.75l1.5-1.5L7.5 4.5v1.409l4.26 4.26m-1.745 1.437l1.745-1.437" />
                    </svg>
                </span>
            </div>
            <p class="font-serif text-4xl font-semibold text-espresso">{{ $stats['maintenance_rooms'] }}</p>
            <p class="mt-1.5 text-xs text-espresso-500">Sedang dirapikan sementara</p>
        </div>
    </section>

    {{-- Occupancy Summary & Attention List --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        {{-- Left: Occupancy Ring + Revenue --}}
        <section class="lg:col-span-5 rounded-2xl border border-mocha/15 bg-white p-6 sm:p-7 shadow-[var(--shadow-card)] flex flex-col justify-between">
            <div>
                <p class="text-[11px] uppercase tracking-[0.22em] text-mocha font-medium mb-1">
                    Okupansi &amp; Pendapatan
                </p>
                <h2 class="font-serif text-2xl font-semibold text-espresso mb-6">
                    Tingkat Hunian Bulan Ini
                </h2>

                @php
                    $rate = (float) $stats['occupancy_rate'];
                    $circumference = 2 * pi() * 52;
                    $offset = $circumference - ($rate / 100) * $circumference;
                @endphp

                <div class="flex flex-col sm:flex-row items-center gap-6 mb-7">
                    <div class="relative h-36 w-36 shrink-0 flex items-center justify-center">
                        <svg class="h-36 w-36 -rotate-90" viewBox="0 0 120 120" aria-hidden="true">
                            <circle cx="60" cy="60" r="52" fill="none" stroke="#F9D5DC" stroke-opacity="0.45" stroke-width="10" />
                            <circle
                                cx="60"
                                cy="60"
                                r="52"
                                fill="none"
                                stroke="#D4768A"
                                stroke-width="10"
                                stroke-linecap="round"
                                stroke-dasharray="{{ round($circumference, 2) }}"
                                stroke-dashoffset="{{ round($offset, 2) }}"
                            />
                        </svg>
                        <div class="absolute inset-0 flex flex-col items-center justify-center text-center">
                            <span class="font-serif text-3xl font-semibold text-espresso">
                                {{ rtrim(rtrim(number_format($rate, 1, ',', '.'), '0'), ',') }}%
                            </span>
                            <span class="text-[10px] uppercase tracking-[0.18em] text-mocha">Terisi</span>
                        </div>
                    </div>

                    <div class="w-full space-y-3">
                        <div>
                            <div class="flex justify-between text-xs text-espresso-500 mb-1.5">
                                <span>Rasio Terisi</span>
                                <span class="font-medium text-espresso">{{ $stats['occupied_rooms'] }} / {{ $stats['total_rooms'] }} kamar</span>
                            </div>
                            <div class="h-2 rounded-full bg-blush-100 overflow-hidden">
                                <div class="h-full rounded-full bg-rose transition-all duration-500" style="width: {{ min(100, $rate) }}%"></div>
                            </div>
                        </div>
                        <p class="text-xs text-espresso-400 leading-relaxed">
                            Perhitungan dihitung dari kamar berstatus terisi dibandingkan total kamar aktif.
                        </p>
                    </div>
                </div>
            </div>

            <div class="space-y-3 pt-5 border-t border-mocha/15">
                <div class="flex items-center justify-between rounded-xl bg-cream px-4 py-3">
                    <span class="text-xs uppercase tracking-[0.16em] text-mocha font-medium">Pendapatan Berjalan</span>
                    <span class="font-serif text-xl font-semibold text-espresso">
                        Rp {{ number_format($stats['actual_monthly_revenue'], 0, ',', '.') }}
                    </span>
                </div>
                <div class="flex items-center justify-between rounded-xl bg-blush-50/75 px-4 py-3">
                    <span class="text-xs uppercase tracking-[0.16em] text-mocha font-medium">Potensi Bulanan</span>
                    <span class="font-serif text-xl font-semibold text-espresso">
                        Rp {{ number_format($stats['potential_monthly_revenue'], 0, ',', '.') }}
                    </span>
                </div>
            </div>
        </section>

        {{-- Right: Rooms Needing Attention --}}
        <section class="lg:col-span-7 rounded-2xl border border-mocha/15 bg-white p-6 sm:p-7 shadow-[var(--shadow-card)]">
            <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
                <div>
                    <p class="text-[11px] uppercase tracking-[0.22em] text-mocha font-medium mb-1">
                        Catatan Operasional
                    </p>
                    <h2 class="font-serif text-2xl font-semibold text-espresso">
                        Kamar yang Perlu Perhatian
                    </h2>
                </div>
                <a href="{{ route('rooms.index') }}" class="text-xs font-medium text-rose hover:text-rose-hover transition">
                    Semua kamar →
                </a>
            </div>

            @if ($attentionRooms->isEmpty())
                <div class="rounded-2xl border border-dashed border-mocha/25 bg-cream-50 py-10 px-6 text-center">
                    <x-mountain-line-art class="w-48 h-14 mx-auto text-mocha/30 mb-3" />
                    <p class="font-serif text-xl text-espresso">Semua kamar terisi dengan tenang.</p>
                    <p class="text-xs text-espresso-400 mt-1">Tidak ada unit kosong maupun perbaikan saat ini.</p>
                </div>
            @else
                <div class="divide-y divide-mocha/10">
                    @foreach ($attentionRooms as $room)
                        <div class="py-4 first:pt-1 last:pb-1 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div class="min-w-0">
                                <div class="flex items-center gap-2.5 flex-wrap">
                                    <span class="text-xs font-medium uppercase tracking-[0.16em] text-mocha">
                                        No. {{ $room->room_number }}
                                    </span>
                                    <span class="text-mocha/50">·</span>
                                    <h3 class="font-serif text-xl font-semibold text-espresso">
                                        {{ $room->name }}
                                    </h3>
                                    <x-status-badge :status="$room->status" />
                                </div>
                                <p class="text-xs text-espresso-400 mt-1">
                                    {{ $room->roomType?->name }} · Lantai {{ $room->floor }} · {{ $room->formatted_price }}/bulan
                                </p>
                                @if ($room->description)
                                    <p class="text-xs text-espresso-500 mt-1 line-clamp-1">
                                        {{ $room->description }}
                                    </p>
                                @endif
                            </div>

                            <div class="shrink-0">
                                @if ($room->status === 'available')
                                    <a
                                        href="{{ route('tenants.index') }}"
                                        class="inline-flex items-center rounded-xl border border-rose/35 bg-blush-50 hover:bg-blush-100 px-3.5 py-2 text-xs font-medium text-espresso transition"
                                    >
                                        Tetapkan penghuni
                                    </a>
                                @else
                                    <a
                                        href="{{ route('rooms.index', ['status' => 'maintenance']) }}"
                                        class="inline-flex items-center rounded-xl border border-mocha/25 bg-cream hover:bg-cream-200 px-3.5 py-2 text-xs font-medium text-espresso transition"
                                    >
                                        Tinjau status
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
</x-layouts::app>
