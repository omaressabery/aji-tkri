<div>
    <h1 class="text-2xl font-bold text-gray-900 mb-6">{{ __('messages.dashboard.owner_title') }}</h1>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <div class="bg-white rounded-2xl ring-1 ring-gray-100 p-5">
            <div class="text-2xl font-extrabold text-gray-900">{{ $stats['total'] }}</div>
            <div class="text-sm text-gray-500">{{ __('messages.dashboard.total_properties') }}</div>
        </div>
        <div class="bg-white rounded-2xl ring-1 ring-gray-100 p-5">
            <div class="text-2xl font-extrabold text-gray-900">{{ $stats['views'] }}</div>
            <div class="text-sm text-gray-500">{{ __('messages.dashboard.total_views') }}</div>
        </div>
        <div class="bg-white rounded-2xl ring-1 ring-gray-100 p-5">
            <div class="text-2xl font-extrabold text-gray-900">{{ $stats['favorites'] }}</div>
            <div class="text-sm text-gray-500">{{ __('messages.dashboard.total_favorites') }}</div>
        </div>
        <div class="bg-white rounded-2xl ring-1 ring-gray-100 p-5">
            <div class="text-2xl font-extrabold text-gray-900">{{ $stats['messages'] }}</div>
            <div class="text-sm text-gray-500">{{ __('messages.dashboard.total_messages') }}</div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl ring-1 ring-gray-100 p-5">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-bold text-gray-900">{{ __('messages.dashboard.my_properties') }}</h2>
                <a href="{{ route('owner.properties.index') }}" wire:navigate class="text-sm text-primary-700 font-semibold hover:underline">{{ __('messages.home.view_all') }}</a>
            </div>
            <div class="divide-y divide-gray-100">
                @forelse ($recentProperties as $property)
                    <div class="py-3 flex items-center justify-between text-sm">
                        <span class="text-gray-700 truncate">{{ $property->title }}</span>
                        <span class="px-2 py-1 rounded-full text-xs {{ $property->status === 'published' ? 'bg-primary-50 text-primary-700' : 'bg-gray-100 text-gray-500' }}">
                            {{ $property->status === 'published' ? __('messages.property.published') : __('messages.property.draft') }}
                        </span>
                    </div>
                @empty
                    <p class="text-sm text-gray-400 py-4">{{ __('messages.property.no_properties') }}</p>
                @endforelse
            </div>
        </div>

        <div class="bg-white rounded-2xl ring-1 ring-gray-100 p-5">
            <h2 class="font-bold text-gray-900 mb-4">{{ __('messages.dashboard.requests') }}</h2>
            <div class="divide-y divide-gray-100">
                @forelse ($recentMessages as $message)
                    <div class="py-3 text-sm">
                        <div class="flex items-center justify-between">
                            <span class="font-medium text-gray-700">{{ $message->name }}</span>
                            <span class="text-xs text-gray-400">{{ $message->created_at->diffForHumans() }}</span>
                        </div>
                        <p class="text-gray-500 truncate">{{ $message->message }}</p>
                    </div>
                @empty
                    <p class="text-sm text-gray-400 py-4">—</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
