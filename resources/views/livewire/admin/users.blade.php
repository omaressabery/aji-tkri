<div>
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-900">{{ __('messages.dashboard.users') }}</h1>
        <input type="text" wire:model.live.debounce.400ms="search" placeholder="{{ __('messages.common.search') }}"
               class="rounded-lg border-gray-200 text-sm focus:ring-primary-500 focus:border-primary-500">
    </div>

    <div class="bg-white rounded-2xl ring-1 ring-gray-100 overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-500 text-xs uppercase">
                <tr>
                    <th class="text-start px-5 py-3">{{ __('validation.attributes.name') }}</th>
                    <th class="text-start px-5 py-3">{{ __('validation.attributes.email') }}</th>
                    <th class="text-start px-5 py-3">Role</th>
                    <th class="text-start px-5 py-3">{{ __('messages.common.status') }}</th>
                    <th class="text-end px-5 py-3">{{ __('messages.common.actions') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach ($users as $user)
                    <tr wire:key="user-{{ $user->id }}">
                        <td class="px-5 py-3 font-medium text-gray-800">{{ $user->name }}</td>
                        <td class="px-5 py-3 text-gray-500">{{ $user->email }}</td>
                        <td class="px-5 py-3">
                            <select wire:change="changeRole({{ $user->id }}, $event.target.value)" class="text-xs rounded-lg border-gray-200" {{ $user->id === auth()->id() ? 'disabled' : '' }}>
                                @foreach (['user', 'owner', 'admin'] as $role)
                                    <option value="{{ $role }}" @selected($user->hasRole($role))>{{ ucfirst($role) }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td class="px-5 py-3">
                            <button wire:click="toggleActive({{ $user->id }})" class="px-2 py-1 rounded-full text-xs {{ $user->is_active ? 'bg-primary-50 text-primary-700' : 'bg-gray-100 text-gray-500' }}">
                                {{ $user->is_active ? __('messages.common.active') : __('messages.common.inactive') }}
                            </button>
                        </td>
                        <td class="px-5 py-3 text-end">
                            @unless ($user->id === auth()->id())
                                <button wire:click="delete({{ $user->id }})" wire:confirm="{{ __('messages.common.confirm_delete') }}" class="text-xs font-semibold text-red-600 hover:underline">
                                    {{ __('messages.common.delete') }}
                                </button>
                            @endunless
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $users->links() }}</div>
</div>
