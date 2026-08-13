<?php

/**
 * JWT Token Handler
 * Create and verify JWT tokens
 */

class JWT
{
    /**
     * Create JWT token
     */
    public static function create(int $userId, string $role)
    {
        $header = [
            'alg' => 'HS256',
            'typ' => 'JWT'
        ];

        $payload = [
            'sub' => $userId,
            'role' => $role,
            'iat' => time(),
            'exp' => time() + JWT_EXPIRY
        ];

        $header_encoded = base64_url_encode(json_encode($header));
        $payload_encoded = base64_url_encode(json_encode($payload));
        $signature = base64_url_encode(hash_hmac('sha256', "$header_encoded.$payload_encoded", JWT_SECRET, true));

        return "$header_encoded.$payload_encoded.$signature";
    }

    /**
     * Verify JWT token
     */
    public static function verify(string $token)
    {
        $parts = explode('.', $token);

        if (count($parts) !== 3) {
            return false;
        }

        list($header_encoded, $payload_encoded, $signature) = $parts;

        $signature_check = base64_url_encode(hash_hmac('sha256', "$header_encoded.$payload_encoded", JWT_SECRET, true));

        if ($signature !== $signature_check) {
            return false;
        }

        $payload = json_decode(base64_url_decode($payload_encoded), true);

        if (isset($payload['exp']) && $payload['exp'] < time()) {
            return false;
        }

        return $payload;
    }

    /**
     * Get token from header
     */
    public static function getToken()
    {
        $headers = getallheaders();
        $token = null;

        if (isset($headers['Authorization'])) {
            $matches = [];
            if (preg_match('/Bearer\s+(.*)$/', $headers['Authorization'], $matches)) {
                $token = $matches[1];
            }
        }

        return $token;
    }
}

function base64_url_encode(string $data)
{
    return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
}

function base64_url_decode(string $data)
{
    return base64_decode(strtr($data, '-_', '+/') . str_repeat('=', 4 - strlen($data) % 4));
}
