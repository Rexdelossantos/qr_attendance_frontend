<?php

/**
 * User API Endpoints
 * /api/user/profile
 * /api/user/update
 */

header('Content-Type: application/json;charset=utf-8');
require_once(__DIR__ . '/../config/Database.php');
require_once(__DIR__ . '/../config/config.php');
require_once(__DIR__ . '/../utils/Response.php');
require_once(__DIR__ . '/../utils/JWT.php');
require_once(__DIR__ . '/../middleware/Auth.php');
require_once(__DIR__ . '/../models/User.php');
require_once(__DIR__ . '/../repositories/UserRepository.php');
require_once(__DIR__ . '/../services/UserManagementService.php');

$action = $_REQUEST['action'] ?? '';
$method = $_SERVER['REQUEST_METHOD'];

// Initialize database and services
$database = new Database();
$db = $database->connect();
$userRepository = new UserRepository($db);
$userManagementService = new UserManagementService($userRepository);

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true) ?? [];

switch ($action) {
    case 'profile':
        if ($method !== 'GET') {
            Response::error('Method not allowed', 405);
        }

        $payload = Auth::verify();
        $user_id = Auth::getUserId($payload);

        $user = $userRepository->getById($user_id);

        if (!$user) {
            Response::notFound('User not found');
        }

        Response::success('Profile retrieved', $user);
        break;

    case 'update':
        if ($method !== 'PUT') {
            Response::error('Method not allowed', 405);
        }

        $payload = Auth::verify();
        $user_id = Auth::getUserId($payload);

        $name = $input['name'] ?? '';
        $class_section = $input['class_section'] ?? null;

        $result = $userManagementService->updateProfile($user_id, $name, null, $class_section);

        if ($result['success']) {
            Response::success($result['message']);
        } else {
            Response::error($result['message']);
        }
        break;

    default:
        Response::notFound('Endpoint not found');
}
