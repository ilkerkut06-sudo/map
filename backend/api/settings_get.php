<?php
// EvoSmartMap PRO - Get Settings API (Admin Only)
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

// Fetch all settings from the database
try {
    $query = "SELECT setting_key, setting_value FROM settings";
    $result = $db->query($query);

    if ($result) {
        $settingsRaw = $result->fetch_all(MYSQLI_ASSOC);
        // Convert the array to a more convenient key => value format
        $settings = array_column($settingsRaw, 'setting_value', 'setting_key');
        json_response(200, $settings);
    } else {
        throw new Exception("Failed to execute settings query.");
    }

} catch (mysqli_sql_exception $e) {
    error_log('Get Settings Error: ' . $e->getMessage());
    json_response(500, ['error' => 'An error occurred while fetching settings.']);
}
