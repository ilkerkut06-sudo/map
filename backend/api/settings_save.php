<?php
// EvoSmartMap PRO - Save Settings API (Admin Only)
// Author: Jules

require_once __DIR__ . '/../libs/Utils.php';
require_once __DIR__ . '/../libs/Auth.php';
require_once __DIR__ . '/../database.php';

// Protect the endpoint and require 'admin' role.
Auth::protect(['admin']);

// Use POST for this action.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(405, ['error' => 'Method Not Allowed']);
}

// Get the JSON input data
$data = get_json_input();
if ($data === null) {
    json_response(400, ['error' => 'Invalid JSON input.']);
}

// Establish database connection
try {
    $db = get_db_connection();
} catch (Exception $e) {
    json_response(500, ['error' => 'Database connection failed.']);
}

// Prepare the update statement
try {
    // Begin a transaction
    $db->begin_transaction();

    $stmt = $db->prepare("UPDATE settings SET setting_value = ? WHERE setting_key = ?");

    foreach ($data as $key => $value) {
        // Sanitize the key just in case, though it should be controlled.
        $sanitizedKey = filter_var($key, FILTER_SANITIZE_STRING);
        // Value can be a string or path, so just trim it.
        $sanitizedValue = trim($value);

        $stmt->bind_param('ss', $sanitizedValue, $sanitizedKey);
        $stmt->execute();
    }

    $stmt->close();

    // Commit the transaction
    $db->commit();

    json_response(200, ['message' => 'Settings updated successfully.']);

} catch (mysqli_sql_exception $e) {
    // Rollback the transaction on error
    if ($db) {
        $db->rollback();
    }
    error_log('Save Settings Error: ' . $e->getMessage());
    json_response(500, ['error' => 'An error occurred while saving settings.']);
}
