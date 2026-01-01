-- Rastanman University Student Management System Database v2.0
-- Enhanced with Registration System and Security Features

CREATE DATABASE IF NOT EXISTS rastanman_sms;
USE rastanman_sms;

-- Users table for authentication and registration
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin', 'teacher', 'student') NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    status ENUM('active', 'inactive', 'pending') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL,
    profile_picture VARCHAR(255) NULL
);

-- Departments table
CREATE TABLE departments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    code VARCHAR(10) UNIQUE NOT NULL,
    description TEXT,
    head_teacher_id INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (head_teacher_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Students table (extended profile information)
CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNIQUE NOT NULL,
    student_id VARCHAR(20) UNIQUE NOT NULL,
    department_id INT NOT NULL,
    year_of_study INT NOT NULL,
    enrollment_date DATE NOT NULL,
    date_of_birth DATE,
    gender ENUM('Male', 'Female', 'Other'),
    address TEXT,
    guardian_name VARCHAR(100),
    guardian_phone VARCHAR(20),
    emergency_contact VARCHAR(20),
    academic_year VARCHAR(10),
    semester VARCHAR(20),
    bio TEXT,
    social_media JSON,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (department_id) REFERENCES departments(id)
);

-- Teachers table (extended profile information)
CREATE TABLE teachers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNIQUE NOT NULL,
    teacher_id VARCHAR(20) UNIQUE NOT NULL,
    department_id INT NOT NULL,
    position VARCHAR(50),
    hire_date DATE NOT NULL,
    office_number VARCHAR(20),
    office_hours VARCHAR(100),
    specialization TEXT,
    education TEXT,
    experience_years INT DEFAULT 0,
    bio TEXT,
    social_media JSON,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (department_id) REFERENCES departments(id)
);

-- Courses table
CREATE TABLE courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    course_code VARCHAR(20) UNIQUE NOT NULL,
    course_name VARCHAR(100) NOT NULL,
    department_id INT NOT NULL,
    teacher_id INT,
    credits INT DEFAULT 3,
    semester VARCHAR(20),
    academic_year VARCHAR(10),
    description TEXT,
    FOREIGN KEY (department_id) REFERENCES departments(id),
    FOREIGN KEY (teacher_id) REFERENCES teachers(id) ON DELETE SET NULL
);

-- Enrollments table
CREATE TABLE enrollments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    course_id INT NOT NULL,
    enrollment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('enrolled', 'completed', 'dropped') DEFAULT 'enrolled',
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
    UNIQUE KEY unique_enrollment (student_id, course_id)
);

-- Attendance table
CREATE TABLE attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    course_id INT NOT NULL,
    attendance_date DATE NOT NULL,
    status ENUM('present', 'absent', 'late', 'excused') NOT NULL,
    notes TEXT,
    recorded_by INT NOT NULL,
    recorded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
    FOREIGN KEY (recorded_by) REFERENCES users(id),
    UNIQUE KEY unique_attendance (student_id, course_id, attendance_date)
);

-- Grades table
CREATE TABLE grades (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    course_id INT NOT NULL,
    assignment_name VARCHAR(100) NOT NULL,
    grade DECIMAL(5,2) NOT NULL,
    max_grade DECIMAL(5,2) DEFAULT 100.00,
    grade_type ENUM('assignment', 'quiz', 'midterm', 'final', 'project') NOT NULL,
    grade_date DATE NOT NULL,
    recorded_by INT NOT NULL,
    comments TEXT,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
    FOREIGN KEY (recorded_by) REFERENCES users(id)
);

-- System logs for audit trail
CREATE TABLE system_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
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

-- Insert default departments
INSERT INTO departments (name, code, description) VALUES
('Computer Science', 'CS', 'Department of Computer Science and Information Technology'),
('Business Administration', 'BA', 'Department of Business Administration and Management'),
('Engineering', 'ENG', 'Department of Engineering and Technology'),
('Medicine', 'MED', 'Department of Medicine and Health Sciences'),
('Education', 'EDU', 'Department of Education and Pedagogy');

-- Insert default admin user (password: admin123)
INSERT INTO users (username, email, password_hash, role, full_name, phone, status) VALUES
('admin', 'admin@rastanman.edu.et', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'System Administrator', '+251911000000', 'active');

-- Insert default teacher (Biniyam Birhane) (password: teacher123)
INSERT INTO users (username, email, password_hash, role, full_name, phone, status) VALUES
('biniyam2121', 'bbiniyam887@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'teacher', 'Biniyam Birhane MSc', '+251911234567', 'active');

INSERT INTO teachers (user_id, teacher_id, department_id, position, hire_date, office_number, office_hours, specialization, education, experience_years, bio, social_media) VALUES
(2, 'T2024001', 1, 'Assistant Professor', '2020-09-01', 'CS-205', 'Mon-Wed-Fri: 2:00-4:00 PM', 'Software Engineering, Database Systems', 'MSc Computer Science - Addis Ababa University', 8, 'Experienced computer science instructor with expertise in software engineering and database systems.', '{"github": "https://github.com/biniyam2121", "linkedin": "https://www.linkedin.com/in/biniyam-birhane-81935a388", "youtube": "https://youtube.com/@biniyambirhane", "twitter": "https://twitter.com/biniyambirhane"}');

-- Insert sample student (password: student123)
INSERT INTO users (username, email, password_hash, role, full_name, phone, status) VALUES
('student', 'student@rastanman.edu.et', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'Jane Doe', '+251911234568', 'active');

INSERT INTO students (user_id, student_id, department_id, year_of_study, enrollment_date, date_of_birth, gender, address, guardian_name, guardian_phone, emergency_contact, academic_year, semester, bio, social_media) VALUES
(3, 'S2024001', 1, 2, '2023-09-01', '2002-05-15', 'Female', 'Addis Ababa, Ethiopia', 'John Doe', '+251911234569', '+251911234570', '2024/25', 'Spring', 'Computer Science student passionate about programming and technology.', '{"github": "https://github.com/janedoe", "linkedin": "https://linkedin.com/in/janedoe", "instagram": "https://instagram.com/janedoe"}');

-- Insert sample courses
INSERT INTO courses (course_code, course_name, department_id, teacher_id, credits, semester, academic_year, description) VALUES
('CS101', 'Introduction to Programming', 1, 1, 3, 'Fall', '2024/25', 'Basic programming concepts using Python'),
('CS201', 'Data Structures and Algorithms', 1, 1, 4, 'Spring', '2024/25', 'Advanced data structures and algorithm design'),
('CS301', 'Database Systems', 1, 1, 3, 'Fall', '2024/25', 'Relational database design and SQL'),
('CS401', 'Software Engineering', 1, 1, 4, 'Spring', '2024/25', 'Software development methodologies and project management');

-- Insert sample enrollments
INSERT INTO enrollments (student_id, course_id) VALUES
(1, 1), (1, 2), (1, 3), (1, 4);

-- Insert sample attendance records
INSERT INTO attendance (student_id, course_id, attendance_date, status, recorded_by) VALUES
(1, 1, '2024-12-01', 'present', 2),
(1, 1, '2024-12-02', 'present', 2),
(1, 1, '2024-12-03', 'absent', 2),
(1, 2, '2024-12-01', 'present', 2),
(1, 2, '2024-12-02', 'late', 2);

-- Insert sample grades
INSERT INTO grades (student_id, course_id, assignment_name, grade, max_grade, grade_type, grade_date, recorded_by) VALUES
(1, 1, 'Assignment 1', 85.00, 100.00, 'assignment', '2024-11-15', 2),
(1, 1, 'Midterm Exam', 78.50, 100.00, 'midterm', '2024-11-20', 2),
(1, 2, 'Quiz 1', 92.00, 100.00, 'quiz', '2024-11-10', 2),
(1, 2, 'Project 1', 88.75, 100.00, 'project', '2024-11-25', 2);

-- Create indexes for better performance
CREATE INDEX idx_users_username ON users(username);
CREATE INDEX idx_users_email ON users(email);
CREATE INDEX idx_users_role ON users(role);
CREATE INDEX idx_students_student_id ON students(student_id);
CREATE INDEX idx_teachers_teacher_id ON teachers(teacher_id);
CREATE INDEX idx_attendance_date ON attendance(attendance_date);
CREATE INDEX idx_grades_date ON grades(grade_date);

-- Note: Default password for all users is 'password123'
-- Password hash corresponds to 'password123' using PHP password_hash()
-- In production, users should change their passwords immediately after first login