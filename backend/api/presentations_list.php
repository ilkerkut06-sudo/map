<?php
// EvoSmartMap PRO - List Presentations API
// Author: Jules

require_once __DIR__ . '/../libs/Utils.php';
require_once __DIR__ . '/../libs/Auth.php';
require_once __DIR__ . '/../database.php';

// Protect the endpoint
$userPayload = Auth::protect();

// Handle only GET requests
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    json_response(405, ['error' => 'Method Not Allowed']);
}

// Establish database connection
try {
    $db = get_db_connection();
} catch (Exception $e) {
    json_response(500, ['error' => 'Database connection failed.']);
}

// Determine query based on user role
try {
    $userId = $userPayload->data->userId;
    $userRole = $userPayload->data->role;

    if ($userRole === 'admin') {
        // Admin can see all presentations
        $stmt = $db->prepare(
            "SELECT p.presentation_uid, p.title, p.created_at, p.updated_at, u.username
             FROM presentations p
             JOIN users u ON p.user_id = u.id
             ORDER BY p.updated_at DESC"
        );
    } else {
        // Regular user can only see their own presentations
        $stmt = $db->prepare(
            "SELECT p.presentation_uid, p.title, p.created_at, p.updated_at, u.username
             FROM presentations p
             JOIN users u ON p.user_id = u.id
             WHERE p.user_id = ?
             ORDER BY p.updated_at DESC"
        );
        $stmt->bind_param('i', $userId);
    }

    $stmt->execute();
    $result = $stmt->get_result();
    $presentations = $result->fetch_all(MYSQLI_ASSOC);

    json_response(200, $presentations);

} catch (mysqli_sql_exception $e) {
    error_log('List Presentations Error: ' . $e->getMessage());
    json_response(500, ['error' => 'An error occurred while fetching the list of presentations.']);
}
