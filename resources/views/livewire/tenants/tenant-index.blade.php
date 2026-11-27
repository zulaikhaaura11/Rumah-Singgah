<div class="space-y-6">
    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <p class="text-[11px] uppercase tracking-[0.24em] text-mocha font-medium mb-1.5">
                ✦ &nbsp; Data Penghuni
            </p>
            <h1 class="font-serif text-3xl sm:text-4xl font-semibold text-espresso tracking-tight">
                Penghuni Rumah Singgah
            </h1>
            <p class="mt-1 text-sm text-espresso-400">
                Menetapkan penghuni ke kamar otomatis menandai kamar sebagai terisi.
            </p>
        </div>

        <flux:button
            type="button"
            wire:click="openCreate"
            class="rounded-xl! border-transparent! bg-rose! hover:bg-rose-hover! text-white! px-5! py-2.5! text-sm! font-medium! shadow-sm! self-start sm:self-auto cursor-pointer"
        >
            <span class="inline-flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Tambah penghuni
            </span>
        </flux:button>
    </div>

    {{-- Search & Filter --}}
    <section class="rounded-2xl border border-mocha/15 bg-white p-4 sm:p-5 shadow-[var(--shadow-card)]">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-3.5 items-end">
            <div class="md:col-span-6">
                <label for="tenant-search" class="block text-[10px] uppercase tracking-[0.2em] text-mocha font-medium mb-1.5">
                    Cari Penghuni atau Kamar
                </label>
                <flux:input
                    id="tenant-search"
                    wire:model.live.debounce.300ms="search"
                    placeholder="Nama penghuni, nomor HP, atau nama kamar..."
                    class="[&_input]:rounded-xl! [&_input]:border-mocha/25! [&_input]:bg-cream-50! [&_input]:text-espresso!"
                />
            </div>

            <div class="md:col-span-4">
                <label for="tenant-room-filter" class="block text-[10px] uppercase tracking-[0.2em] text-mocha font-medium mb-1.5">
                    Status Penempatan
                </label>
                <flux:select
                    id="tenant-room-filter"
                    wire:model.live="roomFilter"
                    class="rounded-xl! border-mocha/25! bg-cream-50! text-espresso!"
                >
                    <option value="">Semua penghuni</option>
                    <option value="assigned">Menempati kamar</option>
                    <option value="unassigned">Belum punya kamar</option>
                </flux:select>
            </div>

            <div class="md:col-span-2 flex justify-end pb-1">
                @if ($search !== '' || $roomFilter !== '')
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

    {{-- Tenant List --}}
    @if ($tenants->isEmpty())
        <div class="rounded-2xl border border-dashed border-mocha/25 bg-white py-14 px-6 text-center shadow-[var(--shadow-card)]">
            <x-mountain-line-art class="w-56 h-16 mx-auto text-mocha/35 mb-4" />
            <h2 class="font-serif text-2xl font-semibold text-espresso">
                Belum ada penghuni yang sesuai.
            </h2>
            <p class="mt-1.5 text-sm text-espresso-400">
                Catat penghuni baru atau sesuaikan kata kunci pencarianmu.
            </p>
        </div>
    @else
        {{-- Desktop Table --}}
        <div class="hidden md:block rounded-2xl border border-mocha/15 bg-white shadow-[var(--shadow-card)] overflow-visible">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-mocha/15 bg-cream-50/80 text-[10px] uppercase tracking-[0.2em] text-mocha">
                        <th class="py-4 px-6 font-medium rounded-tl-2xl">Nama Penghuni</th>
                        <th class="py-4 px-4 font-medium">No. HP</th>
                        <th class="py-4 px-4 font-medium">Tanggal Masuk</th>
                        <th class="py-4 px-4 font-medium">Kamar Ditempati</th>
                        <th class="py-4 px-6 text-right font-medium rounded-tr-2xl">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-mocha/10 text-sm">
                    @foreach ($tenants as $tenant)
                        <tr wire:key="tenant-row-{{ $tenant->id }}" class="hover:bg-blush-50/35 transition">
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <div class="h-9 w-9 rounded-full bg-blush-100 text-espresso font-serif font-semibold flex items-center justify-center shrink-0">
                                        {{ strtoupper(substr($tenant->name, 0, 1)) }}
                                    </div>
                                    <span class="font-medium text-espresso">{{ $tenant->name }}</span>
                                </div>
                            </td>
                            <td class="py-4 px-4 text-espresso-500">{{ $tenant->phone }}</td>
                            <td class="py-4 px-4 text-espresso-500">{{ $tenant->entry_date?->format('d M Y') }}</td>
                            <td class="py-4 px-4">
                                @if ($tenant->room)
                                    <span class="inline-flex items-center gap-1.5 rounded-full border border-mocha/20 bg-cream px-3 py-1 text-xs font-medium text-espresso">
                                        No. {{ $tenant->room->room_number }} · {{ $tenant->room->name }}
                                    </span>
                                @else
                                    <span class="text-xs text-mocha italic">Belum menempati kamar</span>
                                @endif
                            </td>
                            <td class="py-4 px-6 text-right">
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
                                        x-transition
                                        class="absolute right-0 mt-2 w-48 rounded-xl border border-mocha/20 bg-white py-1.5 shadow-[var(--shadow-boutique)] z-30"
                                    >
                                        <button
                                            type="button"
                                            wire:click="openEdit({{ $tenant->id }})"
                                            @click="menuOpen = false"
                                            class="w-full px-4 py-2 text-left text-xs text-espresso hover:bg-blush-50 transition cursor-pointer"
                                        >
                                            Ubah data / pindah kamar
                                        </button>
                                        @if ($tenant->room_id)
                                            <button
                                                type="button"
                                                wire:click="vacateRoom({{ $tenant->id }})"
                                                @click="menuOpen = false"
                                                class="w-full px-4 py-2 text-left text-xs text-mocha hover:bg-cream transition cursor-pointer"
                                            >
                                                Kosongkan kamar
                                            </button>
                                        @endif
                                        <button
                                            type="button"
                                            wire:click="confirmDelete({{ $tenant->id }})"
                                            @click="menuOpen = false"
                                            class="w-full px-4 py-2 text-left text-xs text-rose-hover hover:bg-rose-soft/60 transition cursor-pointer"
                                        >
                                            Hapus penghuni
                                        </button>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Mobile Cards --}}
        <div class="md:hidden space-y-4">
            @foreach ($tenants as $tenant)
                <div wire:key="tenant-card-{{ $tenant->id }}" class="rounded-2xl border border-mocha/15 bg-white p-5 shadow-[var(--shadow-card)]">
                    <div class="flex items-center gap-3">
                        <div class="h-10 w-10 rounded-full bg-blush-100 text-espresso font-serif font-semibold flex items-center justify-center shrink-0">
                            {{ strtoupper(substr($tenant->name, 0, 1)) }}
                        </div>
                        <div>
                            <h3 class="font-serif text-xl font-semibold text-espresso">{{ $tenant->name }}</h3>
                            <p class="text-xs text-espresso-400">{{ $tenant->phone }}</p>
                        </div>
                    </div>

                    <div class="mt-3 space-y-1 text-xs text-espresso-500">
                        <p><span class="text-mocha">Tanggal masuk:</span> {{ $tenant->entry_date?->format('d M Y') }}</p>
                        <p>
                            <span class="text-mocha">Kamar:</span>
                            @if ($tenant->room)
                                <span class="font-medium text-espresso">No. {{ $tenant->room->room_number }} · {{ $tenant->room->name }}</span>
                            @else
                                <span class="italic">Belum menempati kamar</span>
                            @endif
                        </p>
                    </div>

                    <div class="mt-4 pt-3.5 border-t border-mocha/10 flex flex-wrap justify-end gap-2">
                        <flux:button type="button" size="sm" wire:click="openEdit({{ $tenant->id }})" class="rounded-xl! border-mocha/25! bg-cream-50! text-espresso! cursor-pointer">
                            Ubah
                        </flux:button>
                        @if ($tenant->room_id)
                            <flux:button type="button" size="sm" wire:click="vacateRoom({{ $tenant->id }})" class="rounded-xl! border-mocha/25! bg-white! text-mocha! cursor-pointer">
                                Kosongkan
                            </flux:button>
                        @endif
                        <flux:button type="button" size="sm" wire:click="confirmDelete({{ $tenant->id }})" class="rounded-xl! border-rose/30! bg-blush-50! text-rose-hover! cursor-pointer">
                            Hapus
                        </flux:button>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="pt-2">
            {{ $tenants->links() }}
        </div>
    @endif

    {{-- Create / Edit Tenant Modal --}}
    <flux:modal wire:model="showFormModal" class="max-w-lg w-full rounded-2xl! border border-mocha/20 bg-white! p-6 sm:p-8 shadow-[var(--shadow-boutique)]">
        <div class="mb-6">
            <p class="text-[11px] uppercase tracking-[0.22em] text-mocha font-medium mb-1">
                {{ $editingId ? 'Pembaruan Data' : 'Penghuni Baru' }}
            </p>
            <h2 class="font-serif text-2xl sm:text-3xl font-semibold text-espresso">
                {{ $editingId ? 'Ubah Data Penghuni' : 'Catat Penghuni Baru' }}
            </h2>
        </div>

        <form wire:submit="save" class="space-y-4">
            <div>
                <label for="tenant_name" class="block text-[10px] uppercase tracking-[0.18em] text-espresso-500 font-medium mb-1.5">
                    Nama Lengkap
                </label>
                <flux:input
                    id="tenant_name"
                    wire:model="name"
                    placeholder="Mis. Raka Pratama"
                    class="[&_input]:rounded-xl! [&_input]:border-mocha/25! [&_input]:bg-cream-50! [&_input]:text-espresso!"
                />
                @error('name') <p class="mt-1 text-xs text-rose-hover">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="tenant_phone" class="block text-[10px] uppercase tracking-[0.18em] text-espresso-500 font-medium mb-1.5">
                        Nomor HP
                    </label>
                    <flux:input
                        id="tenant_phone"
                        wire:model="phone"
                        placeholder="081234567890"
                        class="[&_input]:rounded-xl! [&_input]:border-mocha/25! [&_input]:bg-cream-50! [&_input]:text-espresso!"
                    />
                    @error('phone') <p class="mt-1 text-xs text-rose-hover">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="tenant_entry_date" class="block text-[10px] uppercase tracking-[0.18em] text-espresso-500 font-medium mb-1.5">
                        Tanggal Masuk
                    </label>
                    <flux:input
                        id="tenant_entry_date"
                        type="date"
                        wire:model="entry_date"
                        class="[&_input]:rounded-xl! [&_input]:border-mocha/25! [&_input]:bg-cream-50! [&_input]:text-espresso!"
                    />
                    @error('entry_date') <p class="mt-1 text-xs text-rose-hover">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label for="tenant_room_id" class="block text-[10px] uppercase tracking-[0.18em] text-espresso-500 font-medium mb-1.5">
                    Kamar yang Ditempati
                </label>
                <flux:select
                    id="tenant_room_id"
                    wire:model="room_id"
                    class="rounded-xl! border-mocha/25! bg-cream-50! text-espresso!"
                >
                    <option value="">Belum menempati kamar (kosongkan)</option>
                    @foreach ($selectableRooms as $room)
                        <option value="{{ $room->id }}">
                            No. {{ $room->room_number }} — {{ $room->name }} ({{ $room->roomType?->name }})
                        </option>
                    @endforeach
                </flux:select>
                <p class="mt-1 text-[11px] text-mocha">
                    Hanya menampilkan kamar kosong atau kamar yang sedang ditempati penghuni ini.
                </p>
                @error('room_id') <p class="mt-1 text-xs text-rose-hover">{{ $message }}</p> @enderror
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

    <x-confirm-modal
        wireModel="showDeleteModal"
        title="Hapus data penghuni"
        :itemName="$deletingName"
        message="Data penghuni akan diarsipkan dan kamar yang ditempatinya otomatis kembali berstatus kosong."
        confirmAction="delete"
        confirmLabel="Ya, hapus"
    />
</div>
