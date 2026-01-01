<!DOCTYPE html>
<html>
<head>
    <title>Registration Debug Test</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background: #f5f5f5; }
        .test-box { background: white; padding: 20px; margin: 15px 0; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .success { border-left: 4px solid #28a745; }
        .error { border-left: 4px solid #dc3545; }
        .info { border-left: 4px solid #17a2b8; }
        .warning { border-left: 4px solid #ffc107; }
        pre { background: #f8f9fa; padding: 10px; border-radius: 4px; overflow-x: auto; }
        .btn { display: inline-block; padding: 10px 20px; margin: 5px; text-decoration: none; border-radius: 5px; color: white; }
        .btn-primary { background: #007bff; }
        .btn-success { background: #28a745; }
        .btn-danger { background: #dc3545; }
    </style>
</head>
<body>
    <h1>🔍 Registration System Debug Test</h1>
    
    <?php
    session_start();
    
    // Display session messages if any
    if (isset($_SESSION['registration_errors'])) {
        echo '<div class="test-box error">';
        echo '<h3>❌ Registration Errors Found:</h3>';
        echo '<ul>';
        foreach ($_SESSION['registration_errors'] as $error) {
            echo '<li>' . htmlspecialchars($error) . '</li>';
        }
        echo '</ul>';
        unset($_SESSION['registration_errors']);
        echo '</div>';
    }
    
    if (isset($_SESSION['registration_success'])) {
        echo '<div class="test-box success">';
        echo '<h3>✅ Registration Success:</h3>';
        echo '<p>' . htmlspecialchars($_SESSION['registration_success']) . '</p>';
        unset($_SESSION['registration_success']);
        echo '</div>';
    }
    ?>
    
    <div class="test-box info">
        <h3>📁 File Check Results:</h3>
        <p><strong>register.php exists:</strong> <?php echo file_exists('register.php') ? '✅ YES' : '❌ NO'; ?></p>
        <p><strong>register_process.php exists:</strong> <?php echo file_exists('php/register_process.php') ? '✅ YES' : '❌ NO'; ?></p>
        <p><strong>config.php exists:</strong> <?php echo file_exists('php/config.php') ? '✅ YES' : '❌ NO'; ?></p>
        <p><strong>Database SQL exists:</strong> <?php echo file_exists('database/sms_database_v2.sql') ? '✅ YES' : '❌ NO'; ?></p>
    </div>

    <div class="test-box info">
        <h3>🔗 Quick Navigation:</h3>
        <a href="setup_database.php" class="btn btn-primary">🔧 Setup Database</a>
        <a href="test_db_connection.php" class="btn btn-primary">🔍 Test DB Connection</a>
        <a href="register.php" class="btn btn-success">📝 Registration Form</a>
        <a href="index.php" class="btn btn-success">🏠 Login Page</a>
        <a href="admin/user_management.php" class="btn btn-danger">👨‍💼 User Management</a>
    </div>

    <div class="test-box warning">
        <h3>⚠️ Common Issues & Solutions:</h3>
        <ol>
            <li><strong>Database not found:</strong> Run <a href="setup_database.php">setup_database.php</a> first</li>
            <li><strong>XAMPP not running:</strong> Start Apache and MySQL in XAMPP Control Panel</li>
            <li><strong>Permission errors:</strong> Check file permissions in htdocs folder</li>
            <li><strong>Form not submitting:</strong> Check browser console for JavaScript errors</li>
        </ol>
    </div>

    <div class="test-box info">
        <h3>🖥️ System Information:</h3>
        <p><strong>PHP Version:</strong> <?php echo phpversion(); ?></p>
        <p><strong>Server:</strong> <?php echo $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown'; ?></p>
        <p><strong>Document Root:</strong> <?php echo $_SERVER['DOCUMENT_ROOT'] ?? 'Unknown'; ?></p>
        <p><strong>Current Directory:</strong> <?php echo __DIR__; ?></p>
        <p><strong>Session Status:</strong> <?php echo session_status() === PHP_SESSION_ACTIVE ? '✅ Active' : '❌ Inactive'; ?></p>
    </div>

    <?php
    // Test database connection
    echo '<div class="test-box info">';
    echo '<h3>🗄️ Database Connection Test:</h3>';
    try {
        require_once 'php/config.php';
        echo '<p>✅ Config loaded successfully</p>';
        
        if (isset($pdo)) {
            echo '<p>✅ PDO connection established</p>';
            
            // Test basic query
            $stmt = $pdo->query("SELECT DATABASE() as db_name");
            $result = $stmt->fetch();
            echo '<p>✅ Connected to database: <strong>' . $result['db_name'] . '</strong></p>';
            
            // Check tables
            $stmt = $pdo->query("SHOW TABLES");
            $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
            echo '<p>✅ Found ' . count($tables) . ' tables: ' . implode(', ', $tables) . '</p>';
            
        } else {
            echo '<p>❌ PDO connection not found</p>';
        }
    } catch (Exception $e) {
        echo '<p>❌ Database error: ' . htmlspecialchars($e->getMessage()) . '</p>';
        echo '<p>💡 <a href="setup_database.php">Click here to setup database</a></p>';
    }
    echo '</div>';
    ?>

    <div class="test-box info">
        <h3>📋 Test Registration Form Data:</h3>
        <p>Use this sample data to test the registration form:</p>
        <pre>
Full Name: John Doe
Email: john.doe@test.com
Phone: +251911123456
Date of Birth: 1995-01-01
Gender: Male
Username: johndoe
Password: password123
Confirm Password: password123
Role: Student
Department: Computer Science
Year of Study: 2nd Year
Address: Addis Ababa, Ethiopia
        </pre>
    </div>
</body>
</html>