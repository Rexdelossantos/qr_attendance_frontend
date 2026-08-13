<?php

/**
 * Attendance Service
 * Business logic for attendance operations
 */

class AttendanceService
{
    private AttendanceRepository $attendanceRepository;
    private QRCodeSessionRepository $qrCodeSessionRepository;

    public function __construct(AttendanceRepository $attendanceRepository, QRCodeSessionRepository $qrCodeSessionRepository)
    {
        $this->attendanceRepository = $attendanceRepository;
        $this->qrCodeSessionRepository = $qrCodeSessionRepository;
    }

    /**
     * Scan QR code and mark attendance
     */
    public function scanQR(string $qr_code, int|string $student_id, ?string $location = null)
    {
        // Find session by QR code
        $session = $this->qrCodeSessionRepository->getByQRCode($qr_code);

        if (!$session) {
            return ['success' => false, 'message' => 'Invalid QR code or session expired'];
        }

        if ($session['status'] !== 'active') {
            return ['success' => false, 'message' => 'Attendance session is closed'];
        }

        // Check if already marked
        if ($this->attendanceRepository->isAlreadyMarked($student_id, $session['id'])) {
            return ['success' => false, 'message' => 'You are already marked present'];
        }

        // Record attendance
        if ($this->attendanceRepository->record($student_id, $session['id'], $location)) {
            return [
                'success' => true,
                'message' => 'Attendance recorded successfully',
                'session' => [
                    'subject' => $session['subject'],
                    'class_section' => $session['class_section']
                ]
            ];
        }

        return ['success' => false, 'message' => 'Failed to record attendance'];
    }

    /**
     * Get student attendance history
     */
    public function getStudentHistory(int|string $student_id)
    {
        $history = $this->attendanceRepository->getStudentHistory($student_id);

        if (!$history) {
            return ['success' => true, 'message' => 'No attendance records found', 'history' => []];
        }

        return ['success' => true, 'history' => $history];
    }

    /**
     * Get session attendance (for teacher)
     */
    public function getSessionAttendance(int|string $session_id)
    {
        $attendance = $this->attendanceRepository->getSessionAttendance($session_id);

        if (!$attendance) {
            return ['success' => true, 'message' => 'No attendance records for this session', 'records' => []];
        }

        return ['success' => true, 'records' => $attendance];
    }
}
