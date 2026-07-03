<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ config('app.available_locales.'.app()->getLocale().'.dir', 'ltr') }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ \App\Models\Setting::get('site_name', config('app.name')) }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700|cairo:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased {{ app()->getLocale() === 'ar' ? 'font-arabic' : 'font-sans' }}">
        <div class="min-h-screen flex bg-gray-50">
            <!-- Visual side -->
            <div class="hidden lg:flex lg:w-1/2 relative">
                <img src="https://images.unsplash.com/photo-1573843981267-be1999ff37cd?q=80&w=1600" class="absolute inset-0 w-full h-full object-cover" alt="Immo Maroc">
                <div class="absolute inset-0 bg-gradient-to-t from-gray-900/90 via-gray-900/50 to-gray-900/20"></div>

                <div class="relative z-10 flex flex-col justify-between p-12 text-white w-full">
                    <a href="{{ route('home') }}" wire:navigate class="flex items-center gap-2 font-bold text-xl">
                        <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        <span>{{ \App\Models\Setting::get('site_name', config('app.name')) }}</span>
                    </a>

                    <div>
                        <h2 class="text-3xl font-extrabold leading-snug max-w-md">{{ __('messages.home.hero_title') }}</h2>
                        <p class="mt-3 text-white/80 max-w-sm">{{ __('messages.home.hero_subtitle') }}</p>
                    </div>
                </div>
            </div>

            <!-- Form side -->
            <div class="flex-1 flex flex-col justify-center items-center px-6 py-12 relative">
                <div class="absolute top-6 inset-x-6 flex items-center justify-between">
                    <a href="{{ route('home') }}" wire:navigate class="lg:hidden flex items-center gap-2 text-primary-700 font-bold">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        <span>{{ \App\Models\Setting::get('site_name', config('app.name')) }}</span>
                    </a>

                    <div class="ms-auto flex items-center gap-3">
                        <div class="flex items-center gap-1 text-sm text-gray-400">
                            @foreach (config('app.available_locales') as $code => $meta)
                                <a href="{{ request()->fullUrlWithQuery(['lang' => $code]) }}" wire:navigate
                                   class="px-2 py-1 rounded-md hover:bg-gray-100 {{ app()->getLocale() === $code ? 'text-primary-700 font-semibold bg-primary-50' : '' }}">
                                    {{ $meta['flag'] }}
                                </a>
                            @endforeach
                        </div>
                        <a href="{{ route('home') }}" wire:navigate class="hidden sm:inline text-sm text-gray-400 hover:text-gray-600">
                            &larr; {{ __('messages.auth.back_home') }}
                        </a>
                    </div>
                </div>

                <div class="w-full max-w-md mt-16 lg:mt-0">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>
