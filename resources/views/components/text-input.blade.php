@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'w-full rounded-xl border-gray-200 text-gray-900 placeholder-gray-400 focus:border-primary-500 focus:ring-primary-500 shadow-sm']) }}>
