<?php
// EvoSmartMap PRO - Delete Presentation API
// Author: Jules

require_once __DIR__ . '/../libs/Utils.php';
require_once __DIR__ . '/../libs/Auth.php';
require_once __DIR__ . '/../database.php';

// Protect the endpoint
$userPayload = Auth::protect();

// Use POST for this action as HTML forms don't support DELETE well.
// A REST client could use DELETE.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(405, ['error' => 'Method Not Allowed']);
}

// Get the JSON input data
$data = get_json_input();
if ($data === null || !isset($data['uid'])) {
    json_response(400, ['error' => 'Invalid JSON input or missing presentation UID.']);
}

// Sanitize the UID
$presentationUid = filter_var($data['uid'], FILTER_SANITIZE_STRING);

// Establish database connection
try {
    $db = get_db_connection();
} catch (Exception $e) {
    json_response(500, ['error' => 'Database connection failed.']);
}

// Prepare the delete statement based on user role
try {
    $userId = $userPayload->data->userId;
    $userRole = $userPayload->data->role;

    if ($userRole === 'admin') {
        // Admin can delete any presentation
        $stmt = $db->prepare("DELETE FROM presentations WHERE presentation_uid = ?");
        $stmt->bind_param('s', $presentationUid);
    } else {
        // Regular user can only delete their own presentation
        $stmt = $db->prepare("DELETE FROM presentations WHERE presentation_uid = ? AND user_id = ?");
        $stmt->bind_param('si', $presentationUid, $userId);
    }

    $stmt->execute();

    // Check if any row was actually deleted
    if ($stmt->affected_rows > 0) {
        json_response(200, ['message' => 'Presentation deleted successfully.']);
    } else {
        // This could be because the presentation doesn't exist or the user doesn't have permission.
        json_response(404, ['error' => 'Presentation not found or you do not have permission to delete it.']);
    }

    $stmt->close();

} catch (mysqli_sql_exception $e) {
    error_log('Delete Presentation Error: ' . $e->getMessage());
    json_response(500, ['error' => 'An error occurred while deleting the presentation.']);
}
