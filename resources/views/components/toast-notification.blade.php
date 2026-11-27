<div
    x-data="{
        toasts: [],
        add(detail) {
            const payload = Array.isArray(detail) ? detail[0] : detail;
            if (!payload || !payload.message) return;
            const id = Date.now() + Math.random();
            this.toasts.push({
                id,
                message: payload.message,
                type: payload.type || 'success',
            });
            setTimeout(() => this.remove(id), 4200);
        },
        remove(id) {
            this.toasts = this.toasts.filter(t => t.id !== id);
        }
    }"
    x-init="
        @if (session()->has('toast'))
            add(@js(session('toast')));
        @endif
    "
    x-on:toast.window="add($event.detail)"
    aria-live="polite"
    class="fixed bottom-5 right-5 z-50 flex flex-col gap-2.5 max-w-sm w-full pointer-events-none px-4 sm:px-0"
>
    <template x-for="toast in toasts" :key="toast.id">
        <div
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-2 scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-y-0 scale-100"
            x-transition:leave-end="opacity-0 translate-y-2 scale-95"
            class="pointer-events-auto flex items-center justify-between gap-3 rounded-2xl border border-mocha/20 bg-white/95 backdrop-blur-sm px-4 py-3.5 shadow-[var(--shadow-boutique)]"
        >
            <div class="flex items-center gap-3 min-w-0">
                <span
                    class="h-2.5 w-2.5 rounded-full shrink-0"
                    :class="toast.type === 'error' ? 'bg-rose-hover' : (toast.type === 'warning' ? 'bg-mocha' : 'bg-rose')"
                ></span>
                <p class="text-sm text-espresso font-medium truncate" x-text="toast.message"></p>
            </div>
            <button
                type="button"
                @click="remove(toast.id)"
                class="text-mocha hover:text-espresso transition p-1 rounded-lg cursor-pointer"
                aria-label="Tutup notifikasi"
            >
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </template>
</div>
