// EvoSmartMap PRO - Draw Polygon on Map
// Author: Jules

const PARCEL_SOURCE_ID = 'parcel-source';
const PARCEL_LAYER_ID = 'parcel-layer';
const PARCEL_OUTLINE_LAYER_ID = 'parcel-outline-layer';

/**
 * Removes the existing parcel polygon layers and source from the map.
 * @param {mapboxgl.Map} map - The Mapbox map instance.
 */
function clearParcelPolygon(map) {
    if (map.getLayer(PARCEL_LAYER_ID)) {
        map.removeLayer(PARCEL_LAYER_ID);
    }
    if (map.getLayer(PARCEL_OUTLINE_LAYER_ID)) {
        map.removeLayer(PARCEL_OUTLINE_LAYER_ID);
    }
    if (map.getSource(PARCEL_SOURCE_ID)) {
        map.removeSource(PARCEL_SOURCE_ID);
    }
}

/**
 * Draws a GeoJSON polygon on the map and fits the view to its bounds.
 * @param {mapboxgl.Map} map - The Mapbox map instance.
 * @param {Object} geojson - The GeoJSON FeatureCollection object.
 */
function drawParcelPolygon(map, geojson) {
    // Clear any previously drawn polygon
    clearParcelPolygon(map);

    // Add the GeoJSON source
    map.addSource(PARCEL_SOURCE_ID, {
        'type': 'geojson',
        'data': geojson
    });

    // Add a layer to display the polygon as a fill
    map.addLayer({
        'id': PARCEL_LAYER_ID,
        'type': 'fill',
        'source': PARCEL_SOURCE_ID,
        'paint': {
            'fill-color': 'rgba(255, 0, 255, 0.3)', // Semi-transparent magenta
            'fill-outline-color': 'rgba(255, 0, 255, 1)'
        }
    });

    // Add a layer for the thicker outline
    map.addLayer({
        'id': PARCEL_OUTLINE_LAYER_ID,
        'type': 'line',
        'source': PARCEL_SOURCE_ID,
        'paint': {
            'line-color': 'rgba(255, 0, 255, 1)',
            'line-width': 3
        }
    });

    // Calculate the bounding box of the feature
    const bounds = turf.bbox(geojson);

    // Fit the map to the bounding box
    map.fitBounds(bounds, {
        padding: { top: 100, bottom: 100, left: 400, right: 100 }, // Adjust padding to account for the sidebar
        pitch: 65, // Tilt the camera for a better 3D view
        duration: 2000 // Animate the transition
    });
}
