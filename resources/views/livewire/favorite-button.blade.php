<div>
    <button
        wire:click.stop.prevent="toggle"
        title="{{ $isFavorite ? __('messages.property.remove_favorite') : __('messages.property.add_favorite') }}"
        class="w-9 h-9 flex items-center justify-center rounded-full bg-white/90 shadow hover:scale-105 transition {{ $isFavorite ? 'text-red-500' : 'text-gray-500' }}"
    >
        <svg class="w-5 h-5" fill="{{ $isFavorite ? 'currentColor' : 'none' }}" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 10-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
        </svg>
    </button>
</div>
