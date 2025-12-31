<?php
// Simple, direct login handler
session_start();

// Enable error display for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Default demo users
$default_users = [
    'admin' => ['password' => 'admin123', 'role' => 'admin'],
    'teacher' => ['password' => 'teacher123', 'role' => 'teacher'],
    'student' => ['password' => 'student123', 'role' => 'student']
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $role = trim($_POST['role'] ?? '');
    
    // Debug output
    error_log("Login attempt: username=$username, password=$password, role=$role");
    
    // Validate input
    if (empty($username) || empty($password) || empty($role)) {
        $_SESSION['error'] = 'Please fill in all fields';
        header("Location: ../index.php");
        exit();
    }
    
    // Check demo credentials
    if (isset($default_users[$username]) && 
        $default_users[$username]['password'] === $password && 
        $default_users[$username]['role'] === $role) {
        
        // Success! Create session
        $_SESSION['user_id'] = ($username === 'admin') ? 1 : (($username === 'teacher') ? 2 : 3);
        $_SESSION['username'] = $username;
        $_SESSION['role'] = $role;
        $_SESSION['full_name'] = ($username === 'admin') ? 'System Administrator' : 
                               (($username === 'teacher') ? 'Biniyam Birhane MSc' : 'Student User');
        $_SESSION['is_demo'] = true;
        
        error_log("Login successful for: $username");
        
        // Direct redirect based on role
        if ($role === 'admin') {
            header("Location: ../admin/simple_dashboard.php");
        } elseif ($role === 'teacher') {
            header("Location: ../teacher/simple_dashboard.php");
        } elseif ($role === 'student') {
            header("Location: ../student/simple_dashboard.php");
        } else {
            $_SESSION['error'] = 'Invalid role';
            header("Location: ../index.php");
        }
        exit();
    } else {
        $_SESSION['error'] = 'Invalid credentials. Please use the demo credentials shown below.';
        header("Location: ../index.php");
        exit();
    }
} else {
    // Not POST request
    header("Location: ../index.php");
    exit();
}
?>