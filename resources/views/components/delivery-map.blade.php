@props([
    'livraison',
    'latestPosition' => null,
    'pollUrl' => null,
    'title' => 'Carte de suivi',
])

@php
    $mapId = 'delivery-map-'.$livraison->id.'-'.\Illuminate\Support\Str::random(6);
    $point = $livraison->pointCollecte;
    $routeData = $livraison->route?->itineraire ?? [];
    $routePath = $routeData['coordinates'] ?? $routeData['path'] ?? [];
    $latestLat = $latestPosition?->latitude;
    $latestLng = $latestPosition?->longitude;
    $hasLatest = $latestLat !== null && $latestLng !== null;
    $hasPoint = $point?->latitude !== null && $point?->longitude !== null;
    $hasAnyCoordinates = $hasLatest || $hasPoint || count($routePath) > 0;
@endphp

<div class="sd-map-shell">
    <div class="relative overflow-hidden bg-gradient-to-r from-slate-950 via-indigo-950 to-slate-900 p-5 text-white">
        <div class="pointer-events-none absolute -right-10 -top-12 h-32 w-32 rounded-full bg-indigo-400/20 blur-2xl"></div>
        <div class="relative flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1 text-xs font-black text-indigo-100 ring-1 ring-white/15">
                    <span class="sd-live-dot"></span>
                    {{ $pollUrl ? __('Actualisation live') : __('Carte logistique') }}
                </span>
                <h3 class="mt-3 text-xl font-black text-white">{{ __($title) }}</h3>
                <p class="mt-1 text-sm font-medium text-indigo-100">{{ __('Leaflet/OpenStreetMap, itinéraire routier OSRM, GPS et ETA') }}</p>
            </div>
            <div class="flex flex-wrap gap-2 text-xs font-black">
                <span id="{{ $mapId }}-status" class="rounded-full bg-white/10 px-3 py-1 text-white ring-1 ring-white/15">{{ $livraison->statut }}</span>
                <span id="{{ $mapId }}-risk" class="rounded-full {{ $livraison->retard_predit ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700' }} px-3 py-1">
                    {{ __('Risque') }}: {{ $livraison->delay_risk_level ?? 'faible' }}
                </span>
            </div>
        </div>
    </div>

    <div class="grid gap-0 lg:grid-cols-3">
        <div class="relative lg:col-span-2">
            <div id="{{ $mapId }}" class="relative min-h-96 bg-slate-100"></div>
            <div class="pointer-events-none absolute left-4 top-4 rounded-2xl bg-white/90 px-4 py-2 text-xs font-black text-slate-700 shadow-lg shadow-slate-900/10 backdrop-blur">
                <span id="{{ $mapId }}-route-type-overlay">{{ __('Trajet estimé') }}</span>
            </div>
            <div id="{{ $mapId }}-routing-warning" class="pointer-events-none absolute inset-x-4 bottom-4 hidden rounded-2xl bg-amber-50/95 px-4 py-3 text-sm font-bold text-amber-800 shadow-lg ring-1 ring-amber-100 backdrop-blur">
                {{ __('Itinéraire routier indisponible, trajet estimé affiché.') }}
            </div>
        </div>

        <div class="space-y-4 border-t border-slate-100 bg-slate-50/80 p-5 lg:border-l lg:border-t-0">
            <div class="rounded-2xl bg-white p-4 ring-1 ring-slate-200">
                <p class="text-xs font-black uppercase tracking-wide text-slate-500">{{ __('Arrivée estimée') }}</p>
                <p id="{{ $mapId }}-eta" class="mt-1 text-lg font-black text-slate-950">{{ $livraison->eta?->format('d/m/Y H:i') ?? '-' }}</p>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div class="rounded-2xl bg-white p-4 ring-1 ring-slate-200">
                    <p class="text-xs font-black uppercase tracking-wide text-slate-500">{{ __('Durée estimée') }}</p>
                    <p id="{{ $mapId }}-time" class="mt-1 font-black text-slate-950">{{ $livraison->temps_restant ? $livraison->temps_restant.' min' : ($livraison->temps_estime ? $livraison->temps_estime.' min' : '-') }}</p>
                </div>
                <div class="rounded-2xl bg-white p-4 ring-1 ring-slate-200">
                    <p class="text-xs font-black uppercase tracking-wide text-slate-500">{{ __('Distance estimée') }}</p>
                    <p id="{{ $mapId }}-distance" class="mt-1 font-black text-slate-950">{{ $livraison->distance_restante ? $livraison->distance_restante.' km' : ($livraison->distance ? $livraison->distance.' km' : '-') }}</p>
                </div>
            </div>
            <div class="rounded-2xl bg-white p-4 ring-1 ring-slate-200">
                <p class="text-xs font-black uppercase tracking-wide text-slate-500">{{ __('Type') }}</p>
                <p id="{{ $mapId }}-route-type" class="mt-1 font-black text-slate-950">{{ __('Trajet estimé') }}</p>
            </div>
            <div class="rounded-2xl bg-white p-4 ring-1 ring-slate-200">
                <p class="text-xs font-black uppercase tracking-wide text-slate-500">{{ __('Coordonnées GPS') }}</p>
                <p id="{{ $mapId }}-coords" class="mt-1 break-words font-black text-slate-950">{{ $hasLatest ? $latestLat.', '.$latestLng : __('Aucune position') }}</p>
                <p id="{{ $mapId }}-loading" class="mt-2 text-xs font-semibold text-slate-500">{{ $pollUrl ? __('Actualisation toutes les 10 secondes') : __('Carte statique') }}</p>
            </div>

            @unless ($hasAnyCoordinates)
                <div class="rounded-2xl bg-amber-50 p-4 text-sm font-bold text-amber-800 ring-1 ring-amber-100">
                    {{ __('Coordonnees non disponibles pour afficher la carte.') }}
                </div>
            @endunless
        </div>
    </div>
</div>

@once
    {{-- Leaflet/OpenStreetMap and OSRM are used to provide free road-following routes without Google Maps billing. --}}
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine@3.2.12/dist/leaflet-routing-machine.css">
    <style>
        .leaflet-routing-container {
            display: none;
        }
    </style>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://unpkg.com/leaflet-routing-machine@3.2.12/dist/leaflet-routing-machine.min.js"></script>
@endonce

<script>
    window.smartDeliveryLeafletMaps = window.smartDeliveryLeafletMaps || [];
    window.smartDeliveryLeafletIntervals = window.smartDeliveryLeafletIntervals || [];
    window.smartDeliveryLeafletMaps.push({
        id: @js($mapId),
        pollUrl: @js($pollUrl),
        latest: @js($hasLatest ? ['lat' => (float) $latestLat, 'lng' => (float) $latestLng] : null),
        point: @js($hasPoint ? ['lat' => (float) $point->latitude, 'lng' => (float) $point->longitude, 'name' => $point->nom] : null),
        routePath: @js($routePath),
        fallbackCenter: { lat: 33.5731, lng: -7.5898 },
    });

    window.smartDeliveryInitLeafletMaps = function () {
        if (!window.L) return;

        window.smartDeliveryLeafletMaps.forEach((config) => {
            if (config.initialized) return;
            config.initialized = true;

            const container = document.getElementById(config.id);
            if (!container) return;

            const points = [];
            const center = config.latest || config.point || config.fallbackCenter;
            const map = L.map(config.id, { scrollWheelZoom: false, zoomControl: true }).setView([center.lat, center.lng], 12);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap',
            }).addTo(map);

            let livreurMarker = null;
            let fallbackPolyline = null;
            const fallbackStyle = {
                color: '#7c3aed',
                weight: 4,
                dashArray: '8 8',
                opacity: 0.85,
            };

            if (config.latest) {
                livreurMarker = L.marker([config.latest.lat, config.latest.lng]).addTo(map).bindPopup('Position livreur');
                points.push([config.latest.lat, config.latest.lng]);
            }

            if (config.point) {
                L.marker([config.point.lat, config.point.lng]).addTo(map).bindPopup(config.point.name ? `Point de collecte: ${config.point.name}` : 'Point de collecte');
                points.push([config.point.lat, config.point.lng]);
            }

            const routeLatLngs = (config.routePath || [])
                .filter((point) => point && point.lat !== null && point.lng !== null)
                .map((point) => [Number(point.lat), Number(point.lng)]);

            const uniqueWaypoints = [];
            const addWaypoint = (lat, lng, label) => {
                if (!Number.isFinite(Number(lat)) || !Number.isFinite(Number(lng))) return;
                const exists = uniqueWaypoints.some((point) => Math.abs(point.lat - Number(lat)) < 0.000001 && Math.abs(point.lng - Number(lng)) < 0.000001);
                if (!exists) uniqueWaypoints.push({ lat: Number(lat), lng: Number(lng), label });
            };

            if (config.latest) addWaypoint(config.latest.lat, config.latest.lng, 'Position livreur');
            if (config.point) addWaypoint(config.point.lat, config.point.lng, 'Point de collecte');
            if (routeLatLngs.length > 0) addWaypoint(routeLatLngs[0][0], routeLatLngs[0][1], 'Départ');
            if (routeLatLngs.length > 1) addWaypoint(routeLatLngs[routeLatLngs.length - 1][0], routeLatLngs[routeLatLngs.length - 1][1], 'Destination');

            uniqueWaypoints.forEach((waypoint) => points.push([waypoint.lat, waypoint.lng]));

            const setRouteType = (label) => {
                const type = document.getElementById(`${config.id}-route-type`);
                const overlay = document.getElementById(`${config.id}-route-type-overlay`);
                if (type) type.textContent = label;
                if (overlay) overlay.textContent = label;
            };

            const showRoutingWarning = () => {
                const warning = document.getElementById(`${config.id}-routing-warning`);
                if (warning) warning.classList.remove('hidden');
            };

            const drawFallbackRoute = () => {
                if (fallbackPolyline) return;

                if (routeLatLngs.length > 1) {
                    fallbackPolyline = L.polyline(routeLatLngs, { color: '#4f46e5', weight: 5, opacity: 0.75, dashArray: '8 8' }).addTo(map).bindPopup('Trajet estimé');
                    routeLatLngs.forEach((point) => points.push(point));
                    setRouteType('Trajet estimé');
                    return;
                }

                if (uniqueWaypoints.length >= 2) {
                    const start = uniqueWaypoints[0];
                    const end = uniqueWaypoints[uniqueWaypoints.length - 1];
                    fallbackPolyline = L.polyline([[start.lat, start.lng], [end.lat, end.lng]], fallbackStyle).addTo(map).bindPopup('Trajet estimé');
                    setRouteType('Trajet estimé');
                }
            };

            if (uniqueWaypoints.length >= 2 && window.L.Routing) {
                // Draw a lightweight fallback immediately so the map stays useful if the public OSRM demo is slow or unavailable.
                drawFallbackRoute();

                const routingControl = L.Routing.control({
                    waypoints: uniqueWaypoints.map((point) => L.latLng(point.lat, point.lng)),
                    router: L.Routing.osrmv1({
                        serviceUrl: 'https://router.project-osrm.org/route/v1',
                    }),
                    show: false,
                    addWaypoints: false,
                    routeWhileDragging: false,
                    fitSelectedRoutes: true,
                    createMarker: () => null,
                    lineOptions: {
                        styles: [
                            { color: '#2563eb', weight: 7, opacity: 0.18 },
                            { color: '#4f46e5', weight: 5, opacity: 0.85 },
                        ],
                    },
                }).addTo(map);

                routingControl.on('routesfound', (event) => {
                    const route = event.routes && event.routes[0];
                    if (!route) return;

                    setRouteType('Itinéraire routier');

                    if (fallbackPolyline) {
                        map.removeLayer(fallbackPolyline);
                        fallbackPolyline = null;
                    }

                    if (route.summary) {
                        const distance = route.summary.totalDistance ? `${(route.summary.totalDistance / 1000).toFixed(1)} km` : null;
                        const duration = route.summary.totalTime ? `${Math.round(route.summary.totalTime / 60)} min` : null;
                        if (distance) document.getElementById(`${config.id}-distance`).textContent = distance;
                        if (duration) document.getElementById(`${config.id}-time`).textContent = duration;
                    }
                });

                routingControl.on('routingerror', () => {
                    showRoutingWarning();
                    drawFallbackRoute();
                });
            } else {
                drawFallbackRoute();
            }

            if (points.length) {
                map.fitBounds(points, { padding: [32, 32], maxZoom: 14 });
            } else {
                container.insertAdjacentHTML('beforeend', '<div class="pointer-events-none absolute inset-x-6 top-6 rounded-2xl bg-white/95 p-4 text-center text-sm font-bold text-slate-700 shadow-lg">Coordonnees non disponibles pour afficher la carte.</div>');
            }

            const refresh = async () => {
                if (!config.pollUrl || document.hidden) return;

                const loading = document.getElementById(`${config.id}-loading`);
                if (loading) loading.textContent = 'Actualisation en cours...';

                try {
                    const response = await fetch(config.pollUrl, { headers: { 'Accept': 'application/json' } });
                    const data = await response.json();

                    if (data.position) {
                        const nextPosition = [Number(data.position.latitude), Number(data.position.longitude)];

                        if (!livreurMarker) {
                            livreurMarker = L.marker(nextPosition).addTo(map).bindPopup('Position livreur');
                        } else {
                            livreurMarker.setLatLng(nextPosition);
                        }

                        map.panTo(nextPosition, { animate: true, duration: 0.5 });
                        document.getElementById(`${config.id}-coords`).textContent = `${data.position.latitude}, ${data.position.longitude}`;
                    }

                    document.getElementById(`${config.id}-status`).textContent = data.status || data.livraison_status || document.getElementById(`${config.id}-status`).textContent;
                    document.getElementById(`${config.id}-eta`).textContent = data.eta || '-';
                    document.getElementById(`${config.id}-time`).textContent = data.temps_restant ? `${data.temps_restant} min` : document.getElementById(`${config.id}-time`).textContent;
                    document.getElementById(`${config.id}-distance`).textContent = data.distance_restante ? `${data.distance_restante} km` : document.getElementById(`${config.id}-distance`).textContent;
                    document.getElementById(`${config.id}-risk`).textContent = `Risque: ${data.delay_risk_level || 'faible'}`;
                    if (loading) loading.textContent = 'Dernière actualisation: maintenant';
                } catch (error) {
                    if (loading) loading.textContent = 'Actualisation indisponible pour le moment';
                }
            };

            if (config.pollUrl) {
                window.smartDeliveryLeafletIntervals.push(window.setInterval(refresh, 10000));
            }
        });
    };

    window.addEventListener('pagehide', () => {
        (window.smartDeliveryLeafletIntervals || []).forEach((interval) => window.clearInterval(interval));
        window.smartDeliveryLeafletIntervals = [];
    });

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', window.smartDeliveryInitLeafletMaps);
    } else {
        window.smartDeliveryInitLeafletMaps();
    }
</script>
