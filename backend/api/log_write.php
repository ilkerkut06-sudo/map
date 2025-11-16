<?php
// EvoSmartMap PRO - Write Log API
// Author: Jules

require_once __DIR__ . '/../libs/Utils.php';
require_once __DIR__ . '/../libs/Auth.php';
require_once __DIR__ . '/../database.php';

// Protect the endpoint. Any authenticated user can write a log entry.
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
$requiredKeys = ['level', 'message'];
$missingKeys = validate_required_keys($data, $requiredKeys);
if (!empty($missingKeys)) {
    json_response(400, ['error' => 'Missing required fields: ' . implode(', ', $missingKeys)]);
}

// Sanitize and validate data
$level = strtoupper(filter_var(trim($data['level']), FILTER_SANITIZE_STRING));
$message = trim($data['message']);
$contextJson = isset($data['context_json']) ? json_encode($data['context_json']) : null;
$userId = $userPayload->data->userId;

// Validate log level
$allowedLevels = ['INFO', 'WARN', 'ERROR', 'FATAL', 'DEBUG'];
if (!in_array($level, $allowedLevels)) {
    json_response(400, ['error' => 'Invalid log level specified.']);
}

if (empty($message)) {
    json_response(400, ['error' => 'Log message cannot be empty.']);
}

// Get user's IP address
$ipAddress = $_SERVER['REMOTE_ADDR'] ?? null;

// Establish database connection
try {
    $db = get_db_connection();
} catch (Exception $e) {
    json_response(500, ['error' => 'Database connection failed.']);
}

// Insert the new log entry
try {
    $stmt = $db->prepare(
        "INSERT INTO logs (user_id, level, message, context_json, ip_address) VALUES (?, ?, ?, ?, ?)"
    );
    $stmt->bind_param('issss', $userId, $level, $message, $contextJson, $ipAddress);

    if ($stmt->execute()) {
        json_response(201, ['message' => 'Log entry created successfully.']);
    } else {
        throw new Exception("Failed to execute log insert statement.");
    }

    $stmt->close();

} catch (mysqli_sql_exception $e) {
    error_log('Write Log Error: ' . $e->getMessage());
    // Do not send a JSON response here, as it could create a loop if the error handler also tries to log.
    http_response_code(500);
    exit(); // Exit silently from the client's perspective.
}
