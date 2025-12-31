<?php
session_start();

// Simple check for teacher role
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'teacher') {
    header("Location: ../index.php");
    exit();
}

$username = $_SESSION['username'] ?? 'teacher';
$full_name = $_SESSION['full_name'] ?? 'Biniyam Birhane MSc';
$course_id = $_GET['course_id'] ?? null;

// Sample students data
$students_data = [
    1 => [ // CS101 students
        ['id' => 1, 'name' => 'Jane Doe', 'student_id' => 'S2024001', 'email' => 'jane.doe@rastanman.edu.et', 'attendance' => '86.7%', 'grade' => 'A-'],
        ['id' => 2, 'name' => 'John Smith', 'student_id' => 'S2024002', 'email' => 'john.smith@rastanman.edu.et', 'attendance' => '92%', 'grade' => 'B+'],
        ['id' => 3, 'name' => 'Alice Johnson', 'student_id' => 'S2024003', 'email' => 'alice.johnson@rastanman.edu.et', 'attendance' => '95%', 'grade' => 'A'],
        ['id' => 4, 'name' => 'Bob Wilson', 'student_id' => 'S2024004', 'email' => 'bob.wilson@rastanman.edu.et', 'attendance' => '78%', 'grade' => 'B'],
        ['id' => 5, 'name' => 'Carol Brown', 'student_id' => 'S2024005', 'email' => 'carol.brown@rastanman.edu.et', 'attendance' => '88%', 'grade' => 'B+']
    ],
    2 => [ // CS201 students
        ['id' => 1, 'name' => 'Jane Doe', 'student_id' => 'S2024001', 'email' => 'jane.doe@rastanman.edu.et', 'attendance' => '100%', 'grade' => 'B+'],
        ['id' => 6, 'name' => 'David Lee', 'student_id' => 'S2024006', 'email' => 'david.lee@rastanman.edu.et', 'attendance' => '96%', 'grade' => 'A-'],
        ['id' => 7, 'name' => 'Emma Davis', 'student_id' => 'S2024007', 'email' => 'emma.davis@rastanman.edu.et', 'attendance' => '100%', 'grade' => 'A'],
        ['id' => 8, 'name' => 'Frank Miller', 'student_id' => 'S2024008', 'email' => 'frank.miller@rastanman.edu.et', 'attendance' => '92%', 'grade' => 'B+']
    ]
];

$courses = [
    1 => ['name' => 'Introduction to Programming', 'code' => 'CS101'],
    2 => ['name' => 'Data Structures and Algorithms', 'code' => 'CS201'],
    3 => ['name' => 'Software Engineering', 'code' => 'CS301']
];

$current_course = $courses[$course_id] ?? null;
$current_students = $students_data[$course_id] ?? [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Students - Rastanman University SMS</title>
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
                <li><a href="attendance.php"><span><i class="fas fa-calendar-check"></i> Attendance</span></a></li>
                <li><a href="students.php" class="active"><span><i class="fas fa-user-graduate"></i> Students</span></a></li>
                <li><a href="grades.php"><span><i class="fas fa-chart-line"></i> Grades</span></a></li>
                <li><a href="profile.php"><span><i class="fas fa-user"></i> Profile</span></a></li>
            </ul>
            <div class="nav-user">
                <span><i class="fas fa-chalkboard-teacher"></i> <?php echo htmlspecialchars($full_name); ?></span>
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
                    <i class="fas fa-user-graduate"></i>
                    Students List
                </h1>
                <p class="page-subtitle" style="font-size: 18px; color: #666;">
                    <?php echo htmlspecialchars($current_course['code'] . ' - ' . $current_course['name']); ?>
                </p>
            </div>

            <!-- Students Table -->
            <div class="table-container" style="background: white; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); overflow: hidden;">
                <div class="table-header" style="background: linear-gradient(135deg, #667eea, #764ba2); color: white; padding: 25px;">
                    <h3 style="margin: 0; font-size: 20px;">
                        <i class="fas fa-users"></i> Enrolled Students (<?php echo count($current_students); ?>)
                    </h3>
                </div>
                
                <div style="padding: 30px;">
                    <table style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="background: #f8f9fa;">
                                <th style="padding: 15px; text-align: left; border-bottom: 2px solid #dee2e6; color: #495057; font-weight: 600;">#</th>
                                <th style="padding: 15px; text-align: left; border-bottom: 2px solid #dee2e6; color: #495057; font-weight: 600;">Student ID</th>
                                <th style="padding: 15px; text-align: left; border-bottom: 2px solid #dee2e6; color: #495057; font-weight: 600;">Full Name</th>
                                <th style="padding: 15px; text-align: left; border-bottom: 2px solid #dee2e6; color: #495057; font-weight: 600;">Email</th>
                                <th style="padding: 15px; text-align: center; border-bottom: 2px solid #dee2e6; color: #495057; font-weight: 600;">Attendance</th>
                                <th style="padding: 15px; text-align: center; border-bottom: 2px solid #dee2e6; color: #495057; font-weight: 600;">Grade</th>
                                <th style="padding: 15px; text-align: center; border-bottom: 2px solid #dee2e6; color: #495057; font-weight: 600;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($current_students as $index => $student): ?>
                                <tr style="border-bottom: 1px solid #dee2e6; transition: background-color 0.2s;" onmouseover="this.style.backgroundColor='#f8f9fa'" onmouseout="this.style.backgroundColor=''">
                                    <td style="padding: 15px; color: #495057;"><?php echo $index + 1; ?></td>
                                    <td style="padding: 15px; color: #495057; font-weight: 500;">
                                        <?php echo htmlspecialchars($student['student_id']); ?>
                                    </td>
                                    <td style="padding: 15px; color: #495057; font-weight: 500;">
                                        <?php echo htmlspecialchars($student['name']); ?>
                                    </td>
                                    <td style="padding: 15px; color: #6c757d;">
                                        <?php echo htmlspecialchars($student['email']); ?>
                                    </td>
                                    <td style="padding: 15px; text-align: center;">
                                        <?php
                                        $attendance_percent = floatval(str_replace('%', '', $student['attendance']));
                                        $attendance_color = $attendance_percent >= 90 ? '#28a745' : ($attendance_percent >= 80 ? '#ffc107' : '#dc3545');
                                        ?>
                                        <span style="background: <?php echo $attendance_color; ?>; color: white; padding: 6px 12px; border-radius: 15px; font-size: 12px; font-weight: 600;">
                                            <?php echo $student['attendance']; ?>
                                        </span>
                                    </td>
                                    <td style="padding: 15px; text-align: center;">
                                        <?php
                                        $grade_colors = [
                                            'A' => '#28a745', 'A-' => '#20c997',
                                            'B+' => '#17a2b8', 'B' => '#6f42c1',
                                            'B-' => '#fd7e14', 'C+' => '#ffc107',
                                            'C' => '#dc3545', 'F' => '#6c757d'
                                        ];
                                        $grade_color = $grade_colors[$student['grade']] ?? '#6c757d';
                                        ?>
                                        <span style="background: <?php echo $grade_color; ?>; color: white; padding: 6px 12px; border-radius: 15px; font-size: 12px; font-weight: 600;">
                                            <?php echo $student['grade']; ?>
                                        </span>
                                    </td>
                                    <td style="padding: 15px; text-align: center;">
                                        <div style="display: flex; gap: 5px; justify-content: center;">
                                            <button style="background: #17a2b8; color: white; border: none; padding: 8px 12px; border-radius: 5px; cursor: pointer; font-size: 12px;" onclick="alert('View student details for <?php echo htmlspecialchars($student['name']); ?>')">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button style="background: #28a745; color: white; border: none; padding: 8px 12px; border-radius: 5px; cursor: pointer; font-size: 12px;" onclick="alert('Send message to <?php echo htmlspecialchars($student['name']); ?>')">
                                                <i class="fas fa-envelope"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Course Statistics -->
            <div class="stats-section" style="margin-top: 30px;">
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
                    <div style="background: linear-gradient(135deg, #28a745, #20c997); color: white; padding: 25px; border-radius: 15px; text-align: center;">
                        <div style="font-size: 32px; font-weight: bold; margin-bottom: 10px;"><?php echo count($current_students); ?></div>
                        <div style="font-size: 14px;">Total Students</div>
                    </div>
                    
                    <div style="background: linear-gradient(135deg, #17a2b8, #6f42c1); color: white; padding: 25px; border-radius: 15px; text-align: center;">
                        <?php
                        $avg_attendance = 0;
                        foreach ($current_students as $student) {
                            $avg_attendance += floatval(str_replace('%', '', $student['attendance']));
                        }
                        $avg_attendance = count($current_students) > 0 ? round($avg_attendance / count($current_students), 1) : 0;
                        ?>
                        <div style="font-size: 32px; font-weight: bold; margin-bottom: 10px;"><?php echo $avg_attendance; ?>%</div>
                        <div style="font-size: 14px;">Average Attendance</div>
                    </div>
                    
                    <div style="background: linear-gradient(135deg, #ffc107, #fd7e14); color: white; padding: 25px; border-radius: 15px; text-align: center;">
                        <?php
                        $grade_points = ['A' => 4.0, 'A-' => 3.7, 'B+' => 3.3, 'B' => 3.0, 'B-' => 2.7, 'C+' => 2.3, 'C' => 2.0, 'F' => 0.0];
                        $total_gpa = 0;
                        foreach ($current_students as $student) {
                            $total_gpa += $grade_points[$student['grade']] ?? 0;
                        }
                        $avg_gpa = count($current_students) > 0 ? round($total_gpa / count($current_students), 2) : 0;
                        ?>
                        <div style="font-size: 32px; font-weight: bold; margin-bottom: 10px;"><?php echo $avg_gpa; ?></div>
                        <div style="font-size: 14px;">Average GPA</div>
                    </div>
                    
                    <div style="background: linear-gradient(135deg, #dc3545, #e83e8c); color: white; padding: 25px; border-radius: 15px; text-align: center;">
                        <?php
                        $high_performers = 0;
                        foreach ($current_students as $student) {
                            if (in_array($student['grade'], ['A', 'A-'])) {
                                $high_performers++;
                            }
                        }
                        ?>
                        <div style="font-size: 32px; font-weight: bold; margin-bottom: 10px;"><?php echo $high_performers; ?></div>
                        <div style="font-size: 14px;">High Performers (A/A-)</div>
                    </div>
                </div>
            </div>

        <?php else: ?>
            <!-- No Course Selected -->
            <div style="text-align: center; padding: 60px 20px;">
                <div style="background: white; padding: 40px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); max-width: 500px; margin: 0 auto;">
                    <i class="fas fa-users" style="font-size: 64px; color: #6c757d; margin-bottom: 20px;"></i>
                    <h2 style="color: #495057; margin-bottom: 15px;">No Course Selected</h2>
                    <p style="color: #6c757d; margin-bottom: 30px;">Please select a course to view enrolled students.</p>
                    <a href="courses.php" style="background: linear-gradient(135deg, #667eea, #764ba2); color: white; padding: 15px 30px; border-radius: 25px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 10px;">
                        <i class="fas fa-book"></i>
                        View My Courses
                    </a>
                </div>
            </div>
        <?php endif; ?>

        <!-- Back Button -->
        <div style="text-align: center; margin-top: 30px;">
            <a href="courses.php" style="background: linear-gradient(135deg, #667eea, #764ba2); color: white; padding: 15px 30px; border-radius: 25px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 10px; transition: transform 0.2s;">
                <i class="fas fa-arrow-left"></i>
                Back to My Courses
            </a>
        </div>
    </main>

    <script src="../assets/js/main.js"></script>
</body>
</html>