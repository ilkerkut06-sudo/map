<?php
// EvoSmartMap PRO - Delete User API (Admin Only)
// Author: Jules

require_once __DIR__ . '/../libs/Utils.php';
require_once __DIR__ . '/../libs/Auth.php';
require_once __DIR__ . '/../database.php';

// Protect the endpoint and require 'admin' role.
$adminPayload = Auth::protect(['admin']);

// Use POST for this action.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(405, ['error' => 'Method Not Allowed']);
}

// Get the JSON input data
$data = get_json_input();
if ($data === null || !isset($data['user_id'])) {
    json_response(400, ['error' => 'Invalid JSON input or missing user_id.']);
}

// Validate the user ID
$userIdToDelete = filter_var($data['user_id'], FILTER_VALIDATE_INT);
if (!$userIdToDelete) {
    json_response(400, ['error' => 'Invalid user ID format.']);
}

// An admin cannot delete themselves.
if ($userIdToDelete == $adminPayload->data->userId) {
    json_response(400, ['error' => 'Admins cannot delete their own account.']);
}

// Establish database connection
try {
    $db = get_db_connection();
} catch (Exception $e) {
    json_response(500, ['error' => 'Database connection failed.']);
}

// Delete the user
try {
    $stmt = $db->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param('i', $userIdToDelete);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        json_response(200, ['message' => 'User deleted successfully.']);
    } else {
        // This could be because the user doesn't exist.
        json_response(404, ['error' => 'User not found or could not be deleted.']);
    }

    $stmt->close();

} catch (mysqli_sql_exception $e) {
    // Check for foreign key constraint errors, e.g., if user still has presentations
    if ($e->getCode() == 1451) { // 1451 is the code for foreign key constraint violation
        json_response(409, ['error' => 'Cannot delete user. They may have existing presentations. Reassign or delete them first.']);
    } else {
        error_log('Delete User Error: ' . $e->getMessage());
        json_response(500, ['error' => 'An error occurred while deleting the user.']);
    }
}
