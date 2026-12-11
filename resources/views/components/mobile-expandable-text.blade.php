@props([
    'id',
    'buttonClass' => 'text-emerald-700 hover:text-emerald-900',
    'wrapperClass' => '',
])

<div x-data="{ expanded: false }" class="{{ $wrapperClass }}">
    <div
        id="{{ $id }}"
        {{ $attributes }}
        :class="expanded ? 'line-clamp-none' : 'max-md:line-clamp-4'"
    >
        {{ $slot }}
    </div>

    <button
        type="button"
        @click="expanded = !expanded"
        :aria-expanded="expanded"
        aria-controls="{{ $id }}"
        class="mt-3 inline-flex items-center gap-1 text-sm font-semibold md:hidden {{ $buttonClass }}"
    >
        <span x-text="expanded ? 'Tutup' : 'Baca selengkapnya'">Baca selengkapnya</span>
        <svg class="h-4 w-4 transition-transform" :class="expanded ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
        </svg>
    </button>
</div>
