<?php

/**
 * Authentication Middleware
 * Verify JWT tokens and check permissions
 */

class Auth
{
    /**
     * Verify token and return payload
     */
    public static function verify()
    {
        $token = JWT::getToken();

        if (!$token) {
            Response::unauthorized('Token not found');
        }

        $payload = JWT::verify($token);

        if (!$payload) {
            Response::unauthorized('Invalid or expired token');
        }

        return $payload;
    }

    /**
     * Check if user has required role
     */
    public static function hasRole(array $payload, string $required_role)
    {
        if ($payload['role'] !== $required_role) {
            Response::error('Forbidden: Insufficient permissions', FORBIDDEN);
        }
    }

    /**
     * Check if user is teacher or admin
     */
    public static function isTeacherOrAdmin(array $payload)
    {
        if (!in_array($payload['role'], ['teacher', 'admin'])) {
            Response::error('Forbidden: Only teachers and admins can access', FORBIDDEN);
        }
    }

    /**
     * Get authenticated user ID
     */
    public static function getUserId(array $payload)
    {
        return $payload['sub'];
    }
}
