<?php
// Simple registration test to identify the exact error
session_start();

echo "<h1>🧪 Simple Registration Test</h1>";
echo "<style>
body { font-family: Arial, sans-serif; padding: 20px; background: #f5f5f5; }
.box { background: white; padding: 20px; margin: 15px 0; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
.error { border-left: 4px solid #dc3545; }
.success { border-left: 4px solid #28a745; }
.info { border-left: 4px solid #17a2b8; }
pre { background: #f8f9fa; padding: 10px; border-radius: 4px; overflow-x: auto; }
</style>";

try {
    require_once 'php/config.php';
    echo "<div class='box success'><h3>✅ Config loaded successfully</h3></div>";
    
    // Test 1: Check if tables exist
    echo "<div class='box info'><h3>📋 Checking Tables:</h3>";
    $required_tables = ['users', 'students', 'teachers', 'departments'];
    $missing_tables = [];
    
    foreach ($required_tables as $table) {
        try {
            $stmt = $pdo->query("SHOW TABLES LIKE '$table'");
            if ($stmt->rowCount() > 0) {
                echo "<p>✅ Table '$table' exists</p>";
            } else {
                echo "<p>❌ Table '$table' missing</p>";
                $missing_tables[] = $table;
            }
        } catch (Exception $e) {
            echo "<p>❌ Error checking table '$table': " . $e->getMessage() . "</p>";
            $missing_tables[] = $table;
        }
    }
    echo "</div>";
    
    if (!empty($missing_tables)) {
        echo "<div class='box error'>";
        echo "<h3>❌ Missing Tables Found!</h3>";
        echo "<p>The following tables are missing: " . implode(', ', $missing_tables) . "</p>";
        echo "<p><strong>Solution:</strong> <a href='fix_database.php'>Run Database Fix Script</a></p>";
        echo "</div>";
    } else {
        // Test 2: Try a simple registration
        echo "<div class='box info'><h3>🧪 Testing Registration Process:</h3>";
        
        try {
            // Test data
            $test_username = 'testuser_' . time();
            $test_email = 'test_' . time() . '@test.com';
            $test_password = password_hash('password123', PASSWORD_DEFAULT);
            
            // Test users table insert
            $stmt = $pdo->prepare("INSERT INTO users (username, email, password_hash, role, full_name, phone, status) VALUES (?, ?, ?, ?, ?, ?, 'pending')");
            $stmt->execute([$test_username, $test_email, $test_password, 'student', 'Test User', '+251911000001']);
            $user_id = $pdo->lastInsertId();
            echo "<p>✅ Users table insert successful (User ID: $user_id)</p>";
            
            // Test students table insert
            $student_id = 'S' . date('Y') . '999';
            $stmt = $pdo->prepare("INSERT INTO students (user_id, student_id, department_id, year_of_study, enrollment_date, date_of_birth, gender, address, academic_year, semester) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$user_id, $student_id, 1, 2, date('Y-m-d'), '1995-01-01', 'Male', 'Test Address', '2024/25', 'Fall']);
            echo "<p>✅ Students table insert successful</p>";
            
            // Clean up test data
            $pdo->exec("DELETE FROM students WHERE user_id = $user_id");
            $pdo->exec("DELETE FROM users WHERE id = $user_id");
            echo "<p>✅ Test data cleaned up</p>";
            
            echo "<p><strong>🎉 Registration process should work correctly!</strong></p>";
            
        } catch (Exception $e) {
            echo "<p>❌ Registration test failed: " . htmlspecialchars($e->getMessage()) . "</p>";
            echo "<pre>" . htmlspecialchars($e->getTraceAsString()) . "</pre>";
        }
        echo "</div>";
    }
    
} catch (Exception $e) {
    echo "<div class='box error'>";
    echo "<h3>❌ Database Connection Error:</h3>";
    echo "<p>" . htmlspecialchars($e->getMessage()) . "</p>";
    echo "</div>";
}

echo "<div class='box info'>";
echo "<h3>📋 Sample Registration Data (Each User Must Be Unique!)</h3>";
echo "<p><strong>⚠️ Important:</strong> Each student/teacher should register with their own unique information!</p>";
echo "<div style='display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin: 20px 0;'>";

echo "<div style='background: #e3f2fd; padding: 15px; border-radius: 8px;'>";
echo "<h4>👨‍🎓 Sample Student 1:</h4>";
echo "<pre style='font-size: 12px;'>";
echo "Full Name: Ahmed Hassan\n";
echo "Email: ahmed.hassan@student.com\n";
echo "Username: ahmed_hassan\n";
echo "Password: ahmed123\n";
echo "Role: Student\n";
echo "Department: Computer Science\n";
echo "Year: 2nd Year";
echo "</pre>";
echo "</div>";

echo "<div style='background: #f3e5f5; padding: 15px; border-radius: 8px;'>";
echo "<h4>👩‍🎓 Sample Student 2:</h4>";
echo "<pre style='font-size: 12px;'>";
echo "Full Name: Fatima Ali\n";
echo "Email: fatima.ali@student.com\n";
echo "Username: fatima_ali\n";
echo "Password: fatima123\n";
echo "Role: Student\n";
echo "Department: Business Administration\n";
echo "Year: 1st Year";
echo "</pre>";
echo "</div>";

echo "</div>";
echo "<p><em>🎯 Each registered user will have their own personalized dashboard with their own data!</em></p>";
echo "<p><strong>📖 Learn More:</strong> <a href='user_personalization_guide.php'>View Complete Personalization Guide</a></p>";
echo "</div>";
?>

echo "<div class='box info'>";
echo "<h3>🔗 Quick Actions:</h3>";
echo "<p><a href='fix_database.php' style='color: #dc3545; font-weight: bold;'>🔧 Fix Database (Run This First!)</a></p>";
echo "<p><a href='user_personalization_guide.php' style='color: #28a745; font-weight: bold;'>👥 View Personalization Guide</a></p>";
echo "<p><a href='check_database_structure.php' style='color: #007bff;'>🔍 Check Database Structure</a></p>";
echo "<p><a href='register.php' style='color: #28a745;'>📝 Try Registration Form</a></p>";
echo "<p><a href='index.php' style='color: #17a2b8;'>🏠 Back to Login</a></p>";
echo "</div>";
?>