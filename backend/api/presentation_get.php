<?php
// EvoSmartMap PRO - Get Single Presentation API
// Author: Jules

require_once __DIR__ . '/../libs/Utils.php';
require_once __DIR__ . '/../libs/Auth.php';
require_once __DIR__ . '/../database.php';

// Allow access for both authenticated users (for their own presentations)
// and admins (for any presentation). A public flag could also be used.
$userPayload = Auth::protect();

// Handle only GET requests
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    json_response(405, ['error' => 'Method Not Allowed']);
}

// Get and validate the presentation UID from the query string
$presentationUid = filter_input(INPUT_GET, 'uid', FILTER_SANITIZE_STRING);

if (!$presentationUid) {
    json_response(400, ['error' => 'Missing required parameter: uid.']);
}

// Establish database connection
try {
    $db = get_db_connection();
} catch (Exception $e) {
    json_response(500, ['error' => 'Database connection failed.']);
}

// Fetch the presentation from the database
try {
    $stmt = $db->prepare(
        "SELECT p.presentation_uid, p.user_id, p.title, p.parcels_json, p.camera_settings_json, p.created_at, p.updated_at, u.username
         FROM presentations p
         JOIN users u ON p.user_id = u.id
         WHERE p.presentation_uid = ?"
    );
    $stmt->bind_param('s', $presentationUid);
    $stmt->execute();
    $result = $stmt->get_result();
    $presentation = $result->fetch_assoc();

    if (!$presentation) {
        json_response(404, ['error' => 'Presentation not found.']);
    }

    // Security Check: Ensure the user is either the owner or an admin
    $isOwner = ($presentation['user_id'] == $userPayload->data->userId);
    $isAdmin = ($userPayload->data->role === 'admin');

    if (!$isOwner && !$isAdmin) {
        json_response(403, ['error' => 'Forbidden: You do not have permission to view this presentation.']);
    }

    // Decode JSON strings before sending the response
    $presentation['parcels_json'] = json_decode($presentation['parcels_json'], true);
    $presentation['camera_settings_json'] = json_decode($presentation['camera_settings_json'], true);

    json_response(200, $presentation);

} catch (mysqli_sql_exception $e) {
    error_log('Get Presentation Error: ' ' . $e->getMessage());
    json_response(500, ['error' => 'An error occurred while fetching the presentation.']);
}
