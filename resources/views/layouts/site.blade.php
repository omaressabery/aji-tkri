<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ config('app.available_locales.'.app()->getLocale().'.dir', 'ltr') }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title ?? \App\Models\Setting::get('site_name', config('app.name')) }}</title>
        <meta name="description" content="{{ $description ?? (\App\Models\Setting::get('meta_description') ?: __('messages.home.hero_subtitle')) }}">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700|cairo:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles
    </head>
    <body class="min-h-screen bg-gray-50 font-sans antialiased {{ app()->getLocale() === 'ar' ? 'font-arabic' : 'font-sans' }}">
        @include('partials.header')

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4">
            <x-ad-slot position="header" />
        </div>

        <main>
            {{ $slot }}
        </main>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <x-ad-slot position="footer_top" />
        </div>

        @include('partials.footer')

        @livewireScripts
    </body>
</html>
