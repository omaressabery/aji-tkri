<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <!-- Breadcrumb -->
    <nav class="text-sm text-gray-500 mb-6">
        <a href="{{ route('home') }}" wire:navigate class="hover:text-primary-700">{{ __('messages.nav.home') }}</a>
        <span class="mx-2">/</span>
        <a href="{{ route('properties.index') }}" wire:navigate class="hover:text-primary-700">{{ __('messages.nav.properties') }}</a>
        <span class="mx-2">/</span>
        <span class="text-gray-700">{{ $property->title }}</span>
    </nav>

    <!-- Gallery -->
    <div x-data="{ active: 0, images: {{ $property->images->pluck('url')->toJson() }} }" class="mb-10">
        <div class="rounded-2xl overflow-hidden bg-gray-100 aspect-video">
            <template x-if="images.length">
                <img :src="images[active]" class="w-full h-full object-cover" alt="{{ $property->title }}">
            </template>
            <template x-if="!images.length">
                <img src="https://placehold.co/1200x700?text=Immo+Maroc" class="w-full h-full object-cover">
            </template>
        </div>

        @if ($property->images->count() > 1)
            <div class="mt-3 grid grid-cols-4 sm:grid-cols-6 gap-3">
                @foreach ($property->images as $index => $image)
                    <button @click="active = {{ $index }}" class="rounded-lg overflow-hidden aspect-video ring-2"
                            :class="active === {{ $index }} ? 'ring-primary-600' : 'ring-transparent'">
                        <img src="{{ $image->url }}" class="w-full h-full object-cover">
                    </button>
                @endforeach
            </div>
        @endif
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
        <!-- Main content -->
        <div class="lg:col-span-2 space-y-8">
            <div>
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold text-white mb-2 {{ $property->transaction_type === 'vente' ? 'bg-primary-600' : 'bg-amber-500' }}">
                            {{ $property->transaction_type === 'vente' ? __('messages.property.sale') : __('messages.property.rent') }}
                        </span>
                        @if ($property->isShortTermRental())
                            <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold text-white mb-2 bg-gray-900/80 ms-2">
                                {{ __('messages.property.rental_short_term') }}
                            </span>
                        @endif
                        <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900">{{ $property->title }}</h1>
                        <p class="mt-1 text-gray-500">
                            {{ $property->propertyType->name }} &middot; {{ $property->neighborhood ? $property->neighborhood.', ' : '' }}{{ $property->city->name }}
                        </p>
                    </div>
                    <livewire:favorite-button :property="$property" :key="'fav-show-'.$property->id" />
                </div>

                <div class="mt-4 text-3xl font-extrabold text-primary-700">
                    {{ number_format($property->price, 0, ',', ' ') }} {{ $property->currency }}
                    @if ($property->transaction_type === 'location')
                        <span class="text-base font-normal text-gray-500">
                            {{ $property->isShortTermRental() ? __('messages.property.per_day') : __('messages.property.per_month') }}
                        </span>
                    @endif
                </div>

                <p class="mt-2 text-sm text-gray-400">{{ number_format($property->views_count) }} {{ __('messages.property.views') }}</p>
            </div>

            <!-- Key facts -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                @if ($property->surface)
                    <div class="bg-white rounded-xl ring-1 ring-gray-100 p-4 text-center">
                        <div class="text-lg font-bold text-gray-900">{{ $property->surface }} m²</div>
                        <div class="text-xs text-gray-500">{{ __('messages.property.surface') }}</div>
                    </div>
                @endif
                @if ($property->bedrooms)
                    <div class="bg-white rounded-xl ring-1 ring-gray-100 p-4 text-center">
                        <div class="text-lg font-bold text-gray-900">{{ $property->bedrooms }}</div>
                        <div class="text-xs text-gray-500">{{ __('messages.property.bedrooms') }}</div>
                    </div>
                @endif
                @if ($property->bathrooms)
                    <div class="bg-white rounded-xl ring-1 ring-gray-100 p-4 text-center">
                        <div class="text-lg font-bold text-gray-900">{{ $property->bathrooms }}</div>
                        <div class="text-xs text-gray-500">{{ __('messages.property.bathrooms') }}</div>
                    </div>
                @endif
                @if ($property->floor)
                    <div class="bg-white rounded-xl ring-1 ring-gray-100 p-4 text-center">
                        <div class="text-lg font-bold text-gray-900">{{ $property->floor }}</div>
                        <div class="text-xs text-gray-500">{{ __('messages.property.floor') }}</div>
                    </div>
                @endif
            </div>

            <!-- Description -->
            <div>
                <h2 class="text-lg font-bold text-gray-900 mb-2">{{ __('messages.property.description') }}</h2>
                <p class="text-gray-600 whitespace-pre-line leading-relaxed">{{ $property->description }}</p>
            </div>

            <!-- Features -->
            @php
                $features = [
                    'garage' => $property->garage,
                    'garden' => $property->garden,
                    'pool' => $property->pool,
                    'terrace' => $property->terrace,
                    'balcony' => $property->balcony,
                    'elevator' => $property->elevator,
                    'air_conditioning' => $property->air_conditioning,
                    'security' => $property->security,
                ];
                $activeFeatures = array_keys(array_filter($features));
            @endphp
            @if (count($activeFeatures))
                <div>
                    <h2 class="text-lg font-bold text-gray-900 mb-3">{{ __('messages.property.features') }}</h2>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                        @foreach ($activeFeatures as $feature)
                            <div class="flex items-center gap-2 text-sm text-gray-600 bg-white ring-1 ring-gray-100 rounded-lg px-3 py-2">
                                <svg class="w-4 h-4 text-primary-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                                {{ __('messages.property.'.$feature) }}
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            @if ($property->latitude && $property->longitude)
                <div>
                    <h2 class="text-lg font-bold text-gray-900 mb-3">{{ __('messages.property.location_map') }}</h2>
                    <x-location-map :latitude="$property->latitude" :longitude="$property->longitude" :title="$property->title" />
                </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Owner card -->
            <div class="bg-white rounded-2xl ring-1 ring-gray-100 p-5">
                <div class="flex items-center gap-3">
                    <span class="w-12 h-12 rounded-full bg-primary-600 text-white flex items-center justify-center font-semibold text-lg">
                        {{ mb_strtoupper(mb_substr($property->owner->name, 0, 1)) }}
                    </span>
                    <div>
                        <div class="font-semibold text-gray-900">{{ $property->owner->agency_name ?: $property->owner->name }}</div>
                        <div class="text-xs text-gray-500">{{ __('messages.property.owner') }}</div>
                    </div>
                </div>

                @if ($property->owner->phone)
                    <a href="tel:{{ $property->owner->phone }}" class="mt-4 flex items-center justify-center gap-2 w-full py-2.5 rounded-xl bg-primary-600 text-white font-semibold hover:bg-primary-700 transition">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" /></svg>
                        {{ $property->owner->phone }}
                    </a>
                @endif

                @auth
                    @if (auth()->id() !== $property->owner->id)
                        <a href="{{ route('chat.index', ['with' => $property->owner->id]) }}" wire:navigate
                           class="mt-2 flex items-center justify-center gap-2 w-full py-2.5 rounded-xl border border-gray-200 text-gray-700 font-semibold hover:bg-gray-50 transition">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" /></svg>
                            {{ __('messages.chat.new_message') }}
                        </a>
                    @endif
                @else
                    <a href="{{ route('login') }}" wire:navigate
                       class="mt-2 flex items-center justify-center gap-2 w-full py-2.5 rounded-xl border border-gray-200 text-gray-700 font-semibold hover:bg-gray-50 transition">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" /></svg>
                        {{ __('messages.chat.new_message') }}
                    </a>
                @endauth
            </div>

            <!-- Contact form -->
            <div class="bg-white rounded-2xl ring-1 ring-gray-100 p-5">
                <h3 class="font-bold text-gray-900 mb-4">{{ __('messages.contact.title') }}</h3>

                @if ($messageSent)
                    <div class="rounded-lg bg-primary-50 text-primary-700 text-sm p-3">
                        {{ __('messages.contact.success') }}
                    </div>
                @else
                    <form wire:submit="sendMessage" class="space-y-3">
                        <div>
                            <input type="text" wire:model="contact_name" placeholder="{{ __('messages.contact.name') }}"
                                   class="w-full rounded-lg border-gray-200 text-sm focus:ring-primary-500 focus:border-primary-500">
                            @error('contact_name') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <input type="email" wire:model="contact_email" placeholder="{{ __('messages.contact.email') }}"
                                   class="w-full rounded-lg border-gray-200 text-sm focus:ring-primary-500 focus:border-primary-500">
                            @error('contact_email') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <input type="text" wire:model="contact_phone" placeholder="{{ __('messages.contact.phone') }}"
                                   class="w-full rounded-lg border-gray-200 text-sm focus:ring-primary-500 focus:border-primary-500">
                            @error('contact_phone') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <textarea wire:model="contact_message" rows="4" placeholder="{{ __('messages.contact.message') }}"
                                      class="w-full rounded-lg border-gray-200 text-sm focus:ring-primary-500 focus:border-primary-500"></textarea>
                            @error('contact_message') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <button type="submit" class="w-full py-2.5 rounded-xl bg-gray-900 text-white font-semibold hover:bg-gray-800 transition">
                            {{ __('messages.contact.send') }}
                        </button>
                    </form>
                @endif
            </div>

            <x-ad-slot position="property_sidebar" />
        </div>
    </div>

    <!-- Similar properties -->
    @if ($similarProperties->count())
        <div class="mt-16">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">{{ __('messages.property.similar_properties') }}</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ($similarProperties as $similar)
                    <x-property-card :property="$similar" wire:key="similar-{{ $similar->id }}" />
                @endforeach
            </div>
        </div>
    @endif
</div>
