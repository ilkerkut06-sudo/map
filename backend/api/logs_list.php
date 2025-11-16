<?php
// EvoSmartMap PRO - List Logs API (Admin Only)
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

// Optional pagination parameters
$page = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT, ['options' => ['default' => 1, 'min_range' => 1]]);
$limit = filter_input(INPUT_GET, 'limit', FILTER_VALIDATE_INT, ['options' => ['default' => 50, 'min_range' => 10, 'max_range' => 200]]);
$offset = ($page - 1) * $limit;

// Establish database connection
try {
    $db = get_db_connection();
} catch (Exception $e) {
    json_response(500, ['error' => 'Database connection failed.']);
}

// Fetch logs from the database with pagination
try {
    // Get total count for pagination headers/info
    $totalResult = $db->query("SELECT COUNT(*) as total FROM logs");
    $totalLogs = $totalResult->fetch_assoc()['total'];

    // Fetch the paginated logs, joining with users table to get username
    $stmt = $db->prepare(
        "SELECT l.id, l.user_id, u.username, l.level, l.message, l.context_json, l.ip_address, l.created_at
         FROM logs l
         LEFT JOIN users u ON l.user_id = u.id
         ORDER BY l.created_at DESC
         LIMIT ? OFFSET ?"
    );
    $stmt->bind_param('ii', $limit, $offset);
    $stmt->execute();
    $result = $stmt->get_result();
    $logs = $result->fetch_all(MYSQLI_ASSOC);

    json_response(200, [
        'pagination' => [
            'total_records' => (int)$totalLogs,
            'current_page' => $page,
            'per_page' => $limit,
            'total_pages' => ceil($totalLogs / $limit)
        ],
        'logs' => $logs
    ]);

} catch (mysqli_sql_exception $e) {
    error_log('List Logs Error: ' . $e->getMessage());
    json_response(500, ['error' => 'An error occurred while fetching the logs.']);
}
