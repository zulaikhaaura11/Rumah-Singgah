<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <p class="text-[11px] uppercase tracking-[0.24em] text-mocha font-medium mb-1.5">
                ✦ &nbsp; Penyimpanan Sementara
            </p>
            <h1 class="font-serif text-3xl sm:text-4xl font-semibold text-espresso tracking-tight">
                Arsip Kamar
            </h1>
            <p class="mt-1 text-sm text-espresso-400">
                Kamar yang telah dihapus sementara masih dapat dipulihkan ke daftar aktif.
            </p>
        </div>

        <a
            href="{{ route('rooms.index') }}"
            class="inline-flex items-center gap-2 rounded-xl border border-mocha/25 bg-white hover:bg-cream-50 px-4 py-2.5 text-xs uppercase tracking-[0.16em] text-espresso font-medium transition shadow-2xs self-start sm:self-auto"
        >
            ← Kembali ke daftar kamar
        </a>
    </div>

    @if ($trashedRooms->isEmpty())
        <div class="rounded-2xl border border-dashed border-mocha/25 bg-white py-14 px-6 text-center shadow-[var(--shadow-card)]">
            <x-mountain-line-art class="w-56 h-16 mx-auto text-mocha/35 mb-4" />
            <h2 class="font-serif text-2xl font-semibold text-espresso">
                Arsip kamar masih kosong.
            </h2>
            <p class="mt-1.5 text-sm text-espresso-400">
                Kamar yang diarsipkan akan tampil di sini jika sewaktu-waktu ingin kamu pulihkan.
            </p>
        </div>
    @else
        <div class="hidden md:block rounded-2xl border border-mocha/15 bg-white shadow-[var(--shadow-card)] overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-mocha/15 bg-cream-50/80 text-[10px] uppercase tracking-[0.2em] text-mocha">
                        <th class="py-4 px-6 font-medium">Kamar</th>
                        <th class="py-4 px-4 font-medium">Tipe &amp; Lantai</th>
                        <th class="py-4 px-4 font-medium">Tarif / Bulan</th>
                        <th class="py-4 px-4 font-medium">Diarsipkan Pada</th>
                        <th class="py-4 px-6 text-right font-medium">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-mocha/10 text-sm">
                    @foreach ($trashedRooms as $room)
                        <tr wire:key="trash-row-{{ $room->id }}" class="hover:bg-blush-50/35 transition">
                            <td class="py-4 px-6">
                                <span class="text-xs font-medium uppercase tracking-[0.14em] text-mocha mr-2">{{ $room->room_number }}</span>
                                <span class="font-serif text-lg font-semibold text-espresso">{{ $room->name }}</span>
                            </td>
                            <td class="py-4 px-4 text-espresso-500">
                                {{ $room->roomType?->name }} · Lantai {{ $room->floor }}
                            </td>
                            <td class="py-4 px-4 font-medium text-espresso">
                                {{ $room->formatted_price }}
                            </td>
                            <td class="py-4 px-4 text-xs text-espresso-400">
                                {{ $room->deleted_at?->format('d M Y, H:i') }}
                            </td>
                            <td class="py-4 px-6 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <flux:button
                                        type="button"
                                        size="sm"
                                        wire:click="restore({{ $room->id }})"
                                        class="rounded-xl! border-mocha/25! bg-blush-50! text-espresso! hover:bg-blush-100! cursor-pointer"
                                    >
                                        Pulihkan
                                    </flux:button>
                                    <flux:button
                                        type="button"
                                        size="sm"
                                        wire:click="confirmForceDelete({{ $room->id }})"
                                        class="rounded-xl! border-rose/30! bg-white! text-rose-hover! hover:bg-rose-soft/60! cursor-pointer"
                                    >
                                        Hapus permanen
                                    </flux:button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="md:hidden space-y-4">
            @foreach ($trashedRooms as $room)
                <div wire:key="trash-card-{{ $room->id }}" class="rounded-2xl border border-mocha/15 bg-white p-5 shadow-[var(--shadow-card)]">
                    <p class="text-[11px] uppercase tracking-[0.18em] text-mocha font-medium">
                        No. {{ $room->room_number }} · {{ $room->roomType?->name }}
                    </p>
                    <h3 class="font-serif text-2xl font-semibold text-espresso mt-0.5">{{ $room->name }}</h3>
                    <p class="text-xs text-espresso-400 mt-1">
                        Diarsipkan {{ $room->deleted_at?->format('d M Y, H:i') }}
                    </p>
                    <div class="mt-4 pt-3.5 border-t border-mocha/10 flex items-center justify-end gap-2.5">
                        <flux:button type="button" size="sm" wire:click="restore({{ $room->id }})" class="rounded-xl! border-mocha/25! bg-blush-50! text-espresso! cursor-pointer">
                            Pulihkan
                        </flux:button>
                        <flux:button type="button" size="sm" wire:click="confirmForceDelete({{ $room->id }})" class="rounded-xl! border-rose/30! bg-white! text-rose-hover! cursor-pointer">
                            Hapus permanen
                        </flux:button>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="pt-2">
            {{ $trashedRooms->links() }}
        </div>
    @endif

    <x-confirm-modal
        wireModel="showForceDeleteModal"
        title="Hapus permanen"
        :itemName="$deletingName"
        message="Tindakan ini menghapus data kamar secara permanen dan tidak dapat dibatalkan."
        confirmAction="forceDelete"
        confirmLabel="Hapus permanen"
    />
</div>
