<?php
// Simple test to check if login is working
session_start();

echo "<h2>Login Test</h2>";
echo "<p>Testing demo credentials...</p>";

// Test the default users array
$default_users = [
    'admin' => [
        'password' => 'admin123',
        'role' => 'admin'
    ],
    'teacher' => [
        'password' => 'teacher123',
        'role' => 'teacher'
    ],
    'student' => [
        'password' => 'student123',
        'role' => 'student'
    ]
];

echo "<h3>Available Demo Users:</h3>";
foreach ($default_users as $username => $data) {
    echo "<p><strong>$username</strong>: password = {$data['password']}, role = {$data['role']}</p>";
}

// Test form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? '';
    
    echo "<h3>Form Data Received:</h3>";
    echo "<p>Username: $username</p>";
    echo "<p>Password: $password</p>";
    echo "<p>Role: $role</p>";
    
    if (isset($default_users[$username]) && 
        $default_users[$username]['password'] === $password && 
        $default_users[$username]['role'] === $role) {
        
        echo "<p style='color: green;'><strong>✅ Demo credentials match!</strong></p>";
        
        // Set session
        $_SESSION['user_id'] = $username === 'admin' ? 1 : ($username === 'teacher' ? 2 : 3);
        $_SESSION['username'] = $username;
        $_SESSION['role'] = $role;
        $_SESSION['full_name'] = $username === 'admin' ? 'System Administrator' : 
                               ($username === 'teacher' ? 'Biniyam Birhane MSc' : 'Student User');
        $_SESSION['is_demo'] = true;
        
        echo "<p>Session created. Redirecting to dashboard...</p>";
        
        switch ($role) {
            case 'admin':
                echo "<p><a href='admin/dashboard.php'>Go to Admin Dashboard</a></p>";
                break;
            case 'teacher':
                echo "<p><a href='teacher/dashboard.php'>Go to Teacher Dashboard</a></p>";
                break;
            case 'student':
                echo "<p><a href='student/dashboard.php'>Go to Student Dashboard</a></p>";
                break;
        }
    } else {
        echo "<p style='color: red;'><strong>❌ Demo credentials do not match!</strong></p>";
    }
}
?>

<form method="POST">
    <h3>Test Login Form:</h3>
    <p>
        <label>Username:</label><br>
        <input type="text" name="username" value="admin" required>
    </p>
    <p>
        <label>Password:</label><br>
        <input type="password" name="password" value="admin123" required>
    </p>
    <p>
        <label>Role:</label><br>
        <select name="role" required>
            <option value="">Select Role</option>
            <option value="admin" selected>admin</option>
            <option value="teacher">teacher</option>
            <option value="student">student</option>
        </select>
    </p>
    <p>
        <button type="submit">Test Login</button>
    </p>
</form>

<hr>
<p><a href="index.php">Back to Main Login Page</a></p>