@props(['latitude', 'longitude', 'title' => null])

<div
    x-data="{
        map: null,

        init() {
            const el = this.$refs.mapEl;

            this.map = L.map(el, {
                zoomControl: true,
                scrollWheelZoom: false,
            }).setView([@js((float) $latitude), @js((float) $longitude)], 15);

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

            L.marker([@js((float) $latitude), @js((float) $longitude)]).addTo(this.map);

            window.__addFullscreenControl(this.map, el, '{{ __('messages.property.location_fullscreen') }}');

            // Leaflet measures the container on init; web fonts loading
            // afterwards can resize it (e.g. the Arabic font), leaving tiles
            // rendered for a stale, smaller size. Re-measure on any resize.
            new ResizeObserver(() => this.map.invalidateSize()).observe(el);
        },
    }"
    wire:ignore
>
    <div x-ref="mapEl" {{ $attributes->merge(['class' => 'w-full h-72 rounded-xl overflow-hidden ring-1 ring-gray-200']) }}></div>
</div>
