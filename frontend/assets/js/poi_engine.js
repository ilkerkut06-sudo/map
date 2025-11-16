// EvoSmartMap PRO - POI Engine
// Author: Jules

let poiMarkers = []; // Keep track of markers to remove them later

/**
 * Removes all existing POI markers from the map.
 */
function clearPOIMarkers() {
    poiMarkers.forEach(marker => marker.remove());
    poiMarkers = [];
}

/**
 * Creates a custom HTML marker with a neon effect.
 * @param {string} type - The type of POI (e.g., 'school', 'hospital').
 * @returns {HTMLElement} The marker element.
 */
function createNeonMarkerElement(type) {
    const el = document.createElement('div');
    el.className = 'poi-marker';

    // Simple icon mapping
    let icon;
    switch (type) {
        case 'school': icon = '🎓'; break;
        case 'hospital': icon = '🏥'; break;

        case 'market': icon = '🛒'; break;
        case 'mosque': icon = '🕌'; break;
        case 'bus_stop': icon = '🚌'; break;
        default: icon = '📍';
    }
    el.textContent = icon;

    // Add dynamic styles for the neon effect
    el.style.textShadow = `0 0 7px #fff, 0 0 10px #fff, 0 0 21px #fff, 0 0 42px var(--glow-color), 0 0 82px var(--glow-color)`;

    return el;
}

/**
 * Fetches POIs, displays them on the map, and lists them in the sidebar.
 * @param {Object} parcelFeature - The GeoJSON feature of the parcel to analyze.
 */
async function analyzeAndShowPOIs(parcelFeature) {
    clearPOIMarkers();
    const poiResultsDiv = document.getElementById('poi-results');
    const poiPanel = document.getElementById('poi-panel');
    poiResultsDiv.innerHTML = '<p>Analiz ediliyor...</p>';
    poiPanel.classList.remove('hidden');

    try {
        // Get the center of the parcel to use as the search origin
        const center = turf.centerOfMass(parcelFeature);
        const [lon, lat] = center.geometry.coordinates;

        const pois = await apiClient.getPOIs(lat, lon, 1500); // Search within a 1.5km radius

        poiResultsDiv.innerHTML = ''; // Clear loading message

        let hasResults = false;
        const resultsList = document.createElement('ul');

        for (const type in pois) {
            if (pois[type].length > 0) {
                hasResults = true;
                const categoryItem = document.createElement('li');
                categoryItem.innerHTML = `<strong>${type.charAt(0).toUpperCase() + type.slice(1)}:</strong>`;
                const subList = document.createElement('ul');

                pois[type].forEach(poi => {
                    // Add marker to map
                    const markerEl = createNeonMarkerElement(type);
                    const marker = new mapboxgl.Marker(markerEl)
                        .setLngLat([poi.lon, poi.lat])
                        .setPopup(new mapboxgl.Popup().setText(poi.tags.name || 'İsimsiz'))
                        .addTo(map);
                    poiMarkers.push(marker);

                    // Add item to the results list
                    const poiItem = document.createElement('li');
                    poiItem.textContent = poi.tags.name || `[${type}]`;
                    subList.appendChild(poiItem);
                });

                categoryItem.appendChild(subList);
                resultsList.appendChild(categoryItem);
            }
        }

        if (!hasResults) {
            poiResultsDiv.innerHTML = '<p>Yakın çevrede belirtilen kriterlere uygun yer bulunamadı.</p>';
        } else {
            poiResultsDiv.appendChild(resultsList);
        }

    } catch (error) {
        console.error('POI Analysis Error:', error);
        poiResultsDiv.innerHTML = `<p class="error-message">POI verileri alınırken bir hata oluştu.</p>`;
    }
}
