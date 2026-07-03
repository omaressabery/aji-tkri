@props(['latitude' => null, 'longitude' => null])

<div
    x-data="{
        map: null,
        marker: null,
        lat: @js($latitude),
        lng: @js($longitude),
        search: '',
        searching: false,
        noResults: false,

        init() {
            const start = this.lat && this.lng ? [this.lat, this.lng] : [31.7917, -7.0926];
            const zoom = this.lat && this.lng ? 15 : 6;
            const el = this.$refs.mapEl;

            this.map = L.map(el).setView(start, zoom);

            const satellite = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
                attribution: 'Tiles &copy; Esri',
                maxZoom: 19,
            });

            const labels = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/Reference/World_Boundaries_and_Places/MapServer/tile/{z}/{y}/{x}', {
                maxZoom: 19,
                pane: 'shadowPane',
            });

            const streets = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors',
                maxZoom: 19,
            });

            satellite.addTo(this.map);
            labels.addTo(this.map);

            L.control.layers({
                '{{ __('messages.property.location_layer_satellite') }}': L.layerGroup([satellite, labels]),
                '{{ __('messages.property.location_layer_streets') }}': streets,
            }).addTo(this.map);

            window.__addFullscreenControl(this.map, el, '{{ __('messages.property.location_fullscreen') }}');

            // Leaflet measures the container on init; web fonts loading
            // afterwards can resize it (e.g. the Arabic font), leaving tiles
            // rendered for a stale, smaller size. Re-measure on any resize.
            new ResizeObserver(() => this.map.invalidateSize()).observe(el);

            if (this.lat && this.lng) {
                this.placeMarker(this.lat, this.lng, false);
            }

            this.map.on('click', (e) => this.placeMarker(e.latlng.lat, e.latlng.lng));
        },

        placeMarker(lat, lng, recenter = true) {
            this.lat = lat;
            this.lng = lng;

            if (this.marker) {
                this.marker.setLatLng([lat, lng]);
            } else {
                this.marker = L.marker([lat, lng], { draggable: true }).addTo(this.map);
                this.marker.on('dragend', () => {
                    const pos = this.marker.getLatLng();
                    this.lat = pos.lat;
                    this.lng = pos.lng;
                    this.sync();
                });
            }

            if (recenter) {
                this.map.setView([lat, lng], Math.max(this.map.getZoom(), 15));
            }

            this.sync();
        },

        sync() {
            $wire.set('latitude', this.lat, false);
            $wire.set('longitude', this.lng, false);
        },

        clear() {
            this.lat = null;
            this.lng = null;
            if (this.marker) {
                this.map.removeLayer(this.marker);
                this.marker = null;
            }
            this.sync();
        },

        async searchAddress() {
            if (! this.search.trim()) return;

            this.searching = true;
            this.noResults = false;

            try {
                const url = 'https://nominatim.openstreetmap.org/search?format=json&limit=1&countrycodes=ma&q=' + encodeURIComponent(this.search);
                const response = await fetch(url, { headers: { Accept: 'application/json' } });
                const results = await response.json();

                if (results.length) {
                    this.placeMarker(parseFloat(results[0].lat), parseFloat(results[0].lon));
                } else {
                    this.noResults = true;
                }
            } finally {
                this.searching = false;
            }
        },

        useMyPosition() {
            if (! navigator.geolocation) return;

            navigator.geolocation.getCurrentPosition((position) => {
                this.placeMarker(position.coords.latitude, position.coords.longitude);
            });
        },
    }"
    wire:ignore
>
    <p class="text-sm text-gray-500 mb-3">{{ __('messages.property.location_help') }}</p>

    <div class="flex flex-col sm:flex-row gap-2 mb-3">
        <input type="text" x-model="search" @keydown.enter.prevent="searchAddress"
               placeholder="{{ __('messages.property.location_search_placeholder') }}"
               class="flex-1 rounded-lg border-gray-200 text-sm focus:ring-primary-500 focus:border-primary-500">
        <button type="button" @click="searchAddress" :disabled="searching"
                class="px-4 py-2 rounded-lg bg-gray-900 text-white text-sm font-semibold hover:bg-gray-800 transition disabled:opacity-50">
            {{ __('messages.property.location_search_button') }}
        </button>
        <button type="button" @click="useMyPosition"
                class="px-4 py-2 rounded-lg border border-gray-200 text-sm font-semibold text-gray-600 hover:bg-gray-50 transition">
            {{ __('messages.property.location_use_my_position') }}
        </button>
    </div>

    <p x-show="noResults" x-cloak class="text-xs text-red-600 mb-2">{{ __('messages.property.location_search_no_results') }}</p>

    <div x-ref="mapEl" class="w-full h-80 rounded-xl overflow-hidden ring-1 ring-gray-200"></div>

    <div class="mt-3 flex items-center justify-between text-xs text-gray-500">
        <span x-show="lat && lng">
            {{ __('messages.property.location_selected') }}:
            <span x-text="lat ? lat.toFixed(6) : ''"></span>, <span x-text="lng ? lng.toFixed(6) : ''"></span>
        </span>
        <span x-show="!(lat && lng)">{{ __('messages.property.location_not_set') }}</span>

        <button type="button" @click="clear" x-show="lat && lng" class="text-red-600 hover:underline font-medium">
            {{ __('messages.property.location_clear') }}
        </button>
    </div>
</div>
