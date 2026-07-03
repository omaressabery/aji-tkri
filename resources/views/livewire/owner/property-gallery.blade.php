<div>
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-900">{{ __('messages.property.gallery') }}</h1>
        <a href="{{ route('owner.properties.index') }}" wire:navigate class="text-sm text-gray-500 hover:text-gray-800">&larr; {{ __('messages.common.back') }}</a>
    </div>

    <p class="text-gray-500 mb-6">{{ $property->title }}</p>

    <div class="bg-white rounded-2xl ring-1 ring-gray-100 p-6 mb-8">
        <form wire:submit="upload" class="space-y-4">
            <input type="file" wire:model="photos" multiple accept="image/*" class="block w-full text-sm text-gray-600">

            <div wire:loading wire:target="photos" class="text-sm text-gray-400">{{ __('messages.common.save') }}...</div>

            @error('photos.*') <p class="text-xs text-red-600">{{ $message }}</p> @enderror

            @if (count($photos))
                <div class="flex flex-wrap gap-3">
                    @foreach ($photos as $photo)
                        <img src="{{ $photo->temporaryUrl() }}" class="w-24 h-24 object-cover rounded-lg">
                    @endforeach
                </div>
            @endif

            <button type="submit" class="px-6 py-2.5 rounded-xl bg-primary-600 hover:bg-primary-700 text-white font-semibold transition">
                {{ __('messages.common.save') }}
            </button>
        </form>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        @foreach ($images as $image)
            <div wire:key="img-{{ $image->id }}" class="relative rounded-xl overflow-hidden ring-1 ring-gray-100 group">
                <img src="{{ $image->url }}" class="w-full aspect-square object-cover">

                @if ($image->is_main)
                    <span class="absolute top-2 start-2 px-2 py-1 rounded-full bg-primary-600 text-white text-xs font-semibold">
                        {{ __('messages.property.gallery') }}
                    </span>
                @endif

                <div class="absolute inset-x-0 bottom-0 p-2 bg-gradient-to-t from-black/60 to-transparent flex items-center justify-between opacity-0 group-hover:opacity-100 transition">
                    @unless ($image->is_main)
                        <button wire:click="setMain({{ $image->id }})" class="text-xs text-white font-semibold hover:underline">
                            {{ __('messages.common.confirm') }}
                        </button>
                    @else
                        <span></span>
                    @endunless
                    <button wire:click="delete({{ $image->id }})" wire:confirm="{{ __('messages.common.confirm_delete') }}" class="text-xs text-red-300 font-semibold hover:underline">
                        {{ __('messages.common.delete') }}
                    </button>
                </div>
            </div>
        @endforeach
    </div>
</div>
