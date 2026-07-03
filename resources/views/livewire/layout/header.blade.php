<div x-data="{ mobileOpen: false, langOpen: false, userOpen: false }" class="sticky top-0 z-50 bg-white/95 backdrop-blur border-b border-gray-100 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            <div class="flex items-center gap-10">
                <a href="{{ route('home') }}" wire:navigate class="flex items-center gap-2 text-primary-700 font-bold text-xl">
                    <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    <span>{{ \App\Models\Setting::get('site_name', config('app.name')) }}</span>
                </a>

                <div class="hidden lg:flex items-center gap-6 text-sm font-medium text-gray-600">
                    <a href="{{ route('home') }}" wire:navigate class="hover:text-primary-700 transition">{{ __('messages.nav.home') }}</a>
                    <a href="{{ route('properties.index') }}" wire:navigate class="hover:text-primary-700 transition">{{ __('messages.nav.properties') }}</a>
                    <a href="{{ route('properties.index', ['transaction_type' => 'vente']) }}" wire:navigate class="hover:text-primary-700 transition">{{ __('messages.nav.for_sale') }}</a>
                    <a href="{{ route('properties.index', ['transaction_type' => 'location']) }}" wire:navigate class="hover:text-primary-700 transition">{{ __('messages.nav.for_rent') }}</a>
                    @auth
                        <a href="{{ route('favorites.index') }}" wire:navigate class="hover:text-primary-700 transition">{{ __('messages.nav.favorites') }}</a>
                        <a href="{{ route('chat.index') }}" wire:navigate class="relative hover:text-primary-700 transition">
                            {{ __('messages.nav.messages') }}
                            @if ($unreadMessagesCount > 0)
                                <span class="absolute -top-2 -end-3 min-w-[18px] h-[18px] px-1 rounded-full bg-red-500 text-white text-[10px] font-bold flex items-center justify-center">
                                    {{ $unreadMessagesCount > 9 ? '9+' : $unreadMessagesCount }}
                                </span>
                            @endif
                        </a>
                    @endauth
                </div>
            </div>

            <div class="flex items-center gap-3">
                @auth
                    @if (auth()->user()->hasRole(['owner', 'admin']))
                        <a href="{{ route('owner.properties.create') }}" wire:navigate class="hidden sm:inline-flex items-center px-4 py-2 rounded-full bg-primary-600 text-white text-sm font-semibold hover:bg-primary-700 transition">
                            {{ __('messages.nav.publish_ad') }}
                        </a>
                    @endif
                @endauth

                <!-- Language switcher -->
                <div class="relative" @click.outside="langOpen = false">
                    <button @click="langOpen = !langOpen" class="flex items-center gap-1 px-2 py-2 rounded-full hover:bg-gray-100 text-sm text-gray-600">
                        <span>{{ config('app.available_locales.'.app()->getLocale().'.flag') }}</span>
                        <span class="hidden sm:inline">{{ config('app.available_locales.'.app()->getLocale().'.native') }}</span>
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                    </button>
                    <div x-show="langOpen" x-transition x-cloak class="absolute end-0 mt-2 w-40 bg-white rounded-xl shadow-lg ring-1 ring-black/5 py-1">
                        @foreach (config('app.available_locales') as $code => $meta)
                            <a href="{{ request()->fullUrlWithQuery(['lang' => $code]) }}" wire:navigate
                               class="flex items-center gap-2 px-4 py-2 text-sm hover:bg-gray-50 {{ app()->getLocale() === $code ? 'text-primary-700 font-semibold' : 'text-gray-600' }}">
                                <span>{{ $meta['flag'] }}</span> {{ $meta['native'] }}
                            </a>
                        @endforeach
                    </div>
                </div>

                @guest
                    <a href="{{ route('login') }}" wire:navigate class="text-sm font-medium text-gray-600 hover:text-primary-700">{{ __('messages.nav.login') }}</a>
                    <a href="{{ route('register') }}" wire:navigate class="hidden sm:inline-flex items-center px-4 py-2 rounded-full border border-gray-200 text-sm font-semibold text-gray-700 hover:bg-gray-50">{{ __('messages.nav.register') }}</a>
                @endguest

                @auth
                    <div class="relative" @click.outside="userOpen = false">
                        <button @click="userOpen = !userOpen" class="flex items-center gap-2 pl-1 pr-3 py-1 rounded-full border border-gray-200 hover:bg-gray-50">
                            <span class="w-8 h-8 rounded-full bg-primary-600 text-white flex items-center justify-center text-sm font-semibold">
                                {{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                            </span>
                            <span class="hidden sm:inline text-sm text-gray-700 max-w-[100px] truncate">{{ auth()->user()->name }}</span>
                        </button>
                        <div x-show="userOpen" x-transition x-cloak class="absolute end-0 mt-2 w-52 bg-white rounded-xl shadow-lg ring-1 ring-black/5 py-1 text-sm">
                            <a href="{{ route('dashboard') }}" wire:navigate class="block px-4 py-2 text-gray-600 hover:bg-gray-50">{{ __('messages.nav.dashboard') }}</a>
                            <a href="{{ route('profile') }}" wire:navigate class="block px-4 py-2 text-gray-600 hover:bg-gray-50">{{ __('messages.nav.profile') }}</a>
                            @if (auth()->user()->hasRole('admin'))
                                <a href="{{ route('admin.dashboard') }}" wire:navigate class="block px-4 py-2 text-gray-600 hover:bg-gray-50">{{ __('messages.nav.admin') }}</a>
                            @endif
                            <button wire:click="logout" class="w-full text-start px-4 py-2 text-red-600 hover:bg-gray-50">{{ __('messages.nav.logout') }}</button>
                        </div>
                    </div>
                @endauth

                <button @click="mobileOpen = !mobileOpen" class="lg:hidden p-2 rounded-md text-gray-500 hover:bg-gray-100">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path :class="{ hidden: mobileOpen }" stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{ hidden: !mobileOpen }" class="hidden" stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        <div x-show="mobileOpen" x-cloak x-transition class="lg:hidden pb-4 space-y-1 text-sm font-medium text-gray-600">
            <a href="{{ route('home') }}" wire:navigate class="block py-2">{{ __('messages.nav.home') }}</a>
            <a href="{{ route('properties.index') }}" wire:navigate class="block py-2">{{ __('messages.nav.properties') }}</a>
            <a href="{{ route('properties.index', ['transaction_type' => 'vente']) }}" wire:navigate class="block py-2">{{ __('messages.nav.for_sale') }}</a>
            <a href="{{ route('properties.index', ['transaction_type' => 'location']) }}" wire:navigate class="block py-2">{{ __('messages.nav.for_rent') }}</a>
            @auth
                <a href="{{ route('favorites.index') }}" wire:navigate class="block py-2">{{ __('messages.nav.favorites') }}</a>
                <a href="{{ route('chat.index') }}" wire:navigate class="block py-2">
                    {{ __('messages.nav.messages') }}
                    @if ($unreadMessagesCount > 0)
                        <span class="ms-1 inline-flex items-center justify-center min-w-[18px] h-[18px] px-1 rounded-full bg-red-500 text-white text-[10px] font-bold">
                            {{ $unreadMessagesCount > 9 ? '9+' : $unreadMessagesCount }}
                        </span>
                    @endif
                </a>
            @endauth
        </div>
    </div>
</div>
