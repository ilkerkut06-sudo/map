<?php
// EvoSmartMap PRO - Authentication Library (Custom JWT)
// Author: Jules

// Prevent direct script access
if (basename(__FILE__) == basename($_SERVER['SCRIPT_FILENAME'])) {
    http_response_code(403);
    die("Forbidden");
}

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/Utils.php';

class Auth {

    /**
     * Generates a JWT for a given user ID and username.
     *
     * @param int $userId The user's ID.
     * @param string $username The user's username.
     * @param string $role The user's role.
     * @return string The generated JWT.
     */
    public static function generateToken($userId, $username, $role) {
        $issuedAt = time();
        $expirationTime = $issuedAt + JWT_EXPIRATION_SECONDS;

        $payload = [
            'iat' => $issuedAt,
            'iss' => JWT_ISSUER,
            'aud' => JWT_AUDIENCE,
            'exp' => $expirationTime,
            'data' => [
                'userId' => $userId,
                'username' => $username,
                'role' => $role
            ]
        ];

        $base64UrlHeader = self::base64UrlEncode(json_encode(['alg' => JWT_ALGORITHM, 'typ' => 'JWT']));
        $base64UrlPayload = self::base64UrlEncode(json_encode($payload));

        $signature = hash_hmac('sha256', $base64UrlHeader . "." . $base64UrlPayload, JWT_SECRET_KEY, true);
        $base64UrlSignature = self::base64UrlEncode($signature);

        return $base64UrlHeader . "." . $base64UrlPayload . "." . $base64UrlSignature;
    }

    /**
     * Validates a JWT and returns its decoded payload.
     *
     * @param string|null $token The JWT to validate.
     * @return object|null The decoded payload object on success, null on failure.
     */
    public static function validateToken($token) {
        if (!$token) {
            return null;
        }

        $tokenParts = explode('.', $token);
        if (count($tokenParts) !== 3) {
            return null;
        }

        $header = base64_decode($tokenParts[0]);
        $payload = base64_decode($tokenParts[1]);
        $signatureProvided = $tokenParts[2];

        $decodedHeader = json_decode($header);
        $decodedPayload = json_decode($payload);

        if (!$decodedHeader || !$decodedPayload) {
            return null;
        }

        // Check expiration
        if ($decodedPayload->exp < time()) {
            return null;
        }

        // Verify signature
        $base64UrlHeader = self::base64UrlEncode($header);
        $base64UrlPayload = self::base64UrlEncode($payload);
        $signature = hash_hmac('sha256', $base64UrlHeader . "." . $base64UrlPayload, JWT_SECRET_KEY, true);
        $base64UrlSignature = self::base64UrlEncode($signature);

        if (!hash_equals($base64UrlSignature, $signatureProvided)) {
            return null;
        }

        return $decodedPayload;
    }

    /**
     * Retrieves the token from the 'Authorization' header.
     *
     * @return string|null The token or null if not found.
     */
    public static function getBearerToken() {
        $headers = getallheaders();
        if (isset($headers['Authorization'])) {
            $matches = [];
            if (preg_match('/Bearer\s(\S+)/', $headers['Authorization'], $matches)) {
                return $matches[1];
            }
        }
        return null;
    }

    /**
     * Middleware to protect an API endpoint.
     * Validates the token and optionally checks for a specific role.
     *
     * @param array $requiredRoles An array of roles that are allowed access. If empty, any valid token is allowed.
     * @return object The decoded token payload if validation is successful.
     */
    public static function protect($requiredRoles = []) {
        $token = self::getBearerToken();
        if (!$token) {
            json_response(401, ['error' => 'Authorization header not found or invalid.']);
        }

        $payload = self::validateToken($token);
        if (!$payload) {
            json_response(401, ['error' => 'Invalid or expired token.']);
        }

        if (!empty($requiredRoles)) {
            $userRole = $payload->data->role ?? null;
            if (!$userRole || !in_array($userRole, $requiredRoles)) {
                json_response(403, ['error' => 'Forbidden: You do not have the required permissions.']);
            }
        }

        return $payload;
    }

    /**
     * Base64 URL encoding.
     *
     * @param string $data The data to encode.
     * @return string The URL-safe base64 encoded string.
     */
    private static function base64UrlEncode($data) {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }
}
