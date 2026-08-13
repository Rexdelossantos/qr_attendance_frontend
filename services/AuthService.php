<?php

/**
 * Authentication Service
 * Business logic for authentication
 */

class AuthService
{
    private UserRepository $userRepository;

    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    
    /**
     * Login user
     */
    public function login(string $email, string $password)
    {
        
        // Check if user exists
        $user = $this->userRepository->getByEmail($email);

        if (!$user) {
            return ['success' => false, 'message' => 'Email not found'];
        }
        

        // Verify password
        if (!$this->userRepository->verifyPassword($password, $user['password'])) {
            return ['success' => false, 'message' => 'Invalid password'];
        }

        // Generate token
        $token = JWT::create($user['id'], $user['role']);

        return [
            'success' => true,
            'message' => 'Login successful',
            'token' => $token,
            'user' => [
                'id' => $user['id'],
                'email' => $user['email'],
                'name' => $user['name'],
                'role' => $user['role'],
                'class_section' => $user['class_section']
            ]
        ];
        
    }

    /**
     * Register user
     */
    public function register(string $email, string $name, string $password, string $password_confirm, string $role = 'student', ?string $class_section = null)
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
     * Get user profile
     */
    public function getProfile(int|string $user_id)
    {
        $user = $this->userRepository->getById($user_id);

        if (!$user) {
            return ['success' => false, 'message' => 'User not found'];
        }

        return ['success' => true, 'user' => $user];
    }
}
