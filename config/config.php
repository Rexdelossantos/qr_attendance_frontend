<?php

/**
 * Application Configuration
 * Constants and settings
 */

// App Details
define('APP_NAME', 'QR Attendance System');
define('APP_VERSION', '1.0.0');

// Database
define('DB_HOST', 'localhost');
define('DB_NAME', 'qr_attendance');
define('DB_USER', 'root');
define('DB_PASS', '');

// JWT Secret (Change this to a strong random string!)
define('JWT_SECRET', 'your-super');
define('JWT_EXPIRY', 86400); // 24 hours

// API Settings
//define('API_BASE_URL', 'http://10.0.2.2/backend');
define('API_BASE_URL', 'http://localhost/backend');
define('MAX_QR_SESSIONS', 5);
define('QR_SESSION_TIMEOUT', 300); // 5 minutes

// File Upload
define('MAX_UPLOAD_SIZE', 5242880); // 5MB
define('UPLOAD_DIR', __DIR__ . '/../../assets/uploads/');

// Roles
define('ROLE_STUDENT', 'student');
define('ROLE_TEACHER', 'teacher');
define('ROLE_ADMIN', 'admin');

// Response codes
define('SUCCESS', 200);
define('CREATED', 201);
define('BAD_REQUEST', 400);
define('UNAUTHORIZED', 401);
define('FORBIDDEN', 403);
define('NOT_FOUND', 404);
define('SERVER_ERROR', 500);
