@props(['position'])

@php
    $adsEnabled = \App\Models\Setting::get('ads_enabled', false);
    $code = $adsEnabled ? trim((string) \App\Models\Setting::get("ad_slot_{$position}", '')) : '';
    $meta = config("ads.slots.{$position}", ['label' => $position, 'size' => 'h-24']);
@endphp

@if ($code)
    <div {{ $attributes->merge(['class' => 'w-full']) }}>
        <p class="text-[10px] uppercase tracking-wider text-gray-400 mb-1">{{ __('messages.common.advertisement') }}</p>
        <div class="ad-slot" data-position="{{ $position }}">
            {!! $code !!}
        </div>
    </div>
@elseif (auth()->check() && auth()->user()->hasRole('admin'))
    <div {{ $attributes->merge(['class' => 'w-full '.$meta['size'].' rounded-xl border-2 border-dashed border-gray-200 bg-gray-50 flex items-center justify-center text-xs text-gray-400']) }}>
        {{ __('messages.common.empty_ad_slot', ['slot' => $meta['label']]) }}
    </div>
@endif
