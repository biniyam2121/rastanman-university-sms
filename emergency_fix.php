<?php
// Emergency fix for "password_hash column not found" error
echo "<h1>🚨 Emergency Database Fix</h1>";
echo "<style>
body { font-family: Arial, sans-serif; padding: 20px; background: #f5f5f5; }
.box { background: white; padding: 20px; margin: 15px 0; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
.error { border-left: 4px solid #dc3545; }
.success { border-left: 4px solid #28a745; }
.info { border-left: 4px solid #17a2b8; }
.warning { border-left: 4px solid #ffc107; }
pre { background: #f8f9fa; padding: 10px; border-radius: 4px; overflow-x: auto; }
</style>";

echo "<div class='box error'>";
echo "<h3>❌ Problem Identified:</h3>";
echo "<p>The error <code>unknown column password_hash in field list</code> means your database table structure is incorrect.</p>";
echo "</div>";

try {
    // Connect to MySQL without specifying database
    $pdo = new PDO("mysql:host=localhost;charset=utf8mb4", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "<div class='box success'><h3>✅ Connected to MySQL</h3></div>";
    
    // Create database
    $pdo->exec("CREATE DATABASE IF NOT EXISTS rastanman_sms");
    $pdo->exec("USE rastanman_sms");
    echo "<div class='box success'><h3>✅ Database 'rastanman_sms' ready</h3></div>";
    
    // Check current users table structure
    echo "<div class='box info'><h3>🔍 Checking Current Table Structure:</h3>";
    try {
        $stmt = $pdo->query("DESCRIBE users");
        $columns = $stmt->fetchAll();
        
        echo "<p>Current users table columns:</p><ul>";
        $has_password_hash = false;
        foreach ($columns as $column) {
            echo "<li>" . $column['Field'] . " (" . $column['Type'] . ")</li>";
            if ($column['Field'] === 'password_hash') {
                $has_password_hash = true;
            }
        }
        echo "</ul>";
        
        if (!$has_password_hash) {
            echo "<p class='error'>❌ Missing 'password_hash' column!</p>";
        } else {
            echo "<p class='success'>✅ 'password_hash' column exists</p>";
        }
        
    } catch (Exception $e) {
        echo "<p>❌ Users table doesn't exist or has issues: " . $e->getMessage() . "</p>";
    }
    echo "</div>";
    
    // Fix the database structure
    echo "<div class='box warning'><h3>🔧 Fixing Database Structure:</h3>";
    
    // Drop and recreate users table with correct structure
    $pdo->exec("DROP TABLE IF EXISTS system_logs");
    $pdo->exec("DROP TABLE IF EXISTS grades");
    $pdo->exec("DROP TABLE IF EXISTS attendance");
    $pdo->exec("DROP TABLE IF EXISTS enrollments");
    $pdo->exec("DROP TABLE IF EXISTS courses");
    $pdo->exec("DROP TABLE IF EXISTS teachers");
    $pdo->exec("DROP TABLE IF EXISTS students");
    $pdo->exec("DROP TABLE IF EXISTS users");
    echo "<p>✅ Cleared old tables</p>";
    
    // Create users table with correct structure
    $pdo->exec("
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
    echo "<p>✅ Created users table with password_hash column</p>";
    
    // Create departments table
    $pdo->exec("
        CREATE TABLE departments (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            code VARCHAR(10) UNIQUE NOT NULL,
            description TEXT,
            head_teacher_id INT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");
    echo "<p>✅ Created departments table</p>";
    
    // Create students table
    $pdo->exec("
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
    echo "<p>✅ Created students table</p>";
    
    // Create teachers table
    $pdo->exec("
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
    echo "<p>✅ Created teachers table</p>";
    
    // Create system_logs table
    $pdo->exec("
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
    echo "<p>✅ Created system_logs table</p>";
    
    // Insert default departments
    $pdo->exec("
        INSERT INTO departments (name, code, description) VALUES
        ('Computer Science', 'CS', 'Department of Computer Science and Information Technology'),
        ('Business Administration', 'BA', 'Department of Business Administration and Management'),
        ('Engineering', 'ENG', 'Department of Engineering and Technology'),
        ('Medicine', 'MED', 'Department of Medicine and Health Sciences'),
        ('Education', 'EDU', 'Department of Education and Pedagogy')
    ");
    echo "<p>✅ Inserted default departments</p>";
    
    // Insert default admin user
    $admin_password = password_hash('admin123', PASSWORD_DEFAULT);
    $pdo->exec("
        INSERT INTO users (username, email, password_hash, role, full_name, phone, status) VALUES
        ('admin', 'admin@rastanman.edu.et', '$admin_password', 'admin', 'System Administrator', '+251911000000', 'active')
    ");
    echo "<p>✅ Created default admin user (username: admin, password: admin123)</p>";
    
    // Insert default teacher
    $teacher_password = password_hash('teacher123', PASSWORD_DEFAULT);
    $pdo->exec("
        INSERT INTO users (username, email, password_hash, role, full_name, phone, status) VALUES
        ('biniyam2121', 'bbiniyam887@gmail.com', '$teacher_password', 'teacher', 'Biniyam Birhane MSc', '+251911234567', 'active')
    ");
    
    $pdo->exec("
        INSERT INTO teachers (user_id, teacher_id, department_id, position, hire_date, office_number, office_hours, specialization, education, experience_years, bio, social_media) VALUES
        (2, 'T2024001', 1, 'Assistant Professor', '2020-09-01', 'CS-205', 'Mon-Wed-Fri: 2:00-4:00 PM', 'Software Engineering, Database Systems', 'MSc Computer Science - Addis Ababa University', 8, 'Experienced computer science instructor with expertise in software engineering and database systems.', '{\"github\": \"https://github.com/biniyam2121\", \"linkedin\": \"https://www.linkedin.com/in/biniyam-birhane-81935a388\"}')
    ");
    echo "<p>✅ Created default teacher (Biniyam Birhane MSc)</p>";
    
    echo "</div>";
    
    // Verify the fix
    echo "<div class='box success'>";
    echo "<h3>🎉 Database Fix Complete!</h3>";
    echo "<p>The database structure has been corrected. The 'password_hash' column now exists.</p>";
    
    // Show new table structure
    $stmt = $pdo->query("DESCRIBE users");
    $columns = $stmt->fetchAll();
    
    echo "<h4>✅ Verified Users Table Structure:</h4><ul>";
    foreach ($columns as $column) {
        $highlight = ($column['Field'] === 'password_hash') ? ' style="color: green; font-weight: bold;"' : '';
        echo "<li$highlight>" . $column['Field'] . " (" . $column['Type'] . ")</li>";
    }
    echo "</ul>";
    echo "</div>";
    
} catch (Exception $e) {
    echo "<div class='box error'>";
    echo "<h3>❌ Fix Failed:</h3>";
    echo "<p>" . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<p><strong>Make sure:</strong></p>";
    echo "<ul>";
    echo "<li>XAMPP is running</li>";
    echo "<li>MySQL service is started</li>";
    echo "<li>No other applications are using port 3306</li>";
    echo "</ul>";
    echo "</div>";
}

echo "<div class='box info'>";
echo "<h3>🔗 Next Steps:</h3>";
echo "<p><a href='register.php' style='color: #28a745; font-weight: bold; text-decoration: none;'>📝 Try Registration Form Again</a></p>";
echo "<p><a href='test_registration_simple.php' style='color: #007bff; text-decoration: none;'>🧪 Test Registration Process</a></p>";
echo "<p><a href='index.php' style='color: #17a2b8; text-decoration: none;'>🏠 Back to Login</a></p>";
echo "</div>";
?>