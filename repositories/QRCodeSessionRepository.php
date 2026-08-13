<?php

require_once(__DIR__ . '/../models/QRCodeSession.php');

/**
 * QRCode Session Repository
 * Data access layer for QR Code Session operations
 */

class QRCodeSessionRepository
{
    private QRCodeSession $session;

    public function __construct(PDO $db)
    {
        $this->session = new QRCodeSession($db);
    }

    /**
     * Create session
     */
    public function create(int|string $teacher_id, string $subject, string $class_section, ?string $expires_at = null)
    {
        $this->session->teacher_id = $teacher_id;
        $this->session->subject = $subject;
        $this->session->class_section = $class_section;
        $this->session->expires_at = $expires_at ?: date('Y-m-d H:i:s', strtotime('+5 minutes'));

        return $this->session->create() ? [
            'id' => $this->session->id,
            'qr_code' => $this->session->qr_code
        ] : false;
    }

    /**
     * Get by QR code
     */
    public function getByQRCode(string $qr_code)
    {
        return $this->session->findByQRCode($qr_code);
    }

    /**
     * Get teacher sessions
     */
    public function getTeacherSessions(int|string $teacher_id)
    {
        return $this->session->getTeacherSessions($teacher_id);
    }

    /**
     * Close session
     */
    public function close(int|string $id)
    {
        return $this->session->close($id);
    }

    /**
     * Get by ID
     */
    public function getById(int|string $id)
    {
        return $this->session->getById($id);
    }
}
