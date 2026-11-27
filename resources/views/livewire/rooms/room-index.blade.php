<div class="space-y-6">
    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <p class="text-[11px] uppercase tracking-[0.24em] text-mocha font-medium mb-1.5">
                ✦ &nbsp; Inventaris Unit
            </p>
            <h1 class="font-serif text-3xl sm:text-4xl font-semibold text-espresso tracking-tight">
                Daftar Kamar
            </h1>
            <p class="mt-1 text-sm text-espresso-400">
                Kelola tipe kamar, tarif bulanan, fasilitas, dan ketersediaan unit.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <a
                href="{{ route('rooms.trash') }}"
                class="inline-flex items-center gap-2 rounded-xl border border-mocha/25 bg-white hover:bg-cream-50 px-4 py-2.5 text-xs uppercase tracking-[0.16em] text-espresso font-medium transition shadow-2xs"
            >
                <span>Arsip ({{ $trashedCount }})</span>
            </a>

            <flux:button
                type="button"
                wire:click="openCreate"
                class="rounded-xl! border-transparent! bg-rose! hover:bg-rose-hover! text-white! px-5! py-2.5! text-sm! font-medium! shadow-sm! cursor-pointer"
            >
                <span class="inline-flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    Tambah kamar
                </span>
            </flux:button>
        </div>
    </div>

    {{-- Search & Filter Bar --}}
    <section class="rounded-2xl border border-mocha/15 bg-white p-4 sm:p-5 shadow-[var(--shadow-card)]">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-3.5 items-end">
            <div class="md:col-span-4">
                <label for="room-search" class="block text-[10px] uppercase tracking-[0.2em] text-mocha font-medium mb-1.5">
                    Cari Kamar
                </label>
                <flux:input
                    id="room-search"
                    wire:model.live.debounce.300ms="search"
                    placeholder="Nomor atau nama gunung..."
                    class="[&_input]:rounded-xl! [&_input]:border-mocha/25! [&_input]:bg-cream-50! [&_input]:text-espresso!"
                />
            </div>

            <div class="md:col-span-3">
                <label for="room-type-filter" class="block text-[10px] uppercase tracking-[0.2em] text-mocha font-medium mb-1.5">
                    Tipe Kamar
                </label>
                <flux:select
                    id="room-type-filter"
                    wire:model.live="typeFilter"
                    class="rounded-xl! border-mocha/25! bg-cream-50! text-espresso!"
                >
                    <option value="">Semua tipe</option>
                    @foreach ($roomTypes as $type)
                        <option value="{{ $type->id }}">{{ $type->name }}</option>
                    @endforeach
                </flux:select>
            </div>

            <div class="md:col-span-3">
                <label for="room-status-filter" class="block text-[10px] uppercase tracking-[0.2em] text-mocha font-medium mb-1.5">
                    Status
                </label>
                <flux:select
                    id="room-status-filter"
                    wire:model.live="status"
                    class="rounded-xl! border-mocha/25! bg-cream-50! text-espresso!"
                >
                    <option value="">Semua status</option>
                    <option value="available">Kosong</option>
                    <option value="occupied">Terisi</option>
                    <option value="maintenance">Perbaikan</option>
                </flux:select>
            </div>

            <div class="md:col-span-2 flex items-center justify-between md:justify-end gap-2 pb-1">
                <label class="inline-flex items-center gap-2 text-xs text-espresso-500 cursor-pointer select-none">
                    <input
                        type="checkbox"
                        wire:model.live="onlyAvailable"
                        class="h-4 w-4 rounded border-mocha/35 text-rose focus:ring-blush"
                    >
                    <span>Kosong saja</span>
                </label>

                @if ($search !== '' || $typeFilter !== '' || $status !== '')
                    <button
                        type="button"
                        wire:click="resetFilters"
                        class="text-xs text-rose hover:text-rose-hover underline underline-offset-4 cursor-pointer"
                    >
                        Reset
                    </button>
                @endif
            </div>
        </div>
    </section>

    {{-- Rooms Content --}}
    @if ($rooms->isEmpty())
        <div class="rounded-2xl border border-dashed border-mocha/25 bg-white py-14 px-6 text-center shadow-[var(--shadow-card)]">
            <x-mountain-line-art class="w-56 h-16 mx-auto text-mocha/35 mb-4" />
            <h2 class="font-serif text-2xl font-semibold text-espresso">
                @if ($search !== '' || $typeFilter !== '' || $status !== '')
                    Tidak ada kamar yang cocok dengan filtermu.
                @else
                    Belum ada kamar. Mulai dengan menambahkan yang pertama.
                @endif
            </h2>
            <p class="mt-1.5 text-sm text-espresso-400">
                @if ($search !== '' || $typeFilter !== '' || $status !== '')
                    Coba ubah kata kunci pencarian atau reset filter untuk melihat seluruh kamar.
                @else
                    Tambahkan unit kamar pertama agar pengelolaan hunian dapat dimulai.
                @endif
            </p>
            <div class="mt-6">
                @if ($search !== '' || $typeFilter !== '' || $status !== '')
                    <flux:button type="button" wire:click="resetFilters" class="rounded-xl! border-mocha/25! bg-cream! text-espresso! cursor-pointer">
                        Tampilkan semua kamar
                    </flux:button>
                @else
                    <flux:button type="button" wire:click="openCreate" class="rounded-xl! border-transparent! bg-rose! hover:bg-rose-hover! text-white! cursor-pointer">
                        Tambah kamar
                    </flux:button>
                @endif
            </div>
        </div>
    @else
        {{-- Desktop Table --}}
        <div class="hidden md:block rounded-2xl border border-mocha/15 bg-white shadow-[var(--shadow-card)] overflow-visible">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-mocha/15 bg-cream-50/80 text-[10px] uppercase tracking-[0.2em] text-mocha">
                        <th class="py-4 px-6 font-medium rounded-tl-2xl">Kamar</th>
                        <th class="py-4 px-4 font-medium">Tipe &amp; Lantai</th>
                        <th class="py-4 px-4 font-medium">Tarif / Bulan</th>
                        <th class="py-4 px-4 font-medium">Penghuni</th>
                        <th class="py-4 px-4 font-medium">Status</th>
                        <th class="py-4 px-6 text-right font-medium rounded-tr-2xl">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-mocha/10 text-sm">
                    @foreach ($rooms as $room)
                        <tr wire:key="room-row-{{ $room->id }}" class="hover:bg-blush-50/35 transition">
                            <td class="py-4 px-6">
                                <div class="flex items-baseline gap-2.5">
                                    <span class="text-xs font-medium uppercase tracking-[0.14em] text-mocha">
                                        {{ $room->room_number }}
                                    </span>
                                    <span class="font-serif text-lg font-semibold text-espresso">
                                        {{ $room->name }}
                                    </span>
                                </div>
                                <p class="text-xs text-espresso-400 mt-0.5 line-clamp-1">
                                    {{ $room->facilities }}
                                </p>
                            </td>
                            <td class="py-4 px-4">
                                <p class="text-espresso font-medium">{{ $room->roomType?->name }}</p>
                                <p class="text-xs text-espresso-400">Lantai {{ $room->floor }}</p>
                            </td>
                            <td class="py-4 px-4 font-medium text-espresso whitespace-nowrap">
                                {{ $room->formatted_price }}
                            </td>
                            <td class="py-4 px-4 text-xs text-espresso-500">
                                @if ($room->activeTenant)
                                    <span class="font-medium text-espresso">{{ $room->activeTenant->name }}</span>
                                @else
                                    <span class="text-mocha/70">—</span>
                                @endif
                            </td>
                            <td class="py-4 px-4">
                                <x-status-badge :status="$room->status" />
                            </td>
                            <td class="py-4 px-6 text-right">
                                {{-- Alpine.js Action Dropdown --}}
                                <div x-data="{ menuOpen: false }" class="relative inline-block text-left">
                                    <button
                                        type="button"
                                        @click="menuOpen = !menuOpen"
                                        @click.outside="menuOpen = false"
                                        class="inline-flex items-center gap-1 rounded-xl border border-mocha/20 bg-cream-50 hover:bg-blush-50 px-3 py-1.5 text-xs font-medium text-espresso transition cursor-pointer"
                                    >
                                        <span>Kelola</span>
                                        <svg class="w-3.5 h-3.5 text-mocha" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                                        </svg>
                                    </button>

                                    <div
                                        x-show="menuOpen"
                                        x-cloak
                                        x-transition:enter="transition ease-out duration-150"
                                        x-transition:enter-start="opacity-0 scale-95"
                                        x-transition:enter-end="opacity-100 scale-100"
                                        x-transition:leave="transition ease-in duration-100"
                                        x-transition:leave-start="opacity-100 scale-100"
                                        x-transition:leave-end="opacity-0 scale-95"
                                        class="absolute right-0 mt-2 w-44 rounded-xl border border-mocha/20 bg-white py-1.5 shadow-[var(--shadow-boutique)] z-30"
                                    >
                                        <button
                                            type="button"
                                            wire:click="openEdit({{ $room->id }})"
                                            @click="menuOpen = false"
                                            class="w-full px-4 py-2 text-left text-xs text-espresso hover:bg-blush-50 transition flex items-center gap-2 cursor-pointer"
                                        >
                                            <svg class="w-4 h-4 text-mocha" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125" />
                                            </svg>
                                            Ubah detail
                                        </button>
                                        <button
                                            type="button"
                                            wire:click="confirmDelete({{ $room->id }})"
                                            @click="menuOpen = false"
                                            class="w-full px-4 py-2 text-left text-xs text-rose-hover hover:bg-rose-soft/60 transition flex items-center gap-2 cursor-pointer"
                                        >
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                            </svg>
                                            Hapus ke arsip
                                        </button>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Mobile Card View --}}
        <div class="md:hidden space-y-4">
            @foreach ($rooms as $room)
                <div wire:key="room-card-{{ $room->id }}" class="rounded-2xl border border-mocha/15 bg-white p-5 shadow-[var(--shadow-card)]">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-[11px] uppercase tracking-[0.18em] text-mocha font-medium">
                                No. {{ $room->room_number }} · Lantai {{ $room->floor }}
                            </p>
                            <h3 class="font-serif text-2xl font-semibold text-espresso mt-0.5">
                                {{ $room->name }}
                            </h3>
                        </div>
                        <x-status-badge :status="$room->status" />
                    </div>

                    <div class="mt-3 space-y-1.5 text-xs text-espresso-500">
                        <p><span class="text-mocha">Tipe:</span> {{ $room->roomType?->name }}</p>
                        <p><span class="text-mocha">Tarif:</span> <span class="font-semibold text-espresso">{{ $room->formatted_price }}/bulan</span></p>
                        <p><span class="text-mocha">Fasilitas:</span> {{ $room->facilities }}</p>
                        @if ($room->activeTenant)
                            <p><span class="text-mocha">Penghuni:</span> <span class="font-medium text-espresso">{{ $room->activeTenant->name }}</span></p>
                        @endif
                    </div>

                    <div class="mt-4 pt-3.5 border-t border-mocha/10 flex items-center justify-end gap-2.5">
                        <flux:button type="button" size="sm" wire:click="openEdit({{ $room->id }})" class="rounded-xl! border-mocha/25! bg-cream-50! text-espresso! cursor-pointer">
                            Ubah
                        </flux:button>
                        <flux:button type="button" size="sm" wire:click="confirmDelete({{ $room->id }})" class="rounded-xl! border-rose/30! bg-blush-50! text-rose-hover! cursor-pointer">
                            Arsipkan
                        </flux:button>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        <div class="pt-2">
            {{ $rooms->links() }}
        </div>
    @endif

    {{-- Create / Edit Room Modal (Flux Modal) --}}
    <flux:modal wire:model="showFormModal" class="max-w-xl w-full rounded-2xl! border border-mocha/20 bg-white! p-6 sm:p-8 shadow-[var(--shadow-boutique)]">
        <div class="mb-6">
            <p class="text-[11px] uppercase tracking-[0.22em] text-mocha font-medium mb-1">
                {{ $editingId ? 'Pembaruan Unit' : 'Unit Baru' }}
            </p>
            <h2 class="font-serif text-2xl sm:text-3xl font-semibold text-espresso">
                {{ $editingId ? 'Ubah Informasi Kamar' : 'Tambah Kamar Baru' }}
            </h2>
        </div>

        <form wire:submit="save" class="space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label for="form_room_number" class="block text-[10px] uppercase tracking-[0.18em] text-espresso-500 font-medium mb-1.5">
                        Nomor Kamar
                    </label>
                    <flux:input
                        id="form_room_number"
                        wire:model="room_number"
                        placeholder="Mis. 105"
                        class="[&_input]:rounded-xl! [&_input]:border-mocha/25! [&_input]:bg-cream-50! [&_input]:text-espresso!"
                    />
                    @error('room_number') <p class="mt-1 text-xs text-rose-hover">{{ $message }}</p> @enderror
                </div>

                <div class="sm:col-span-2">
                    <label for="form_name" class="block text-[10px] uppercase tracking-[0.18em] text-espresso-500 font-medium mb-1.5">
                        Nama Kamar
                    </label>
                    <flux:input
                        id="form_name"
                        wire:model="name"
                        placeholder="Mis. Kamar Prau"
                        class="[&_input]:rounded-xl! [&_input]:border-mocha/25! [&_input]:bg-cream-50! [&_input]:text-espresso!"
                    />
                    @error('name') <p class="mt-1 text-xs text-rose-hover">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="sm:col-span-2">
                    <label for="form_room_type_id" class="block text-[10px] uppercase tracking-[0.18em] text-espresso-500 font-medium mb-1.5">
                        Tipe Kamar
                    </label>
                    <flux:select
                        id="form_room_type_id"
                        wire:model="room_type_id"
                        class="rounded-xl! border-mocha/25! bg-cream-50! text-espresso!"
                    >
                        <option value="">Pilih tipe kamar</option>
                        @foreach ($roomTypes as $type)
                            <option value="{{ $type->id }}">{{ $type->name }}</option>
                        @endforeach
                    </flux:select>
                    @error('room_type_id') <p class="mt-1 text-xs text-rose-hover">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="form_floor" class="block text-[10px] uppercase tracking-[0.18em] text-espresso-500 font-medium mb-1.5">
                        Lantai
                    </label>
                    <flux:input
                        id="form_floor"
                        type="number"
                        min="1"
                        wire:model="floor"
                        class="[&_input]:rounded-xl! [&_input]:border-mocha/25! [&_input]:bg-cream-50! [&_input]:text-espresso!"
                    />
                    @error('floor') <p class="mt-1 text-xs text-rose-hover">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="form_price" class="block text-[10px] uppercase tracking-[0.18em] text-espresso-500 font-medium mb-1.5">
                        Harga / Bulan (Rp)
                    </label>
                    <flux:input
                        id="form_price"
                        type="number"
                        step="50000"
                        wire:model="price"
                        placeholder="1500000"
                        class="[&_input]:rounded-xl! [&_input]:border-mocha/25! [&_input]:bg-cream-50! [&_input]:text-espresso!"
                    />
                    @error('price') <p class="mt-1 text-xs text-rose-hover">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="form_room_status" class="block text-[10px] uppercase tracking-[0.18em] text-espresso-500 font-medium mb-1.5">
                        Status Kamar
                    </label>
                    <flux:select
                        id="form_room_status"
                        wire:model="room_status"
                        class="rounded-xl! border-mocha/25! bg-cream-50! text-espresso!"
                    >
                        <option value="available">Kosong</option>
                        <option value="occupied">Terisi</option>
                        <option value="maintenance">Perbaikan</option>
                    </flux:select>
                    @error('room_status') <p class="mt-1 text-xs text-rose-hover">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label for="form_facilities" class="block text-[10px] uppercase tracking-[0.18em] text-espresso-500 font-medium mb-1.5">
                    Fasilitas
                </label>
                <flux:input
                    id="form_facilities"
                    wire:model="facilities"
                    placeholder="Mis. AC, kamar mandi dalam, kasur queen, meja kerja"
                    class="[&_input]:rounded-xl! [&_input]:border-mocha/25! [&_input]:bg-cream-50! [&_input]:text-espresso!"
                />
                @error('facilities') <p class="mt-1 text-xs text-rose-hover">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="form_description" class="block text-[10px] uppercase tracking-[0.18em] text-espresso-500 font-medium mb-1.5">
                    Deskripsi Singkat
                </label>
                <flux:textarea
                    id="form_description"
                    rows="3"
                    wire:model="description"
                    placeholder="Nuansa dan catatan kenyamanan kamar..."
                    class="rounded-xl! border-mocha/25! bg-cream-50! text-espresso!"
                />
                @error('description') <p class="mt-1 text-xs text-rose-hover">{{ $message }}</p> @enderror
            </div>

            <div class="pt-4 flex items-center justify-end gap-3 border-t border-mocha/10">
                <flux:button
                    type="button"
                    wire:click="$set('showFormModal', false)"
                    class="rounded-xl! border-mocha/25! bg-cream-50! text-espresso! hover:bg-cream-200! cursor-pointer"
                >
                    Batal
                </flux:button>
                <flux:button
                    type="submit"
                    class="rounded-xl! border-transparent! bg-rose! hover:bg-rose-hover! text-white! px-6! cursor-pointer"
                >
                    Simpan
                </flux:button>
            </div>
        </form>
    </flux:modal>

    {{-- Alpine.js Soft Delete Confirmation Modal --}}
    <x-confirm-modal
        wireModel="showDeleteModal"
        title="Arsipkan kamar"
        :itemName="$deletingName"
        message="Hapus kamar ini? Kamu masih bisa memulihkannya dari arsip."
        confirmAction="delete"
        confirmLabel="Ya, arsipkan"
    />
</div>
