<?php
// EvoSmartMap PRO - POI (Points of Interest) Search API
// Author: Jules

require_once __DIR__ . '/../libs/Utils.php';
require_once __DIR__ . '/../libs/Auth.php';
require_once __DIR__ . '/../libs/POI.php';

// Protect the endpoint: only authenticated users can access.
Auth::protect();

// Handle only GET requests
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    json_response(405, ['error' => 'Method Not Allowed']);
}

// Get and validate required query parameters
$lat = filter_input(INPUT_GET, 'lat', FILTER_VALIDATE_FLOAT);
$lon = filter_input(INPUT_GET, 'lon', FILTER_VALIDATE_FLOAT);
$radius = filter_input(INPUT_GET, 'radius', FILTER_VALIDATE_INT, ['options' => ['default' => 1000, 'min_range' => 50, 'max_range' => 5000]]);

if ($lat === false || $lon === false) {
    json_response(400, ['error' => 'Missing or invalid required parameters: lat, lon.']);
}

// Define the POI types to search for. This can be extended or moved to a config file.
$poiTypes = [
    'school' => '"amenity"="school"',
    'hospital' => '"amenity"="hospital"',
    'market' => '"shop"="supermarket"',
    'mosque' => '"amenity"="place_of_worship" AND "religion"="muslim"',
    'bus_stop' => '"highway"="bus_stop"'
];

// Call the POI library to fetch nearby points of interest
try {
    $results = POI::findNearest($lat, $lon, $radius, $poiTypes);

    if (isset($results['error'])) {
        throw new Exception($results['error']);
    }

    json_response(200, $results);

} catch (Exception $e) {
    error_log('POI Search API Error: ' . $e->getMessage());
    json_response(500, ['error' => 'An internal error occurred while fetching POI data.']);
}
