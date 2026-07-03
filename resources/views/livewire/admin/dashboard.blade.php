<div>
    <h1 class="text-2xl font-bold text-gray-900 mb-6">{{ __('messages.dashboard.admin_title') }}</h1>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <div class="bg-white rounded-2xl ring-1 ring-gray-100 p-5">
            <div class="text-2xl font-extrabold text-gray-900">{{ $stats['properties'] }}</div>
            <div class="text-sm text-gray-500">{{ __('messages.dashboard.properties') }}</div>
        </div>
        <div class="bg-white rounded-2xl ring-1 ring-gray-100 p-5">
            <div class="text-2xl font-extrabold text-gray-900">{{ $stats['users'] }}</div>
            <div class="text-sm text-gray-500">{{ __('messages.dashboard.users') }}</div>
        </div>
        <div class="bg-white rounded-2xl ring-1 ring-gray-100 p-5">
            <div class="text-2xl font-extrabold text-gray-900">{{ $stats['cities'] }}</div>
            <div class="text-sm text-gray-500">{{ __('messages.dashboard.cities') }}</div>
        </div>
        <div class="bg-white rounded-2xl ring-1 ring-gray-100 p-5">
            <div class="text-2xl font-extrabold text-gray-900">{{ $stats['unread_messages'] }}</div>
            <div class="text-sm text-gray-500">{{ __('messages.dashboard.messages') }}</div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl ring-1 ring-gray-100 p-5">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-bold text-gray-900">{{ __('messages.dashboard.properties') }}</h2>
                <a href="{{ route('admin.properties') }}" wire:navigate class="text-sm text-primary-700 font-semibold hover:underline">{{ __('messages.home.view_all') }}</a>
            </div>
            <div class="divide-y divide-gray-100">
                @foreach ($recentProperties as $property)
                    <div class="py-3 flex items-center justify-between text-sm">
                        <div class="truncate">
                            <div class="text-gray-700 truncate">{{ $property->title }}</div>
                            <div class="text-xs text-gray-400">{{ $property->owner->name }} &middot; {{ $property->city->name }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="bg-white rounded-2xl ring-1 ring-gray-100 p-5">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-bold text-gray-900">{{ __('messages.dashboard.users') }}</h2>
                <a href="{{ route('admin.users') }}" wire:navigate class="text-sm text-primary-700 font-semibold hover:underline">{{ __('messages.home.view_all') }}</a>
            </div>
            <div class="divide-y divide-gray-100">
                @foreach ($recentUsers as $user)
                    <div class="py-3 flex items-center justify-between text-sm">
                        <span class="text-gray-700">{{ $user->name }}</span>
                        <span class="text-xs text-gray-400">{{ $user->email }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
