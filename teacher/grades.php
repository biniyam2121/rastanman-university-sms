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

// Sample courses data
$courses = [
    1 => ['name' => 'Introduction to Programming', 'code' => 'CS101', 'credits' => 3],
    2 => ['name' => 'Data Structures and Algorithms', 'code' => 'CS201', 'credits' => 4],
    3 => ['name' => 'Software Engineering', 'code' => 'CS301', 'credits' => 4]
];

// Sample grades data for each course
$grades_data = [
    1 => [ // CS101 grades
        [
            'student_id' => 'S2024001', 'name' => 'Jane Doe',
            'assignments' => [
                ['name' => 'Lab 1', 'score' => 95, 'max_score' => 100, 'weight' => 10],
                ['name' => 'Lab 2', 'score' => 88, 'max_score' => 100, 'weight' => 10],
                ['name' => 'Midterm', 'score' => 82, 'max_score' => 100, 'weight' => 25],
                ['name' => 'Project', 'score' => 90, 'max_score' => 100, 'weight' => 30],
                ['name' => 'Final', 'score' => 85, 'max_score' => 100, 'weight' => 25]
            ],
            'final_grade' => 'A-', 'gpa' => 3.7
        ],
        [
            'student_id' => 'S2024002', 'name' => 'John Smith',
            'assignments' => [
                ['name' => 'Lab 1', 'score' => 78, 'max_score' => 100, 'weight' => 10],
                ['name' => 'Lab 2', 'score' => 85, 'max_score' => 100, 'weight' => 10],
                ['name' => 'Midterm', 'score' => 75, 'max_score' => 100, 'weight' => 25],
                ['name' => 'Project', 'score' => 82, 'max_score' => 100, 'weight' => 30],
                ['name' => 'Final', 'score' => 80, 'max_score' => 100, 'weight' => 25]
            ],
            'final_grade' => 'B+', 'gpa' => 3.3
        ],
        [
            'student_id' => 'S2024003', 'name' => 'Alice Johnson',
            'assignments' => [
                ['name' => 'Lab 1', 'score' => 98, 'max_score' => 100, 'weight' => 10],
                ['name' => 'Lab 2', 'score' => 95, 'max_score' => 100, 'weight' => 10],
                ['name' => 'Midterm', 'score' => 92, 'max_score' => 100, 'weight' => 25],
                ['name' => 'Project', 'score' => 96, 'max_score' => 100, 'weight' => 30],
                ['name' => 'Final', 'score' => 94, 'max_score' => 100, 'weight' => 25]
            ],
            'final_grade' => 'A', 'gpa' => 4.0
        ]
    ],
    2 => [ // CS201 grades
        [
            'student_id' => 'S2024001', 'name' => 'Jane Doe',
            'assignments' => [
                ['name' => 'Assignment 1', 'score' => 85, 'max_score' => 100, 'weight' => 15],
                ['name' => 'Assignment 2', 'score' => 92, 'max_score' => 100, 'weight' => 15],
                ['name' => 'Midterm', 'score' => 78, 'max_score' => 100, 'weight' => 30],
                ['name' => 'Project', 'score' => 88, 'max_score' => 100, 'weight' => 25],
                ['name' => 'Final', 'score' => null, 'max_score' => 100, 'weight' => 15]
            ],
            'final_grade' => 'B+', 'gpa' => 3.3
        ]
    ]
];

$current_course = $courses[$course_id] ?? null;
$current_grades = $grades_data[$course_id] ?? [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grades Management - Rastanman University SMS</title>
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
                <li><a href="students.php"><span><i class="fas fa-user-graduate"></i> Students</span></a></li>
                <li><a href="grades.php" class="active"><span><i class="fas fa-chart-line"></i> Grades</span></a></li>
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
                    <i class="fas fa-chart-line"></i>
                    Grades Management
                </h1>
                <p class="page-subtitle" style="font-size: 18px; color: #666;">
                    <?php echo htmlspecialchars($current_course['code'] . ' - ' . $current_course['name']); ?>
                </p>
            </div>

            <!-- Course Statistics -->
            <div class="stats-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 40px;">
                <?php
                $total_students = count($current_grades);
                $graded_students = 0;
                $total_gpa = 0;
                $grade_distribution = ['A' => 0, 'A-' => 0, 'B+' => 0, 'B' => 0, 'B-' => 0, 'C+' => 0, 'C' => 0, 'F' => 0];
                
                foreach ($current_grades as $student) {
                    if ($student['final_grade'] !== null) {
                        $graded_students++;
                        $total_gpa += $student['gpa'];
                        if (isset($grade_distribution[$student['final_grade']])) {
                            $grade_distribution[$student['final_grade']]++;
                        }
                    }
                }
                
                $avg_gpa = $graded_students > 0 ? round($total_gpa / $graded_students, 2) : 0;
                ?>
                
                <div class="stat-card" style="background: linear-gradient(135deg, #28a745, #20c997); color: white; padding: 25px; border-radius: 15px; text-align: center; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                    <div class="stat-icon" style="font-size: 36px; margin-bottom: 10px;">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-number" style="font-size: 28px; font-weight: bold; margin-bottom: 5px;"><?php echo $total_students; ?></div>
                    <div class="stat-label" style="font-size: 14px;">Total Students</div>
                </div>
                
                <div class="stat-card" style="background: linear-gradient(135deg, #17a2b8, #6f42c1); color: white; padding: 25px; border-radius: 15px; text-align: center; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                    <div class="stat-icon" style="font-size: 36px; margin-bottom: 10px;">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-number" style="font-size: 28px; font-weight: bold; margin-bottom: 5px;"><?php echo $graded_students; ?></div>
                    <div class="stat-label" style="font-size: 14px;">Graded Students</div>
                </div>
                
                <div class="stat-card" style="background: linear-gradient(135deg, #ffc107, #fd7e14); color: white; padding: 25px; border-radius: 15px; text-align: center; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                    <div class="stat-icon" style="font-size: 36px; margin-bottom: 10px;">
                        <i class="fas fa-chart-bar"></i>
                    </div>
                    <div class="stat-number" style="font-size: 28px; font-weight: bold; margin-bottom: 5px;"><?php echo $avg_gpa; ?></div>
                    <div class="stat-label" style="font-size: 14px;">Average GPA</div>
                </div>
                
                <div class="stat-card" style="background: linear-gradient(135deg, #dc3545, #e83e8c); color: white; padding: 25px; border-radius: 15px; text-align: center; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                    <div class="stat-icon" style="font-size: 36px; margin-bottom: 10px;">
                        <i class="fas fa-star"></i>
                    </div>
                    <div class="stat-number" style="font-size: 28px; font-weight: bold; margin-bottom: 5px;"><?php echo $grade_distribution['A'] + $grade_distribution['A-']; ?></div>
                    <div class="stat-label" style="font-size: 14px;">A Grades</div>
                </div>
            </div>

            <!-- Students Grades Table -->
            <div class="grades-container">
                <?php foreach ($current_grades as $student): ?>
                    <div class="student-grade-card" style="background: white; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); margin-bottom: 30px; overflow: hidden;">
                        <!-- Student Header -->
                        <div class="student-header" style="background: linear-gradient(135deg, #667eea, #764ba2); color: white; padding: 25px;">
                            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
                                <div>
                                    <h3 style="font-size: 24px; margin-bottom: 5px;"><?php echo htmlspecialchars($student['name']); ?></h3>
                                    <p style="opacity: 0.9; font-size: 16px;">Student ID: <?php echo htmlspecialchars($student['student_id']); ?></p>
                                </div>
                                <div style="text-align: center;">
                                    <div style="font-size: 36px; font-weight: bold; margin-bottom: 5px;"><?php echo $student['final_grade']; ?></div>
                                    <div style="font-size: 14px; opacity: 0.9;">Final Grade</div>
                                    <div style="font-size: 16px; margin-top: 5px;">GPA: <?php echo $student['gpa']; ?></div>
                                </div>
                            </div>
                        </div>

                        <!-- Assignments Breakdown -->
                        <div class="assignments-section" style="padding: 30px;">
                            <h4 style="color: #2c3e50; margin-bottom: 20px; font-size: 20px;">
                                <i class="fas fa-tasks"></i> Assignment Grades
                            </h4>
                            
                            <div class="assignments-grid" style="display: grid; gap: 15px;">
                                <?php foreach ($student['assignments'] as $assignment): ?>
                                    <div class="assignment-item" style="display: flex; justify-content: space-between; align-items: center; padding: 15px; background: #f8f9fa; border-radius: 10px; border-left: 4px solid <?php echo $assignment['score'] !== null ? ($assignment['score'] >= 90 ? '#28a745' : ($assignment['score'] >= 80 ? '#ffc107' : ($assignment['score'] >= 70 ? '#fd7e14' : '#dc3545'))) : '#6c757d'; ?>;">
                                        <div>
                                            <strong style="color: #495057; display: block; margin-bottom: 5px;"><?php echo htmlspecialchars($assignment['name']); ?></strong>
                                            <span style="color: #6c757d; font-size: 14px;">Weight: <?php echo $assignment['weight']; ?>%</span>
                                        </div>
                                        <div style="text-align: right;">
                                            <?php if ($assignment['score'] !== null): ?>
                                                <div style="font-size: 20px; font-weight: bold; color: <?php echo $assignment['score'] >= 90 ? '#28a745' : ($assignment['score'] >= 80 ? '#ffc107' : ($assignment['score'] >= 70 ? '#fd7e14' : '#dc3545')); ?>;">
                                                    <?php echo $assignment['score']; ?>/<?php echo $assignment['max_score']; ?>
                                                </div>
                                                <div style="font-size: 14px; color: #6c757d;">
                                                    <?php echo round(($assignment['score'] / $assignment['max_score']) * 100, 1); ?>%
                                                </div>
                                            <?php else: ?>
                                                <div style="font-size: 16px; color: #6c757d; font-style: italic;">
                                                    Not Graded
                                                </div>
                                                <button style="background: #17a2b8; color: white; border: none; padding: 8px 15px; border-radius: 5px; cursor: pointer; font-size: 12px; margin-top: 5px;" onclick="alert('Grade entry for <?php echo htmlspecialchars($assignment['name']); ?> - <?php echo htmlspecialchars($student['name']); ?>')">
                                                    <i class="fas fa-edit"></i> Grade
                                                </button>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>

                            <!-- Grade Actions -->
                            <div style="margin-top: 25px; display: flex; gap: 10px; flex-wrap: wrap;">
                                <button style="background: linear-gradient(135deg, #28a745, #20c997); color: white; border: none; padding: 12px 20px; border-radius: 25px; cursor: pointer; font-weight: 600; display: inline-flex; align-items: center; gap: 8px;" onclick="alert('Edit grades for <?php echo htmlspecialchars($student['name']); ?>')">
                                    <i class="fas fa-edit"></i> Edit Grades
                                </button>
                                <button style="background: linear-gradient(135deg, #17a2b8, #6f42c1); color: white; border: none; padding: 12px 20px; border-radius: 25px; cursor: pointer; font-weight: 600; display: inline-flex; align-items: center; gap: 8px;" onclick="alert('Send grade report to <?php echo htmlspecialchars($student['name']); ?>')">
                                    <i class="fas fa-envelope"></i> Send Report
                                </button>
                                <button style="background: linear-gradient(135deg, #ffc107, #fd7e14); color: white; border: none; padding: 12px 20px; border-radius: 25px; cursor: pointer; font-weight: 600; display: inline-flex; align-items: center; gap: 8px;" onclick="alert('Add comment for <?php echo htmlspecialchars($student['name']); ?>')">
                                    <i class="fas fa-comment"></i> Add Comment
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Grade Distribution Chart -->
            <div class="grade-distribution" style="background: white; padding: 30px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); margin-bottom: 30px;">
                <h3 style="color: #2c3e50; margin-bottom: 20px; font-size: 24px; text-align: center;">
                    <i class="fas fa-chart-pie"></i> Grade Distribution
                </h3>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(100px, 1fr)); gap: 15px; text-align: center;">
                    <?php
                    $grade_colors = [
                        'A' => '#28a745', 'A-' => '#20c997', 'B+' => '#17a2b8', 'B' => '#6f42c1',
                        'B-' => '#fd7e14', 'C+' => '#ffc107', 'C' => '#dc3545', 'F' => '#6c757d'
                    ];
                    foreach ($grade_distribution as $grade => $count):
                    ?>
                        <div style="padding: 15px; background: <?php echo $grade_colors[$grade]; ?>; color: white; border-radius: 10px;">
                            <div style="font-weight: bold; font-size: 18px; margin-bottom: 5px;"><?php echo $grade; ?></div>
                            <div style="font-size: 24px; font-weight: bold; margin-bottom: 5px;"><?php echo $count; ?></div>
                            <div style="font-size: 12px; opacity: 0.9;">Students</div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

        <?php else: ?>
            <!-- No Course Selected -->
            <div style="text-align: center; padding: 60px 20px;">
                <div style="background: white; padding: 40px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); max-width: 500px; margin: 0 auto;">
                    <i class="fas fa-chart-line" style="font-size: 64px; color: #6c757d; margin-bottom: 20px;"></i>
                    <h2 style="color: #495057; margin-bottom: 15px;">No Course Selected</h2>
                    <p style="color: #6c757d; margin-bottom: 30px;">Please select a course to manage grades.</p>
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
    
    <style>
        .student-grade-card:hover {
            transform: translateY(-5px);
            transition: transform 0.3s ease;
        }
        
        .assignment-item:hover {
            transform: translateX(5px);
            transition: transform 0.2s ease;
        }
        
        button:hover, a:hover {
            transform: translateY(-2px);
        }
    </style>
</body>
</html>