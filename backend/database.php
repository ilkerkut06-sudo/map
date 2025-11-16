<?php
// EvoSmartMap PRO - Database Connection Manager
// Author: Jules

// Prevent direct script access
if (basename(__FILE__) == basename($_SERVER['SCRIPT_FILENAME'])) {
    http_response_code(403);
    die("Forbidden");
}

// Include configuration file once
require_once __DIR__ . '/config.php';

// Global variable for the database connection
$mysqli = null;

/**
 * Establishes a connection to the database using MySQLi.
 * The connection object is stored in a global variable $mysqli.
 *
 * @return mysqli The MySQLi connection object.
 * @throws Exception If the connection fails.
 */
function get_db_connection() {
    global $mysqli;

    // If a connection already exists, return it.
    if ($mysqli !== null && $mysqli->ping()) {
        return $mysqli;
    }

    // Establish a new connection.
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    try {
        $mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);

        // Set the character set.
        if (!$mysqli->set_charset(DB_CHARSET)) {
            throw new Exception("Error loading character set " . DB_CHARSET . ": " . $mysqli->error);
        }

    } catch (mysqli_sql_exception $e) {
        // Handle connection error gracefully, especially in production.
        if (ENVIRONMENT == 'development') {
            // Provide detailed error information in development.
            http_response_code(500);
            error_log("Database connection failed: " . $e->getMessage());
            die("Database connection error: " . $e->getMessage());
        } else {
            // Provide a generic error message in production.
            http_response_code(500);
            error_log("Database connection failed: " . $e->getMessage());
            die("A critical error occurred. Please try again later.");
        }
    }

    return $mysqli;
}

/**
 * Closes the database connection if it is open.
 */
function close_db_connection() {
    global $mysqli;
    if ($mysqli !== null) {
        $mysqli->close();
        $mysqli = null;
    }
}

// Register a function to close the connection when the script finishes.
register_shutdown_function('close_db_connection');
