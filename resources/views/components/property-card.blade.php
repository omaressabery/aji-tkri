@php
    $image = $property->mainImage?->url ?? $property->images->first()?->url ?? 'https://placehold.co/600x400?text=Immo+Maroc';
@endphp

<a href="{{ route('properties.show', $property) }}" wire:navigate class="group block bg-white rounded-2xl overflow-hidden shadow-sm ring-1 ring-gray-100 hover:shadow-lg transition">
    <div class="relative aspect-[4/3] overflow-hidden bg-gray-100">
        <img src="{{ $image }}" alt="{{ $property->title }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">

        <span class="absolute top-3 start-3 px-3 py-1 rounded-full text-xs font-semibold text-white {{ $property->transaction_type === 'vente' ? 'bg-primary-600' : 'bg-amber-500' }}">
            {{ $property->transaction_type === 'vente' ? __('messages.property.sale') : __('messages.property.rent') }}
        </span>

        @if ($property->isShortTermRental())
            <span class="absolute top-11 start-3 px-3 py-1 rounded-full text-xs font-semibold text-white bg-gray-900/80">
                {{ __('messages.property.rental_short_term') }}
            </span>
        @endif

        <div class="absolute top-3 end-3">
            <livewire:favorite-button :property="$property" :key="'fav-card-'.$property->id" />
        </div>
    </div>

    <div class="p-4">
        <div class="text-lg font-bold text-gray-900">
            {{ number_format($property->price, 0, ',', ' ') }} {{ $property->currency }}
            @if ($property->transaction_type === 'location')
                <span class="text-sm font-normal text-gray-500">
                    {{ $property->isShortTermRental() ? __('messages.property.per_day') : __('messages.property.per_month') }}
                </span>
            @endif
        </div>

        <h3 class="mt-1 font-semibold text-gray-800 truncate group-hover:text-primary-700">{{ $property->title }}</h3>

        <p class="mt-1 text-sm text-gray-500 truncate">
            {{ $property->propertyType->name }} &middot; {{ $property->neighborhood ? $property->neighborhood.', ' : '' }}{{ $property->city->name }}
        </p>

        <div class="mt-3 flex items-center gap-4 text-sm text-gray-500 border-t border-gray-100 pt-3">
            @if ($property->surface)
                <span class="flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4h16v16H4z" /></svg>
                    {{ $property->surface }} m²
                </span>
            @endif
            @if ($property->bedrooms)
                <span class="flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 7v10m0-10h18M3 7l9-4 9 4m-9 10V7" /></svg>
                    {{ $property->bedrooms }}
                </span>
            @endif
            @if ($property->bathrooms)
                <span class="flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 13h16v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zm2 0V7a4 4 0 118 0" /></svg>
                    {{ $property->bathrooms }}
                </span>
            @endif
        </div>
    </div>
</a>
