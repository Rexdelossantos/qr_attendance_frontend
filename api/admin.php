<?php

/**
 * Admin API Endpoints
 * /api/admin/create-account
 * /api/admin/students
 * /api/admin/teachers
 */

header('Content-Type: application/json');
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

// Verify admin access
$payload = Auth::verify();
Auth::hasRole($payload, ROLE_ADMIN);

switch ($action) {
    case 'register-account':
        if ($method !== 'POST') {
            Response::error('Method not allowed', 405);
        }

        $email = htmlspecialchars($input['email']) ?? '';
        $name = htmlspecialchars($input['name']) ?? '';
        $password = htmlspecialchars($input['password']) ?? '';
        $password_confirm = htmlspecialchars($input['password_confirm']) ?? '';
        $role = htmlspecialchars($input['role']) ?? 'student';
        $class_section = htmlspecialchars($input['class_section']) ?? null;

        $result = $userManagementService->registerAccount($email, $name, $password, $password_confirm, $role, $class_section);

        if ($result['success']) {
            Response::success('Account created successfully');
        } else {
            Response::error($result['message']);
        }
        break;
    case 'create-account':
        if ($method !== 'POST') {
            Response::error('Method not allowed', 405);
        }

        $email = htmlspecialchars($input['email']) ?? '';
        $name = htmlspecialchars($input['name']) ?? '';
        $password = htmlspecialchars($input['password']) ?? '';
        $role = htmlspecialchars($input['role']) ?? 'student';
        $class_section = htmlspecialchars($input['class_section']) ?? null;

        $result = $userManagementService->createAccount($email, $name, $password, $role, $class_section);

        if ($result['success']) {
            Response::created($result['message'], [
                'email' => $result['email'],
                'role' => $result['role']
            ]);
        } else {
            Response::error($result['message']);
        }
        break;
    case 'students':
        if ($method !== 'GET') {
            Response::error('Method not allowed', 405);
        }
        $result = $userManagementService->getAllStudents();
        Response::success($result['message'], $result['students']);
        break;
    case 'teachers':
        if ($method !== 'GET') {
            Response::error('Method not allowed', 405);
        }
        $result = $userManagementService->getAllTeachers();
        Response::success($result['message'], $result['teachers']);
        break;
    default:
        Response::notFound('Endpoint not found');
}
