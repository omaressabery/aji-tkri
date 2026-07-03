<div>
    <h1 class="text-2xl font-bold text-gray-900 mb-6">{{ __('messages.dashboard.messages') }}</h1>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white rounded-2xl ring-1 ring-gray-100 overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-gray-500 text-xs uppercase">
                    <tr>
                        <th class="text-start px-5 py-3">{{ __('validation.attributes.name') }}</th>
                        <th class="text-start px-5 py-3">{{ __('messages.property.title') }}</th>
                        <th class="text-start px-5 py-3">{{ __('messages.common.created_at') }}</th>
                        <th class="text-end px-5 py-3">{{ __('messages.common.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach ($messages as $message)
                        <tr wire:key="msg-{{ $message->id }}" class="{{ $message->is_read ? '' : 'bg-primary-50/40 font-medium' }}">
                            <td class="px-5 py-3 text-gray-800">{{ $message->name }}</td>
                            <td class="px-5 py-3 text-gray-500 max-w-xs truncate">{{ $message->property?->title ?? '—' }}</td>
                            <td class="px-5 py-3 text-gray-400 text-xs">{{ $message->created_at->diffForHumans() }}</td>
                            <td class="px-5 py-3">
                                <div class="flex items-center justify-end gap-3 text-xs font-semibold">
                                    <button wire:click="view({{ $message->id }})" class="text-primary-700 hover:underline">{{ __('messages.property.view_details') }}</button>
                                    <button wire:click="delete({{ $message->id }})" wire:confirm="{{ __('messages.common.confirm_delete') }}" class="text-red-600 hover:underline">
                                        {{ __('messages.common.delete') }}
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="p-4">{{ $messages->links() }}</div>
        </div>

        <div class="bg-white rounded-2xl ring-1 ring-gray-100 p-5">
            @if ($viewing)
                <div class="flex items-center justify-between mb-4">
                    <h2 class="font-bold text-gray-900">{{ $viewing->name }}</h2>
                    <button wire:click="closeView" class="text-gray-400 hover:text-gray-600">&times;</button>
                </div>
                <p class="text-sm text-gray-500 mb-1">{{ $viewing->email }}</p>
                @if ($viewing->phone)
                    <p class="text-sm text-gray-500 mb-3">{{ $viewing->phone }}</p>
                @endif
                @if ($viewing->property)
                    <a href="{{ route('properties.show', $viewing->property) }}" wire:navigate class="text-sm text-primary-700 hover:underline">{{ $viewing->property->title }}</a>
                @endif
                <p class="mt-4 text-sm text-gray-700 whitespace-pre-line">{{ $viewing->message }}</p>
            @else
                <p class="text-sm text-gray-400">{{ __('messages.property.view_details') }}</p>
            @endif
        </div>
    </div>
</div>
