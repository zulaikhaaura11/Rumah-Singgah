@props([
    'wireModel' => 'showDeleteModal',
    'title' => 'Konfirmasi',
    'message' => 'Lanjutkan tindakan ini?',
    'itemName' => '',
    'confirmAction' => 'delete',
    'confirmLabel' => 'Hapus',
])

<div
    x-data="{ open: @entangle($wireModel) }"
    x-show="open"
    x-cloak
    x-on:keydown.escape.window="open = false"
    class="fixed inset-0 z-50 flex items-center justify-center p-4"
    role="dialog"
    aria-modal="true"
>
    <div
        x-show="open"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        @click="open = false"
        class="fixed inset-0 bg-espresso-950/45 backdrop-blur-[2px]"
    ></div>

    <div
        x-show="open"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 scale-95 translate-y-2"
        x-transition:enter-end="opacity-100 scale-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 scale-100 translate-y-0"
        x-transition:leave-end="opacity-0 scale-95 translate-y-2"
        class="relative z-10 w-full max-w-md rounded-2xl border border-mocha/20 bg-white p-6 sm:p-7 shadow-[var(--shadow-boutique)]"
    >
        <div class="flex items-start gap-4">
            <div class="h-11 w-11 rounded-xl bg-blush-100 text-rose flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                </svg>
            </div>

            <div class="min-w-0 flex-1">
                <h3 class="font-serif text-2xl font-semibold text-espresso">{{ $title }}</h3>
                @if ($itemName)
                    <p class="mt-1 text-xs uppercase tracking-[0.16em] text-mocha font-medium">{{ $itemName }}</p>
                @endif
                <p class="mt-2.5 text-sm text-espresso-500 leading-relaxed">{{ $message }}</p>
            </div>
        </div>

        <div class="mt-6 flex items-center justify-end gap-3">
            <flux:button
                type="button"
                @click="open = false"
                class="rounded-xl! border-mocha/25! bg-cream-50! text-espresso! hover:bg-cream-200! cursor-pointer"
            >
                Batal
            </flux:button>
            <flux:button
                type="button"
                wire:click="{{ $confirmAction }}"
                class="rounded-xl! border-transparent! bg-rose! hover:bg-rose-hover! text-white! cursor-pointer"
            >
                {{ $confirmLabel }}
            </flux:button>
        </div>
    </div>
</div>
