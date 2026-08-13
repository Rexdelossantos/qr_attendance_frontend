<?php

/**
 * User Management Service
 * Business logic for admin user operations
 */

class UserManagementService
{
    private UserRepository $userRepository;

    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }
    /**
     * Create account (Admin only)
     */
    public function registerAccount(string $email, string $name, string $password, string $password_confirm, string $role = 'student', ?string $class_section = null)
    {
        // Validate input
        if (empty($email) || empty($name) || empty($password) || empty($password_confirm)) {
            return ['success' => false, 'message' => 'All fields are required'];
        }

        if ($password !== $password_confirm) {
            return ['success' => false, 'message' => 'Passwords do not match'];
        }

        if (strlen($password) < 6) {
            return ['success' => false, 'message' => 'Password must be at least 6 characters'];
        }

        // Check if email exists
        if ($this->userRepository->emailExists($email)) {
            return ['success' => false, 'message' => 'Email already registered'];
        }

        // Create user
        if ($this->userRepository->create($email, $name, $password, $role, $class_section)) {
            return ['success' => true, 'message' => 'Registration successful'];
        }

        return ['success' => false, 'message' => 'Registration failed'];
    }
    /**
     * Create account (Register only)
     */
    public function createAccount(string $email, string $name, string $password, string $role = 'student', ?string $class_section = null)
    {
        // Validate input
        if (empty($email) || empty($name) || empty($password)) {
            return ['success' => false, 'message' => 'All fields are required'];
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['success' => false, 'message' => 'Invalid email format'];
        }

        if (strlen($password) < 6) {
            return ['success' => false, 'message' => 'Password must be at least 6 characters'];
        }

        // Check if email exists
        if ($this->userRepository->emailExists($email)) {
            return ['success' => false, 'message' => 'Email already exists'];
        }

        // Create user
        if ($this->userRepository->create($email, $name, $password, $role, $class_section)) {
            return [
                'success' => true,
                'message' => 'Account created successfully',
                'email' => $email,
                'role' => $role
            ];
        }

        return ['success' => false, 'message' => 'Failed to create account'];
    }

    /**
     * Get all students
     */
    public function getAllStudents()
    {
        $students = $this->userRepository->getAllByRole('student');
        if (!$students) {
            return ['success' => true, 'message' => 'No students found', 'students' => []];
        }
        return ['success' => true, 'students' => $students];
    }

    /**
     * Get all teachers
     */
    public function getAllTeachers()
    {
        $teachers = $this->userRepository->getAllByRole('teacher');

        if (!$teachers) {
            return ['success' => true, 'message' => 'No teachers found', 'teachers' => []];
        }

        return ['success' => true, 'teachers' => $teachers];
    }

    /**
     * Update user profile
     */
    public function updateProfile(int|string $user_id, string $name, ?string $profile_image = null, ?string $class_section = null)
    {
        if (empty($name)) {
            return ['success' => false, 'message' => 'Name is required'];
        }

        if ($this->userRepository->update($user_id, $name, $profile_image, $class_section)) {
            return ['success' => true, 'message' => 'Profile updated successfully'];
        }

        return ['success' => false, 'message' => 'Failed to update profile'];
    }
}
