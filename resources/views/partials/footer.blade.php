<footer class="bg-gray-900 text-gray-300 mt-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10">
        <div>
            <div class="flex items-center gap-2 text-white font-bold text-lg mb-4">
                <svg class="w-6 h-6 text-primary-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                <span>{{ \App\Models\Setting::get('site_name', config('app.name')) }}</span>
            </div>
            <p class="text-sm text-gray-400">{{ __('messages.footer.about_text') }}</p>
        </div>

        <div>
            <h3 class="text-white font-semibold mb-4">{{ __('messages.footer.quick_links') }}</h3>
            <ul class="space-y-2 text-sm">
                <li><a href="{{ route('home') }}" wire:navigate class="hover:text-white">{{ __('messages.nav.home') }}</a></li>
                <li><a href="{{ route('properties.index', ['transaction_type' => 'vente']) }}" wire:navigate class="hover:text-white">{{ __('messages.nav.for_sale') }}</a></li>
                <li><a href="{{ route('properties.index', ['transaction_type' => 'location']) }}" wire:navigate class="hover:text-white">{{ __('messages.nav.for_rent') }}</a></li>
            </ul>
        </div>

        <div>
            <h3 class="text-white font-semibold mb-4">{{ __('messages.dashboard.cities') }}</h3>
            <ul class="space-y-2 text-sm grid grid-cols-2 gap-x-4">
                @foreach (\App\Models\City::active()->limit(8)->get() as $city)
                    <li><a href="{{ route('properties.index', ['city' => $city->slug]) }}" wire:navigate class="hover:text-white">{{ $city->name }}</a></li>
                @endforeach
            </ul>
        </div>

        <div>
            <h3 class="text-white font-semibold mb-4">{{ __('messages.footer.contact_title') }}</h3>
            <ul class="space-y-2 text-sm text-gray-400">
                <li>{{ \App\Models\Setting::get('contact_email', 'contact@immo-maroc.ma') }}</li>
                <li>{{ \App\Models\Setting::get('contact_phone', '+212 5 22 00 00 00') }}</li>
                <li>{{ \App\Models\Setting::get('contact_address', 'Casablanca, Maroc') }}</li>
            </ul>
        </div>
    </div>

    <div class="border-t border-gray-800 py-6 text-center text-sm text-gray-500">
        &copy; {{ now()->year }} {{ \App\Models\Setting::get('site_name', config('app.name')) }}. {{ __('messages.footer.rights') }}
    </div>
</footer>
