<div>
    <!-- Hero -->
    <section class="relative bg-gray-900">
        <div class="absolute inset-0">
            <img src="https://images.unsplash.com/photo-1512917774080-9991f1c4c750?q=80&w=2000" class="w-full h-full object-cover opacity-40" alt="Maroc">
            <div class="absolute inset-0 bg-gradient-to-t from-gray-900 via-gray-900/60 to-gray-900/20"></div>
        </div>

        <div class="relative max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-28 sm:py-36 text-center">
            <h1 class="text-3xl sm:text-5xl font-extrabold text-white leading-tight">{{ __('messages.home.hero_title') }}</h1>
            <p class="mt-4 text-lg text-gray-200">{{ __('messages.home.hero_subtitle') }}</p>

            <form wire:submit="search" class="mt-10 bg-white rounded-2xl shadow-xl p-3 flex flex-col sm:flex-row gap-3 text-start">
                <input type="text" wire:model="keyword" placeholder="{{ __('messages.home.search_placeholder') }}"
                       class="flex-1 rounded-xl border-gray-200 focus:ring-primary-500 focus:border-primary-500">

                <select wire:model="city" class="rounded-xl border-gray-200 focus:ring-primary-500 focus:border-primary-500">
                    <option value="">{{ __('messages.search.city') }}</option>
                    @foreach ($cities as $c)
                        <option value="{{ $c->slug }}">{{ $c->name }}</option>
                    @endforeach
                </select>

                <select wire:model="transaction_type" class="rounded-xl border-gray-200 focus:ring-primary-500 focus:border-primary-500">
                    <option value="">{{ __('messages.search.transaction_type') }}</option>
                    <option value="vente">{{ __('messages.property.sale') }}</option>
                    <option value="location">{{ __('messages.property.rent') }}</option>
                </select>

                <button type="submit" class="px-8 py-3 rounded-xl bg-primary-600 hover:bg-primary-700 text-white font-semibold transition">
                    {{ __('messages.home.search_button') }}
                </button>
            </form>
        </div>
    </section>

    <!-- Stats -->
    <section class="bg-white border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 grid grid-cols-1 sm:grid-cols-3 gap-8 text-center">
            <div>
                <div class="text-3xl font-extrabold text-primary-700">{{ number_format($stats['properties']) }}+</div>
                <div class="text-sm text-gray-500 mt-1">{{ __('messages.home.stats_properties') }}</div>
            </div>
            <div>
                <div class="text-3xl font-extrabold text-primary-700">{{ number_format($stats['cities']) }}</div>
                <div class="text-sm text-gray-500 mt-1">{{ __('messages.home.stats_cities') }}</div>
            </div>
            <div>
                <div class="text-3xl font-extrabold text-primary-700">{{ number_format($stats['users']) }}+</div>
                <div class="text-sm text-gray-500 mt-1">{{ __('messages.home.stats_users') }}</div>
            </div>
        </div>
    </section>

    <!-- Latest properties -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-gray-900">{{ __('messages.home.latest_properties') }}</h2>
            <a href="{{ route('properties.index') }}" wire:navigate class="text-primary-700 text-sm font-semibold hover:underline">{{ __('messages.home.view_all') }} &rarr;</a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach ($latestProperties as $property)
                <x-property-card :property="$property" wire:key="latest-{{ $property->id }}" />
            @endforeach
        </div>
    </section>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <x-ad-slot position="home_middle" />
    </div>

    <!-- For sale -->
    <section class="bg-gray-100 py-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-2xl font-bold text-gray-900">{{ __('messages.home.for_sale_section') }}</h2>
                <a href="{{ route('properties.index', ['transaction_type' => 'vente']) }}" wire:navigate class="text-primary-700 text-sm font-semibold hover:underline">{{ __('messages.home.view_all') }} &rarr;</a>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ($saleProperties as $property)
                    <x-property-card :property="$property" wire:key="sale-{{ $property->id }}" />
                @endforeach
            </div>
        </div>
    </section>

    <!-- For rent -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-gray-900">{{ __('messages.home.for_rent_section') }}</h2>
            <a href="{{ route('properties.index', ['transaction_type' => 'location']) }}" wire:navigate class="text-primary-700 text-sm font-semibold hover:underline">{{ __('messages.home.view_all') }} &rarr;</a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach ($rentProperties as $property)
                <x-property-card :property="$property" wire:key="rent-{{ $property->id }}" />
            @endforeach
        </div>
    </section>

    <!-- Popular -->
    <section class="bg-gray-100 py-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-2xl font-bold text-gray-900">{{ __('messages.home.popular_properties') }}</h2>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ($popularProperties as $property)
                    <x-property-card :property="$property" wire:key="popular-{{ $property->id }}" />
                @endforeach
            </div>
        </div>
    </section>

    <!-- Why us -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <h2 class="text-2xl font-bold text-gray-900 text-center mb-12">{{ __('messages.home.why_us_title') }}</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach ([
                ['icon' => 'M5 13l4 4L19 7', 'title' => 'why_us_1_title', 'text' => 'why_us_1_text'],
                ['icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z', 'title' => 'why_us_2_title', 'text' => 'why_us_2_text'],
                ['icon' => 'M21 21l-4.35-4.35M17 10a7 7 0 11-14 0 7 7 0 0114 0z', 'title' => 'why_us_3_title', 'text' => 'why_us_3_text'],
                ['icon' => 'M3 8l9-5 9 5-9 5-9-5zm0 0v8l9 5 9-5V8', 'title' => 'why_us_4_title', 'text' => 'why_us_4_text'],
            ] as $item)
                <div class="text-center">
                    <div class="w-14 h-14 mx-auto rounded-full bg-primary-50 text-primary-700 flex items-center justify-center mb-4">
                        <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}" /></svg>
                    </div>
                    <h3 class="font-semibold text-gray-900">{{ __('messages.home.'.$item['title']) }}</h3>
                    <p class="mt-2 text-sm text-gray-500">{{ __('messages.home.'.$item['text']) }}</p>
                </div>
            @endforeach
        </div>
    </section>

    <!-- Testimonials -->
    <section class="bg-primary-700 py-16">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-2xl font-bold text-white mb-10">{{ __('messages.home.testimonials_title') }}</h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-8">
                @foreach ([
                    ['name' => 'Youssef B.', 'city' => 'Casablanca'],
                    ['name' => 'Salma K.', 'city' => 'Marrakech'],
                    ['name' => 'Karim T.', 'city' => 'Rabat'],
                ] as $t)
                    <div class="bg-white/10 rounded-2xl p-6 text-start">
                        <p class="text-white/90 text-sm">&ldquo;{{ __('messages.home.hero_subtitle') }}&rdquo;</p>
                        <div class="mt-4 font-semibold text-white">{{ $t['name'] }}</div>
                        <div class="text-xs text-white/70">{{ $t['city'] }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</div>
