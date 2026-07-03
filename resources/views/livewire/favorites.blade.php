<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <h1 class="text-2xl font-bold text-gray-900 mb-8">{{ __('messages.favorites.title') }}</h1>

    @if ($properties->count())
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach ($properties as $property)
                <x-property-card :property="$property" wire:key="fav-{{ $property->id }}" />
            @endforeach
        </div>

        <div class="mt-8">
            {{ $properties->links() }}
        </div>
    @else
        <div class="text-center py-20 bg-white rounded-2xl ring-1 ring-gray-100">
            <p class="text-gray-500">{{ __('messages.favorites.empty') }}</p>
            <a href="{{ route('properties.index') }}" wire:navigate class="mt-4 inline-block px-6 py-2 rounded-full bg-primary-600 text-white text-sm font-semibold hover:bg-primary-700">
                {{ __('messages.nav.properties') }}
            </a>
        </div>
    @endif
</div>
