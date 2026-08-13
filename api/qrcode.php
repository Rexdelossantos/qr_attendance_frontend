<?php

/**
 * QR Code API Endpoints
 * /api/qrcode/create
 * /api/qrcode/list
 * /api/qrcode/close
 */

require_once(__DIR__ . '/../config/Database.php');
require_once(__DIR__ . '/../config/config.php');
require_once(__DIR__ . '/../utils/Response.php');
require_once(__DIR__ . '/../utils/JWT.php');
require_once(__DIR__ . '/../middleware/Auth.php');
require_once(__DIR__ . '/../models/QRCodeSession.php');
require_once(__DIR__ . '/../repositories/QRCodeSessionRepository.php');
require_once(__DIR__ . '/../repositories/UserRepository.php');
require_once(__DIR__ . '/../services/QRCodeService.php');


header('Content-Type: application/json');

$action = $_REQUEST['action'] ?? '';
$method = $_SERVER['REQUEST_METHOD'];

// Initialize database and services
$database = new Database();
$db = $database->connect();
$qrCodeSessionRepository = new QRCodeSessionRepository($db);
$userRepository = new UserRepository($db);
$qrCodeService = new QRCodeService($qrCodeSessionRepository, $userRepository);

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true) ?? [];

switch ($action) {
    case 'create':
        if ($method !== 'POST') {
            Response::error('Method not allowed', 405);
        }

        $payload = Auth::verify();
        Auth::hasRole($payload, ROLE_TEACHER);
        $teacher_id = Auth::getUserId($payload);

        $subject = $input['subject'] ?? '';
        $class_section = $input['class_section'] ?? '';
        $duration = $input['duration'] ?? 5;

        if (empty($subject) || empty($class_section)) {
            Response::error('Subject and class section are required');
        }

        $result = $qrCodeService->createSession($teacher_id, $subject, $class_section, $duration);

        if ($result['success']) {
            Response::created($result['message'], $result['session']);
        } else {
            Response::error($result['message']);
        }
        break;

    case 'list':
        if ($method !== 'GET') {
            Response::error('Method not allowed', 405);
        }

        $payload = Auth::verify();
        Auth::hasRole($payload, ROLE_TEACHER);
        $teacher_id = Auth::getUserId($payload);

        $result = $qrCodeService->getTeacherSessions($teacher_id);

        Response::success($result['message'], $result['sessions']);
        break;

    case 'close':
        if ($method !== 'POST') {
            Response::error('Method not allowed', 405);
        }

        $payload = Auth::verify();
        Auth::hasRole($payload, ROLE_TEACHER);
        $teacher_id = Auth::getUserId($payload);

        $session_id = $input['session_id'] ?? '';

        if (empty($session_id)) {
            Response::error('Session ID is required');
        }

        $result = $qrCodeService->closeSession($session_id, $teacher_id);

        if ($result['success']) {
            Response::success($result['message']);
        } else {
            Response::error($result['message']);
        }
        break;

    case 'details':
        if ($method !== 'GET') {
            Response::error('Method not allowed', 405);
        }

        $session_id = $_GET['session_id'] ?? '';

        if (empty($session_id)) {
            Response::error('Session ID is required');
        }

        $result = $qrCodeService->getSessionDetails($session_id);

        if ($result['success']) {
            Response::success('Session retrieved', $result['session']);
        } else {
            Response::notFound($result['message']);
        }
        break;

    default:
        Response::notFound('Endpoint not found');
}
