<div class="trip-map-container">
    <div id="trip-map-{{ $trip->id }}" class="trip-map" style="height: 400px; width: 100%;"></div>
    
    <div class="trip-map-info mt-4">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-white rounded-lg shadow p-4">
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Trip Details</h3>
                <div class="space-y-2">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Distance:</span>
                        <span class="font-medium">{{ number_format($trip->getDistanceInKm(), 2) }} km</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Estimated Duration:</span>
                        <span class="font-medium">{{ $trip->getEstimatedDuration() }} min</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Status:</span>
                        <span class="font-medium">{{ $trip->status->label() }}</span>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow p-4">
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Pickup Location</h3>
                <div class="space-y-2">
                    <div class="text-sm text-gray-600">{{ $trip->pickup_location }}</div>
                    @if($trip->hasPickupCoordinates())
                        <div class="text-xs text-gray-500">
                            {{ $trip->pickup_coordinates['latitude'] }}, {{ $trip->pickup_coordinates['longitude'] }}
                        </div>
                    @endif
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow p-4">
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Dropoff Location</h3>
                <div class="space-y-2">
                    <div class="text-sm text-gray-600">{{ $trip->dropoff_location }}</div>
                    @if($trip->hasDropoffCoordinates())
                        <div class="text-xs text-gray-500">
                            {{ $trip->dropoff_coordinates['latitude'] }}, {{ $trip->dropoff_coordinates['longitude'] }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const mapData = @json($trip->getMapMarkers());
    const bounds = @json($trip->getMapBounds());
    
    // Initialize Google Maps
    const map = new google.maps.Map(document.getElementById('trip-map-{{ $trip->id }}'), {
        zoom: 12,
        center: bounds ? {
            lat: (bounds.north + bounds.south) / 2,
            lng: (bounds.east + bounds.west) / 2
        } : { lat: 40.7128, lng: -74.0060 }, // Default to NYC
        mapTypeId: google.maps.MapTypeId.ROADMAP,
        styles: [
            {
                featureType: 'poi',
                elementType: 'labels',
                stylers: [{ visibility: 'off' }]
            }
        ]
    });

    // Add markers
    mapData.forEach(markerData => {
        const marker = new google.maps.Marker({
            position: {
                lat: markerData.position.latitude,
                lng: markerData.position.longitude
            },
            map: map,
            title: markerData.title,
            icon: {
                url: getMarkerIcon(markerData.icon),
                scaledSize: new google.maps.Size(32, 32)
            }
        });

        // Add info window
        const infoWindow = new google.maps.InfoWindow({
            content: `<div class="p-2"><strong>${markerData.title}</strong></div>`
        });

        marker.addListener('click', () => {
            infoWindow.open(map, marker);
        });
    });

    // Fit bounds if available
    if (bounds) {
        const googleBounds = new google.maps.LatLngBounds(
            { lat: bounds.south, lng: bounds.west },
            { lat: bounds.north, lng: bounds.east }
        );
        map.fitBounds(googleBounds);
    }

    // Draw route polyline if available
    @if($trip->hasRoutePolyline())
        const routePolyline = new google.maps.Polyline({
            path: @json($trip->route_polyline),
            geodesic: true,
            strokeColor: '#3B82F6',
            strokeOpacity: 1.0,
            strokeWeight: 3
        });
        routePolyline.setMap(map);
    @endif
});

function getMarkerIcon(type) {
    const icons = {
        pickup: 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjQiIGhlaWdodD0iMjQiIHZpZXdCb3g9IjAgMCAyNCAyNCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHBhdGggZD0iTTEyIDJMMTMuMDkgOC4yNkwyMCA5TDEzLjA5IDkuNzRMMTIgMTZMMTAuOTEgOS43NEw0IDlMMTAuOTEgOC4yNkwxMiAyWiIgZmlsbD0iIzEwQjk4MSIvPgo8L3N2Zz4K',
        dropoff: 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjQiIGhlaWdodD0iMjQiIHZpZXdCb3g9IjAgMCAyNCAyNCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHBhdGggZD0iTTEyIDJMMTMuMDkgOC4yNkwyMCA5TDEzLjA5IDkuNzRMMTIgMTZMMTAuOTEgOS43NEw0IDlMMTAuOTEgOC4yNkwxMiAyWiIgZmlsbD0iI0VGNEE0NCIvPgo8L3N2Zz4K',
        current: 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjQiIGhlaWdodD0iMjQiIHZpZXdCb3g9IjAgMCAyNCAyNCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPGNpcmNsZSBjeD0iMTIiIGN5PSIxMiIgcj0iMTAiIGZpbGw9IiMzQjgyRjYiLz4KPC9zdmc+Cg=='
    };
    return icons[type] || icons.current;
}
</script>

<style>
.trip-map-container {
    @apply bg-gray-50 rounded-lg p-4;
}

.trip-map {
    @apply rounded-lg shadow-lg;
}

.trip-map-info {
    @apply mt-4;
}
</style> 