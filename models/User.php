<?php

/**
 * User Model
 * Represents user data structure
 */

class User
{
    private PDO $db;
    private string $table = 'users';

    public ?int $id = null;
    public ?string $email = null;
    public ?string $name = null;
    public ?string $password = null;
    public ?string $role = null;
    public ?string $profile_image = null;
    public ?string $class_section = null;
    public ?string $created_at = null;
    public ?string $updated_at = null;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /**
     * Find user by email
     */
    public function findByEmail(string $email)
    {
        $query = "SELECT * FROM " . $this->table . " WHERE email = :email";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Find user by ID
     */
    public function findById(int|string $id)
    {
        $query = "SELECT id, email, name, role, profile_image, class_section, created_at FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Get all users by role
     */
    public function getByRole(string $role)
    {
        $query = "SELECT id, email, name, role, class_section, created_at FROM " . $this->table . " WHERE role = :role ORDER BY created_at DESC";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':role', $role);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Create new user
     */
    public function create()
    {
        $query = "INSERT INTO " . $this->table . " 
                  (email, name, password, role, class_section) 
                  VALUES 
                  (:email, :name, :password, :role, :class_section)";

        $stmt = $this->db->prepare($query);

        // Hash password
        $hashed_password = password_hash($this->password, PASSWORD_DEFAULT);

        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':name', $this->name);
        $stmt->bindParam(':password', $hashed_password);
        $stmt->bindParam(':role', $this->role);
        $stmt->bindParam(':class_section', $this->class_section);

        return $stmt->execute();
    }

    /**
     * Update user
     */
    public function update()
    {
        $query = "UPDATE " . $this->table . " 
                  SET name = :name, profile_image = :profile_image, class_section = :class_section 
                  WHERE id = :id";

        $stmt = $this->db->prepare($query);

        $stmt->bindParam(':id', $this->id);
        $stmt->bindParam(':name', $this->name);
        $stmt->bindParam(':profile_image', $this->profile_image);
        $stmt->bindParam(':class_section', $this->class_section);

        return $stmt->execute();
    }

    /**
     * Check if email exists
     */
    public function emailExists(string $email)
    {
        $query = "SELECT id FROM " . $this->table . " WHERE email = :email";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        return $stmt->rowCount() > 0;
    }

    /**
     * Verify password
     */
    public function verifyPassword(string $password, string $hashed_password): bool
    {
        return password_verify($password, $hashed_password);
    }
}
