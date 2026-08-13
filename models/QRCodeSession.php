<?php

/**
 * QRCode/Session Model
 * Represents attendance sessions with QR codes
 */

class QRCodeSession
{
    private PDO $db;
    private string $table = 'attendance_sessions';

    public ?int $id = null;
    public ?int $teacher_id = null;
    public ?string $subject = null;
    public ?string $class_section = null;
    public ?string $qr_code = null;
    public ?string $status = null;
    public ?string $created_at = null;
    public ?string $expires_at = null;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /**
     * Create new session
     */
    public function create()
    {
        $query = "INSERT INTO " . $this->table . " 
                  (teacher_id, subject, class_section, qr_code, expires_at) 
                  VALUES 
                  (:teacher_id, :subject, :class_section, :qr_code, :expires_at)";

        $stmt = $this->db->prepare($query);

        // Generate QR code
        $qr_code = bin2hex(random_bytes(8));

        $stmt->bindParam(':teacher_id', $this->teacher_id);
        $stmt->bindParam(':subject', $this->subject);
        $stmt->bindParam(':class_section', $this->class_section);
        $stmt->bindParam(':qr_code', $qr_code);
        $stmt->bindParam(':expires_at', $this->expires_at);

        if ($stmt->execute()) {
            $this->qr_code = $qr_code;
            $this->id = $this->db->lastInsertId();
            return true;
        }

        return false;
    }

    /**
     * Find session by QR code
     */
    public function findByQRCode(string $qr_code)
    {
        $query = "SELECT * FROM " . $this->table . " 
                  WHERE qr_code = :qr_code AND status = 'active' 
                  AND (expires_at IS NULL OR expires_at > NOW())";

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':qr_code', $qr_code);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Get teacher sessions
     */
    public function getTeacherSessions(int|string $teacher_id)
    {
        $query = "SELECT id, subject, class_section, qr_code, status, created_at, expires_at
                  FROM " . $this->table . " 
                  WHERE teacher_id = :teacher_id
                  ORDER BY created_at DESC
                  LIMIT 20";

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':teacher_id', $teacher_id);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Close session
     */
    public function close(int|string $id)
    {
        $query = "UPDATE " . $this->table . " 
                  SET status = 'closed' 
                  WHERE id = :id";

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id);

        return $stmt->execute();
    }

    /**
     * Get session details
     */
    public function getById(int|string $id)
    {
        $query = "SELECT * FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
