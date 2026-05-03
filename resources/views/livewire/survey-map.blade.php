<div>
    <div class="mb-4 grid grid-cols-1 md:grid-cols-3 gap-4">
        <!-- Filtros -->
        <div>
            <label class="block text-sm font-medium text-gray-700">Fecha Inicio</label>
            <input type="date" wire:model.live="dateFrom"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700">Fecha Fin</label>
            <input type="date" wire:model.live="dateTo"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700">Búsqueda</label>
            <input type="text" wire:model.live.debounce.300ms="searchTerm"
                placeholder="Buscar por código o observación"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
        </div>
    </div>

    <!-- Mapa -->
    <div wire:ignore id="map" class="w-full h-[600px] rounded-lg shadow-lg z-10"></div>

    {{-- @push('scripts') --}}
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

    <script>
        document.addEventListener('livewire:init', function() {
            let map = null;
            let markersGroup = null;


            // Función para inicializar el mapa
            function initMap() {
                if (map !== null) {
                    map.remove();
                }

                map = L.map('map').setView([-2.2066774, -79.1323799], 13);
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '© OpenStreetMap contributors'
                }).addTo(map);

                markersGroup = L.layerGroup().addTo(map);
            }

            /* function getMarkerIconUrl(status) {
                const iconUrls = {
                    'completo': '/path/to/complete_icon.png', // Ruta para el icono de "completo"
                    'rechazo': '/path/to/reject_icon.png' // Ruta para el icono de "rechazo"
                };
                return iconUrls[status] || '/path/to/default_icon.png'; // Ruta por defecto si el estado no coincide
            } */

            // Inicializar el mapa cuando el DOM esté listo
            if (document.getElementById('map')) {
                initMap();
            }

            // Función para actualizar marcadores
            function updateMarkers(markers) {
                if (!map || !markersGroup) {
                    initMap();
                }

                markersGroup.clearLayers();

                markers.forEach(marker => {
                    const popupContent = `
                        <div class="p-2">
                            <h3 class="font-bold">${marker.title}</h3>
                            <p>Estado: ${marker.info.status}</p>
                            <p>Observación: ${marker.info.observation || 'N/A'}</p>
                            <p>Fecha: ${marker.info.created_at}</p>
                        </div>
                    `;

                    L.marker([marker.lat, marker.lng])
                        .bindPopup(popupContent)
                        .addTo(markersGroup);
                });


                // Ajustar la vista si hay marcadores
                if (markers.length > 0) {
                    const bounds = L.latLngBounds(markers.map(m => [m.lat, m.lng]));
                    map.fitBounds(bounds);
                }
            }

            // Manejar la actualización de marcadores
            Livewire.on('markersUpdated', ({
                markers
            }) => {
                requestAnimationFrame(() => {
                    updateMarkers(markers);
                });
            });

            // Manejar el evento refreshMap
            Livewire.on('refreshMap', () => {
                $wire.loadMarkers();
            });

            // Manejar actualizaciones del componente
            document.addEventListener('livewire:update', function() {
                if (map && markersGroup) {
                    map.invalidateSize();
                }
            });
        });
    </script>
    {{-- @endpush --}}
</div>
{{--  /* markers.forEach(marker => {
                        const popupContent = `
            <div class="p-2">
                <h3 class="font-bold">${marker.title}</h3>
                <p>Estado: ${marker.info.status}</p>
                <p>Observación: ${marker.info.observation || 'N/A'}</p>
                <p>Fecha: ${marker.info.created_at}</p>
            </div> `;

                        // Seleccionar icono según el estado
                        const markerIcon = L.icon({
                            iconUrl: getMarkerIconUrl(marker.info
                                .status), // Selecciona la URL del icono según el estado
                            iconSize: [24, 24], // Tamaño del icono
                            iconAnchor: [12, 12], // Punto de anclaje del icono
                            popupAnchor: [0, -12] // Ajusta el anclaje del popup si es necesario
                        });

                        // Añadir el marcador al mapa
                        L.marker([marker.lat, marker.lng], {
                                icon: markerIcon
                            })
                            .bindPopup(popupContent)
                            .addTo(markersGroup);
                    }); */ --}}
{{-- <div>
    <div class="mb-4 grid grid-cols-1 md:grid-cols-3 gap-4">
        <!-- Filtros -->
        <div>
            {{ $dateFrom }}
            <label class="block text-sm font-medium text-gray-700">Fecha Inicio</label>
            <input type="date" wire:model.live="dateFrom"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
        </div>
        <div>
            {{ $dateTo }}
            <label class="block text-sm font-medium text-gray-700">Fecha Fin</label>
            <input type="date" wire:model.live="dateTo"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700">Búsqueda</label>
            <input type="text" wire:model.live.debounce.500ms="searchTerm"
                placeholder="Buscar por código o observación"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
        </div>
    </div>

    <!-- Mapa -->
    <div wire:ignore id="map" class="w-full h-[600px] rounded-lg shadow-lg"></div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

    <script>
        document.addEventListener('livewire:init', function() {
            let map;
            let markersGroup;

            // Inicializar el mapa
            function initMap() {
                map = L.map('map').setView([-2.2066774, -79.1323799], 5);
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '© OpenStreetMap contributors'
                }).addTo(map);

                // Grupo de marcadores
                markersGroup = L.layerGroup().addTo(map);
            }

            // Inicializar el mapa cuando el DOM esté listo
            initMap();

            // Escuchar actualizaciones de marcadores usando la nueva sintaxis
            Livewire.on('markersUpdated', ({
                markers
            }) => {
                markersGroup.clearLayers();

                markers.forEach(marker => {
                    const popupContent = `
                        <div class="p-2">
                            <h3 class="font-bold">${marker.title}</h3>
                            <p>Usuario: ${marker.info.user}</p>
                            <p>Estado: ${marker.info.status}</p>
                            <p>Observación: ${marker.info.observation || 'N/A'}</p>
                            <p>Fecha: ${marker.info.created_at}</p>
                        </div>
                    `;

                    L.marker([marker.lat, marker.lng])
                        .bindPopup(popupContent)
                        .addTo(markersGroup);
                });

                // Ajustar la vista si hay marcadores
                if (markers.length > 0) {
                    const bounds = L.latLngBounds(markers.map(m => [m.lat, m.lng]));
                    map.fitBounds(bounds);
                }
            });

            // Actualizar marcadores cuando se dispare el evento refreshMap
            Livewire.on('refreshMap', () => {
                $wire.loadMarkers();
            });
        });
    </script>
</div>
 --}}
