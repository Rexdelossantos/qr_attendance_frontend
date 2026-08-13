-- ============================================
-- QR ATTENDANCE SYSTEM - DATABASE SETUP
-- ============================================

-- Create database
DROP DATABASE IF EXISTS qr_attendance;
CREATE DATABASE qr_attendance CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE qr_attendance;

-- ============================================
-- USERS TABLE
-- ============================================
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    email VARCHAR(255) UNIQUE NOT NULL,
    name VARCHAR(255) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('student', 'teacher', 'admin') DEFAULT 'student',
    profile_image VARCHAR(255),
    class_section VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_email (email),
    INDEX idx_role (role)
);

-- ============================================
-- ATTENDANCE SESSIONS TABLE
-- ============================================
CREATE TABLE attendance_sessions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    teacher_id INT NOT NULL,
    subject VARCHAR(255) NOT NULL,
    class_section VARCHAR(100),
    qr_code VARCHAR(255) UNIQUE NOT NULL,
    status ENUM('active', 'closed') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    expires_at TIMESTAMP NULL,
    
    FOREIGN KEY (teacher_id) REFERENCES users(id) ON DELETE CASCADE,
    -- INDEX idx_teacher (teacher_id),
    -- INDEX idx_qr_code (qr_code),
    -- INDEX idx_status (status)
);

-- CREATE TABLE attendance_sessions (
--     id INT AUTO_INCREMENT PRIMARY KEY,
--     teacher_id INT NOT NULL,
--     subject VARCHAR(255) NOT NULL,
--     class_section VARCHAR(100),
--     qr_code VARCHAR(255) NOT NULL UNIQUE,
--     status ENUM('active', 'closed') DEFAULT 'active',
--     created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
--     expires_at TIMESTAMP NULL,

--     CONSTRAINT fk_teacher FOREIGN KEY (teacher_id) REFERENCES users(id) ON DELETE CASCADE,
--     INDEX idx_teacher (teacher_id),
--     INDEX idx_status (status)
-- );


-- ============================================
-- ATTENDANCE RECORDS TABLE
-- ============================================
CREATE TABLE attendance_records (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT NOT NULL,
    session_id INT NOT NULL,
    scanned_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    location VARCHAR(255),
    
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (session_id) REFERENCES attendance_sessions(id) ON DELETE CASCADE,
    UNIQUE KEY unique_attendance (student_id, session_id),

    -- INDEX idx_student (student_id),
    -- INDEX idx_session (session_id)
);

-- ============================================
-- SAMPLE DATA (Optional - Remove if not needed)
-- ============================================

-- Create admin user (password: admin123)
INSERT INTO users (email, name, password, role) VALUES
('admin@example.com', 'Admin User', '$2y$10$YourHashedPasswordHere', 'admin');

-- Create sample teacher (password: teacher123)
INSERT INTO users (email, name, password, role, class_section) VALUES
('teacher@example.com', 'Mr. John Smith', '$2y$10$YourHashedPasswordHere', 'teacher', 'Grade 10-A');

-- Create sample students (password: student123)
INSERT INTO users (email, name, password, role, class_section) VALUES
('student1@example.com', 'Alice Johnson', '$2y$10$YourHashedPasswordHere', 'student', 'Grade 10-A'),
('student2@example.com', 'Bob Williams', '$2y$10$YourHashedPasswordHere', 'student', 'Grade 10-A'),
('student3@example.com', 'Carol Davis', '$2y$10$YourHashedPasswordHere', 'student', 'Grade 10-A');

-- ============================================
-- VERIFY SETUP
-- ============================================
SELECT COUNT(*) as total_users FROM users;
SELECT COUNT(*) as total_sessions FROM attendance_sessions;
SELECT COUNT(*) as total_records FROM attendance_records;
