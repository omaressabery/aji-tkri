<div>
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
        <h1 class="text-2xl font-bold text-gray-900">{{ __('messages.dashboard.properties') }}</h1>
        <div class="flex gap-3">
            <input type="text" wire:model.live.debounce.400ms="search" placeholder="{{ __('messages.common.search') }}"
                   class="rounded-lg border-gray-200 text-sm focus:ring-primary-500 focus:border-primary-500">
            <select wire:model.live="status" class="rounded-lg border-gray-200 text-sm focus:ring-primary-500 focus:border-primary-500">
                <option value="">{{ __('messages.search.all') }}</option>
                <option value="draft">{{ __('messages.property.draft') }}</option>
                <option value="published">{{ __('messages.property.published') }}</option>
            </select>
        </div>
    </div>

    <div class="bg-white rounded-2xl ring-1 ring-gray-100 overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-500 text-xs uppercase">
                <tr>
                    <th class="text-start px-5 py-3">{{ __('messages.property.title') }}</th>
                    <th class="text-start px-5 py-3">{{ __('messages.property.owner') }}</th>
                    <th class="text-start px-5 py-3">{{ __('messages.property.city') }}</th>
                    <th class="text-start px-5 py-3">{{ __('messages.common.status') }}</th>
                    <th class="text-start px-5 py-3">Actif</th>
                    <th class="text-end px-5 py-3">{{ __('messages.common.actions') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach ($properties as $property)
                    <tr wire:key="admin-prop-{{ $property->id }}">
                        <td class="px-5 py-3 font-medium text-gray-800 max-w-xs truncate">{{ $property->title }}</td>
                        <td class="px-5 py-3 text-gray-500">{{ $property->owner->name }}</td>
                        <td class="px-5 py-3 text-gray-500">{{ $property->city->name }}</td>
                        <td class="px-5 py-3">
                            <span class="px-2 py-1 rounded-full text-xs {{ $property->status === 'published' ? 'bg-primary-50 text-primary-700' : 'bg-gray-100 text-gray-500' }}">
                                {{ $property->status === 'published' ? __('messages.property.published') : __('messages.property.draft') }}
                            </span>
                        </td>
                        <td class="px-5 py-3">
                            <button wire:click="toggleActive({{ $property->id }})" class="px-2 py-1 rounded-full text-xs {{ $property->is_active ? 'bg-primary-50 text-primary-700' : 'bg-gray-100 text-gray-500' }}">
                                {{ $property->is_active ? __('messages.common.active') : __('messages.common.inactive') }}
                            </button>
                        </td>
                        <td class="px-5 py-3">
                            <div class="flex items-center justify-end gap-3 text-xs font-semibold">
                                <a href="{{ route('properties.show', $property) }}" wire:navigate class="text-gray-500 hover:text-gray-800">{{ __('messages.property.view_details') }}</a>
                                <button wire:click="delete({{ $property->id }})" wire:confirm="{{ __('messages.common.confirm_delete') }}" class="text-red-600 hover:underline">
                                    {{ __('messages.common.delete') }}
                                </button>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $properties->links() }}</div>
</div>
