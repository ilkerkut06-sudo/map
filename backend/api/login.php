<?php
// EvoSmartMap PRO - User Login API
// Author: Jules

require_once __DIR__ . '/../libs/Utils.php';
require_once __DIR__ . '/../libs/Auth.php';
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
$requiredKeys = ['email', 'password'];
$missingKeys = validate_required_keys($data, $requiredKeys);

if (!empty($missingKeys)) {
    json_response(400, ['error' => 'Missing required fields: ' . implode(', ', $missingKeys)]);
}

// Sanitize and validate input data
$email = filter_var(trim($data['email']), FILTER_VALIDATE_EMAIL);
$password = $data['password'];

if (!$email) {
    json_response(400, ['error' => 'Invalid email format.']);
}

// Establish database connection
try {
    $db = get_db_connection();
} catch (Exception $e) {
    json_response(500, ['error' => 'Database connection failed.']);
}

// Fetch user from the database
try {
    $stmt = $db->prepare("SELECT id, username, password_hash, role FROM users WHERE email = ?");
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();

    if (!$user) {
        json_response(401, ['error' => 'Invalid credentials.']);
    }

    // Verify the password
    if (password_verify($password, $user['password_hash'])) {
        // Password is correct, generate JWT
        $token = Auth::generateToken($user['id'], $user['username'], $user['role']);

        json_response(200, [
            'message' => 'Login successful.',
            'token' => $token,
            'user' => [
                'id' => $user['id'],
                'username' => $user['username'],
                'role' => $user['role']
            ]
        ]);
    } else {
        // Invalid password
        json_response(401, ['error' => 'Invalid credentials.']);
    }

} catch (mysqli_sql_exception $e) {
    error_log('Login Error: ' . $e->getMessage());
    json_response(500, ['error' => 'An error occurred during login. Please try again.']);
}
