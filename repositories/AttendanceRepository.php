<?php

require_once(__DIR__ . '/../models/Attendance.php');
/**
 * Attendance Repository
 * Data access layer for Attendance operations
 */

class AttendanceRepository
{
    private Attendance $attendance;

    public function __construct(PDO $db)
    {
        $this->attendance = new Attendance($db);
    }

    /**
     * Record attendance
     */
    public function record(int|string $student_id, int|string $session_id, ?string $location = null)
    {
        $this->attendance->student_id = $student_id;
        $this->attendance->session_id = $session_id;
        $this->attendance->location = $location;

        return $this->attendance->record();
    }

    /**
     * Get student history
     */
    public function getStudentHistory(int|string $student_id, int $limit = 50)
    {
        return $this->attendance->getStudentHistory($student_id, $limit);
    }

    /**
     * Get session attendance
     */
    public function getSessionAttendance(int|string $session_id)
    {
        return $this->attendance->getSessionAttendance($session_id);
    }

    /**
     * Check if already marked
     */
    public function isAlreadyMarked(int|string $student_id, int|string $session_id)
    {
        return $this->attendance->isAlreadyMarked($student_id, $session_id);
    }
}
