<?php

/**
 * Auth API Endpoints
 * /api/auth/login
 * /api/auth/register
 * /api/auth/profile
 */
header('Content-Type: application/json');

require_once(__DIR__ . '/../config/Database.php');
require_once(__DIR__ . '/../config/config.php');
require_once(__DIR__ . '/../utils/Response.php');
require_once(__DIR__ . '/../utils/JWT.php');
require_once(__DIR__ . '/../middleware/Auth.php');
require_once(__DIR__ . '/../models/User.php');
require_once(__DIR__ . '/../repositories/UserRepository.php');
require_once(__DIR__ . '/../services/AuthService.php');


$action = $_REQUEST['action'] ?? '';
$method = $_SERVER['REQUEST_METHOD'];

// Initialize database and services
$database = new Database();
$db = $database->connect();

$userRepository = new UserRepository($db);
$authService = new AuthService($userRepository);
$userManagementService = new UserManagementService($userRepository);

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true) ?? [];


switch ($action) {
    case 'login':
        if ($method !== 'POST') {
            Response::error('Method not allowed', 405);
        }

        $email = $input['email'] ?? '';
        $password = $input['password'] ?? '';

        if (empty($email) || empty($password)) {
            Response::error('Email and password are required');
        }

        $result = $authService->login($email, $password);

        if ($result['success']) {
            Response::success($result['message'], [
                'token' => $result['token'],
                'user' => $result['user']
            ]);
        } else {
            Response::error($result['message']);
        }
        break;

    case 'register':
        if ($method !== 'POST') {
            Response::error('Method not allowed', 405);
        }

        $email = htmlspecialchars($input['email']) ?? '';
        $name = htmlspecialchars($input['name']) ?? '';
        $password = htmlspecialchars($input['password']) ?? '';
        $password_confirm = htmlspecialchars($input['password_confirm']) ?? '';
        $role = htmlspecialchars($input['role']) ?? 'student';
        $class_section = htmlspecialchars($input['class_section']) ?? null;

        $result = $authService->register($email, $name, $password, $password_confirm, $role, $class_section);

        if ($result['success']) {
            Response::success($result['message']);
        } else {
            Response::error($result['message']);
        }
        break;

    case 'profile':
        if ($method !== 'GET') {
            Response::error('Method not allowed', 405);
        }

        $payload = Auth::verify();
        $user_id = Auth::getUserId($payload);

        $result = $authService->getProfile($user_id);

        if ($result['success']) {
            Response::success('Profile retrieved', $result['user']);
        } else {
            Response::notFound($result['message']);
        }
        break;
    // case 'students':
    //     if ($method !== 'GET') {
    //         Response::error('Method not allowed', 405);
    //     }
    //     $result = $userManagementService->getAllStudents();
    //     Response::success($result['message'], $result['students']);
    //     break;
    // case 'teachers':
    //     if ($method !== 'GET') {
    //         Response::error('Method not allowed', 405);
    //     }
    //     $result = $userManagementService->getAllTeachers();
    //     Response::success($result['message'], $result['teachers']);
    //     break;
    default:
        Response::notFound('Endpoint not found');
}
