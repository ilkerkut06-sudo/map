// EvoSmartMap PRO - Mapbox Initialization
// Author: Jules

// Global map object
let map;

// Your provided Mapbox Access Token
const MAPBOX_ACCESS_TOKEN = 'pk.eyJ1IjoieWtpbGljYXNsYW4iLCJhIjoiY21pMHl1bXlsMDJxaTJqcXMzdmRwaWxuMyJ9.NecsoSHzA8fVq-q_erB1Fg';

function initializeMap() {
    mapboxgl.accessToken = MAPBOX_ACCESS_TOKEN;

    map = new mapboxgl.Map({
        container: 'map',
        style: 'mapbox://styles/mapbox/satellite-streets-v12', // Hybrid satellite and street style
        center: [35, 39], // Centered on Turkey
        zoom: 5,
        pitch: 45, // Initial pitch for a 3D perspective
        bearing: -17.6,
        antialias: true // Smoother rendering
    });

    map.on('style.load', () => {
        // Add 3D terrain
        map.addSource('mapbox-dem', {
            'type': 'raster-dem',
            'url': 'mapbox://mapbox.mapbox-terrain-dem-v1',
            'tileSize': 512,
            'maxzoom': 14
        });
        map.setTerrain({ 'source': 'mapbox-dem', 'exaggeration': 1.5 });

        // Add a sky layer to make the 3D feel more immersive
        map.addLayer({
            'id': 'sky',
            'type': 'sky',
            'paint': {
                'sky-type': 'atmosphere',
                'sky-atmosphere-sun': [0.0, 0.0],
                'sky-atmosphere-sun-intensity': 15
            }
        });

        // Add 3D building extrusions
        map.addLayer({
            'id': '3d-buildings',
            'source': 'composite',
            'source-layer': 'building',
            'filter': ['==', 'extrude', 'true'],
            'type': 'fill-extrusion',
            'minzoom': 15,
            'paint': {
                'fill-extrusion-color': '#aaa',
                'fill-extrusion-height': [
                    "interpolate", ["linear"], ["get", "height"],
                    0, 0,
                    20, 20,
                    50, 50,
                    100, 100
                ],
                'fill-extrusion-base': [
                    "interpolate", ["linear"], ["get", "min_height"],
                    0, 0,
                    20, 20,
                    50, 50,
                    100, 100
                ],
                'fill-extrusion-opacity': .6
            }
        });
    });

    // Add map controls
    map.addControl(new mapboxgl.NavigationControl(), 'top-right');
    map.addControl(new mapboxgl.FullscreenControl(), 'top-right');
    map.addControl(new mapboxgl.GeolocateControl({
        positionOptions: { enableHighAccuracy: true },
        trackUserLocation: true
    }), 'top-right');

    // Announce that the map is ready for other modules to use
    document.dispatchEvent(new CustomEvent('map-ready', { detail: { map } }));
}

// Initialize the map on script load
initializeMap();
