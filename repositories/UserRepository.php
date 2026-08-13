<?php


require_once(__DIR__ . '/../models/User.php');
/**
 * User Repository
 * Data access layer for User operations
 */

class UserRepository
{
    private User $user;

    public function __construct(PDO $db)
    {
        $this->user = new User($db);
    }

    /**
     * Get user by email
     */
    public function getByEmail(string $email)
    {
        return $this->user->findByEmail($email);
    }

    /**
     * Get user by ID
     */
    public function getById(int|string $id)
    {
        return $this->user->findById($id);
    }

    /**
     * Get all users by role
     */
    public function getAllByRole(string $role)
    {
        return $this->user->getByRole($role);
    }

    /**
     * Create user
     */
    public function create(string $email, string $name, string $password, string $role = 'student', ?string $class_section = null)
    {
        $this->user->email = $email;
        $this->user->name = $name;
        $this->user->password = $password;
        $this->user->role = $role;
        $this->user->class_section = $class_section;

        return $this->user->create();
    }

    /**
     * Update user profile
     */
    public function update(int|string $id, string $name, ?string $profile_image = null, ?string $class_section = null)
    {
        $this->user->id = $id;
        $this->user->name = $name;
        $this->user->profile_image = $profile_image;
        $this->user->class_section = $class_section;

        return $this->user->update();
    }

    /**
     * Check if email exists
     */
    public function emailExists(string $email)
    {
        return $this->user->emailExists($email);
    }

    /**
     * Verify password
     */
    public function verifyPassword(string $password, string $hashed_password)
    {
        return $this->user->verifyPassword($password, $hashed_password);
    }
}
