<?php
session_start();
require_once 'config.php';

// Function to log login attempts
function logLoginAttempt($pdo, $username, $success, $user_id = null) {
    $ip_address = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';
    $action = $success ? 'LOGIN_SUCCESS' : 'LOGIN_FAILED';
    
    try {
        $stmt = $pdo->prepare("INSERT INTO system_logs (user_id, action, table_name, ip_address, user_agent) VALUES (?, ?, 'users', ?, ?)");
        $stmt->execute([$user_id, $action, $ip_address, $user_agent]);
    } catch (Exception $e) {
        // Ignore logging errors
    }
}

// Default demo users (fallback if database is not available)
$default_users = [
    'admin' => ['password' => 'admin123', 'role' => 'admin', 'name' => 'System Administrator'],
    'teacher' => ['password' => 'teacher123', 'role' => 'teacher', 'name' => 'Biniyam Birhane MSc'],
    'student' => ['password' => 'student123', 'role' => 'student', 'name' => 'Demo Student']
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? '';

    if (empty($username) || empty($password) || empty($role)) {
        $_SESSION['login_error'] = "All fields are required";
        header("Location: ../index.php");
        exit();
    }

    // Try database authentication first
    if (isset($pdo)) {
        try {
            // Check user credentials in database
            $stmt = $pdo->prepare("SELECT id, username, password_hash, role, full_name, email, status FROM users WHERE username = ? AND role = ?");
            $stmt->execute([$username, $role]);
            $user = $stmt->fetch();

            if ($user) {
                // Verify password
                $password_valid = false;
                if (password_verify($password, $user['password_hash'])) {
                    $password_valid = true;
                } elseif ($user['password_hash'] === $password) {
                    // Plain text password (for demo users)
                    $password_valid = true;
                }
                
                if ($password_valid) {
                    // Check if account is active
                    if ($user['status'] !== 'active') {
                        logLoginAttempt($pdo, $username, false, $user['id']);
                        $_SESSION['login_error'] = "Your account is pending approval. Please contact administrator.";
                        header("Location: ../index.php");
                        exit();
                    }

                    // Update last login
                    $stmt = $pdo->prepare("UPDATE users SET last_login = CURRENT_TIMESTAMP WHERE id = ?");
                    $stmt->execute([$user['id']]);

                    // Set session variables for personalized dashboard
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['role'] = $user['role'];
                    $_SESSION['full_name'] = $user['full_name'];
                    $_SESSION['email'] = $user['email'];

                    // Get additional profile information based on role for personalized dashboard
                    if ($user['role'] === 'student') {
                        $stmt = $pdo->prepare("SELECT s.*, d.name as department_name FROM students s JOIN departments d ON s.department_id = d.id WHERE s.user_id = ?");
                        $stmt->execute([$user['id']]);
                        $profile = $stmt->fetch();
                        if ($profile) {
                            $_SESSION['student_id'] = $profile['student_id'];
                            $_SESSION['department'] = $profile['department_name'];
                            $_SESSION['year_of_study'] = $profile['year_of_study'];
                            $_SESSION['enrollment_date'] = $profile['enrollment_date'];
                            $_SESSION['academic_year'] = $profile['academic_year'];
                            $_SESSION['semester'] = $profile['semester'];
                        }
                    } elseif ($user['role'] === 'teacher') {
                        $stmt = $pdo->prepare("SELECT t.*, d.name as department_name FROM teachers t JOIN departments d ON t.department_id = d.id WHERE t.user_id = ?");
                        $stmt->execute([$user['id']]);
                        $profile = $stmt->fetch();
                        if ($profile) {
                            $_SESSION['teacher_id'] = $profile['teacher_id'];
                            $_SESSION['department'] = $profile['department_name'];
                            $_SESSION['position'] = $profile['position'];
                            $_SESSION['hire_date'] = $profile['hire_date'];
                            $_SESSION['specialization'] = $profile['specialization'];
                        }
                    }

                    // Log successful login
                    logLoginAttempt($pdo, $username, true, $user['id']);

                    // Redirect to personalized dashboard based on role
                    switch ($user['role']) {
                        case 'admin':
                            header("Location: ../admin/simple_dashboard.php");
                            break;
                        case 'teacher':
                            header("Location: ../teacher/simple_dashboard.php");
                            break;
                        case 'student':
                            header("Location: ../student/simple_dashboard.php");
                            break;
                        default:
                            $_SESSION['login_error'] = "Invalid role";
                            header("Location: ../index.php");
                    }
                    exit();
                } else {
                    // Invalid password
                    logLoginAttempt($pdo, $username, false, $user['id']);
                }
            }
        } catch (Exception $e) {
            // Database error, fall back to demo users
        }
    }

    // Fallback to demo authentication if database fails or user not found
    if (isset($default_users[$username]) && 
        $default_users[$username]['password'] === $password && 
        $default_users[$username]['role'] === $role) {
        
        // Success! Create demo session
        $_SESSION['user_id'] = ($username === 'admin') ? 1 : (($username === 'teacher') ? 2 : 3);
        $_SESSION['username'] = $username;
        $_SESSION['role'] = $role;
        $_SESSION['full_name'] = $default_users[$username]['name'];
        $_SESSION['is_demo'] = true;
        
        // Add demo profile data
        if ($role === 'student') {
            $_SESSION['student_id'] = 'S2024001';
            $_SESSION['department'] = 'Computer Science';
            $_SESSION['year_of_study'] = 2;
        } elseif ($role === 'teacher') {
            $_SESSION['teacher_id'] = 'T2024001';
            $_SESSION['department'] = 'Computer Science';
            $_SESSION['position'] = 'Assistant Professor';
        }
        
        // Redirect to personalized dashboard
        if ($role === 'admin') {
            header("Location: ../admin/simple_dashboard.php");
        } elseif ($role === 'teacher') {
            header("Location: ../teacher/simple_dashboard.php");
        } elseif ($role === 'student') {
            header("Location: ../student/simple_dashboard.php");
        } else {
            $_SESSION['login_error'] = 'Invalid role';
            header("Location: ../index.php");
        }
        exit();
    }

    // If we reach here, login failed
    $_SESSION['login_error'] = "Invalid username or password";
    header("Location: ../index.php");
    exit();
} else {
    header("Location: ../index.php");
    exit();
}
?>