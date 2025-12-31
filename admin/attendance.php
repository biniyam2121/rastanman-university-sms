<?php
require_once '../php/config.php';
require_role('admin');

// Get attendance records with filters
$course_filter = $_GET['course_id'] ?? '';
$date_filter = $_GET['date'] ?? '';
$student_filter = $_GET['student_id'] ?? '';

try {
    // Build query with filters
    $where_conditions = [];
    $params = [];
    
    if ($course_filter) {
        $where_conditions[] = "c.id = ?";
        $params[] = $course_filter;
    }
    
    if ($date_filter) {
        $where_conditions[] = "a.attendance_date = ?";
        $params[] = $date_filter;
    }
    
    if ($student_filter) {
        $where_conditions[] = "s.id = ?";
        $params[] = $student_filter;
    }
    
    $where_clause = !empty($where_conditions) ? 'WHERE ' . implode(' AND ', $where_conditions) : '';
    
    $stmt = $pdo->prepare("
        SELECT a.*, 
               s.student_id, u1.full_name as student_name,
               c.course_code, c.course_name,
               t.teacher_id, u2.full_name as teacher_name
        FROM attendance a
        JOIN students s ON a.student_id = s.id
        JOIN users u1 ON s.user_id = u1.id
        JOIN courses c ON a.course_id = c.id
        LEFT JOIN teachers t ON a.recorded_by = t.id
        LEFT JOIN users u2 ON t.user_id = u2.id
        $where_clause
        ORDER BY a.attendance_date DESC, c.course_name, u1.full_name
        LIMIT 100
    ");
    $stmt->execute($params);
    $attendance_records = $stmt->fetchAll();
    
    // Get courses for filter
    $stmt = $pdo->query("SELECT id, course_code, course_name FROM courses ORDER BY course_name");
    $courses = $stmt->fetchAll();
    
    // Get students for filter
    $stmt = $pdo->query("
        SELECT s.id, s.student_id, u.full_name 
        FROM students s 
        JOIN users u ON s.user_id = u.id 
        WHERE u.is_active = 1 
        ORDER BY u.full_name
    ");
    $students = $stmt->fetchAll();
    
    // Get attendance statistics
    $stmt = $pdo->query("
        SELECT 
            COUNT(*) as total_records,
            SUM(CASE WHEN status = 'present' THEN 1 ELSE 0 END) as present_count,
            SUM(CASE WHEN status = 'late' THEN 1 ELSE 0 END) as late_count,
            SUM(CASE WHEN status = 'absent' THEN 1 ELSE 0 END) as absent_count
        FROM attendance
    ");
    $stats = $stmt->fetch();
    
} catch (PDOException $e) {
    $error_message = "Database error: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance Records - <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="dashboard">
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-brand"><?php echo APP_NAME; ?></div>
            <ul class="nav-menu">
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="students.php">Students</a></li>
                <li><a href="teachers.php">Teachers</a></li>
                <li><a href="courses.php">Courses</a></li>
                <li><a href="attendance.php" class="active">Attendance</a></li>
                <li><a href="reports.php">Reports</a></li>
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
            <h1 class="page-title">Attendance Records</h1>
            <p class="page-subtitle">View and monitor student attendance across all courses</p>
        </div>

        <!-- Statistics Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number"><?php echo $stats['total_records'] ?? 0; ?></div>
                <div class="stat-label">Total Records</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $stats['present_count'] ?? 0; ?></div>
                <div class="stat-label">Present</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $stats['late_count'] ?? 0; ?></div>
                <div class="stat-label">Late</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $stats['absent_count'] ?? 0; ?></div>
                <div class="stat-label">Absent</div>
            </div>
        </div>

        <!-- Filters -->
        <div class="form-container" style="max-width: 1000px;">
            <h2>Filter Attendance Records</h2>
            <form method="GET">
                <div class="form-row">
                    <div class="form-group">
                        <label for="course_id">Course</label>
                        <select id="course_id" name="course_id">
                            <option value="">All Courses</option>
                            <?php foreach ($courses as $course): ?>
                                <option value="<?php echo $course['id']; ?>" 
                                        <?php echo ($course_filter == $course['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($course['course_code'] . ' - ' . $course['course_name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="student_id">Student</label>
                        <select id="student_id" name="student_id">
                            <option value="">All Students</option>
                            <?php foreach ($students as $student): ?>
                                <option value="<?php echo $student['id']; ?>" 
                                        <?php echo ($student_filter == $student['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($student['student_id'] . ' - ' . $student['full_name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="date">Date</label>
                        <input type="date" id="date" name="date" value="<?php echo htmlspecialchars($date_filter); ?>">
                    </div>
                    <div class="form-group" style="display: flex; align-items: end;">
                        <button type="submit" class="btn btn-primary">Filter</button>
                        <a href="attendance.php" class="btn" style="margin-left: 10px;">Clear</a>
                    </div>
                </div>
            </form>
        </div>

        <!-- Attendance Records Table -->
        <div class="table-container">
            <div class="table-header">
                <h2 class="table-title">Attendance Records</h2>
                <div>
                    <?php if (!empty($attendance_records)): ?>
                        <span style="color: #666; margin-right: 15px;">
                            Showing <?php echo count($attendance_records); ?> records
                        </span>
                    <?php endif; ?>
                </div>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Student</th>
                        <th>Course</th>
                        <th>Status</th>
                        <th>Recorded By</th>
                        <th>Time Recorded</th>
                        <th>Remarks</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($attendance_records)): ?>
                        <?php foreach ($attendance_records as $record): ?>
                            <tr>
                                <td><?php echo date('M j, Y', strtotime($record['attendance_date'])); ?></td>
                                <td>
                                    <div>
                                        <strong><?php echo htmlspecialchars($record['student_name']); ?></strong><br>
                                        <small><?php echo htmlspecialchars($record['student_id']); ?></small>
                                    </div>
                                </td>
                                <td>
                                    <div>
                                        <strong><?php echo htmlspecialchars($record['course_name']); ?></strong><br>
                                        <small><?php echo htmlspecialchars($record['course_code']); ?></small>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge badge-<?php echo $record['status'] === 'present' ? 'success' : ($record['status'] === 'late' ? 'warning' : 'danger'); ?>">
                                        <?php echo ucfirst($record['status']); ?>
                                    </span>
                                </td>
                                <td><?php echo htmlspecialchars($record['teacher_name'] ?? 'System'); ?></td>
                                <td><?php echo date('M j, Y g:i A', strtotime($record['recorded_at'])); ?></td>
                                <td><?php echo htmlspecialchars($record['remarks'] ?? '-'); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" style="text-align: center;">
                                <?php if ($course_filter || $date_filter || $student_filter): ?>
                                    No attendance records found matching the selected filters.
                                <?php else: ?>
                                    No attendance records found.
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Quick Actions -->
        <div style="margin-top: 30px;">
            <h2>Quick Actions</h2>
            <div style="display: flex; gap: 15px; margin-top: 15px;">
                <a href="reports.php?type=attendance" class="btn btn-primary">Generate Attendance Report</a>
                <a href="reports.php?type=attendance_summary" class="btn btn-success">Attendance Summary</a>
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
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr auto;
            gap: 15px;
            align-items: end;
        }
        
        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
</body>
</html>