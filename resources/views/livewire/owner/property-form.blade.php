<div>
    <h1 class="text-2xl font-bold text-gray-900 mb-6">
        {{ $property ? __('messages.dashboard.edit_property') : __('messages.dashboard.create_property') }}
    </h1>

    <form wire:submit="save" class="space-y-8">
        <div class="bg-white rounded-2xl ring-1 ring-gray-100 p-6 space-y-5">
            <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">{{ __('messages.property.title') }}</label>
                <input type="text" wire:model="title" class="w-full rounded-lg border-gray-200 focus:ring-primary-500 focus:border-primary-500">
                @error('title') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">{{ __('messages.property.description') }}</label>
                <textarea wire:model="description" rows="5" class="w-full rounded-lg border-gray-200 focus:ring-primary-500 focus:border-primary-500"></textarea>
                @error('description') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">{{ __('messages.property.transaction_type') }}</label>
                    <select wire:model.live="transaction_type" class="w-full rounded-lg border-gray-200 focus:ring-primary-500 focus:border-primary-500">
                        <option value="vente">{{ __('messages.property.sale') }}</option>
                        <option value="location">{{ __('messages.property.rent') }}</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">{{ __('messages.property.city') }}</label>
                    <select wire:model="city_id" class="w-full rounded-lg border-gray-200 focus:ring-primary-500 focus:border-primary-500">
                        <option value="">-</option>
                        @foreach ($cities as $c)
                            <option value="{{ $c->id }}">{{ $c->name }}</option>
                        @endforeach
                    </select>
                    @error('city_id') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">{{ __('messages.property.type') }}</label>
                    <select wire:model="property_type_id" class="w-full rounded-lg border-gray-200 focus:ring-primary-500 focus:border-primary-500">
                        <option value="">-</option>
                        @foreach ($propertyTypes as $type)
                            <option value="{{ $type->id }}">{{ $type->name }}</option>
                        @endforeach
                    </select>
                    @error('property_type_id') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            @if ($transaction_type === 'location')
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">{{ __('messages.property.rental_period') }}</label>
                    <div class="flex gap-4">
                        <label class="flex items-center gap-2 text-sm text-gray-700">
                            <input type="radio" wire:model="rental_period" value="mois" class="text-primary-600 focus:ring-primary-500">
                            {{ __('messages.property.rental_long_term') }}
                        </label>
                        <label class="flex items-center gap-2 text-sm text-gray-700">
                            <input type="radio" wire:model="rental_period" value="jour" class="text-primary-600 focus:ring-primary-500">
                            {{ __('messages.property.rental_short_term') }}
                        </label>
                    </div>
                    @error('rental_period') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>
            @endif

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-5">
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">{{ __('messages.property.price') }} (MAD)</label>
                    <input type="number" step="0.01" wire:model="price" class="w-full rounded-lg border-gray-200 focus:ring-primary-500 focus:border-primary-500">
                    @error('price') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">{{ __('messages.property.surface') }} (m²)</label>
                    <input type="number" wire:model="surface" class="w-full rounded-lg border-gray-200 focus:ring-primary-500 focus:border-primary-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">{{ __('messages.property.bedrooms') }}</label>
                    <input type="number" wire:model="bedrooms" class="w-full rounded-lg border-gray-200 focus:ring-primary-500 focus:border-primary-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">{{ __('messages.property.bathrooms') }}</label>
                    <input type="number" wire:model="bathrooms" class="w-full rounded-lg border-gray-200 focus:ring-primary-500 focus:border-primary-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">{{ __('messages.property.living_rooms') }}</label>
                    <input type="number" wire:model="living_rooms" class="w-full rounded-lg border-gray-200 focus:ring-primary-500 focus:border-primary-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">{{ __('messages.property.floor') }}</label>
                    <input type="text" wire:model="floor" class="w-full rounded-lg border-gray-200 focus:ring-primary-500 focus:border-primary-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">{{ __('messages.property.construction_year') }}</label>
                    <input type="number" wire:model="construction_year" class="w-full rounded-lg border-gray-200 focus:ring-primary-500 focus:border-primary-500">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">{{ __('messages.property.neighborhood') }}</label>
                    <input type="text" wire:model="neighborhood" class="w-full rounded-lg border-gray-200 focus:ring-primary-500 focus:border-primary-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">{{ __('messages.property.address') }}</label>
                    <input type="text" wire:model="address" class="w-full rounded-lg border-gray-200 focus:ring-primary-500 focus:border-primary-500">
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl ring-1 ring-gray-100 p-6">
            <h2 class="font-bold text-gray-900 mb-4">{{ __('messages.property.location_map') }}</h2>
            <x-location-picker :latitude="$latitude" :longitude="$longitude" wire:key="location-picker-{{ $property?->id ?? 'new' }}" />
            @error('latitude') <p class="text-xs text-red-600 mt-2">{{ $message }}</p> @enderror
            @error('longitude') <p class="text-xs text-red-600 mt-2">{{ $message }}</p> @enderror
        </div>

        <div class="bg-white rounded-2xl ring-1 ring-gray-100 p-6">
            <h2 class="font-bold text-gray-900 mb-4">{{ __('messages.property.features') }}</h2>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                @foreach (['garage', 'garden', 'pool', 'terrace', 'balcony', 'elevator', 'air_conditioning', 'security'] as $feature)
                    <label class="flex items-center gap-2 text-sm text-gray-600">
                        <input type="checkbox" wire:model="{{ $feature }}" class="rounded text-primary-600 focus:ring-primary-500">
                        {{ __('messages.property.'.$feature) }}
                    </label>
                @endforeach
            </div>
        </div>

        <div class="bg-white rounded-2xl ring-1 ring-gray-100 p-6 flex items-center justify-between">
            <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">{{ __('messages.common.status') }}</label>
                <select wire:model="status" class="rounded-lg border-gray-200 focus:ring-primary-500 focus:border-primary-500">
                    <option value="draft">{{ __('messages.property.draft') }}</option>
                    <option value="published">{{ __('messages.property.published') }}</option>
                </select>
            </div>

            <button type="submit" class="px-8 py-3 rounded-xl bg-primary-600 hover:bg-primary-700 text-white font-semibold transition">
                {{ __('messages.common.save') }}
            </button>
        </div>
    </form>
</div>
