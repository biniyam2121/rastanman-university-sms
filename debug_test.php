<?php
echo "<h1>Debug Test - Rastanman SMS</h1>";

// Test 1: PHP is working
echo "<h2>✅ PHP is working!</h2>";
echo "<p>Current time: " . date('Y-m-d H:i:s') . "</p>";

// Test 2: Check if we can start sessions
session_start();
echo "<h2>✅ Sessions are working!</h2>";
echo "<p>Session ID: " . session_id() . "</p>";

// Test 3: Check POST data
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    echo "<h2>📨 POST Data Received:</h2>";
    echo "<pre>";
    print_r($_POST);
    echo "</pre>";
    
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? '';
    
    echo "<h3>Form Values:</h3>";
    echo "<p>Username: '$username'</p>";
    echo "<p>Password: '$password'</p>";
    echo "<p>Role: '$role'</p>";
    
    // Test demo credentials
    $demo_users = [
        'admin' => ['password' => 'admin123', 'role' => 'admin'],
        'teacher' => ['password' => 'teacher123', 'role' => 'teacher'],
        'student' => ['password' => 'student123', 'role' => 'student']
    ];
    
    if (isset($demo_users[$username]) && 
        $demo_users[$username]['password'] === $password && 
        $demo_users[$username]['role'] === $role) {
        echo "<h2 style='color: green;'>✅ CREDENTIALS MATCH!</h2>";
        echo "<p>Login should work. Creating session...</p>";
        
        $_SESSION['username'] = $username;
        $_SESSION['role'] = $role;
        $_SESSION['test'] = 'success';
        
        echo "<p>Session created. <a href='debug_test.php'>Refresh to see session</a></p>";
        echo "<p><strong>Try this link:</strong> <a href='admin/simple_dashboard.php'>Go to Dashboard</a></p>";
    } else {
        echo "<h2 style='color: red;'>❌ CREDENTIALS DO NOT MATCH!</h2>";
        echo "<p>Expected for admin: username='admin', password='admin123', role='admin'</p>";
    }
} else {
    echo "<h2>📝 No POST data yet</h2>";
}

// Test 4: Check session data
if (isset($_SESSION['test'])) {
    echo "<h2>✅ Session data exists:</h2>";
    echo "<pre>";
    print_r($_SESSION);
    echo "</pre>";
} else {
    echo "<h2>ℹ️ No session data yet</h2>";
}

// Test 5: File structure
echo "<h2>📁 File Structure Check:</h2>";
$files_to_check = [
    'index.php',
    'php/login.php',
    'admin/simple_dashboard.php',
    'assets/css/modern-style.css',
    'assets/js/main.js'
];

foreach ($files_to_check as $file) {
    if (file_exists($file)) {
        echo "<p style='color: green;'>✅ $file exists</p>";
    } else {
        echo "<p style='color: red;'>❌ $file missing</p>";
    }
}

?>

<hr>
<h2>🧪 Quick Test Form</h2>
<form method="POST" action="debug_test.php">
    <p>
        <label>Username:</label><br>
        <input type="text" name="username" value="admin" style="padding: 10px; font-size: 16px;">
    </p>
    <p>
        <label>Password:</label><br>
        <input type="text" name="password" value="admin123" style="padding: 10px; font-size: 16px;">
    </p>
    <p>
        <label>Role:</label><br>
        <select name="role" style="padding: 10px; font-size: 16px;">
            <option value="admin">admin</option>
            <option value="teacher">teacher</option>
            <option value="student">student</option>
        </select>
    </p>
    <p>
        <button type="submit" style="padding: 15px 30px; font-size: 16px; background: #667eea; color: white; border: none; border-radius: 5px; cursor: pointer;">Test Login</button>
    </p>
</form>

<hr>
<p><a href="index.php">Back to Main Login</a> | <a href="test_login.php">Test Login Page</a></p>