<?php
require_once '../php/config.php';
require_role('student');

// Get student information
try {
    if (isset($_SESSION['is_demo']) && $_SESSION['is_demo']) {
        // Demo student data
        $student_info = [
            'student_id' => 'S001',
            'full_name' => 'Jane Doe',
            'department' => 'Computer Science',
            'year_of_study' => 2,
            'email' => 'jane.doe@student.wollo.edu.et'
        ];
        $student_db_id = 1;
    } else {
        $stmt = $pdo->prepare("SELECT * FROM student_details WHERE user_id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $student_info = $stmt->fetch();
        
        $stmt = $pdo->prepare("SELECT id FROM students WHERE user_id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $student_db_id = $stmt->fetch()['id'];
    }
    
    // Get enrolled courses
    $stmt = $pdo->prepare("
        SELECT c.*, e.enrollment_date, e.status, e.grade,
               t.teacher_id, u.full_name as teacher_name
        FROM enrollments e
        JOIN courses c ON e.course_id = c.id
        LEFT JOIN teachers t ON c.teacher_id = t.id
        LEFT JOIN users u ON t.user_id = u.id
        WHERE e.student_id = ? AND e.status = 'enrolled'
    ");
    $stmt->execute([$student_db_id]);
    $enrolled_courses = $stmt->fetchAll();
    
    // Get attendance summary
    $stmt = $pdo->prepare("
        SELECT 
            c.course_name,
            c.course_code,
            COUNT(a.id) as total_classes,
            SUM(CASE WHEN a.status = 'present' THEN 1 ELSE 0 END) as present_count,
            SUM(CASE WHEN a.status = 'late' THEN 1 ELSE 0 END) as late_count,
            SUM(CASE WHEN a.status = 'absent' THEN 1 ELSE 0 END) as absent_count
        FROM attendance a
        JOIN courses c ON a.course_id = c.id
        WHERE a.student_id = ?
        GROUP BY c.id
    ");
    $stmt->execute([$student_db_id]);
    $attendance_summary = $stmt->fetchAll();
    
    // Get recent attendance
    $stmt = $pdo->prepare("
        SELECT a.*, c.course_name, c.course_code
        FROM attendance a
        JOIN courses c ON a.course_id = c.id
        WHERE a.student_id = ?
        ORDER BY a.attendance_date DESC
        LIMIT 10
    ");
    $stmt->execute([$student_db_id]);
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
    <title>Student Dashboard - <?php echo APP_NAME; ?></title>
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
            <h1 class="page-title">Student Dashboard</h1>
            <p class="page-subtitle">Welcome back, <?php echo htmlspecialchars($student_info['full_name']); ?></p>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number"><?php echo count($enrolled_courses); ?></div>
                <div class="stat-label">Enrolled Courses</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo htmlspecialchars($student_info['year_of_study']); ?></div>
                <div class="stat-label">Year of Study</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo count($attendance_summary); ?></div>
                <div class="stat-label">Active Courses</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo htmlspecialchars($student_info['department']); ?></div>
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
                            <th>Teacher</th>
                            <th>Credits</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($enrolled_courses)): ?>
                            <?php foreach ($enrolled_courses as $course): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($course['course_code']); ?></td>
                                    <td><?php echo htmlspecialchars($course['course_name']); ?></td>
                                    <td><?php echo htmlspecialchars($course['teacher_name'] ?? 'Not Assigned'); ?></td>
                                    <td><?php echo $course['credits']; ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" style="text-align: center;">No courses enrolled</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="table-container">
                <div class="table-header">
                    <h2 class="table-title">Attendance Summary</h2>
                    <a href="attendance.php" class="btn btn-primary btn-sm">View Details</a>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>Course</th>
                            <th>Present</th>
                            <th>Absent</th>
                            <th>Percentage</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($attendance_summary)): ?>
                            <?php foreach ($attendance_summary as $summary): ?>
                                <?php 
                                $total = $summary['total_classes'];
                                $present = $summary['present_count'] + $summary['late_count'];
                                $percentage = $total > 0 ? round(($present / $total) * 100, 1) : 0;
                                ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($summary['course_code']); ?></td>
                                    <td><?php echo $present; ?>/<?php echo $total; ?></td>
                                    <td><?php echo $summary['absent_count']; ?></td>
                                    <td>
                                        <span class="badge badge-<?php echo $percentage >= 75 ? 'success' : ($percentage >= 60 ? 'warning' : 'danger'); ?>">
                                            <?php echo $percentage; ?>%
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

        <div class="table-container" style="margin-top: 30px;">
            <div class="table-header">
                <h2 class="table-title">Recent Attendance</h2>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Course</th>
                        <th>Status</th>
                        <th>Remarks</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($recent_attendance)): ?>
                        <?php foreach ($recent_attendance as $attendance): ?>
                            <tr>
                                <td><?php echo date('M j, Y', strtotime($attendance['attendance_date'])); ?></td>
                                <td><?php echo htmlspecialchars($attendance['course_name']); ?></td>
                                <td>
                                    <span class="badge badge-<?php echo $attendance['status'] === 'present' ? 'success' : ($attendance['status'] === 'late' ? 'warning' : 'danger'); ?>">
                                        <?php echo ucfirst($attendance['status']); ?>
                                    </span>
                                </td>
                                <td><?php echo htmlspecialchars($attendance['remarks'] ?? '-'); ?></td>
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

        <div style="margin-top: 30px;">
            <h2>Student Information</h2>
            <div class="form-container" style="max-width: 800px;">
                <div class="form-row">
                    <div class="form-group">
                        <label>Student ID</label>
                        <input type="text" value="<?php echo htmlspecialchars($student_info['student_id']); ?>" readonly>
                    </div>
                    <div class="form-group">
                        <label>Full Name</label>
                        <input type="text" value="<?php echo htmlspecialchars($student_info['full_name']); ?>" readonly>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Department</label>
                        <input type="text" value="<?php echo htmlspecialchars($student_info['department']); ?>" readonly>
                    </div>
                    <div class="form-group">
                        <label>Year of Study</label>
                        <input type="text" value="<?php echo $student_info['year_of_study']; ?>" readonly>
                    </div>
                </div>
                <div style="margin-top: 20px;">
                    <a href="profile.php" class="btn btn-primary">Update Profile</a>
                </div>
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