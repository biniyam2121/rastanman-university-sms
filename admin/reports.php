<?php
require_once '../php/config.php';
require_role('admin');

// Handle report generation
$report_type = $_GET['type'] ?? '';
$report_data = [];

try {
    switch ($report_type) {
        case 'students':
            $stmt = $pdo->query("
                SELECT s.student_id, u.full_name, s.department, s.year_of_study, 
                       u.email, u.phone, s.enrollment_date
                FROM students s 
                JOIN users u ON s.user_id = u.id 
                WHERE u.is_active = 1 
                ORDER BY s.department, u.full_name
            ");
            $report_data = $stmt->fetchAll();
            break;
            
        case 'teachers':
            $stmt = $pdo->query("
                SELECT t.teacher_id, u.full_name, t.department, t.qualification, 
                       t.specialization, u.email, u.phone, t.hire_date
                FROM teachers t 
                JOIN users u ON t.user_id = u.id 
                WHERE u.is_active = 1 
                ORDER BY t.department, u.full_name
            ");
            $report_data = $stmt->fetchAll();
            break;
            
        case 'courses':
            $stmt = $pdo->query("
                SELECT c.course_code, c.course_name, c.department, c.credits, 
                       c.semester, c.academic_year, u.full_name as teacher_name,
                       COUNT(e.id) as enrolled_students, c.max_students
                FROM courses c
                LEFT JOIN teachers t ON c.teacher_id = t.id
                LEFT JOIN users u ON t.user_id = u.id
                LEFT JOIN enrollments e ON c.id = e.course_id AND e.status = 'enrolled'
                GROUP BY c.id
                ORDER BY c.department, c.course_name
            ");
            $report_data = $stmt->fetchAll();
            break;
            
        case 'attendance':
            $stmt = $pdo->query("
                SELECT s.student_id, u1.full_name as student_name, s.department,
                       c.course_code, c.course_name,
                       COUNT(a.id) as total_classes,
                       SUM(CASE WHEN a.status = 'present' THEN 1 ELSE 0 END) as present,
                       SUM(CASE WHEN a.status = 'late' THEN 1 ELSE 0 END) as late,
                       SUM(CASE WHEN a.status = 'absent' THEN 1 ELSE 0 END) as absent,
                       ROUND((SUM(CASE WHEN a.status IN ('present', 'late') THEN 1 ELSE 0 END) / COUNT(a.id)) * 100, 2) as attendance_percentage
                FROM students s
                JOIN users u1 ON s.user_id = u1.id
                JOIN enrollments e ON s.id = e.student_id
                JOIN courses c ON e.course_id = c.id
                LEFT JOIN attendance a ON s.id = a.student_id AND c.id = a.course_id
                WHERE u1.is_active = 1 AND e.status = 'enrolled'
                GROUP BY s.id, c.id
                HAVING total_classes > 0
                ORDER BY s.department, u1.full_name, c.course_name
            ");
            $report_data = $stmt->fetchAll();
            break;
            
        case 'enrollment':
            $stmt = $pdo->query("
                SELECT c.course_code, c.course_name, c.department, c.semester,
                       COUNT(e.id) as enrolled_students, c.max_students,
                       ROUND((COUNT(e.id) / c.max_students) * 100, 2) as capacity_percentage
                FROM courses c
                LEFT JOIN enrollments e ON c.id = e.course_id AND e.status = 'enrolled'
                GROUP BY c.id
                ORDER BY c.department, c.course_name
            ");
            $report_data = $stmt->fetchAll();
            break;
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
    <title>Reports - <?php echo APP_NAME; ?></title>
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
                <li><a href="attendance.php">Attendance</a></li>
                <li><a href="reports.php" class="active">Reports</a></li>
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
            <h1 class="page-title">System Reports</h1>
            <p class="page-subtitle">Generate comprehensive reports for analysis and record-keeping</p>
        </div>

        <?php if (!$report_type): ?>
            <!-- Report Selection -->
            <div class="stats-grid">
                <div class="report-card">
                    <h3>Student Reports</h3>
                    <p>Complete student information including enrollment details and contact information.</p>
                    <a href="reports.php?type=students" class="btn btn-primary">Generate Report</a>
                </div>
                
                <div class="report-card">
                    <h3>Teacher Reports</h3>
                    <p>Faculty information including qualifications, departments, and contact details.</p>
                    <a href="reports.php?type=teachers" class="btn btn-primary">Generate Report</a>
                </div>
                
                <div class="report-card">
                    <h3>Course Reports</h3>
                    <p>Course offerings with enrollment statistics and assigned teachers.</p>
                    <a href="reports.php?type=courses" class="btn btn-primary">Generate Report</a>
                </div>
                
                <div class="report-card">
                    <h3>Attendance Reports</h3>
                    <p>Detailed attendance analysis with percentages and trends.</p>
                    <a href="reports.php?type=attendance" class="btn btn-primary">Generate Report</a>
                </div>
                
                <div class="report-card">
                    <h3>Enrollment Reports</h3>
                    <p>Course enrollment statistics and capacity utilization.</p>
                    <a href="reports.php?type=enrollment" class="btn btn-primary">Generate Report</a>
                </div>
            </div>
        <?php else: ?>
            <!-- Report Display -->
            <div class="report-header">
                <div>
                    <h2><?php echo ucfirst($report_type); ?> Report</h2>
                    <p>Generated on <?php echo date('F j, Y \a\t g:i A'); ?></p>
                </div>
                <div>
                    <button onclick="window.print()" class="btn btn-primary">Print Report</button>
                    <a href="reports.php" class="btn">Back to Reports</a>
                </div>
            </div>

            <div class="table-container">
                <table class="report-table">
                    <?php if ($report_type === 'students' && !empty($report_data)): ?>
                        <thead>
                            <tr>
                                <th>Student ID</th>
                                <th>Full Name</th>
                                <th>Department</th>
                                <th>Year</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Enrollment Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($report_data as $row): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['student_id']); ?></td>
                                    <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                                    <td><?php echo htmlspecialchars($row['department']); ?></td>
                                    <td><?php echo $row['year_of_study']; ?></td>
                                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                                    <td><?php echo htmlspecialchars($row['phone']); ?></td>
                                    <td><?php echo date('M j, Y', strtotime($row['enrollment_date'])); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    <?php elseif ($report_type === 'teachers' && !empty($report_data)): ?>
                        <thead>
                            <tr>
                                <th>Teacher ID</th>
                                <th>Full Name</th>
                                <th>Department</th>
                                <th>Qualification</th>
                                <th>Specialization</th>
                                <th>Email</th>
                                <th>Hire Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($report_data as $row): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['teacher_id']); ?></td>
                                    <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                                    <td><?php echo htmlspecialchars($row['department']); ?></td>
                                    <td><?php echo htmlspecialchars($row['qualification']); ?></td>
                                    <td><?php echo htmlspecialchars($row['specialization']); ?></td>
                                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                                    <td><?php echo date('M j, Y', strtotime($row['hire_date'])); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    <?php elseif ($report_type === 'courses' && !empty($report_data)): ?>
                        <thead>
                            <tr>
                                <th>Course Code</th>
                                <th>Course Name</th>
                                <th>Department</th>
                                <th>Credits</th>
                                <th>Semester</th>
                                <th>Teacher</th>
                                <th>Enrolled/Max</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($report_data as $row): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['course_code']); ?></td>
                                    <td><?php echo htmlspecialchars($row['course_name']); ?></td>
                                    <td><?php echo htmlspecialchars($row['department']); ?></td>
                                    <td><?php echo $row['credits']; ?></td>
                                    <td><?php echo htmlspecialchars($row['semester'] . ' ' . $row['academic_year']); ?></td>
                                    <td><?php echo htmlspecialchars($row['teacher_name'] ?? 'Not Assigned'); ?></td>
                                    <td><?php echo $row['enrolled_students'] . '/' . $row['max_students']; ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    <?php elseif ($report_type === 'attendance' && !empty($report_data)): ?>
                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>Department</th>
                                <th>Course</th>
                                <th>Total Classes</th>
                                <th>Present</th>
                                <th>Late</th>
                                <th>Absent</th>
                                <th>Attendance %</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($report_data as $row): ?>
                                <tr>
                                    <td>
                                        <?php echo htmlspecialchars($row['student_name']); ?><br>
                                        <small><?php echo htmlspecialchars($row['student_id']); ?></small>
                                    </td>
                                    <td><?php echo htmlspecialchars($row['department']); ?></td>
                                    <td>
                                        <?php echo htmlspecialchars($row['course_name']); ?><br>
                                        <small><?php echo htmlspecialchars($row['course_code']); ?></small>
                                    </td>
                                    <td><?php echo $row['total_classes']; ?></td>
                                    <td><?php echo $row['present']; ?></td>
                                    <td><?php echo $row['late']; ?></td>
                                    <td><?php echo $row['absent']; ?></td>
                                    <td>
                                        <span class="attendance-percentage attendance-<?php echo $row['attendance_percentage'] >= 75 ? 'good' : ($row['attendance_percentage'] >= 60 ? 'warning' : 'poor'); ?>">
                                            <?php echo $row['attendance_percentage']; ?>%
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    <?php elseif ($report_type === 'enrollment' && !empty($report_data)): ?>
                        <thead>
                            <tr>
                                <th>Course Code</th>
                                <th>Course Name</th>
                                <th>Department</th>
                                <th>Semester</th>
                                <th>Enrolled Students</th>
                                <th>Max Capacity</th>
                                <th>Capacity %</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($report_data as $row): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['course_code']); ?></td>
                                    <td><?php echo htmlspecialchars($row['course_name']); ?></td>
                                    <td><?php echo htmlspecialchars($row['department']); ?></td>
                                    <td><?php echo htmlspecialchars($row['semester']); ?></td>
                                    <td><?php echo $row['enrolled_students']; ?></td>
                                    <td><?php echo $row['max_students']; ?></td>
                                    <td>
                                        <span class="capacity-percentage capacity-<?php echo $row['capacity_percentage'] >= 90 ? 'full' : ($row['capacity_percentage'] >= 70 ? 'high' : 'normal'); ?>">
                                            <?php echo $row['capacity_percentage']; ?>%
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    <?php else: ?>
                        <tbody>
                            <tr>
                                <td colspan="100%" style="text-align: center; padding: 40px;">
                                    No data available for this report.
                                </td>
                            </tr>
                        </tbody>
                    <?php endif; ?>
                </table>
            </div>

            <?php if (!empty($report_data)): ?>
                <div class="report-summary">
                    <p><strong>Total Records:</strong> <?php echo count($report_data); ?></p>
                    <p><strong>Report Generated:</strong> <?php echo date('F j, Y \a\t g:i A'); ?></p>
                    <p><strong>Generated By:</strong> <?php echo htmlspecialchars($_SESSION['full_name']); ?></p>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </main>

    <script src="../assets/js/main.js"></script>
    <style>
        .report-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
        }
        
        .report-card h3 {
            color: #2c3e50;
            margin-bottom: 15px;
        }
        
        .report-card p {
            color: #666;
            margin-bottom: 20px;
            line-height: 1.5;
        }
        
        .report-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding: 20px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .report-table {
            font-size: 14px;
        }
        
        .report-summary {
            margin-top: 20px;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 5px;
        }
        
        .attendance-percentage {
            font-weight: bold;
        }
        
        .attendance-good { color: #27ae60; }
        .attendance-warning { color: #f39c12; }
        .attendance-poor { color: #e74c3c; }
        
        .capacity-percentage {
            font-weight: bold;
        }
        
        .capacity-normal { color: #27ae60; }
        .capacity-high { color: #f39c12; }
        .capacity-full { color: #e74c3c; }
        
        @media print {
            .navbar, .btn, .report-header .btn {
                display: none !important;
            }
            
            .report-header {
                border: none;
                box-shadow: none;
            }
            
            body {
                background: white !important;
            }
        }
        
        @media (max-width: 768px) {
            .report-header {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }
        }
    </style>
</body>
</html>