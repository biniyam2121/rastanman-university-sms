<?php
// Check database structure and identify column issues
session_start();

echo "<h1>🔍 Database Structure Analysis</h1>";
echo "<style>
body { font-family: Arial, sans-serif; padding: 20px; background: #f5f5f5; }
.box { background: white; padding: 20px; margin: 15px 0; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
.error { border-left: 4px solid #dc3545; }
.success { border-left: 4px solid #28a745; }
.info { border-left: 4px solid #17a2b8; }
table { width: 100%; border-collapse: collapse; margin: 10px 0; }
th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
th { background: #f8f9fa; }
pre { background: #f8f9fa; padding: 10px; border-radius: 4px; overflow-x: auto; }
</style>";

try {
    require_once 'php/config.php';
    echo "<div class='box success'><h3>✅ Database Connection Successful</h3></div>";
    
    // Check if database exists and is selected
    $stmt = $pdo->query("SELECT DATABASE() as current_db");
    $result = $stmt->fetch();
    echo "<div class='box info'><h3>📊 Current Database: " . ($result['current_db'] ?? 'None') . "</h3></div>";
    
    // List all tables
    echo "<div class='box info'>";
    echo "<h3>📋 Available Tables:</h3>";
    $stmt = $pdo->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    if (empty($tables)) {
        echo "<p class='error'>❌ No tables found! Database needs to be set up.</p>";
        echo "<p><strong>Solution:</strong> Run the SQL file to create tables.</p>";
    } else {
        echo "<ul>";
        foreach ($tables as $table) {
            echo "<li>✅ $table</li>";
        }
        echo "</ul>";
    }
    echo "</div>";
    
    // Check users table structure
    if (in_array('users', $tables)) {
        echo "<div class='box info'>";
        echo "<h3>👥 Users Table Structure:</h3>";
        $stmt = $pdo->query("DESCRIBE users");
        $columns = $stmt->fetchAll();
        
        echo "<table>";
        echo "<tr><th>Column</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th></tr>";
        foreach ($columns as $column) {
            echo "<tr>";
            echo "<td>" . $column['Field'] . "</td>";
            echo "<td>" . $column['Type'] . "</td>";
            echo "<td>" . $column['Null'] . "</td>";
            echo "<td>" . $column['Key'] . "</td>";
            echo "<td>" . $column['Default'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
        echo "</div>";
    }
    
    // Check students table structure
    if (in_array('students', $tables)) {
        echo "<div class='box info'>";
        echo "<h3>🎓 Students Table Structure:</h3>";
        $stmt = $pdo->query("DESCRIBE students");
        $columns = $stmt->fetchAll();
        
        echo "<table>";
        echo "<tr><th>Column</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th></tr>";
        foreach ($columns as $column) {
            echo "<tr>";
            echo "<td>" . $column['Field'] . "</td>";
            echo "<td>" . $column['Type'] . "</td>";
            echo "<td>" . $column['Null'] . "</td>";
            echo "<td>" . $column['Key'] . "</td>";
            echo "<td>" . $column['Default'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
        echo "</div>";
    }
    
    // Check teachers table structure
    if (in_array('teachers', $tables)) {
        echo "<div class='box info'>";
        echo "<h3>👨‍🏫 Teachers Table Structure:</h3>";
        $stmt = $pdo->query("DESCRIBE teachers");
        $columns = $stmt->fetchAll();
        
        echo "<table>";
        echo "<tr><th>Column</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th></tr>";
        foreach ($columns as $column) {
            echo "<tr>";
            echo "<td>" . $column['Field'] . "</td>";
            echo "<td>" . $column['Type'] . "</td>";
            echo "<td>" . $column['Null'] . "</td>";
            echo "<td>" . $column['Key'] . "</td>";
            echo "<td>" . $column['Default'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
        echo "</div>";
    }
    
    // Check departments table
    if (in_array('departments', $tables)) {
        echo "<div class='box info'>";
        echo "<h3>🏢 Departments Table Data:</h3>";
        $stmt = $pdo->query("SELECT * FROM departments");
        $departments = $stmt->fetchAll();
        
        if (empty($departments)) {
            echo "<p class='error'>❌ No departments found! This will cause registration errors.</p>";
        } else {
            echo "<table>";
            echo "<tr><th>ID</th><th>Name</th><th>Code</th></tr>";
            foreach ($departments as $dept) {
                echo "<tr>";
                echo "<td>" . $dept['id'] . "</td>";
                echo "<td>" . $dept['name'] . "</td>";
                echo "<td>" . $dept['code'] . "</td>";
                echo "</tr>";
            }
            echo "</table>";
        }
        echo "</div>";
    }
    
    // Test a sample registration query
    echo "<div class='box info'>";
    echo "<h3>🧪 Test Registration Query:</h3>";
    
    try {
        // Test users table insert
        $test_stmt = $pdo->prepare("INSERT INTO users (username, email, password_hash, role, full_name, phone, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
        echo "<p>✅ Users table INSERT query syntax is valid</p>";
        
        // Test students table insert
        $test_stmt = $pdo->prepare("INSERT INTO students (user_id, student_id, department_id, year_of_study, enrollment_date, date_of_birth, gender, address, academic_year, semester) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        echo "<p>✅ Students table INSERT query syntax is valid</p>";
        
        // Test teachers table insert
        $test_stmt = $pdo->prepare("INSERT INTO teachers (user_id, teacher_id, department_id, position, hire_date, education, specialization, experience_years) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        echo "<p>✅ Teachers table INSERT query syntax is valid</p>";
        
    } catch (Exception $e) {
        echo "<p class='error'>❌ Query syntax error: " . htmlspecialchars($e->getMessage()) . "</p>";
    }
    echo "</div>";
    
} catch (Exception $e) {
    echo "<div class='box error'>";
    echo "<h3>❌ Database Error:</h3>";
    echo "<p>" . htmlspecialchars($e->getMessage()) . "</p>";
    echo "</div>";
}

// Show recent error logs if any
if (isset($_SESSION['registration_errors'])) {
    echo "<div class='box error'>";
    echo "<h3>🚨 Recent Registration Errors:</h3>";
    echo "<ul>";
    foreach ($_SESSION['registration_errors'] as $error) {
        echo "<li>" . htmlspecialchars($error) . "</li>";
    }
    echo "</ul>";
    unset($_SESSION['registration_errors']);
    echo "</div>";
}

echo "<div class='box info'>";
echo "<h3>🔗 Quick Actions:</h3>";
echo "<p><a href='register.php' style='color: #007bff; text-decoration: none;'>📝 Try Registration Form</a></p>";
echo "<p><a href='debug_registration.php' style='color: #007bff; text-decoration: none;'>🔍 Debug Registration</a></p>";
echo "<p><a href='index.php' style='color: #007bff; text-decoration: none;'>🏠 Back to Login</a></p>";
echo "</div>";
?>