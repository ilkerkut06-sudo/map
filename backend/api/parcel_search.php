<?php
// EvoSmartMap PRO - Parcel Search API
// Author: Jules

require_once __DIR__ . '/../libs/Utils.php';
require_once __DIR__ . '/../libs/Auth.php';
require_once __DIR__ . '/../libs/TKGM.php';

// Protect the endpoint: only authenticated users can access.
Auth::protect();

// Handle only GET requests
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    json_response(405, ['error' => 'Method Not Allowed']);
}

// Get and validate required query parameters
$ilId = filter_input(INPUT_GET, 'ilId', FILTER_VALIDATE_INT);
$ilceId = filter_input(INPUT_GET, 'ilceId', FILTER_VALIDATE_INT);
$mahalleId = filter_input(INPUT_GET, 'mahalleId', FILTER_VALIDATE_INT);
$ada = filter_input(INPUT_GET, 'ada', FILTER_SANITIZE_STRING);
$parsel = filter_input(INPUT_GET, 'parsel', FILTER_SANITIZE_STRING);

if (!$ilId || !$ilceId || !$mahalleId || !$ada || !$parsel) {
    json_response(400, ['error' => 'Missing or invalid required parameters: ilId, ilceId, mahalleId, ada, parsel.']);
}

// Call the TKGM library to fetch parcel data
try {
    $result = TKGM::getParcelGeometry($ilId, $ilceId, $mahalleId, $ada, $parsel);

    if ($result === null) {
        throw new Exception('Failed to communicate with TKGM WFS service.');
    }

    if ($result['status'] === 'not_found') {
        json_response(404, ['error' => "Parcel not found for the given criteria."]);
    }

    if ($result['status'] === 'success' && !empty($result['geojson'])) {
        json_response(200, $result['geojson']);
    } else {
         throw new Exception('Invalid data structure received from TKGM service.');
    }

} catch (Exception $e) {
    error_log('Parcel Search API Error: ' . $e->getMessage());
    json_response(500, ['error' => 'An internal error occurred while fetching parcel data.']);
}
