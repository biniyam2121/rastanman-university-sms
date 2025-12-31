<?php
require_once '../php/config.php';
require_role('teacher');

// Get teacher ID
if (isset($_SESSION['is_demo']) && $_SESSION['is_demo']) {
    $teacher_id = 1;
} else {
    $stmt = $pdo->prepare("SELECT id FROM teachers WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $teacher_id = $stmt->fetch()['id'];
}

// Handle attendance recording
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['record_attendance'])) {
    try {
        $course_id = $_POST['course_id'];
        $attendance_date = $_POST['attendance_date'];
        $attendance_data = $_POST['attendance'];
        
        foreach ($attendance_data as $student_id => $status) {
            // Check if attendance already exists
            $stmt = $pdo->prepare("
                SELECT id FROM attendance 
                WHERE student_id = ? AND course_id = ? AND attendance_date = ?
            ");
            $stmt->execute([$student_id, $course_id, $attendance_date]);
            
            if ($stmt->fetch()) {
                // Update existing record
                $stmt = $pdo->prepare("
                    UPDATE attendance 
                    SET status = ?, recorded_by = ?, recorded_at = NOW() 
                    WHERE student_id = ? AND course_id = ? AND attendance_date = ?
                ");
                $stmt->execute([$status, $teacher_id, $student_id, $course_id, $attendance_date]);
            } else {
                // Insert new record
                $stmt = $pdo->prepare("
                    INSERT INTO attendance (student_id, course_id, attendance_date, status, recorded_by) 
                    VALUES (?, ?, ?, ?, ?)
                ");
                $stmt->execute([$student_id, $course_id, $attendance_date, $status, $teacher_id]);
            }
        }
        
        log_activity($_SESSION['user_id'], 'Recorded attendance', 'attendance', $course_id);
        handle_success('Attendance recorded successfully!');
        
    } catch (PDOException $e) {
        handle_error('Error recording attendance: ' . $e->getMessage());
    }
}

// Get teacher's courses
try {
    $stmt = $pdo->prepare("SELECT * FROM courses WHERE teacher_id = ?");
    $stmt->execute([$teacher_id]);
    $courses = $stmt->fetchAll();
    
    // Get selected course students
    $selected_course = null;
    $students = [];
    if (isset($_GET['course_id'])) {
        $course_id = $_GET['course_id'];
        
        $stmt = $pdo->prepare("SELECT * FROM courses WHERE id = ? AND teacher_id = ?");
        $stmt->execute([$course_id, $teacher_id]);
        $selected_course = $stmt->fetch();
        
        if ($selected_course) {
            $stmt = $pdo->prepare("
                SELECT s.id, s.student_id, u.full_name, e.enrollment_date
                FROM enrollments e
                JOIN students s ON e.student_id = s.id
                JOIN users u ON s.user_id = u.id
                WHERE e.course_id = ? AND e.status = 'enrolled'
                ORDER BY u.full_name
            ");
            $stmt->execute([$course_id]);
            $students = $stmt->fetchAll();
        }
    }
    
} catch (PDOException $e) {
    $error_message = "Database error: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance Management - <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="dashboard">
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-brand"><?php echo APP_NAME; ?></div>
            <ul class="nav-menu">
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="courses.php">My Courses</a></li>
                <li><a href="attendance.php" class="active">Attendance</a></li>
                <li><a href="students.php">My Students</a></li>
                <li><a href="profile.php">Profile</a></li>
            </ul>
            <div class="nav-user">
                <span>Welcome, <?php echo $_SESSION['full_name']; ?></span>
                <a href="../php/logout.php" class="logout-btn">Logout</a>
            </div>
        </div>
    </nav>

    <main class="main-content">
        <?php display_alerts(); ?>
        
        <div class="page-header">
            <h1 class="page-title">Attendance Management</h1>
            <p class="page-subtitle">Record and manage student attendance</p>
        </div>

        <div class="form-container" style="max-width: 800px;">
            <h2>Select Course</h2>
            <form method="GET">
                <div class="form-group">
                    <label for="course_id">Course</label>
                    <select id="course_id" name="course_id" onchange="this.form.submit()">
                        <option value="">Select a course</option>
                        <?php foreach ($courses as $course): ?>
                            <option value="<?php echo $course['id']; ?>" 
                                    <?php echo (isset($_GET['course_id']) && $_GET['course_id'] == $course['id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($course['course_code'] . ' - ' . $course['course_name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </form>
        </div>

        <?php if ($selected_course && !empty($students)): ?>
            <div class="form-container" style="max-width: 1000px;">
                <h2>Record Attendance - <?php echo htmlspecialchars($selected_course['course_name']); ?></h2>
                
                <form method="POST">
                    <input type="hidden" name="record_attendance" value="1">
                    <input type="hidden" name="course_id" value="<?php echo $selected_course['id']; ?>">
                    
                    <div class="form-group">
                        <label for="attendance_date">Date</label>
                        <input type="date" id="attendance_date" name="attendance_date" 
                               value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Student ID</th>
                                    <th>Student Name</th>
                                    <th>Present</th>
                                    <th>Late</th>
                                    <th>Absent</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($students as $student): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($student['student_id']); ?></td>
                                        <td><?php echo htmlspecialchars($student['full_name']); ?></td>
                                        <td>
                                            <input type="radio" name="attendance[<?php echo $student['id']; ?>]" 
                                                   value="present" checked>
                                        </td>
                                        <td>
                                            <input type="radio" name="attendance[<?php echo $student['id']; ?>]" 
                                                   value="late">
                                        </td>
                                        <td>
                                            <input type="radio" name="attendance[<?php echo $student['id']; ?>]" 
                                                   value="absent">
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <div style="margin-top: 20px;">
                        <button type="submit" class="btn btn-primary">Record Attendance</button>
                        <button type="button" class="btn" onclick="markAll('present')">Mark All Present</button>
                        <button type="button" class="btn" onclick="markAll('absent')">Mark All Absent</button>
                    </div>
                </form>
            </div>
        <?php elseif ($selected_course): ?>
            <div class="alert alert-error">No students enrolled in this course.</div>
        <?php endif; ?>
    </main>

    <script src="../assets/js/main.js"></script>
    <script>
        function markAll(status) {
            const radios = document.querySelectorAll(`input[type="radio"][value="${status}"]`);
            radios.forEach(radio => {
                radio.checked = true;
            });
        }
    </script>
</body>
</html>