<?php

/**
 * CORS Middleware
 * Handle Cross-Origin requests from Flutter app
 */

class CORS
{
    public static function handle()
    {
        // Get request origin
        $origin = isset($_SERVER['HTTP_ORIGIN']) ? $_SERVER['HTTP_ORIGIN'] : '*';

        // Allow origins
        $allowed_origins = [
            'http://localhost',
            'http://localhost:8080',
            'http://10.0.2.2',
            'http://192.168.1.100', // Replace with your mobile IP
            '*' // For development only
        ];

        if (in_array($origin, $allowed_origins)) {
            header("Access-Control-Allow-Origin: $origin");
        }

        header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
        header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");
        header("Access-Control-Allow-Credentials: true");
        header("Access-Control-Max-Age: 3600");

        // Handle preflight requests
        if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            http_response_code(200);
            exit;
        }
    }
}
