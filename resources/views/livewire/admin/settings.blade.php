<div>
    <h1 class="text-2xl font-bold text-gray-900 mb-6">{{ __('messages.dashboard.settings') }}</h1>

    @if (session('status'))
        <div class="mb-4 rounded-lg bg-primary-50 text-primary-700 text-sm p-3">{{ session('status') }}</div>
    @endif

    <form wire:submit="save" class="space-y-6 max-w-2xl">
        <div class="bg-white rounded-2xl ring-1 ring-gray-100 p-6 space-y-5">
            <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">Site name</label>
                <input type="text" wire:model="site_name" class="w-full rounded-lg border-gray-200 focus:ring-primary-500 focus:border-primary-500">
                @error('site_name') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">{{ __('messages.footer.contact_title') }} - Email</label>
                <input type="email" wire:model="contact_email" class="w-full rounded-lg border-gray-200 focus:ring-primary-500 focus:border-primary-500">
                @error('contact_email') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">{{ __('messages.footer.contact_title') }} - Téléphone</label>
                <input type="text" wire:model="contact_phone" class="w-full rounded-lg border-gray-200 focus:ring-primary-500 focus:border-primary-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">{{ __('messages.property.address') }}</label>
                <input type="text" wire:model="contact_address" class="w-full rounded-lg border-gray-200 focus:ring-primary-500 focus:border-primary-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">Meta description ({{ __('messages.home.hero_subtitle') }})</label>
                <textarea wire:model="meta_description" rows="3" class="w-full rounded-lg border-gray-200 focus:ring-primary-500 focus:border-primary-500"></textarea>
            </div>
        </div>

        <div class="bg-white rounded-2xl ring-1 ring-gray-100 p-6 space-y-5">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="font-bold text-gray-900">Publicité</h2>
                    <p class="text-xs text-gray-500 mt-1">Collez le code HTML/JS fourni par votre régie publicitaire (Google AdSense, etc.) pour chaque emplacement.</p>
                </div>
                <label class="inline-flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" wire:model="ads_enabled" class="rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                    <span class="text-sm font-medium text-gray-600">Activer les publicités</span>
                </label>
            </div>

            @foreach ($slotDefinitions as $key => $meta)
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">{{ $meta['label'] }}</label>
                    <textarea wire:model="ad_slots.{{ $key }}" rows="3" placeholder="<script>...</script> ou <ins class=&quot;adsbygoogle&quot;>...</ins>"
                              class="w-full rounded-lg border-gray-200 font-mono text-xs focus:ring-primary-500 focus:border-primary-500"></textarea>
                    @error('ad_slots.'.$key) <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>
            @endforeach
        </div>

        <button type="submit" class="px-6 py-2.5 rounded-xl bg-primary-600 hover:bg-primary-700 text-white font-semibold transition">
            {{ __('messages.common.save') }}
        </button>
    </form>
</div>
