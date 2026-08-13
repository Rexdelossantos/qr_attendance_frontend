<?php

/**
 * QR Code Service
 * Business logic for QR code generation and management
 */

class QRCodeService
{
    private QRCodeSessionRepository $qrCodeSessionRepository;
    private UserRepository $userRepository;

    public function __construct(QRCodeSessionRepository $qrCodeSessionRepository, UserRepository $userRepository)
    {
        $this->qrCodeSessionRepository = $qrCodeSessionRepository;
        $this->userRepository = $userRepository;
    }

    /**
     * Create new attendance session
     */
    public function createSession(int|string $teacher_id, string $subject, string $class_section, int $duration_minutes = 5)
    {
        // Verify teacher exists
        $teacher = $this->userRepository->getById($teacher_id);

        if (!$teacher || $teacher['role'] !== 'teacher') {
            return ['success' => false, 'message' => 'Invalid teacher'];
        }

        // Calculate expiry time
        $expires_at = date('Y-m-d H:i:s', strtotime("+$duration_minutes minutes"));

        // Create session
        $result = $this->qrCodeSessionRepository->create($teacher_id, $subject, $class_section, $expires_at);

        if (!$result) {
            return ['success' => false, 'message' => 'Failed to create session'];
        }

        return [
            'success' => true,
            'message' => 'Attendance session created',
            'session' => $result
        ];
    }

    /**
     * Get teacher's active sessions
     */
    public function getTeacherSessions(int|string $teacher_id)
    {
        $sessions = $this->qrCodeSessionRepository->getTeacherSessions($teacher_id);

        if (!$sessions) {
            return ['success' => true, 'message' => 'No sessions found', 'sessions' => []];
        }

        return ['success' => true, 'sessions' => $sessions];
    }

    /**
     * Close attendance session
     */
    public function closeSession(int|string $session_id, int|string $teacher_id)
    {
        $session = $this->qrCodeSessionRepository->getById($session_id);

        if (!$session) {
            return ['success' => false, 'message' => 'Session not found'];
        }

        if ($session['teacher_id'] !== $teacher_id) {
            return ['success' => false, 'message' => 'Unauthorized'];
        }

        if ($this->qrCodeSessionRepository->close($session_id)) {
            return ['success' => true, 'message' => 'Session closed successfully'];
        }

        return ['success' => false, 'message' => 'Failed to close session'];
    }

    /**
     * Get session details
     */
    public function getSessionDetails(int|string $session_id)
    {
        $session = $this->qrCodeSessionRepository->getById($session_id);

        if (!$session) {
            return ['success' => false, 'message' => 'Session not found'];
        }

        return ['success' => true, 'session' => $session];
    }
}
