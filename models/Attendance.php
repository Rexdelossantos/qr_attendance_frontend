<?php

/**
 * Attendance Model
 * Represents attendance records
 */

class Attendance
{
    private PDO $db;
    private string $table = 'attendance_records';

    public ?int $id = null;
    public ?int $student_id = null;
    public ?int $session_id = null;
    public ?string $scanned_at = null;
    public ?string $location = null;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /**
     * Record attendance
     */
    public function record()
    {
        $query = "INSERT INTO " . $this->table . " 
                  (student_id, session_id, location) 
                  VALUES 
                  (:student_id, :session_id, :location)";

        $stmt = $this->db->prepare($query);

        $stmt->bindParam(':student_id', $this->student_id);
        $stmt->bindParam(':session_id', $this->session_id);
        $stmt->bindParam(':location', $this->location);

        return $stmt->execute();
    }

    /**
     * Get student attendance history
     */
    public function getStudentHistory(int $student_id, int $limit = 50): array
    {
        $query = "SELECT ar.id, ar.scanned_at, ar.location, 
                         ats.subject, ats.class_section, u.name as teacher_name
                  FROM " . $this->table . " ar
                  JOIN attendance_sessions ats ON ar.session_id = ats.id
                  JOIN users u ON ats.teacher_id = u.id
                  WHERE ar.student_id = :student_id
                  ORDER BY ar.scanned_at DESC
                  LIMIT :limit";

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':student_id', $student_id, PDO::PARAM_INT);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Get session attendance
     */
    public function getSessionAttendance(int|string $session_id): array
    {
        $query = "SELECT ar.id, ar.student_id, u.name, u.email, u.class_section, ar.scanned_at
                  FROM " . $this->table . " ar
                  JOIN users u ON ar.student_id = u.id
                  WHERE ar.session_id = :session_id
                  ORDER BY ar.scanned_at ASC";

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':session_id', $session_id, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Check if already marked
     */
    public function isAlreadyMarked(int|string $student_id, int|string $session_id): bool
    {
        $query = "SELECT id FROM " . $this->table . " 
                  WHERE student_id = :student_id AND session_id = :session_id";

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':student_id', $student_id);
        $stmt->bindParam(':session_id', $session_id);
        $stmt->execute();

        return $stmt->rowCount() > 0;
    }
}
