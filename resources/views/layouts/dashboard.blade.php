<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ config('app.available_locales.'.app()->getLocale().'.dir', 'ltr') }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title ?? \App\Models\Setting::get('site_name', config('app.name')) }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700|cairo:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles
    </head>
    <body class="min-h-screen bg-gray-50 font-sans antialiased {{ app()->getLocale() === 'ar' ? 'font-arabic' : 'font-sans' }}" x-data="{ sidebarOpen: false }">
        <div class="lg:flex">
            <!-- Sidebar -->
            <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full rtl:translate-x-full lg:translate-x-0'"
                   class="fixed lg:static inset-y-0 start-0 z-40 w-64 bg-gray-900 text-gray-300 transition-transform duration-200 lg:translate-x-0">
                <div class="h-16 flex items-center px-6 font-bold text-white text-lg border-b border-gray-800">
                    <a href="{{ route('home') }}" wire:navigate>{{ \App\Models\Setting::get('site_name', config('app.name')) }}</a>
                </div>

                <nav class="p-4 space-y-1 text-sm">
                    <a href="{{ route('dashboard') }}" wire:navigate class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-gray-800 {{ request()->routeIs('dashboard') ? 'bg-gray-800 text-white' : '' }}">
                        {{ __('messages.dashboard.owner_title') }}
                    </a>
                    <a href="{{ route('owner.properties.index') }}" wire:navigate class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-gray-800 {{ request()->routeIs('owner.properties.*') ? 'bg-gray-800 text-white' : '' }}">
                        {{ __('messages.dashboard.my_properties') }}
                    </a>
                    <a href="{{ route('owner.properties.create') }}" wire:navigate class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-gray-800 {{ request()->routeIs('owner.properties.create') ? 'bg-gray-800 text-white' : '' }}">
                        {{ __('messages.dashboard.create_property') }}
                    </a>

                    @if (auth()->user()->hasRole('admin'))
                        <div class="pt-4 mt-4 border-t border-gray-800 text-xs uppercase tracking-wider text-gray-500 px-3">
                            {{ __('messages.nav.admin') }}
                        </div>
                        <a href="{{ route('admin.dashboard') }}" wire:navigate class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-gray-800 {{ request()->routeIs('admin.dashboard') ? 'bg-gray-800 text-white' : '' }}">
                            {{ __('messages.dashboard.admin_title') }}
                        </a>
                        <a href="{{ route('admin.users') }}" wire:navigate class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-gray-800 {{ request()->routeIs('admin.users') ? 'bg-gray-800 text-white' : '' }}">
                            {{ __('messages.dashboard.users') }}
                        </a>
                        <a href="{{ route('admin.properties') }}" wire:navigate class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-gray-800 {{ request()->routeIs('admin.properties') ? 'bg-gray-800 text-white' : '' }}">
                            {{ __('messages.dashboard.properties') }}
                        </a>
                        <a href="{{ route('admin.cities') }}" wire:navigate class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-gray-800 {{ request()->routeIs('admin.cities') ? 'bg-gray-800 text-white' : '' }}">
                            {{ __('messages.dashboard.cities') }}
                        </a>
                        <a href="{{ route('admin.property-types') }}" wire:navigate class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-gray-800 {{ request()->routeIs('admin.property-types') ? 'bg-gray-800 text-white' : '' }}">
                            {{ __('messages.dashboard.property_types') }}
                        </a>
                        <a href="{{ route('admin.messages') }}" wire:navigate class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-gray-800 {{ request()->routeIs('admin.messages') ? 'bg-gray-800 text-white' : '' }}">
                            {{ __('messages.dashboard.messages') }}
                        </a>
                        <a href="{{ route('admin.settings') }}" wire:navigate class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-gray-800 {{ request()->routeIs('admin.settings') ? 'bg-gray-800 text-white' : '' }}">
                            {{ __('messages.dashboard.settings') }}
                        </a>
                    @endif

                    <div class="pt-4 mt-4 border-t border-gray-800">
                        <a href="{{ route('home') }}" wire:navigate class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-gray-800">
                            &larr; {{ __('messages.common.back') }}
                        </a>
                    </div>
                </nav>
            </aside>

            <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false" class="fixed inset-0 bg-black/40 z-30 lg:hidden"></div>

            <!-- Content -->
            <div class="flex-1 min-w-0">
                <header class="h-16 bg-white border-b border-gray-100 flex items-center justify-between px-4 sm:px-8">
                    <button @click="sidebarOpen = !sidebarOpen" class="lg:hidden p-2 rounded-md text-gray-500 hover:bg-gray-100">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" /></svg>
                    </button>
                    <div class="font-semibold text-gray-800">{{ $title ?? '' }}</div>
                    <div class="flex items-center gap-2 text-sm text-gray-600">
                        <span class="w-8 h-8 rounded-full bg-primary-600 text-white flex items-center justify-center font-semibold">
                            {{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                        </span>
                        <span class="hidden sm:inline">{{ auth()->user()->name }}</span>
                    </div>
                </header>

                <main class="p-4 sm:p-8">
                    {{ $slot }}
                </main>
            </div>
        </div>

        @livewireScripts
    </body>
</html>
