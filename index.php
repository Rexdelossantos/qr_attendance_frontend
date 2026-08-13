<?php

/**
 * Main Router/Entry Point
 * Handles all HTTP requests and routes to appropriate endpoints
 */

header('Content-Type: application/json');

// Load configuration and middleware
require_once(__DIR__ . '/config/Database.php');
require_once(__DIR__ . '/config/config.php');
require_once(__DIR__ . '/utils/Response.php');
require_once(__DIR__ . '/utils/JWT.php');
require_once(__DIR__ . '/middleware/CORS.php');
require_once(__DIR__ . '/middleware/Auth.php');


// Handle CORS
CORS::handle();

// Parse URL
$request_uri = $_SERVER['REQUEST_URI'];
$base_path = '/backend';

$request_path = str_replace($base_path, '', $request_uri);
$request_path = explode('?', $request_path)[0];
$request_path = trim($request_path, '/');

// Split path into segments
// $segments = explode('/', $request_path); //old


$segments = explode('/', trim($request_path, '/')); //New
$resource = $segments[1] ?? null;   // e.g. "auth" or "admin" //New
$action   = $segments[2] ?? null;   // e.g. "login" or "create-account" //New


// Routes: /api/[resource]/[action]
if ($segments[0] === 'api' && isset($segments[1])) {

    $resource = $segments[1];

    // Route to appropriate API file
    $api_file = __DIR__ . "/api/$resource.php";

    // if (file_exists($api_file)) {
    //     include $api_file;
    // } else {
    //     Response::notFound('API endpoint not found');
    // }

    if (file_exists($api_file)) { //New
        $_REQUEST['action'] = $action;
        include $api_file;
    } else {
        Response::notFound('API endpoint not found');
    }
    
} else {

    // Welcome message
    if (empty($request_path) || $request_path === 'index.php') {
        echo json_encode([
            'success' => true,
            'message' => 'QR Attendance API is running',
            'version' => APP_VERSION,
            'endpoints' => [
                'Authentication' => [
                    'POST /api/auth/login' => 'Login with email and password',
                    'POST /api/auth/register' => 'Register new account',
                    'GET /api/auth/profile' => 'Get authenticated user profile'
                ],
                'QR Code' => [
                    'POST /api/qrcode/create' => 'Create attendance session (Teacher only)',
                    'GET /api/qrcode/list' => 'Get teacher sessions (Teacher only)',
                    'POST /api/qrcode/close' => 'Close attendance session (Teacher only)',
                    'GET /api/qrcode/details' => 'Get session details'
                ],
                'Attendance' => [
                    'POST /api/attendance/scan' => 'Scan QR code (Student only)',
                    'GET /api/attendance/history' => 'Get attendance history (Student only)',
                    'GET /api/attendance/session' => 'Get session attendance (Teacher/Admin)'
                ],
                'User' => [
                    'GET /api/user/profile' => 'Get user profile',
                    'PUT /api/user/update' => 'Update user profile'
                ],
                'Admin' => [
                    'POST /api/admin/create-account' => 'Create account (Admin only)',
                    'GET /api/admin/students' => 'Get all students (Admin only)',
                    'GET /api/admin/teachers' => 'Get all teachers (Admin only)'
                ]
            ]
        ]);
        exit;
    }

    Response::notFound('Endpoint not found');
}
