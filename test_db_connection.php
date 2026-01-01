<?php
// Test database connection and registration system
session_start();

echo "<h1>🔍 Database Connection Test</h1>";

// Test 1: Include config file
echo "<h3>Test 1: Config File</h3>";
try {
    require_once 'php/config.php';
    echo "✅ Config file loaded successfully<br>";
    echo "✅ Database name: " . DB_NAME . "<br>";
} catch (Exception $e) {
    echo "❌ Config file error: " . $e->getMessage() . "<br>";
}

// Test 2: Database connection
echo "<h3>Test 2: Database Connection</h3>";
try {
    if (isset($pdo)) {
        echo "✅ PDO connection established<br>";
        
        // Test query
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM users");
        $result = $stmt->fetch();
        echo "✅ Users table accessible, found " . $result['count'] . " users<br>";
        
        // Test departments
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM departments");
        $result = $stmt->fetch();
        echo "✅ Departments table accessible, found " . $result['count'] . " departments<br>";
        
    } else {
        echo "❌ PDO connection not found<br>";
    }
} catch (Exception $e) {
    echo "❌ Database error: " . $e->getMessage() . "<br>";
}

// Test 3: Registration form simulation
echo "<h3>Test 3: Registration Process Simulation</h3>";
try {
    // Simulate form data
    $test_data = [
        'full_name' => 'Test User',
        'email' => 'test' . time() . '@test.com',
        'phone' => '+251911000001',
        'date_of_birth' => '1995-01-01',
        'gender' => 'Male',
        'username' => 'testuser' . time(),
        'password' => 'password123',
        'confirm_password' => 'password123',
        'role' => 'student',
        'department_id' => '1',
        'year_of_study' => '2',
        'address' => 'Test Address'
    ];
    
    echo "✅ Test data prepared<br>";
    echo "✅ Username: " . $test_data['username'] . "<br>";
    echo "✅ Email: " . $test_data['email'] . "<br>";
    
    // Test password hashing
    $hash = password_hash($test_data['password'], PASSWORD_DEFAULT);
    echo "✅ Password hashing works<br>";
    
    // Test verification
    if (password_verify($test_data['password'], $hash)) {
        echo "✅ Password verification works<br>";
    } else {
        echo "❌ Password verification failed<br>";
    }
    
} catch (Exception $e) {
    echo "❌ Registration simulation error: " . $e->getMessage() . "<br>";
}

// Test 4: Check required tables
echo "<h3>Test 4: Required Tables Check</h3>";
$required_tables = ['users', 'students', 'teachers', 'departments', 'system_logs'];
foreach ($required_tables as $table) {
    try {
        $stmt = $pdo->query("SHOW TABLES LIKE '$table'");
        if ($stmt->rowCount() > 0) {
            echo "✅ Table '$table' exists<br>";
        } else {
            echo "❌ Table '$table' missing<br>";
        }
    } catch (Exception $e) {
        echo "❌ Error checking table '$table': " . $e->getMessage() . "<br>";
    }
}

echo "<hr>";
echo "<p><a href='register.php'>🔗 Go to Registration Form</a></p>";
echo "<p><a href='index.php'>🔗 Go to Login Page</a></p>";
?>