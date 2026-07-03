<div>
    <h1 class="text-2xl font-bold text-gray-900 mb-6">{{ __('messages.dashboard.property_types') }}</h1>

    @if ($error)
        <div class="mb-4 rounded-lg bg-red-50 text-red-700 text-sm p-3">{{ $error }}</div>
    @endif

    <div class="bg-white rounded-2xl ring-1 ring-gray-100 p-6 mb-8">
        <form wire:submit="save" class="grid grid-cols-1 sm:grid-cols-5 gap-4 items-end">
            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Français</label>
                <input type="text" wire:model="name_fr" class="w-full rounded-lg border-gray-200 text-sm focus:ring-primary-500 focus:border-primary-500">
                @error('name_fr') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">العربية</label>
                <input type="text" wire:model="name_ar" dir="rtl" class="w-full rounded-lg border-gray-200 text-sm focus:ring-primary-500 focus:border-primary-500">
                @error('name_ar') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">English</label>
                <input type="text" wire:model="name_en" class="w-full rounded-lg border-gray-200 text-sm focus:ring-primary-500 focus:border-primary-500">
                @error('name_en') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Icon</label>
                <input type="text" wire:model="icon" class="w-full rounded-lg border-gray-200 text-sm focus:ring-primary-500 focus:border-primary-500">
            </div>
            <div class="flex gap-2">
                <button type="submit" class="flex-1 px-4 py-2 rounded-lg bg-primary-600 hover:bg-primary-700 text-white text-sm font-semibold transition">
                    {{ $editingId ? __('messages.common.save') : __('messages.common.create') }}
                </button>
                @if ($editingId)
                    <button type="button" wire:click="cancel" class="px-4 py-2 rounded-lg border border-gray-200 text-sm text-gray-600 hover:bg-gray-50">
                        {{ __('messages.common.cancel') }}
                    </button>
                @endif
            </div>
        </form>
    </div>

    <div class="bg-white rounded-2xl ring-1 ring-gray-100 overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-500 text-xs uppercase">
                <tr>
                    <th class="text-start px-5 py-3">Français</th>
                    <th class="text-start px-5 py-3">العربية</th>
                    <th class="text-start px-5 py-3">English</th>
                    <th class="text-start px-5 py-3">{{ __('messages.dashboard.properties') }}</th>
                    <th class="text-start px-5 py-3">{{ __('messages.common.status') }}</th>
                    <th class="text-end px-5 py-3">{{ __('messages.common.actions') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach ($types as $type)
                    <tr wire:key="type-{{ $type->id }}">
                        <td class="px-5 py-3 font-medium text-gray-800">{{ $type->name_fr }}</td>
                        <td class="px-5 py-3 text-gray-500" dir="rtl">{{ $type->name_ar }}</td>
                        <td class="px-5 py-3 text-gray-500">{{ $type->name_en }}</td>
                        <td class="px-5 py-3 text-gray-500">{{ $type->properties_count }}</td>
                        <td class="px-5 py-3">
                            <button wire:click="toggleActive({{ $type->id }})" class="px-2 py-1 rounded-full text-xs {{ $type->is_active ? 'bg-primary-50 text-primary-700' : 'bg-gray-100 text-gray-500' }}">
                                {{ $type->is_active ? __('messages.common.active') : __('messages.common.inactive') }}
                            </button>
                        </td>
                        <td class="px-5 py-3 text-end">
                            <div class="flex items-center justify-end gap-3 text-xs font-semibold">
                                <button wire:click="edit({{ $type->id }})" class="text-primary-700 hover:underline">{{ __('messages.common.edit') }}</button>
                                <button wire:click="delete({{ $type->id }})" wire:confirm="{{ __('messages.common.confirm_delete') }}" class="text-red-600 hover:underline">
                                    {{ __('messages.common.delete') }}
                                </button>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
