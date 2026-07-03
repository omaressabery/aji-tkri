@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'rounded-xl bg-primary-50 px-4 py-3 font-medium text-sm text-primary-700']) }}>
        {{ $status }}
    </div>
@endif
