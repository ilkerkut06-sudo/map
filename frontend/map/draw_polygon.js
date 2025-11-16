// EvoSmartMap PRO - Draw Polygon on Map (Updated Padding)
// Author: Jules

const PARCEL_SOURCE_ID = 'parcel-source';
const PARCEL_LAYER_ID = 'parcel-layer';
const PARCEL_OUTLINE_LAYER_ID = 'parcel-outline-layer';

/**
 * Removes the existing parcel polygon layers and source from the map.
 * @param {mapboxgl.Map} map - The Mapbox map instance.
 */
function clearParcelPolygon(map) {
    // Clear glow effect first as it depends on the parcel source
    if (typeof clearGlowEffect === 'function') {
        clearGlowEffect(map);
    }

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
            'fill-color': 'rgba(0, 123, 255, 0.3)', // Updated color to match theme
            'fill-outline-color': 'rgba(0, 123, 255, 1)'
        }
    });

    // Add a layer for the thicker outline
    map.addLayer({
        'id': PARCEL_OUTLINE_LAYER_ID,
        'type': 'line',
        'source': PARCEL_SOURCE_ID,
        'paint': {
            'line-color': 'rgba(0, 123, 255, 1)',
            'line-width': 2
        }
    });

    // Calculate the bounding box of the feature
    const bounds = turf.bbox(geojson);

    // Fit the map to the bounding box with updated padding
    map.fitBounds(bounds, {
        // More padding at the top to avoid the floating panel, less on the left
        padding: { top: 250, bottom: 100, left: 100, right: 100 },
        pitch: 65,
        duration: 2000
    });
}
