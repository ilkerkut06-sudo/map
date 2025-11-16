<?php
// EvoSmartMap PRO - List Users API (Admin Only)
// Author: Jules

require_once __DIR__ . '/../libs/Utils.php';
require_once __DIR__ . '/../libs/Auth.php';
require_once __DIR__ . '/../database.php';

// Protect the endpoint and require 'admin' role.
Auth::protect(['admin']);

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

// Fetch all users from the database, excluding sensitive information
try {
    $query = "SELECT id, username, email, role, created_at FROM users ORDER BY id ASC";
    $result = $db->query($query);

    if ($result) {
        $users = $result->fetch_all(MYSQLI_ASSOC);
        json_response(200, $users);
    } else {
        throw new Exception("Failed to execute user list query.");
    }

} catch (mysqli_sql_exception $e) {
    error_log('List Users Error: ' . $e->getMessage());
    json_response(500, ['error' => 'An error occurred while fetching the user list.']);
}
