<?php
// EvoSmartMap PRO - OSM Overpass API Library for POIs
// Author: Jules

// Prevent direct script access
if (basename(__FILE__) == basename($_SERVER['SCRIPT_FILENAME'])) {
    http_response_code(403);
    die("Forbidden");
}

class POI {

    // Overpass API endpoint
    private const OVERPASS_API_URL = 'https://overpass-api.de/api/interpreter';

    /**
     * Queries the Overpass API to find the nearest Points of Interest (POIs)
     * around a given latitude and longitude within a specified radius.
     *
     * @param float $lat The latitude of the center point.
     * @param float $lon The longitude of the center point.
     * @param int $radius The search radius in meters.
     * @param array $poiTypes An associative array where keys are POI categories (e.g., 'school')
     *                        and values are Overpass query tags (e.g., '"amenity"="school"').
     *
     * @return array An associative array containing the found POIs, grouped by type.
     */
    public static function findNearest($lat, $lon, $radius, $poiTypes) {
        if (empty($poiTypes)) {
            return [];
        }

        // Build the Overpass QL query
        $queryParts = [];
        foreach ($poiTypes as $key => $tags) {
            $queryParts[] = "node[{$tags}](around:{$radius},{$lat},{$lon});";
            $queryParts[] = "way[{$tags}](around:{$radius},{$lat},{$lon});";
            $queryParts[] = "relation[{$tags}](around:{$radius},{$lat},{$lon});";
        }

        $overpassQuery = "[out:json][timeout:25];
        (
          " . implode("\n  ", $queryParts) . "
        );
        out center;";

        // Initialize cURL session
        $ch = curl_init();

        // Set cURL options
        curl_setopt($ch, CURLOPT_URL, self::OVERPASS_API_URL);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query(['data' => $overpassQuery]));
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/x-www-form-urlencoded',
            'User-Agent: EvoSmartMapPRO/1.0'
        ]);
        curl_setopt($ch, CURLOPT_FAILONERROR, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 2);

        // Execute the request
        $response = curl_exec($ch);

        // Check for cURL errors
        if (curl_errno($ch)) {
            error_log("Overpass API cURL Error: " . curl_error($ch));
            curl_close($ch);
            return ['error' => 'cURL Error: ' . curl_error($ch)];
        }

        curl_close($ch);

        // Decode the JSON response
        $data = json_decode($response, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            error_log("Overpass API JSON Decode Error.");
            return ['error' => 'Failed to decode Overpass API response.'];
        }

        // Process the elements to group them by type
        return self::processOverpassElements($data['elements'], $poiTypes);
    }

    /**
     * Processes the raw elements from the Overpass API response.
     *
     * @param array $elements The 'elements' array from the API response.
     * @param array $poiTypes The original POI type definitions.
     *
     * @return array The processed and grouped POIs.
     */
    private static function processOverpassElements($elements, $poiTypes) {
        $results = [];
        foreach ($poiTypes as $typeKey => $tags) {
            $results[$typeKey] = [];
        }

        foreach ($elements as $element) {
            $lat = $element['lat'] ?? $element['center']['lat'] ?? null;
            $lon = $element['lon'] ?? $element['center']['lon'] ?? null;

            if ($lat === null || $lon === null) {
                continue;
            }

            $poiData = [
                'id' => $element['id'],
                'type' => $element['type'],
                'lat' => $lat,
                'lon' => $lon,
                'tags' => $element['tags'] ?? []
            ];

            foreach ($poiTypes as $typeKey => $tagString) {
                // This is a simplified check. A more robust solution might parse the tagString.
                $mainTag = explode('=', $tagString)[0]; // e.g., "amenity"
                if (isset($element['tags'][trim($mainTag, '"')])) {
                    $results[$typeKey][] = $poiData;
                    break;
                }
            }
        }
        return $results;
    }
}
