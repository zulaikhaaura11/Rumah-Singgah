@props([
    'class' => 'w-full h-24 text-mocha/35',
])

<svg viewBox="0 0 480 110" fill="none" xmlns="http://www.w3.org/2000/svg" {{ $attributes->merge(['class' => $class]) }} aria-hidden="true">
    <path
        d="M0 96 C48 96, 72 64, 114 48 C144 36, 166 72, 198 62 C232 52, 260 18, 294 20 C328 22, 356 68, 392 54 C424 42, 448 76, 480 78"
        stroke="currentColor"
        stroke-width="1.25"
        stroke-linecap="round"
    />
    <path
        d="M28 104 C82 98, 128 78, 178 82 C226 86, 262 56, 314 66 C366 76, 410 92, 476 98"
        stroke="currentColor"
        stroke-width="0.9"
        stroke-linecap="round"
        stroke-dasharray="3 4"
        opacity="0.7"
    />
    <circle cx="364" cy="26" r="10" stroke="currentColor" stroke-width="1" opacity="0.55" />
</svg>
