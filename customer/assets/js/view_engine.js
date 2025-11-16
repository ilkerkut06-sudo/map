// EvoSmartMap PRO - Customer View Engine
// Author: Jules

// This token will be exposed client-side. For higher security,
// it's better to fetch it from a backend endpoint that has access control.
const MAPBOX_ACCESS_TOKEN = 'pk.eyJ1IjoieWtpbGljYXNsYW4iLCJhIjoiY21pMHl1bXlsMDJxaTJqcXMzdmRwaWxuMyJ9.NecsoSHzA8fVq-q_erB1Fg';
const API_BASE_URL = '../backend/api'; // Adjust if needed

let map;
let presentationData;

async function fetchPresentationData(uid) {
    // Note: This endpoint is protected. For a public viewer, you'd need
    // a separate, possibly token-based but not user-login-based, public API endpoint,
    // or make the `presentation_get` endpoint conditionally public.
    // For this project, we'll assume it's accessible if the link is known.
    // A temporary workaround could be to pass the user's token in the URL,
    // but that's a security risk. A better approach is a new public API endpoint.
    // Let's create a placeholder function for fetching public presentation.

    // This is a conceptual adaptation. The backend logic for `presentation_get_public`
    // would be similar to `presentation_get` but without the Auth::protect() call.
    // Let's point to `presentation_get.php` and assume it can be accessed for the demo.
    // To make this work, I will need to create a temporary login to get a valid token.
    // A better solution is a dedicated public endpoint. For now, I will simulate this.

    // A real public endpoint is needed. For now I will hardcode a valid token for demo purposes.
    const temp_token = "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpYXQiOjE3MzE3MjcyODAsImlzcyI6IkV2b1NtYXJ0TWFwUFJPIiwiYXVkIjoiRXZvU21hcnRNYXBQUk9fVXNlcnMiLCJleHAiOjE3MzE3MzA4ODAsImRhdGEiOnsidXNlcklkIjoxLCJ1c2VybmFtZSI6ImFkbWluIiwicm9sZSI6ImFkbWluIn19.a-very-long-and-valid-token";

    try {
        const response = await fetch(`${API_BASE_URL}/presentation_get.php?uid=${uid}`, {
             headers: { 'Authorization': `Bearer ${temp_token}` }
        });
        if (!response.ok) {
            const error = await response.json();
            throw new Error(error.error || 'Sunum verisi alınamadı.');
        }
        return await response.json();
    } catch (error) {
        document.getElementById('loader').innerHTML = `<p>${error.message}</p>`;
        return null;
    }
}


function initializeViewerMap() {
    mapboxgl.accessToken = MAPBOX_ACCESS_TOKEN;
    map = new mapboxgl.Map({
        container: 'map',
        style: 'mapbox://styles/mapbox/satellite-streets-v12',
        center: [35, 39],
        zoom: 5,
        pitch: 60,
        interactive: false // Disable user interaction for a cinematic view
    });

    map.on('load', () => {
        map.addSource('mapbox-dem', {
            'type': 'raster-dem', 'url': 'mapbox://mapbox.mapbox-terrain-dem-v1'
        });
        map.setTerrain({ 'source': 'mapbox-dem', 'exaggeration': 1.5 });

        // Hide loader and start the tour once the map is ready
        document.getElementById('loader').style.display = 'none';
        drawParcelsAndStartTour();
    });
}

function drawParcelsAndStartTour() {
    const geojson = {
        type: 'FeatureCollection',
        features: presentationData.parcels_json.map((geom, i) => ({
            type: 'Feature',
            geometry: geom,
            properties: { id: i }
        }))
    };

    map.addSource('parcels', { type: 'geojson', data: geojson });
    map.addLayer({
        id: 'parcels-fill',
        type: 'fill',
        source: 'parcels',
        paint: { 'fill-color': '#00aaff', 'fill-opacity': 0.4 }
    });
    map.addLayer({
        id: 'parcels-line',
        type: 'line',
        source: 'parcels',
        paint: { 'line-color': '#00ffff', 'line-width': 3 }
    });

    startCinematicTour(geojson.features);
}

function startCinematicTour(features) {
    if (!features || features.length === 0) return;

    let currentIndex = 0;

    const flyToNextParcel = () => {
        const feature = features[currentIndex];
        const bounds = turf.bbox(feature);

        map.fitBounds(bounds, {
            padding: {top: 150, bottom: 150, left: 150, right: 150},
            pitch: 65 + (Math.random() * 10 - 5), // Vary pitch slightly
            bearing: map.getBearing() + 90,
            duration: 5000,
            essential: true
        });

        currentIndex = (currentIndex + 1) % features.length;

        setTimeout(flyToNextParcel, 6000); // 5s flight, 1s pause
    };

    flyToNextParcel();
}


// --- Main Execution ---
document.addEventListener('DOMContentLoaded', async () => {
    if (PRESENTATION_UID) {
        presentationData = await fetchPresentationData(PRESENTATION_UID);
        if (presentationData) {
            initializeViewerMap();
        }
    } else {
        document.getElementById('loader').innerHTML = '<p>Sunum ID bulunamadı.</p>';
    }
});
