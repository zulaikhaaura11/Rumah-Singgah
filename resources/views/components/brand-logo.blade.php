@props([
    'variant' => 'dark', // 'dark' = espresso text on light bg, 'light' = cream text on espresso sidebar
    'size' => 'md',
])

@php
    $textColor = $variant === 'light' ? 'text-cream' : 'text-espresso';
    $subColor = $variant === 'light' ? 'text-blush-200/80' : 'text-mocha';
    $strokePrimary = $variant === 'light' ? '#F9D5DC' : '#3B2620';
    $strokeMountain = $variant === 'light' ? '#F4B8C5' : '#A47B6B';
    $fillHouse = $variant === 'light' ? 'rgba(249, 213, 220, 0.14)' : '#F9D5DC';
    $iconSize = $size === 'lg' ? 'h-11 w-11' : 'h-9 w-9';
    $wordSize = $size === 'lg' ? 'text-2xl' : 'text-xl';
@endphp

<div {{ $attributes->merge(['class' => 'inline-flex items-center gap-3 select-none']) }}>
    <svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg" class="{{ $iconSize }} shrink-0" aria-hidden="true">
        {{-- Thin mountain ridge behind the house roof --}}
        <path d="M4 34L14.5 16L22.5 27L29.5 18L44 34" stroke="{{ $strokeMountain }}" stroke-width="1.35" stroke-linecap="round" stroke-linejoin="round" opacity="0.85" />
        {{-- Tiny house silhouette --}}
        <path d="M13 24.5L24 15L35 24.5V37.5C35 38.6046 34.1046 39.5 33 39.5H15C13.8954 39.5 13 38.6046 13 37.5V24.5Z" fill="{{ $fillHouse }}" stroke="{{ $strokePrimary }}" stroke-width="1.5" stroke-linejoin="round" />
        {{-- Arched doorway / keyhole motif --}}
        <path d="M20.5 39.5V30.5C20.5 28.567 22.067 27 24 27C25.933 27 27.5 28.567 27.5 30.5V39.5" stroke="{{ $strokePrimary }}" stroke-width="1.5" stroke-linecap="round" />
        <circle cx="24" cy="23.2" r="1.15" fill="{{ $strokePrimary }}" />
    </svg>
    <div class="leading-tight">
        <span class="block font-serif {{ $wordSize }} font-semibold tracking-tight {{ $textColor }}">
            Rumah Singgah
        </span>
        <span class="block text-[10px] uppercase tracking-[0.22em] {{ $subColor }}">
            Guesthouse &amp; Kos
        </span>
    </div>
</div>
