<?php
// EvoSmartMap PRO - User Registration API
// Author: Jules

require_once __DIR__ . '/../libs/Utils.php';
require_once __DIR__ . '/../database.php';

// Set headers for JSON response
header('Content-Type: application/json');

// Handle only POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(405, ['error' => 'Method Not Allowed']);
}

// Get the JSON input data from the request body
$data = get_json_input();

// Check if data is valid JSON
if ($data === null) {
    json_response(400, ['error' => 'Invalid JSON input.']);
}

// Validate required fields
$requiredKeys = ['username', 'email', 'password'];
$missingKeys = validate_required_keys($data, $requiredKeys);

if (!empty($missingKeys)) {
    json_response(400, ['error' => 'Missing required fields: ' . implode(', ', $missingKeys)]);
}

// Sanitize and validate input data
$username = filter_var(trim($data['username']), FILTER_SANITIZE_STRING);
$email = filter_var(trim($data['email']), FILTER_VALIDATE_EMAIL);
$password = $data['password'];

if (strlen($username) < 3 || strlen($username) > 50) {
    json_response(400, ['error' => 'Username must be between 3 and 50 characters.']);
}

if (!$email) {
    json_response(400, ['error' => 'Invalid email address provided.']);
}

if (strlen($password) < 8) {
    json_response(400, ['error' => 'Password must be at least 8 characters long.']);
}

// Hash the password securely
$password_hash = password_hash($password, PASSWORD_ARGON2ID);

// Establish database connection
try {
    $db = get_db_connection();
} catch (Exception $e) {
    json_response(500, ['error' => 'Database connection failed.']);
}

// Check if username or email already exists
try {
    $stmt = $db->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
    $stmt->bind_param('ss', $username, $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        json_response(409, ['error' => 'Username or email already exists.']);
    }
    $stmt->close();
} catch (mysqli_sql_exception $e) {
    error_log('Register Check Error: ' . $e->getMessage());
    json_response(500, ['error' => 'An error occurred while checking for existing user.']);
}


// Insert the new user into the database
try {
    $stmt = $db->prepare("INSERT INTO users (username, email, password_hash) VALUES (?, ?, ?)");
    $stmt->bind_param('sss', $username, $email, $password_hash);

    if ($stmt->execute()) {
        json_response(201, ['message' => 'User registered successfully.']);
    } else {
        throw new Exception("Failed to execute statement.");
    }

    $stmt->close();

} catch (Exception $e) {
    error_log('Register Insert Error: ' . $e->getMessage());
    json_response(500, ['error' => 'An error occurred during registration. Please try again.']);
}
