<?php
session_start();

// Simple check for student role
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
    header("Location: ../index.php");
    exit();
}

$username = $_SESSION['username'] ?? 'student';
$full_name = $_SESSION['full_name'] ?? 'Student User';
$course_id = $_GET['course_id'] ?? null;

// Sample course data
$courses = [
    1 => [
        'name' => 'Data Structures and Algorithms',
        'code' => 'CS201',
        'teacher' => 'Biniyam Birhane MSc',
        'credits' => 4
    ],
    2 => [
        'name' => 'Introduction to Programming', 
        'code' => 'CS101',
        'teacher' => 'Biniyam Birhane MSc',
        'credits' => 3
    ]
];

// Sample attendance data
$attendance_records = [
    1 => [
        ['date' => '2024-12-01', 'status' => 'Present', 'remarks' => 'On time'],
        ['date' => '2024-12-03', 'status' => 'Present', 'remarks' => 'Active participation'],
        ['date' => '2024-12-05', 'status' => 'Absent', 'remarks' => 'Sick leave'],
        ['date' => '2024-12-08', 'status' => 'Present', 'remarks' => 'On time'],
        ['date' => '2024-12-10', 'status' => 'Late', 'remarks' => '15 minutes late'],
        ['date' => '2024-12-12', 'status' => 'Present', 'remarks' => 'On time'],
        ['date' => '2024-12-15', 'status' => 'Present', 'remarks' => 'Good participation'],
        ['date' => '2024-12-17', 'status' => 'Present', 'remarks' => 'On time'],
    ],
    2 => [
        ['date' => '2024-12-02', 'status' => 'Present', 'remarks' => 'On time'],
        ['date' => '2024-12-04', 'status' => 'Present', 'remarks' => 'Good work'],
        ['date' => '2024-12-06', 'status' => 'Present', 'remarks' => 'On time'],
        ['date' => '2024-12-09', 'status' => 'Late', 'remarks' => '10 minutes late'],
        ['date' => '2024-12-11', 'status' => 'Present', 'remarks' => 'On time'],
        ['date' => '2024-12-13', 'status' => 'Present', 'remarks' => 'Active in class'],
        ['date' => '2024-12-16', 'status' => 'Absent', 'remarks' => 'Family emergency'],
        ['date' => '2024-12-18', 'status' => 'Present', 'remarks' => 'On time'],
    ]
];

$current_course = $courses[$course_id] ?? null;
$current_attendance = $attendance_records[$course_id] ?? [];

// Calculate attendance statistics
$total_classes = count($current_attendance);
$present_count = count(array_filter($current_attendance, function($record) {
    return $record['status'] === 'Present';
}));
$late_count = count(array_filter($current_attendance, function($record) {
    return $record['status'] === 'Late';
}));
$absent_count = count(array_filter($current_attendance, function($record) {
    return $record['status'] === 'Absent';
}));

$attendance_percentage = $total_classes > 0 ? round((($present_count + $late_count) / $total_classes) * 100, 1) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance - Rastanman University SMS</title>
    <link rel="stylesheet" href="../assets/css/modern-style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="dashboard">
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-brand">
                <i class="fas fa-graduation-cap"></i>
                Rastanman University SMS
            </div>
            <ul class="nav-menu">
                <li><a href="simple_dashboard.php"><span><i class="fas fa-tachometer-alt"></i> Dashboard</span></a></li>
                <li><a href="courses.php"><span><i class="fas fa-book"></i> My Courses</span></a></li>
                <li><a href="attendance.php" class="active"><span><i class="fas fa-calendar-check"></i> Attendance</span></a></li>
                <li><a href="grades.php"><span><i class="fas fa-chart-line"></i> Grades</span></a></li>
                <li><a href="profile.php"><span><i class="fas fa-user"></i> Profile</span></a></li>
            </ul>
            <div class="nav-user">
                <span><i class="fas fa-user-graduate"></i> <?php echo htmlspecialchars($full_name); ?></span>
                <a href="../php/logout.php" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>
    </nav>

    <main class="main-content" style="padding: 40px; background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%); min-height: 100vh;">
        <?php if ($current_course): ?>
            <div class="page-header" style="text-align: center; margin-bottom: 40px;">
                <h1 class="page-title" style="font-size: 36px; color: #2c3e50; margin-bottom: 10px;">
                    <i class="fas fa-calendar-check"></i>
                    Attendance Record
                </h1>
                <p class="page-subtitle" style="font-size: 18px; color: #666;">
                    <?php echo htmlspecialchars($current_course['code'] . ' - ' . $current_course['name']); ?>
                </p>
                <p style="color: #666;">Instructor: <?php echo htmlspecialchars($current_course['teacher']); ?></p>
            </div>

            <!-- Attendance Statistics -->
            <div class="stats-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 40px;">
                <div class="stat-card" style="background: linear-gradient(135deg, #28a745, #20c997); color: white; padding: 25px; border-radius: 15px; text-align: center; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                    <div class="stat-icon" style="font-size: 36px; margin-bottom: 10px;">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-number" style="font-size: 28px; font-weight: bold; margin-bottom: 5px;"><?php echo $present_count; ?></div>
                    <div class="stat-label" style="font-size: 14px;">Present</div>
                </div>
                
                <div class="stat-card" style="background: linear-gradient(135deg, #ffc107, #fd7e14); color: white; padding: 25px; border-radius: 15px; text-align: center; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                    <div class="stat-icon" style="font-size: 36px; margin-bottom: 10px;">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="stat-number" style="font-size: 28px; font-weight: bold; margin-bottom: 5px;"><?php echo $late_count; ?></div>
                    <div class="stat-label" style="font-size: 14px;">Late</div>
                </div>
                
                <div class="stat-card" style="background: linear-gradient(135deg, #dc3545, #e83e8c); color: white; padding: 25px; border-radius: 15px; text-align: center; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                    <div class="stat-icon" style="font-size: 36px; margin-bottom: 10px;">
                        <i class="fas fa-times-circle"></i>
                    </div>
                    <div class="stat-number" style="font-size: 28px; font-weight: bold; margin-bottom: 5px;"><?php echo $absent_count; ?></div>
                    <div class="stat-label" style="font-size: 14px;">Absent</div>
                </div>
                
                <div class="stat-card" style="background: linear-gradient(135deg, #667eea, #764ba2); color: white; padding: 25px; border-radius: 15px; text-align: center; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                    <div class="stat-icon" style="font-size: 36px; margin-bottom: 10px;">
                        <i class="fas fa-percentage"></i>
                    </div>
                    <div class="stat-number" style="font-size: 28px; font-weight: bold; margin-bottom: 5px;"><?php echo $attendance_percentage; ?>%</div>
                    <div class="stat-label" style="font-size: 14px;">Attendance Rate</div>
                </div>
            </div>

            <!-- Attendance Records Table -->
            <div class="table-container" style="background: white; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); overflow: hidden;">
                <div class="table-header" style="background: linear-gradient(135deg, #667eea, #764ba2); color: white; padding: 25px;">
                    <h3 style="margin: 0; font-size: 20px;">
                        <i class="fas fa-list"></i> Detailed Attendance Record
                    </h3>
                </div>
                
                <div style="padding: 30px;">
                    <table style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="background: #f8f9fa;">
                                <th style="padding: 15px; text-align: left; border-bottom: 2px solid #dee2e6; color: #495057; font-weight: 600;">#</th>
                                <th style="padding: 15px; text-align: left; border-bottom: 2px solid #dee2e6; color: #495057; font-weight: 600;">Date</th>
                                <th style="padding: 15px; text-align: center; border-bottom: 2px solid #dee2e6; color: #495057; font-weight: 600;">Status</th>
                                <th style="padding: 15px; text-align: left; border-bottom: 2px solid #dee2e6; color: #495057; font-weight: 600;">Remarks</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($current_attendance as $index => $record): ?>
                                <tr style="border-bottom: 1px solid #dee2e6; transition: background-color 0.2s;">
                                    <td style="padding: 15px; color: #495057;"><?php echo $index + 1; ?></td>
                                    <td style="padding: 15px; color: #495057; font-weight: 500;">
                                        <?php echo date('M j, Y', strtotime($record['date'])); ?>
                                    </td>
                                    <td style="padding: 15px; text-align: center;">
                                        <?php
                                        $status_colors = [
                                            'Present' => 'background: #28a745; color: white;',
                                            'Late' => 'background: #ffc107; color: #212529;',
                                            'Absent' => 'background: #dc3545; color: white;'
                                        ];
                                        $status_icons = [
                                            'Present' => 'fa-check-circle',
                                            'Late' => 'fa-clock',
                                            'Absent' => 'fa-times-circle'
                                        ];
                                        ?>
                                        <span style="<?php echo $status_colors[$record['status']]; ?> padding: 8px 15px; border-radius: 20px; font-size: 12px; font-weight: 600; display: inline-flex; align-items: center; gap: 5px;">
                                            <i class="fas <?php echo $status_icons[$record['status']]; ?>"></i>
                                            <?php echo $record['status']; ?>
                                        </span>
                                    </td>
                                    <td style="padding: 15px; color: #6c757d; font-style: italic;">
                                        <?php echo htmlspecialchars($record['remarks']); ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Back to Courses Button -->
            <div style="text-align: center; margin-top: 30px;">
                <a href="courses.php" style="background: linear-gradient(135deg, #667eea, #764ba2); color: white; padding: 15px 30px; border-radius: 25px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 10px; transition: transform 0.2s;">
                    <i class="fas fa-arrow-left"></i>
                    Back to My Courses
                </a>
            </div>

        <?php else: ?>
            <!-- No Course Selected -->
            <div style="text-align: center; padding: 60px 20px;">
                <div style="background: white; padding: 40px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); max-width: 500px; margin: 0 auto;">
                    <i class="fas fa-calendar-times" style="font-size: 64px; color: #6c757d; margin-bottom: 20px;"></i>
                    <h2 style="color: #495057; margin-bottom: 15px;">No Course Selected</h2>
                    <p style="color: #6c757d; margin-bottom: 30px;">Please select a course to view your attendance record.</p>
                    <a href="courses.php" style="background: linear-gradient(135deg, #667eea, #764ba2); color: white; padding: 15px 30px; border-radius: 25px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 10px;">
                        <i class="fas fa-book"></i>
                        View My Courses
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </main>

    <script src="../assets/js/main.js"></script>
    
    <style>
        tbody tr:hover {
            background-color: #f8f9fa !important;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            transition: transform 0.3s ease;
        }
        
        a:hover {
            transform: translateY(-2px);
        }
    </style>
</body>
</html>