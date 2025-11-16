<?php
// EvoSmartMap PRO - TKGM WFS Service Library
// Author: Jules

// Prevent direct script access
if (basename(__FILE__) == basename($_SERVER['SCRIPT_FILENAME'])) {
    http_response_code(403);
    die("Forbidden");
}

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/Utils.php';

class TKGM {

    /**
     * Fetches parcel geometry and attributes from the TKGM WFS service.
     *
     * @param int $ilId City ID (e.g., 6 for Ankara).
     * @param int $ilceId District ID.
     * @param int $mahalleId Neighborhood ID.
     * @param string $ada Island/Block number.
     * @param string $parsel Parcel number.
     *
     * @return array|null An associative array containing the GeoJSON feature collection
     *                    and other metadata, or null on failure.
     */
    public static function getParcelGeometry($ilId, $ilceId, $mahalleId, $ada, $parsel) {
        // Construct the CQL filter for the WFS request
        $cqlFilter = "ilId = {$ilId} AND ilceId = {$ilceId} AND mahalleId = {$mahalleId} AND adaNo = '{$ada}' AND parselNo = '{$parsel}'";

        // Construct the full WFS GetFeature URL
        $queryParams = [
            'service' => 'WFS',
            'version' => '1.1.0',
            'request' => 'GetFeature',
            'typeName' => 'tkgm:parsel', // Layer name for parcels
            'outputFormat' => 'application/json', // Request GeoJSON output
            'srsName' => 'EPSG:4326', // WGS 84 coordinate system
            'CQL_FILTER' => $cqlFilter
        ];

        $wfsUrl = TKGM_WFS_URL . '?' . http_build_query($queryParams);

        // Initialize cURL session
        $ch = curl_init();

        // Set cURL options
        curl_setopt($ch, CURLOPT_URL, $wfsUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30); // 30-second timeout
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Accept: application/json',
            'User-Agent: EvoSmartMapPRO/1.0'
        ]);
        curl_setopt($ch, CURLOPT_FAILONERROR, true); // Fail on HTTP errors >= 400
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true); // Enforce SSL verification
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 2);

        // Execute the request
        $response = curl_exec($ch);

        // Check for cURL errors
        if (curl_errno($ch)) {
            error_log("TKGM WFS cURL Error: " . curl_error($ch));
            curl_close($ch);
            return null;
        }

        // Get HTTP status code
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode !== 200) {
            error_log("TKGM WFS HTTP Error: Status code " . $httpCode . " | Response: " . $response);
            return null;
        }

        // Decode the JSON response
        $geoJsonData = json_decode($response, true);

        if (json_last_error() !== JSON_ERROR_NONE || !isset($geoJsonData['type']) || $geoJsonData['type'] !== 'FeatureCollection') {
            error_log("TKGM WFS JSON Decode Error or invalid GeoJSON structure.");
            return null;
        }

        // Check if any features were returned
        if (empty($geoJsonData['features'])) {
            return ['status' => 'not_found', 'geojson' => null];
        }

        // Successfully retrieved parcel data
        return ['status' => 'success', 'geojson' => $geoJsonData];
    }
}
