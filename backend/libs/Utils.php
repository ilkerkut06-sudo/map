<?php
// EvoSmartMap PRO - Utility Functions Library
// Author: Jules

// Prevent direct script access
if (basename(__FILE__) == basename($_SERVER['SCRIPT_FILENAME'])) {
    http_response_code(403);
    die("Forbidden");
}

/**
 * Sends a JSON response with a specified HTTP status code.
 *
 * @param int $statusCode The HTTP status code (e.g., 200, 404, 500).
 * @param array $data The data to be encoded in JSON format.
 */
function json_response($statusCode, $data) {
    header_remove('Set-Cookie'); // Remove any existing cookies
    header('Content-Type: application/json; charset=utf-8');
    http_response_code($statusCode);
    echo json_encode($data);
    exit();
}

/**
 * Retrieves a value from the $_GET superglobal with optional sanitization.
 *
 * @param string $key The key to look for in the $_GET array.
 * @param mixed $default The default value to return if the key is not found.
 * @param int $filter The sanitization filter to apply (e.g., FILTER_SANITIZE_STRING).
 * @return mixed The sanitized value or the default value.
 */
function get_param($key, $default = null, $filter = FILTER_DEFAULT) {
    $value = $_GET[$key] ?? $default;
    if ($value !== $default && is_scalar($value)) {
        return filter_var($value, $filter);
    }
    return $value;
}

/**
 * Retrieves JSON data from the request body (e.g., from a POST or PUT request).
 *
 * @return array|null The decoded JSON data as an associative array, or null on failure.
 */
function get_json_input() {
    $input = file_get_contents('php://input');
    if (!$input) {
        return null;
    }
    $data = json_decode($input, true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        return null;
    }
    return $data;
}

/**
 * Generates a cryptographically secure random string.
 *
 * @param int $length The desired length of the string.
 * @return string The generated random string.
 * @throws Exception If a secure source of randomness is not available.
 */
function random_string($length = 32) {
    if ($length <= 0) {
        return '';
    }
    return bin2hex(random_bytes($length / 2));
}

/**
 * Validates that all required keys are present in an array.
 *
 * @param array $input The input array to check.
 * @param array $requiredKeys An array of keys that must be present.
 * @return array An array of missing keys.
 */
function validate_required_keys($input, $requiredKeys) {
    $missingKeys = [];
    foreach ($requiredKeys as $key) {
        if (!isset($input[$key]) || ($input[$key] === '' && $input[$key] !== 0)) {
            $missingKeys[] = $key;
        }
    }
    return $missingKeys;
}
