<div>
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-900">{{ __('messages.dashboard.my_properties') }}</h1>
        <a href="{{ route('owner.properties.create') }}" wire:navigate class="px-4 py-2 rounded-full bg-primary-600 text-white text-sm font-semibold hover:bg-primary-700">
            {{ __('messages.dashboard.create_property') }}
        </a>
    </div>

    <div class="bg-white rounded-2xl ring-1 ring-gray-100 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-500 text-xs uppercase">
                <tr>
                    <th class="text-start px-5 py-3">{{ __('messages.property.title') }}</th>
                    <th class="text-start px-5 py-3">{{ __('messages.property.city') }}</th>
                    <th class="text-start px-5 py-3">{{ __('messages.property.price') }}</th>
                    <th class="text-start px-5 py-3">{{ __('messages.common.status') }}</th>
                    <th class="text-start px-5 py-3">{{ __('messages.property.views') }}</th>
                    <th class="text-end px-5 py-3">{{ __('messages.common.actions') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($properties as $property)
                    <tr wire:key="prop-{{ $property->id }}">
                        <td class="px-5 py-3 font-medium text-gray-800 max-w-xs truncate">{{ $property->title }}</td>
                        <td class="px-5 py-3 text-gray-500">{{ $property->city->name }}</td>
                        <td class="px-5 py-3 text-gray-500">{{ number_format($property->price, 0, ',', ' ') }} {{ $property->currency }}</td>
                        <td class="px-5 py-3">
                            <span class="px-2 py-1 rounded-full text-xs {{ $property->status === 'published' ? 'bg-primary-50 text-primary-700' : 'bg-gray-100 text-gray-500' }}">
                                {{ $property->status === 'published' ? __('messages.property.published') : __('messages.property.draft') }}
                            </span>
                        </td>
                        <td class="px-5 py-3 text-gray-500">{{ $property->views_count }}</td>
                        <td class="px-5 py-3">
                            <div class="flex items-center justify-end gap-3 text-xs font-semibold">
                                <a href="{{ route('properties.show', $property) }}" wire:navigate class="text-gray-500 hover:text-gray-800">{{ __('messages.property.view_details') }}</a>
                                <a href="{{ route('owner.properties.gallery', $property) }}" wire:navigate class="text-gray-500 hover:text-gray-800">{{ __('messages.dashboard.manage_gallery') }}</a>
                                <a href="{{ route('owner.properties.edit', $property) }}" wire:navigate class="text-primary-700 hover:underline">{{ __('messages.common.edit') }}</a>
                                <button wire:click="delete({{ $property->id }})" wire:confirm="{{ __('messages.common.confirm_delete') }}" class="text-red-600 hover:underline">
                                    {{ __('messages.common.delete') }}
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-5 py-10 text-center text-gray-400">{{ __('messages.property.no_properties') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $properties->links() }}</div>
</div>
