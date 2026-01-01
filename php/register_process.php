<?php
session_start();
require_once 'config.php';

// Function to generate unique IDs
function generateStudentId($pdo) {
    $year = date('Y');
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM students WHERE student_id LIKE ?");
    $pattern = "S{$year}%";
    $stmt->execute([$pattern]);
    $result = $stmt->fetch();
    $count = $result['count'] + 1;
    return "S{$year}" . str_pad($count, 3, '0', STR_PAD_LEFT);
}

function generateTeacherId($pdo) {
    $year = date('Y');
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM teachers WHERE teacher_id LIKE ?");
    $pattern = "T{$year}%";
    $stmt->execute([$pattern]);
    $result = $stmt->fetch();
    $count = $result['count'] + 1;
    return "T{$year}" . str_pad($count, 3, '0', STR_PAD_LEFT);
}

// Function to log system actions
function logAction($pdo, $user_id, $action, $table_name, $record_id = null, $old_values = null, $new_values = null) {
    $ip_address = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';
    
    $stmt = $pdo->prepare("INSERT INTO system_logs (user_id, action, table_name, record_id, old_values, new_values, ip_address, user_agent) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $old_json = $old_values ? json_encode($old_values) : null;
    $new_json = $new_values ? json_encode($new_values) : null;
    $stmt->execute([$user_id, $action, $table_name, $record_id, $old_json, $new_json, $ip_address, $user_agent]);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize and validate input
    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $date_of_birth = $_POST['date_of_birth'] ?? '';
    $gender = $_POST['gender'] ?? '';
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $role = $_POST['role'] ?? '';
    $address = trim($_POST['address'] ?? '');
    
    // Role-specific fields
    $department_id = $_POST['department_id'] ?? null;
    $year_of_study = $_POST['year_of_study'] ?? null;
    $teacher_department_id = $_POST['teacher_department_id'] ?? null;
    $position = trim($_POST['position'] ?? '');
    $education = trim($_POST['education'] ?? '');
    $specialization = trim($_POST['specialization'] ?? '');

    // Validation
    $errors = [];

    if (empty($full_name)) $errors[] = "Full name is required";
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Valid email is required";
    if (empty($phone)) $errors[] = "Phone number is required";
    if (empty($date_of_birth)) $errors[] = "Date of birth is required";
    if (empty($gender)) $errors[] = "Gender is required";
    if (empty($username)) $errors[] = "Username is required";
    if (empty($password)) $errors[] = "Password is required";
    if (strlen($password) < 6) $errors[] = "Password must be at least 6 characters";
    if ($password !== $confirm_password) $errors[] = "Passwords do not match";
    if (empty($role) || !in_array($role, ['student', 'teacher'])) $errors[] = "Valid role is required";

    // Role-specific validation
    if ($role === 'student') {
        if (empty($department_id)) $errors[] = "Department is required for students";
        if (empty($year_of_study)) $errors[] = "Year of study is required for students";
    } elseif ($role === 'teacher') {
        if (empty($teacher_department_id)) $errors[] = "Department is required for teachers";
    }

    // Check for existing username and email
    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $email]);
        $result = $stmt->fetch();
        
        if ($result) {
            $errors[] = "Username or email already exists";
        }
    }

    if (!empty($errors)) {
        $_SESSION['registration_errors'] = $errors;
        $_SESSION['registration_data'] = $_POST;
        header("Location: ../register.php");
        exit();
    }

    // Start transaction
    $pdo->beginTransaction();

    try {
        // Hash password
        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        // Insert user
        $stmt = $pdo->prepare("INSERT INTO users (username, email, password_hash, role, full_name, phone, status) VALUES (?, ?, ?, ?, ?, ?, 'pending')");
        $stmt->execute([$username, $email, $password_hash, $role, $full_name, $phone]);
        $user_id = $pdo->lastInsertId();

        // Log user creation
        logAction($pdo, $user_id, 'USER_REGISTERED', 'users', $user_id, null, [
            'username' => $username,
            'email' => $email,
            'role' => $role,
            'full_name' => $full_name
        ]);

        if ($role === 'student') {
            // Generate student ID
            $student_id = generateStudentId($pdo);
            
            // Insert student record
            $enrollment_date = date('Y-m-d');
            $academic_year = date('Y') . '/' . (date('Y') + 1);
            $semester = 'Fall'; // Default semester
            
            $stmt = $pdo->prepare("INSERT INTO students (user_id, student_id, department_id, year_of_study, enrollment_date, date_of_birth, gender, address, academic_year, semester) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$user_id, $student_id, $department_id, $year_of_study, $enrollment_date, $date_of_birth, $gender, $address, $academic_year, $semester]);
            
            logAction($pdo, $user_id, 'STUDENT_PROFILE_CREATED', 'students', $pdo->lastInsertId());
            
        } elseif ($role === 'teacher') {
            // Generate teacher ID
            $teacher_id = generateTeacherId($pdo);
            
            // Insert teacher record
            $hire_date = date('Y-m-d');
            $experience_years = 0; // Default
            
            $stmt = $pdo->prepare("INSERT INTO teachers (user_id, teacher_id, department_id, position, hire_date, education, specialization, experience_years) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$user_id, $teacher_id, $teacher_department_id, $position, $hire_date, $education, $specialization, $experience_years]);
            
            logAction($pdo, $user_id, 'TEACHER_PROFILE_CREATED', 'teachers', $pdo->lastInsertId());
        }

        // Commit transaction
        $pdo->commit();

        // Set success message
        $_SESSION['registration_success'] = "Registration successful! Your account is pending approval. You will be notified once approved.";
        
        // Redirect to login page
        header("Location: ../index.php");
        exit();

    } catch (Exception $e) {
        // Rollback transaction
        $pdo->rollback();
        
        $_SESSION['registration_errors'] = ["Registration failed: " . $e->getMessage()];
        $_SESSION['registration_data'] = $_POST;
        header("Location: ../register.php");
        exit();
    }
} else {
    // Invalid request method
    header("Location: ../register.php");
    exit();
}
?>