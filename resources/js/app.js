import './bootstrap';

import L from 'leaflet';
window.L = L;

// Leaflet's default marker icons reference image paths that don't survive
// Vite's bundling, so they must be re-pointed at the bundled asset URLs.
delete L.Icon.Default.prototype._getIconUrl;
L.Icon.Default.mergeOptions({
    iconRetinaUrl: new URL('leaflet/dist/images/marker-icon-2x.png', import.meta.url).href,
    iconUrl: new URL('leaflet/dist/images/marker-icon.png', import.meta.url).href,
    shadowUrl: new URL('leaflet/dist/images/marker-shadow.png', import.meta.url).href,
});

const expandIcon = '<svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4" /></svg>';
const compressIcon = '<svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 9V5m0 4H5m4 0L4 4m11 5V5m0 4h4m-4 0l5-5M9 15v4m0-4H5m4 0l-5 5m11-5v4m0-4h4m-4 0l5 5" /></svg>';

/**
 * Adds a fullscreen toggle as a genuine Leaflet control (stacked in the
 * "topright" corner alongside the layers control) instead of a raw absolutely
 * positioned button, so it never overlaps the zoom control — which sits in
 * "topleft" regardless of text direction, unlike Tailwind's logical
 * start/end utilities which do flip for RTL.
 */
window.__addFullscreenControl = (map, target, title) => {
    const Control = L.Control.extend({
        options: { position: 'topright' },
        onAdd() {
            const button = L.DomUtil.create('button', 'leaflet-bar');
            button.type = 'button';
            button.title = title;
            button.style.width = '30px';
            button.style.height = '30px';
            button.style.display = 'flex';
            button.style.alignItems = 'center';
            button.style.justifyContent = 'center';
            button.style.background = 'white';
            button.innerHTML = expandIcon;

            L.DomEvent.disableClickPropagation(button);
            L.DomEvent.on(button, 'click', () => {
                if (document.fullscreenElement) {
                    document.exitFullscreen();
                } else {
                    target.requestFullscreen();
                }
            });

            document.addEventListener('fullscreenchange', () => {
                const isFullscreen = document.fullscreenElement === target;
                button.innerHTML = isFullscreen ? compressIcon : expandIcon;

                // Inline styles (not Tailwind classes) so this works no matter
                // which height utility the caller used, and cleanly reverts
                // by simply clearing them back to '' afterwards.
                target.style.position = isFullscreen ? 'fixed' : '';
                target.style.inset = isFullscreen ? '0' : '';
                target.style.zIndex = isFullscreen ? '9999' : '';
                target.style.width = isFullscreen ? '100vw' : '';
                target.style.height = isFullscreen ? '100vh' : '';
                target.style.borderRadius = isFullscreen ? '0' : '';

                setTimeout(() => map.invalidateSize(), 50);
            });

            return button;
        },
    });

    new Control().addTo(map);
};
