@props([
    'status' => 'available',
])

@php
    $config = match ($status) {
        'occupied' => [
            'label' => 'Terisi',
            'classes' => 'bg-espresso-50 text-espresso border-mocha/25',
            'dot' => 'bg-espresso',
        ],
        'maintenance' => [
            'label' => 'Perbaikan',
            'classes' => 'bg-cream-200 text-espresso-500 border-mocha/35',
            'dot' => 'bg-mocha',
        ],
        default => [
            'label' => 'Kosong',
            'classes' => 'bg-blush-100 text-espresso border-blush-300/70',
            'dot' => 'bg-rose',
        ],
    };
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 rounded-full border px-3 py-1 text-xs font-medium tracking-wide '.$config['classes']]) }}>
    <span class="h-1.5 w-1.5 rounded-full {{ $config['dot'] }}"></span>
    {{ $config['label'] }}
</span>
