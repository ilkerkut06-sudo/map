<?php
// EvoSmartMap PRO - Make User Admin API (Admin Only)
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
$userIdToUpdate = filter_var($data['user_id'], FILTER_VALIDATE_INT);
if (!$userIdToUpdate) {
    json_response(400, ['error' => 'Invalid user ID format.']);
}

// An admin cannot change their own role via this endpoint.
if ($userIdToUpdate == $adminPayload->data->userId) {
    json_response(400, ['error' => 'Admins cannot change their own role.']);
}

// Establish database connection
try {
    $db = get_db_connection();
} catch (Exception $e) {
    json_response(500, ['error' => 'Database connection failed.']);
}

// Update the user's role to 'admin'
try {
    // First, check if the user exists and is not already an admin
    $checkStmt = $db->prepare("SELECT role FROM users WHERE id = ?");
    $checkStmt->bind_param('i', $userIdToUpdate);
    $checkStmt->execute();
    $result = $checkStmt->get_result();
    $user = $result->fetch_assoc();

    if (!$user) {
        json_response(404, ['error' => 'User not found.']);
    }
    if ($user['role'] === 'admin') {
        json_response(409, ['error' => 'User is already an admin.']);
    }

    // Proceed with the update
    $stmt = $db->prepare("UPDATE users SET role = 'admin' WHERE id = ?");
    $stmt->bind_param('i', $userIdToUpdate);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        json_response(200, ['message' => 'User role updated to admin successfully.']);
    } else {
        // This case should ideally not be reached if the user exists.
        throw new Exception("Failed to update user role, though user was found.");
    }

    $stmt->close();
    $checkStmt->close();

} catch (mysqli_sql_exception $e) {
    error_log('Make Admin Error: ' . $e->getMessage());
    json_response(500, ['error' => 'An error occurred while updating the user role.']);
}
