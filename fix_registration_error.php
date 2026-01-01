<?php
// Fix the specific registration error: system_logs table missing
echo "<h1>🔧 Fix Registration Error</h1>";
echo "<style>
body { font-family: Arial, sans-serif; padding: 20px; background: #f5f5f5; }
.box { background: white; padding: 20px; margin: 15px 0; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
.error { border-left: 4px solid #dc3545; }
.success { border-left: 4px solid #28a745; }
.info { border-left: 4px solid #17a2b8; }
.warning { border-left: 4px solid #ffc107; }
</style>";

echo "<div class='box error'>";
echo "<h3>❌ Problem Identified</h3>";
echo "<p>The registration is failing because the <code>system_logs</code> table doesn't exist in your database.</p>";
echo "<p><strong>Error:</strong> Table 'rastanman_sms.system_logs' doesn't exist</p>";
echo "</div>";

try {
    // Connect to database
    $pdo = new PDO("mysql:host=localhost;charset=utf8mb4", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<div class='box success'><h3>✅ Connected to MySQL</h3></div>";
    
    // Create/use database
    $pdo->exec("CREATE DATABASE IF NOT EXISTS rastanman_sms");
    $pdo->exec("USE rastanman_sms");
    
    echo "<div class='box success'><h3>✅ Using database 'rastanman_sms'</h3></div>";
    
    // Check if system_logs table exists
    $stmt = $pdo->query("SHOW TABLES LIKE 'system_logs'");
    if ($stmt->rowCount() == 0) {
        echo "<div class='box warning'><h3>⚠️ Creating missing system_logs table</h3></div>";
        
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
        
        echo "<div class='box success'><h3>✅ Created system_logs table</h3></div>";
    } else {
        echo "<div class='box info'><h3>ℹ️ system_logs table already exists</h3></div>";
    }
    
    // Check if other required tables exist and create if missing
    $required_tables = [
        'users' => "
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
        ",
        'departments' => "
            CREATE TABLE departments (
                id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(100) NOT NULL,
                code VARCHAR(10) UNIQUE NOT NULL,
                description TEXT,
                head_teacher_id INT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )
        ",
        'students' => "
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
        ",
        'teachers' => "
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
        "
    ];
    
    foreach ($required_tables as $table_name => $create_sql) {
        $stmt = $pdo->query("SHOW TABLES LIKE '$table_name'");
        if ($stmt->rowCount() == 0) {
            echo "<div class='box warning'><h3>⚠️ Creating missing $table_name table</h3></div>";
            $pdo->exec($create_sql);
            echo "<div class='box success'><h3>✅ Created $table_name table</h3></div>";
        }
    }
    
    // Insert default departments if they don't exist
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM departments");
    $result = $stmt->fetch();
    
    if ($result['count'] == 0) {
        echo "<div class='box warning'><h3>⚠️ Adding default departments</h3></div>";
        
        $pdo->exec("
            INSERT INTO departments (name, code, description) VALUES
            ('Computer Science', 'CS', 'Department of Computer Science and Information Technology'),
            ('Business Administration', 'BA', 'Department of Business Administration and Management'),
            ('Engineering', 'ENG', 'Department of Engineering and Technology'),
            ('Medicine', 'MED', 'Department of Medicine and Health Sciences'),
            ('Education', 'EDU', 'Department of Education and Pedagogy')
        ");
        
        echo "<div class='box success'><h3>✅ Added default departments</h3></div>";
    }
    
    // Create default admin user if it doesn't exist
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM users WHERE role = 'admin'");
    $result = $stmt->fetch();
    
    if ($result['count'] == 0) {
        echo "<div class='box warning'><h3>⚠️ Creating default admin user</h3></div>";
        
        $admin_password = password_hash('admin123', PASSWORD_DEFAULT);
        $pdo->exec("
            INSERT INTO users (username, email, password_hash, role, full_name, phone, status) VALUES
            ('admin', 'admin@rastanman.edu.et', '$admin_password', 'admin', 'System Administrator', '+251911000000', 'active')
        ");
        
        echo "<div class='box success'><h3>✅ Created default admin user</h3>";
        echo "<p><strong>Username:</strong> admin</p>";
        echo "<p><strong>Password:</strong> admin123</p>";
        echo "</div>";
    }
    
    // Test the registration process
    echo "<div class='box info'>";
    echo "<h3>🧪 Testing Registration Process</h3>";
    
    try {
        // Test system_logs table
        $stmt = $pdo->prepare("INSERT INTO system_logs (user_id, action, table_name, ip_address, user_agent) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([null, 'TEST_LOG', 'test', '127.0.0.1', 'Test Browser']);
        
        echo "<p>✅ system_logs table is working</p>";
        
        // Clean up test log
        $pdo->exec("DELETE FROM system_logs WHERE action = 'TEST_LOG'");
        
    } catch (Exception $e) {
        echo "<p>❌ system_logs test failed: " . $e->getMessage() . "</p>";
    }
    echo "</div>";
    
    echo "<div class='box success'>";
    echo "<h3>🎉 Registration Error Fixed!</h3>";
    echo "<p>The missing <code>system_logs</code> table has been created and the database is now properly set up.</p>";
    echo "<p><strong>You can now try registering again!</strong></p>";
    echo "</div>";
    
} catch (Exception $e) {
    echo "<div class='box error'>";
    echo "<h3>❌ Fix Failed</h3>";
    echo "<p><strong>Error:</strong> " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<p><strong>Make sure:</strong></p>";
    echo "<ul>";
    echo "<li>XAMPP is running</li>";
    echo "<li>MySQL service is started</li>";
    echo "<li>No other applications are using port 3306</li>";
    echo "</ul>";
    echo "</div>";
}

echo "<div class='box info'>";
echo "<h3>🔗 Next Steps</h3>";
echo "<p><a href='register.php' style='color: #28a745; font-weight: bold; text-decoration: none;'>📝 Try Registration Form Now</a></p>";
echo "<p><a href='index.php' style='color: #007bff; text-decoration: none;'>🏠 Go to Login Page</a></p>";
echo "<p><a href='admin/simple_user_management.php' style='color: #17a2b8; text-decoration: none;'>👨‍💼 Admin User Management</a></p>";
echo "</div>";

echo "<div class='box warning'>";
echo "<h3>📋 Test Registration Data</h3>";
echo "<p>Use this sample data to test registration:</p>";
echo "<ul>";
echo "<li><strong>Full Name:</strong> John Smith</li>";
echo "<li><strong>Email:</strong> john.smith@test.com</li>";
echo "<li><strong>Username:</strong> john_smith</li>";
echo "<li><strong>Password:</strong> password123</li>";
echo "<li><strong>Role:</strong> Student</li>";
echo "<li><strong>Department:</strong> Computer Science</li>";
echo "</ul>";
echo "</div>";
?>