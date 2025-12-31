-- Rastanman University Student Management System Database
-- Created for XAMPP MySQL

CREATE DATABASE IF NOT EXISTS rastanman_sms;
USE rastanman_sms;

-- Users table (for authentication)
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'teacher', 'student') NOT NULL,
    email VARCHAR(100),
    full_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    is_active BOOLEAN DEFAULT TRUE
);

-- Students table (extended profile information)
CREATE TABLE students (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT UNIQUE NOT NULL,
    student_id VARCHAR(20) UNIQUE NOT NULL,
    department VARCHAR(100),
    year_of_study INT,
    enrollment_date DATE,
    date_of_birth DATE,
    gender ENUM('Male', 'Female', 'Other'),
    guardian_name VARCHAR(100),
    guardian_phone VARCHAR(20),
    emergency_contact VARCHAR(20),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Teachers table (extended profile information)
CREATE TABLE teachers (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT UNIQUE NOT NULL,
    teacher_id VARCHAR(20) UNIQUE NOT NULL,
    department VARCHAR(100),
    qualification VARCHAR(200),
    specialization VARCHAR(200),
    hire_date DATE,
    
    salary DECIMAL(10,2),
    office_location VARCHAR(100),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Courses table
CREATE TABLE courses (
    id INT PRIMARY KEY AUTO_INCREMENT,
    course_code VARCHAR(20) UNIQUE NOT NULL,
    course_name VARCHAR(200) NOT NULL,
    description TEXT,
    credits INT DEFAULT 3,
    department VARCHAR(100),
    semester VARCHAR(20),
    academic_year VARCHAR(10),
    teacher_id INT,
    max_students INT DEFAULT 50,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (teacher_id) REFERENCES teachers(id) ON DELETE SET NULL
);

-- Course enrollments (many-to-many relationship between students and courses)
CREATE TABLE enrollments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT NOT NULL,
    course_id INT NOT NULL,
    enrollment_date DATE DEFAULT (CURRENT_DATE),
    status ENUM('enrolled', 'completed', 'dropped') DEFAULT 'enrolled',
    grade VARCHAR(5),
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
    UNIQUE KEY unique_enrollment (student_id, course_id)
);

-- Attendance table
CREATE TABLE attendance (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT NOT NULL,
    course_id INT NOT NULL,
    attendance_date DATE NOT NULL,
    status ENUM('present', 'absent', 'late') NOT NULL,
    remarks TEXT,
    recorded_by INT,
    recorded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
    FOREIGN KEY (recorded_by) REFERENCES teachers(id) ON DELETE SET NULL,
    UNIQUE KEY unique_attendance (student_id, course_id, attendance_date)
);

-- System logs table (for audit trail)
CREATE TABLE system_logs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    action VARCHAR(100) NOT NULL,
    table_name VARCHAR(50),
    record_id INT,
    old_values JSON,
    new_values JSON,
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Insert default admin user
INSERT INTO users (username, password, role, email, full_name, phone, address) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'admin@rastanman.edu.et', 'System Administrator', '+251911000000', 'Rastanman University, Addis Ababa, Ethiopia');

-- Insert default teacher user (Biniyam Birhane MSc)
INSERT INTO users (username, password, role, email, full_name, phone, address) VALUES
('teacher', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'teacher', 'biniyam.birhane@rastanman.edu.et', 'Biniyam Birhane MSc', '+251911000001', 'Rastanman University, Addis Ababa, Ethiopia');

-- Insert default student user
INSERT INTO users (username, password, role, email, full_name, phone, address) VALUES
('student', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'student@rastanman.edu.et', 'Jane Doe', '+251911000002', 'Addis Ababa, Ethiopia');

-- Insert teacher profile (Biniyam Birhane MSc)
INSERT INTO teachers (user_id, teacher_id, department, qualification, specialization, hire_date, salary, office_location) VALUES
(2, 'T001', 'Computer Science', 'MSc in Computer Science', 'Software Engineering & AI', '2020-01-15', 35000.00, 'Building A, Room 201');

-- Insert student profile
INSERT INTO students (user_id, student_id, department, year_of_study, enrollment_date, date_of_birth, gender, guardian_name, guardian_phone, emergency_contact) VALUES
(3, 'S001', 'Computer Science', 2, '2023-09-01', '2002-05-15', 'Female', 'Mary Doe', '+251911000003', '+251911000004');

-- Insert sample courses
INSERT INTO courses (course_code, course_name, description, credits, department, semester, academic_year, teacher_id, max_students) VALUES
('CS101', 'Introduction to Programming', 'Basic programming concepts using Python', 3, 'Computer Science', 'Fall', '2024/25', 1, 40),
('CS201', 'Data Structures and Algorithms', 'Advanced data structures and algorithm design', 4, 'Computer Science', 'Spring', '2024/25', 1, 35),
('MATH101', 'Calculus I', 'Differential and integral calculus', 4, 'Mathematics', 'Fall', '2024/25', NULL, 50);

-- Insert sample enrollment
INSERT INTO enrollments (student_id, course_id, enrollment_date, status) VALUES
(1, 1, '2024-09-01', 'enrolled'),
(1, 2, '2024-09-01', 'enrolled');

-- Insert sample attendance records
INSERT INTO attendance (student_id, course_id, attendance_date, status, recorded_by) VALUES
(1, 1, '2024-09-02', 'present', 1),
(1, 1, '2024-09-04', 'present', 1),
(1, 1, '2024-09-06', 'absent', 1),
(1, 2, '2024-09-03', 'present', 1),
(1, 2, '2024-09-05', 'late', 1);

-- Create indexes for better performance
CREATE INDEX idx_users_username ON users(username);
CREATE INDEX idx_users_role ON users(role);
CREATE INDEX idx_students_student_id ON students(student_id);
CREATE INDEX idx_teachers_teacher_id ON teachers(teacher_id);
CREATE INDEX idx_courses_code ON courses(course_code);
CREATE INDEX idx_attendance_date ON attendance(attendance_date);
CREATE INDEX idx_enrollments_student ON enrollments(student_id);
CREATE INDEX idx_enrollments_course ON enrollments(course_id);

-- Create views for easier data retrieval
CREATE VIEW student_details AS
SELECT 
    u.id as user_id,
    u.username,
    u.email,
    u.full_name,
    u.phone,
    u.address,
    s.student_id,
    s.department,
    s.year_of_study,
    s.enrollment_date,
    s.date_of_birth,
    s.gender,
    s.guardian_name,
    s.guardian_phone
FROM users u
JOIN students s ON u.id = s.user_id
WHERE u.role = 'student' AND u.is_active = TRUE;

CREATE VIEW teacher_details AS
SELECT 
    u.id as user_id,
    u.username,
    u.email,
    u.full_name,
    u.phone,
    u.address,
    t.teacher_id,
    t.department,
    t.qualification,
    t.specialization,
    t.hire_date,
    t.office_location
FROM users u
JOIN teachers t ON u.id = t.user_id
WHERE u.role = 'teacher' AND u.is_active = TRUE;

CREATE VIEW course_details AS
SELECT 
    c.id,
    c.course_code,
    c.course_name,
    c.description,
    c.credits,
    c.department,
    c.semester,
    c.academic_year,
    c.max_students,
    t.teacher_id,
    u.full_name as teacher_name,
    COUNT(e.id) as enrolled_students
FROM courses c
LEFT JOIN teachers t ON c.teacher_id = t.id
LEFT JOIN users u ON t.user_id = u.id
LEFT JOIN enrollments e ON c.id = e.course_id AND e.status = 'enrolled'
GROUP BY c.id;

-- Note: Default password for all users is 'password' (hashed with bcrypt)
-- In production, users should change their passwords immediately