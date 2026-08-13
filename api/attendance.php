<?php

/**
 * Attendance API Endpoints
 * /api/attendance/scan
 * /api/attendance/history
 * /api/attendance/session
 */

header('Content-Type: application/json');

require_once(__DIR__ . '/../config/Database.php');
require_once(__DIR__ . '/../config/config.php');
require_once(__DIR__ . '/../utils/Response.php');
require_once(__DIR__ . '/../utils/JWT.php');
require_once(__DIR__ . '/../middleware/Auth.php');
require_once(__DIR__ . '/../models/Attendance.php');
require_once(__DIR__ . '/../models/QRCodeSession.php');
require_once(__DIR__ . '/../repositories/AttendanceRepository.php');
require_once(__DIR__ . '/../repositories/QRCodeSessionRepository.php');
require_once(__DIR__ . '/../services/AttendanceService.php');

$action = $_REQUEST['action'] ?? '';
$method = $_SERVER['REQUEST_METHOD'];

// Initialize database and services
$database = new Database();
$db = $database->connect();
$attendanceRepository = new AttendanceRepository($db);
$qrCodeSessionRepository = new QRCodeSessionRepository($db);
$attendanceService = new AttendanceService($attendanceRepository, $qrCodeSessionRepository);

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true) ?? [];

switch ($action) {
    case 'scan':
        if ($method !== 'POST') {
            Response::error('Method not allowed', 405);
        }

        $payload = Auth::verify();
        Auth::hasRole($payload, ROLE_STUDENT);
        $student_id = Auth::getUserId($payload);

        $qr_code = $input['qr_code'] ?? '';
        $location = $input['location'] ?? null;

        if (empty($qr_code)) {
            Response::error('QR code is required');
        }

        $result = $attendanceService->scanQR($qr_code, $student_id, $location);

        if ($result['success']) {
            Response::success($result['message'], $result['session']);
        } else {
            Response::error($result['message']);
        }
        break;

    case 'history':
        if ($method !== 'GET') {
            Response::error('Method not allowed', 405);
        }

        $payload = Auth::verify();
        Auth::hasRole($payload, ROLE_STUDENT);
        $student_id = Auth::getUserId($payload);

        $result = $attendanceService->getStudentHistory($student_id);

        Response::success($result['message'], $result['history']);
        break;

    case 'session':
        if ($method !== 'GET') {
            Response::error('Method not allowed', 405);
        }

        $payload = Auth::verify();
        Auth::isTeacherOrAdmin($payload);

        $session_id = $_GET['session_id'] ?? '';

        if (empty($session_id)) {
            Response::error('Session ID is required');
        }

        $result = $attendanceService->getSessionAttendance($session_id);

        Response::success($result['message'], $result['records']);
        break;

    default:
        Response::notFound('Endpoint not found');
}
