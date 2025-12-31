<?php
require_once '../php/config.php';
require_role('teacher');

// Get teacher information
try {
    if (isset($_SESSION['is_demo']) && $_SESSION['is_demo']) {
        // Demo teacher data
        $teacher_info = [
            'teacher_id' => 'T001',
            'full_name' => 'Dr. John Smith',
            'department' => 'Computer Science',
            'qualification' => 'PhD in Computer Science'
        ];
        $teacher_id = 1;
    } else {
        $stmt = $pdo->prepare("SELECT * FROM teacher_details WHERE user_id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $teacher_info = $stmt->fetch();
        
        $stmt = $pdo->prepare("SELECT id FROM teachers WHERE user_id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $teacher_id = $stmt->fetch()['id'];
    }
    
    // Get teacher's courses
    $stmt = $pdo->prepare("
        SELECT c.*, COUNT(e.id) as enrolled_students 
        FROM courses c 
        LEFT JOIN enrollments e ON c.id = e.course_id AND e.status = 'enrolled'
        WHERE c.teacher_id = ? 
        GROUP BY c.id
    ");
    $stmt->execute([$teacher_id]);
    $my_courses = $stmt->fetchAll();
    
    // Get recent attendance records
    $stmt = $pdo->prepare("
        SELECT a.*, s.student_id, u.full_name as student_name, c.course_name 
        FROM attendance a
        JOIN students s ON a.student_id = s.id
        JOIN users u ON s.user_id = u.id
        JOIN courses c ON a.course_id = c.id
        WHERE a.recorded_by = ?
        ORDER BY a.recorded_at DESC
        LIMIT 10
    ");
    $stmt->execute([$teacher_id]);
    $recent_attendance = $stmt->fetchAll();
    
} catch (PDOException $e) {
    $error_message = "Database error: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Dashboard - <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="dashboard">
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-brand"><?php echo APP_NAME; ?></div>
            <ul class="nav-menu">
                <li><a href="dashboard.php" class="active">Dashboard</a></li>
                <li><a href="courses.php">My Courses</a></li>
                <li><a href="attendance.php">Attendance</a></li>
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
            <h1 class="page-title">Teacher Dashboard</h1>
            <p class="page-subtitle">Welcome back, <?php echo htmlspecialchars($teacher_info['full_name']); ?></p>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number"><?php echo count($my_courses); ?></div>
                <div class="stat-label">My Courses</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo array_sum(array_column($my_courses, 'enrolled_students')); ?></div>
                <div class="stat-label">Total Students</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo count($recent_attendance); ?></div>
                <div class="stat-label">Recent Attendance Records</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo htmlspecialchars($teacher_info['department']); ?></div>
                <div class="stat-label">Department</div>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-top: 30px;">
            <div class="table-container">
                <div class="table-header">
                    <h2 class="table-title">My Courses</h2>
                    <a href="courses.php" class="btn btn-primary btn-sm">View All</a>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>Course Code</th>
                            <th>Course Name</th>
                            <th>Students</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($my_courses)): ?>
                            <?php foreach (array_slice($my_courses, 0, 5) as $course): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($course['course_code']); ?></td>
                                    <td><?php echo htmlspecialchars($course['course_name']); ?></td>
                                    <td><?php echo $course['enrolled_students']; ?></td>
                                    <td>
                                        <a href="attendance.php?course_id=<?php echo $course['id']; ?>" class="btn btn-sm btn-primary">Attendance</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" style="text-align: center;">No courses assigned</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="table-container">
                <div class="table-header">
                    <h2 class="table-title">Recent Attendance</h2>
                    <a href="attendance.php" class="btn btn-primary btn-sm">View All</a>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Course</th>
                            <th>Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($recent_attendance)): ?>
                            <?php foreach (array_slice($recent_attendance, 0, 5) as $attendance): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($attendance['student_name']); ?></td>
                                    <td><?php echo htmlspecialchars($attendance['course_name']); ?></td>
                                    <td><?php echo date('M j', strtotime($attendance['attendance_date'])); ?></td>
                                    <td>
                                        <span class="badge badge-<?php echo $attendance['status'] === 'present' ? 'success' : ($attendance['status'] === 'late' ? 'warning' : 'danger'); ?>">
                                            <?php echo ucfirst($attendance['status']); ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" style="text-align: center;">No attendance records found</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div style="margin-top: 30px;">
            <h2>Quick Actions</h2>
            <div style="display: flex; gap: 15px; margin-top: 15px;">
                <a href="attendance.php" class="btn btn-primary">Record Attendance</a>
                <a href="courses.php" class="btn btn-success">Manage Courses</a>
                <a href="students.php" class="btn btn-primary">View Students</a>
                <a href="profile.php" class="btn">Update Profile</a>
            </div>
        </div>
    </main>

    <script src="../assets/js/main.js"></script>
    <style>
        .badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
        }
        .badge-success { background: #27ae60; color: white; }
        .badge-warning { background: #f39c12; color: white; }
        .badge-danger { background: #e74c3c; color: white; }
    </style>
</body>
</html>