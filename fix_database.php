<?php
// Fix database setup for Rastanman University SMS
echo "<h1>🔧 Database Fix & Setup</h1>";
echo "<style>
body { font-family: Arial, sans-serif; padding: 20px; background: #f5f5f5; }
.box { background: white; padding: 20px; margin: 15px 0; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
.error { border-left: 4px solid #dc3545; }
.success { border-left: 4px solid #28a745; }
.info { border-left: 4px solid #17a2b8; }
.warning { border-left: 4px solid #ffc107; }
</style>";

try {
    // Step 1: Connect to MySQL without database
    $pdo_setup = new PDO("mysql:host=localhost;charset=utf8mb4", "root", "");
    $pdo_setup->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "<div class='box success'><h3>✅ Connected to MySQL Server</h3></div>";
    
    // Step 2: Create database
    $pdo_setup->exec("CREATE DATABASE IF NOT EXISTS rastanman_sms");
    echo "<div class='box success'><h3>✅ Database 'rastanman_sms' created</h3></div>";
    
    // Step 3: Use database
    $pdo_setup->exec("USE rastanman_sms");
    echo "<div class='box success'><h3>✅ Using database 'rastanman_sms'</h3></div>";
    
    // Step 4: Drop existing tables to avoid conflicts
    $tables_to_drop = ['system_logs', 'grades', 'attendance', 'enrollments', 'courses', 'teachers', 'students', 'users', 'departments'];
    foreach ($tables_to_drop as $table) {
        try {
            $pdo_setup->exec("DROP TABLE IF EXISTS $table");
        } catch (Exception $e) {
            // Ignore errors
        }
    }
    echo "<div class='box info'><h3>🗑️ Cleared existing tables</h3></div>";
    
    // Step 5: Create tables with correct structure
    
    // Users table
    $pdo_setup->exec("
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
        )
    ");
    echo "<div class='box success'><h3>✅ Created users table</h3></div>";
    
    // Departments table
    $pdo_setup->exec("
        CREATE TABLE departments (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            code VARCHAR(10) UNIQUE NOT NULL,
            description TEXT,
            head_teacher_id INT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");
    echo "<div class='box success'><h3>✅ Created departments table</h3></div>";
    
    // Students table
    $pdo_setup->exec("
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
        )
    ");
    echo "<div class='box success'><h3>✅ Created students table</h3></div>";
    
    // Teachers table
    $pdo_setup->exec("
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
        )
    ");
    echo "<div class='box success'><h3>✅ Created teachers table</h3></div>";
    
    // System logs table
    $pdo_setup->exec("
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
        )
    ");
    echo "<div class='box success'><h3>✅ Created system_logs table</h3></div>";
    
    // Step 6: Insert default departments
    $pdo_setup->exec("
        INSERT INTO departments (name, code, description) VALUES
        ('Computer Science', 'CS', 'Department of Computer Science and Information Technology'),
        ('Business Administration', 'BA', 'Department of Business Administration and Management'),
        ('Engineering', 'ENG', 'Department of Engineering and Technology'),
        ('Medicine', 'MED', 'Department of Medicine and Health Sciences'),
        ('Education', 'EDU', 'Department of Education and Pedagogy')
    ");
    echo "<div class='box success'><h3>✅ Inserted default departments</h3></div>";
    
    // Step 7: Insert default admin user
    $admin_password = password_hash('admin123', PASSWORD_DEFAULT);
    $pdo_setup->exec("
        INSERT INTO users (username, email, password_hash, role, full_name, phone, status) VALUES
        ('admin', 'admin@rastanman.edu.et', '$admin_password', 'admin', 'System Administrator', '+251911000000', 'active')
    ");
    echo "<div class='box success'><h3>✅ Created default admin user</h3></div>";
    
    // Step 8: Insert default teacher (Biniyam Birhane)
    $teacher_password = password_hash('teacher123', PASSWORD_DEFAULT);
    $pdo_setup->exec("
        INSERT INTO users (username, email, password_hash, role, full_name, phone, status) VALUES
        ('biniyam2121', 'bbiniyam887@gmail.com', '$teacher_password', 'teacher', 'Biniyam Birhane MSc', '+251911234567', 'active')
    ");
    
    $pdo_setup->exec("
        INSERT INTO teachers (user_id, teacher_id, department_id, position, hire_date, office_number, office_hours, specialization, education, experience_years, bio, social_media) VALUES
        (2, 'T2024001', 1, 'Assistant Professor', '2020-09-01', 'CS-205', 'Mon-Wed-Fri: 2:00-4:00 PM', 'Software Engineering, Database Systems', 'MSc Computer Science - Addis Ababa University', 8, 'Experienced computer science instructor with expertise in software engineering and database systems.', '{\"github\": \"https://github.com/biniyam2121\", \"linkedin\": \"https://www.linkedin.com/in/biniyam-birhane-81935a388\"}')
    ");
    echo "<div class='box success'><h3>✅ Created default teacher (Biniyam Birhane MSc)</h3></div>";
    
    // Step 9: Insert default student
    $student_password = password_hash('student123', PASSWORD_DEFAULT);
    $pdo_setup->exec("
        INSERT INTO users (username, email, password_hash, role, full_name, phone, status) VALUES
        ('student', 'student@rastanman.edu.et', '$student_password', 'student', 'Jane Doe', '+251911234568', 'active')
    ");
    
    $pdo_setup->exec("
        INSERT INTO students (user_id, student_id, department_id, year_of_study, enrollment_date, date_of_birth, gender, address, guardian_name, guardian_phone, emergency_contact, academic_year, semester, bio, social_media) VALUES
        (3, 'S2024001', 1, 2, '2023-09-01', '2002-05-15', 'Female', 'Addis Ababa, Ethiopia', 'John Doe', '+251911234569', '+251911234570', '2024/25', 'Spring', 'Computer Science student passionate about programming and technology.', '{\"github\": \"https://github.com/janedoe\", \"linkedin\": \"https://linkedin.com/in/janedoe\"}')
    ");
    echo "<div class='box success'><h3>✅ Created default student</h3></div>";
    
    echo "<div class='box success'>";
    echo "<h3>🎉 Database Setup Complete!</h3>";
    echo "<p>The database has been successfully set up with all required tables and default data.</p>";
    echo "</div>";
    
    echo "<div class='box info'>";
    echo "<h3>🔗 Next Steps:</h3>";
    echo "<p><a href='check_database_structure.php' style='color: #007bff;'>🔍 Verify Database Structure</a></p>";
    echo "<p><a href='register.php' style='color: #28a745;'>📝 Test Registration Form</a></p>";
    echo "<p><a href='index.php' style='color: #17a2b8;'>🏠 Go to Login Page</a></p>";
    echo "</div>";
    
} catch (Exception $e) {
    echo "<div class='box error'>";
    echo "<h3>❌ Database Setup Error:</h3>";
    echo "<p>" . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<p><strong>Common Solutions:</strong></p>";
    echo "<ul>";
    echo "<li>Make sure XAMPP is running</li>";
    echo "<li>Start Apache and MySQL services in XAMPP Control Panel</li>";
    echo "<li>Check if port 3306 is available</li>";
    echo "</ul>";
    echo "</div>";
}
?>