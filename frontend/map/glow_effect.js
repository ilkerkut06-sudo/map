// EvoSmartMap PRO - Neon Glow Effect for Polygons
// Author: Jules

const GLOW_LAYER_ID_1 = 'parcel-glow-layer-1'; // Wider, more transparent glow
const GLOW_LAYER_ID_2 = 'parcel-glow-layer-2'; // Tighter, more opaque glow

/**
 * Removes the glow effect layers from the map.
 * @param {mapboxgl.Map} map - The Mapbox map instance.
 */
function clearGlowEffect(map) {
    if (map.getLayer(GLOW_LAYER_ID_1)) {
        map.removeLayer(GLOW_LAYER_ID_1);
    }
    if (map.getLayer(GLOW_LAYER_ID_2)) {
        map.removeLayer(GLOW_LAYER_ID_2);
    }
    // The source is removed by clearParcelPolygon, so no need to remove it here.
}

/**
 * Adds a neon glow effect to the parcel polygon.
 * This should be called *after* the main polygon is drawn.
 * @param {mapboxgl.Map} map - The Mapbox map instance.
 * @param {string} sourceId - The ID of the GeoJSON source for the parcel.
 */
function addGlowEffect(map, sourceId) {
    // Clear any existing glow effect
    clearGlowEffect(map);

    // Add a wider, more transparent layer for the outer glow
    map.addLayer({
        'id': GLOW_LAYER_ID_1,
        'type': 'line',
        'source': sourceId,
        'paint': {
            'line-color': 'var(--glow-color)',
            'line-width': 15,
            'line-opacity': 0.2,
            'line-blur': 20 // This creates the soft glow effect
        }
    }, PARCEL_LAYER_ID); // Insert before the main parcel layer

    // Add a tighter, more solid layer for the inner glow
    map.addLayer({
        'id': GLOW_LAYER_ID_2,
        'type': 'line',
        'source': sourceId,
        'paint': {
            'line-color': 'var(--glow-color)',
            'line-width': 5,
            'line-opacity': 0.5,
            'line-blur': 5
        }
    }, PARCEL_LAYER_ID);
}
