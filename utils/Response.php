<?php

/**
 * Response Handler
 * Standardized HTTP responses
 */

class Response
{
    /**
     * Send JSON response
     */
    public static function json(bool $success, string $message, mixed $data = null, int $statusCode = 200): void
    {
        http_response_code($statusCode);
        header('Content-Type: application/json');

        $response = [
            'success' => $success,
            'message' => $message,
            'timestamp' => date('Y-m-d H:i:s')
        ];

        if ($data !== null) {
            $response['data'] = $data;
        }

        echo json_encode($response);
        exit;
    }

    /**
     * Success response
     */
    public static function success(string $message, mixed $data = null): void
    {
        self::json(true, $message, $data, SUCCESS);
    }

    /**
     * Error response
     */
    public static function error(string $message, int $statusCode = 400): void
    {
        self::json(false, $message, null, $statusCode);
    }

    /**
     * Created response
     */
    public static function created(string $message, mixed $data = null): void
    {
        self::json(true, $message, $data, CREATED);
    }

    /**
     * Unauthorized response
     */
    public static function unauthorized(string $message = 'Unauthorized'): void
    {
        self::json(false, $message, null, UNAUTHORIZED);
    }

    /**
     * Not found response
     */
    public static function notFound(string $message = 'Not Found'): void
    {
        self::json(false, $message, null, NOT_FOUND);
    }

    /**
     * Invalid input response
     */
    public static function invalid(string $errors): void
    {
        self::json(false, 'Validation Error', ['errors' => $errors], BAD_REQUEST);
    }
}
