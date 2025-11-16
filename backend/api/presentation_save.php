<?php
// EvoSmartMap PRO - Save Presentation API
// Author: Jules

require_once __DIR__ . '/../libs/Utils.php';
require_once __DIR__ . '/../libs/Auth.php';
require_once __DIR__ . '/../database.php';

// Protect the endpoint
$userPayload = Auth::protect();

// Handle only POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(405, ['error' => 'Method Not Allowed']);
}

// Get the JSON input data
$data = get_json_input();
if ($data === null) {
    json_response(400, ['error' => 'Invalid JSON input.']);
}

// Validate required fields
$requiredKeys = ['title', 'parcels_json'];
$missingKeys = validate_required_keys($data, $requiredKeys);
if (!empty($missingKeys)) {
    json_response(400, ['error' => 'Missing required fields: ' . implode(', ', $missingKeys)]);
}

// Sanitize and prepare data
$title = filter_var(trim($data['title']), FILTER_SANITIZE_STRING);
$parcelsJson = json_encode($data['parcels_json']); // Re-encode to ensure valid JSON format
$cameraSettingsJson = isset($data['camera_settings_json']) ? json_encode($data['camera_settings_json']) : null;
$presentationUid = $data['presentation_uid'] ?? null;
$userId = $userPayload->data->userId;

if (empty($title)) {
    json_response(400, ['error' => 'Title cannot be empty.']);
}

// Establish database connection
try {
    $db = get_db_connection();
} catch (Exception $e) {
    json_response(500, ['error' => 'Database connection failed.']);
}

// Logic for INSERT (new presentation) or UPDATE (existing presentation)
try {
    if ($presentationUid) {
        // UPDATE existing presentation
        $stmt = $db->prepare("UPDATE presentations SET title = ?, parcels_json = ?, camera_settings_json = ? WHERE presentation_uid = ? AND user_id = ?");
        $stmt->bind_param('ssssi', $title, $parcelsJson, $cameraSettingsJson, $presentationUid, $userId);
        $stmt->execute();

        if ($stmt->affected_rows > 0) {
            json_response(200, ['message' => 'Presentation updated successfully.', 'presentation_uid' => $presentationUid]);
        } else {
            // Check if the presentation exists and belongs to the user
            $checkStmt = $db->prepare("SELECT id FROM presentations WHERE presentation_uid = ? AND user_id = ?");
            $checkStmt->bind_param('si', $presentationUid, $userId);
            $checkStmt->execute();
            $checkStmt->store_result();
            if ($checkStmt->num_rows > 0) {
                 json_response(200, ['message' => 'No changes detected in the presentation.', 'presentation_uid' => $presentationUid]);
            } else {
                 json_response(404, ['error' => 'Presentation not found or you do not have permission to edit it.']);
            }
        }
    } else {
        // INSERT new presentation
        $newPresentationUid = random_string(32);
        $stmt = $db->prepare("INSERT INTO presentations (presentation_uid, user_id, title, parcels_json, camera_settings_json) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param('sisss', $newPresentationUid, $userId, $title, $parcelsJson, $cameraSettingsJson);
        $stmt->execute();

        json_response(201, ['message' => 'Presentation saved successfully.', 'presentation_uid' => $newPresentationUid]);
    }
} catch (mysqli_sql_exception $e) {
    error_log('Presentation Save Error: ' . $e->getMessage());
    json_response(500, ['error' => 'An error occurred while saving the presentation.']);
}
