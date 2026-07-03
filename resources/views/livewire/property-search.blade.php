<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        <!-- Filters -->
        <aside class="lg:col-span-1">
            <div class="bg-white rounded-2xl shadow-sm ring-1 ring-gray-100 p-5 space-y-5 lg:sticky lg:top-24">
                <h2 class="font-bold text-gray-900">{{ __('messages.search.title') }}</h2>

                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">{{ __('messages.search.keyword') }}</label>
                    <input type="text" wire:model.live.debounce.400ms="keyword" class="w-full rounded-lg border-gray-200 text-sm focus:ring-primary-500 focus:border-primary-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">{{ __('messages.search.transaction_type') }}</label>
                    <select wire:model.live="transaction_type" class="w-full rounded-lg border-gray-200 text-sm focus:ring-primary-500 focus:border-primary-500">
                        <option value="">{{ __('messages.search.all') }}</option>
                        <option value="vente">{{ __('messages.property.sale') }}</option>
                        <option value="location">{{ __('messages.property.rent') }}</option>
                    </select>
                </div>

                @if ($transaction_type === 'location')
                    <div>
                        <label class="block text-sm font-medium text-gray-600 mb-1">{{ __('messages.property.rental_period') }}</label>
                        <select wire:model.live="rental_period" class="w-full rounded-lg border-gray-200 text-sm focus:ring-primary-500 focus:border-primary-500">
                            <option value="">{{ __('messages.search.all') }}</option>
                            <option value="mois">{{ __('messages.property.rental_long_term') }}</option>
                            <option value="jour">{{ __('messages.property.rental_short_term') }}</option>
                        </select>
                    </div>
                @endif

                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">{{ __('messages.search.city') }}</label>
                    <select wire:model.live="city" class="w-full rounded-lg border-gray-200 text-sm focus:ring-primary-500 focus:border-primary-500">
                        <option value="">{{ __('messages.search.all') }}</option>
                        @foreach ($cities as $c)
                            <option value="{{ $c->slug }}">{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">{{ __('messages.search.neighborhood') }}</label>
                    <input type="text" wire:model.live.debounce.400ms="neighborhood" class="w-full rounded-lg border-gray-200 text-sm focus:ring-primary-500 focus:border-primary-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">{{ __('messages.search.property_type') }}</label>
                    <select wire:model.live="property_type" class="w-full rounded-lg border-gray-200 text-sm focus:ring-primary-500 focus:border-primary-500">
                        <option value="">{{ __('messages.search.all') }}</option>
                        @foreach ($propertyTypes as $type)
                            <option value="{{ $type->slug }}">{{ $type->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-sm font-medium text-gray-600 mb-1">{{ __('messages.search.min_price') }}</label>
                        <input type="number" wire:model.live.debounce.400ms="min_price" class="w-full rounded-lg border-gray-200 text-sm focus:ring-primary-500 focus:border-primary-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-600 mb-1">{{ __('messages.search.max_price') }}</label>
                        <input type="number" wire:model.live.debounce.400ms="max_price" class="w-full rounded-lg border-gray-200 text-sm focus:ring-primary-500 focus:border-primary-500">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">{{ __('messages.search.bedrooms') }}</label>
                    <select wire:model.live="bedrooms" class="w-full rounded-lg border-gray-200 text-sm focus:ring-primary-500 focus:border-primary-500">
                        <option value="">{{ __('messages.search.all') }}</option>
                        @foreach ([1, 2, 3, 4, 5] as $n)
                            <option value="{{ $n }}">{{ $n }}+</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-sm font-medium text-gray-600 mb-1">{{ __('messages.search.min_surface') }}</label>
                        <input type="number" wire:model.live.debounce.400ms="min_surface" class="w-full rounded-lg border-gray-200 text-sm focus:ring-primary-500 focus:border-primary-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-600 mb-1">{{ __('messages.search.max_surface') }}</label>
                        <input type="number" wire:model.live.debounce.400ms="max_surface" class="w-full rounded-lg border-gray-200 text-sm focus:ring-primary-500 focus:border-primary-500">
                    </div>
                </div>

                <button wire:click="resetFilters" class="w-full py-2 rounded-lg border border-gray-200 text-sm font-medium text-gray-600 hover:bg-gray-50">
                    {{ __('messages.search.reset_filters') }}
                </button>
            </div>

            <div class="mt-6">
                <x-ad-slot position="search_sidebar" />
            </div>
        </aside>

        <!-- Results -->
        <div class="lg:col-span-3">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
                <p class="text-gray-600 text-sm" wire:loading.remove>
                    {{ __('messages.search.results_count', ['count' => $properties->total()]) }}
                </p>
                <p class="text-gray-400 text-sm" wire:loading>...</p>

                <select wire:model.live="sort" class="rounded-lg border-gray-200 text-sm focus:ring-primary-500 focus:border-primary-500">
                    <option value="newest">{{ __('messages.search.sort_newest') }}</option>
                    <option value="price_asc">{{ __('messages.search.sort_price_asc') }}</option>
                    <option value="price_desc">{{ __('messages.search.sort_price_desc') }}</option>
                    <option value="surface">{{ __('messages.search.sort_surface') }}</option>
                </select>
            </div>

            <div wire:loading.class="opacity-50" class="transition">
                @if ($properties->count())
                    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">
                        @foreach ($properties as $property)
                            <x-property-card :property="$property" wire:key="result-{{ $property->id }}" />
                        @endforeach
                    </div>

                    <div class="mt-8">
                        {{ $properties->links() }}
                    </div>
                @else
                    <div class="text-center py-20 bg-white rounded-2xl ring-1 ring-gray-100">
                        <p class="text-gray-500">{{ __('messages.search.no_results') }}</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
