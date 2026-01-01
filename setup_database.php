<?php
// Database setup script for Rastanman University SMS
echo "<h1>🔧 Database Setup for Rastanman University SMS</h1>";

// Step 1: Create database connection without specifying database
try {
    $pdo_setup = new PDO("mysql:host=localhost;charset=utf8mb4", "root", "");
    $pdo_setup->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "✅ Connected to MySQL server<br>";
} catch(PDOException $e) {
    die("❌ Connection failed: " . $e->getMessage());
}

// Step 2: Create database if it doesn't exist
try {
    $pdo_setup->exec("CREATE DATABASE IF NOT EXISTS rastanman_sms");
    echo "✅ Database 'rastanman_sms' created or already exists<br>";
} catch(PDOException $e) {
    echo "❌ Error creating database: " . $e->getMessage() . "<br>";
}

// Step 3: Use the database
try {
    $pdo_setup->exec("USE rastanman_sms");
    echo "✅ Using database 'rastanman_sms'<br>";
} catch(PDOException $e) {
    echo "❌ Error selecting database: " . $e->getMessage() . "<br>";
}

// Step 4: Read and execute SQL file
try {
    $sql_file = 'database/sms_database_v2.sql';
    if (file_exists($sql_file)) {
        $sql = file_get_contents($sql_file);
        
        // Split SQL into individual statements
        $statements = array_filter(array_map('trim', explode(';', $sql)));
        
        $executed = 0;
        foreach ($statements as $statement) {
            if (!empty($statement) && !preg_match('/^--/', $statement)) {
                try {
                    $pdo_setup->exec($statement);
                    $executed++;
                } catch(PDOException $e) {
                    // Ignore errors for statements that might already exist
                    if (strpos($e->getMessage(), 'already exists') === false && 
                        strpos($e->getMessage(), 'Duplicate entry') === false) {
                        echo "⚠️ Warning: " . $e->getMessage() . "<br>";
                    }
                }
            }
        }
        echo "✅ Executed $executed SQL statements<br>";
    } else {
        echo "❌ SQL file not found: $sql_file<br>";
    }
} catch(Exception $e) {
    echo "❌ Error executing SQL: " . $e->getMessage() . "<br>";
}

// Step 5: Verify tables
echo "<h3>📋 Verifying Tables</h3>";
$required_tables = ['users', 'students', 'teachers', 'departments', 'courses', 'enrollments', 'attendance', 'grades', 'system_logs'];

foreach ($required_tables as $table) {
    try {
        $stmt = $pdo_setup->query("SHOW TABLES LIKE '$table'");
        if ($stmt->rowCount() > 0) {
            // Count records
            $count_stmt = $pdo_setup->query("SELECT COUNT(*) as count FROM $table");
            $count = $count_stmt->fetch()['count'];
            echo "✅ Table '$table' exists with $count records<br>";
        } else {
            echo "❌ Table '$table' missing<br>";
        }
    } catch (Exception $e) {
        echo "❌ Error checking table '$table': " . $e->getMessage() . "<br>";
    }
}

echo "<hr>";
echo "<h3>🎯 Next Steps</h3>";
echo "<p>1. <a href='test_db_connection.php'>🔗 Test Database Connection</a></p>";
echo "<p>2. <a href='register.php'>🔗 Try Registration Form</a></p>";
echo "<p>3. <a href='index.php'>🔗 Go to Login Page</a></p>";
echo "<p>4. <a href='admin/user_management.php'>🔗 Admin User Management</a></p>";
?>