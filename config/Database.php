<?php

/**
 * Database Configuration & Connection
 * Handles all database connections
 */

class Database
{
    private $host = 'localhost';
    private $db_name = 'qr_attendance';
    private $user = 'root';
    private $password = '';
    private ?PDO $conn = null;

    /**
     * Connect to database
     */
    public function connect()
    {
        $this->conn = null;

        try {
            $this->conn = new PDO(
                'mysql:host=' . $this->host . ';dbname=' . $this->db_name,
                $this->user,
                $this->password
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $this->conn;
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Database Connection Error: ' . $e->getMessage()]);
            exit;
        }
    }

    /**
     * Get connection
     */
    public function getConnection()
    {
        return $this->conn;
    }
}
