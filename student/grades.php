<?php
session_start();

// Simple check for student role
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
    header("Location: ../index.php");
    exit();
}

$username = $_SESSION['username'] ?? 'student';
$full_name = $_SESSION['full_name'] ?? 'Student User';

// Sample grades data
$grades_data = [
    [
        'course_code' => 'CS201',
        'course_name' => 'Data Structures and Algorithms',
        'credits' => 4,
        'teacher' => 'Biniyam Birhane MSc',
        'semester' => 'Spring 2024/25',
        'assignments' => [
            ['name' => 'Assignment 1', 'score' => 85, 'max_score' => 100, 'weight' => 15],
            ['name' => 'Assignment 2', 'score' => 92, 'max_score' => 100, 'weight' => 15],
            ['name' => 'Midterm Exam', 'score' => 78, 'max_score' => 100, 'weight' => 30],
            ['name' => 'Final Project', 'score' => 88, 'max_score' => 100, 'weight' => 25],
            ['name' => 'Final Exam', 'score' => null, 'max_score' => 100, 'weight' => 15]
        ],
        'current_grade' => 'B+',
        'gpa_points' => 3.3
    ],
    [
        'course_code' => 'CS101',
        'course_name' => 'Introduction to Programming',
        'credits' => 3,
        'teacher' => 'Biniyam Birhane MSc',
        'semester' => 'Fall 2024/25',
        'assignments' => [
            ['name' => 'Lab 1', 'score' => 95, 'max_score' => 100, 'weight' => 10],
            ['name' => 'Lab 2', 'score' => 88, 'max_score' => 100, 'weight' => 10],
            ['name' => 'Lab 3', 'score' => 92, 'max_score' => 100, 'weight' => 10],
            ['name' => 'Midterm Exam', 'score' => 82, 'max_score' => 100, 'weight' => 25],
            ['name' => 'Final Project', 'score' => 90, 'max_score' => 100, 'weight' => 30],
            ['name' => 'Final Exam', 'score' => 85, 'max_score' => 100, 'weight' => 15]
        ],
        'current_grade' => 'A-',
        'gpa_points' => 3.7
    ],
    [
        'course_code' => 'ENG101',
        'course_name' => 'English Composition',
        'credits' => 3,
        'teacher' => 'Prof. Sarah Johnson',
        'semester' => 'Spring 2024/25',
        'assignments' => [
            ['name' => 'Essay 1', 'score' => 88, 'max_score' => 100, 'weight' => 20],
            ['name' => 'Essay 2', 'score' => 92, 'max_score' => 100, 'weight' => 20],
            ['name' => 'Midterm Exam', 'score' => 85, 'max_score' => 100, 'weight' => 25],
            ['name' => 'Research Paper', 'score' => 90, 'max_score' => 100, 'weight' => 25],
            ['name' => 'Final Exam', 'score' => null, 'max_score' => 100, 'weight' => 10]
        ],
        'current_grade' => 'A-',
        'gpa_points' => 3.7
    ]
];

// Calculate overall GPA
$total_points = 0;
$total_credits = 0;
foreach ($grades_data as $course) {
    if ($course['gpa_points'] !== null) {
        $total_points += $course['gpa_points'] * $course['credits'];
        $total_credits += $course['credits'];
    }
}
$overall_gpa = $total_credits > 0 ? round($total_points / $total_credits, 2) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Grades - Rastanman University SMS</title>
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
                <li><a href="grades.php" class="active"><span><i class="fas fa-chart-line"></i> Grades</span></a></li>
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
        <div class="page-header" style="text-align: center; margin-bottom: 40px;">
            <h1 class="page-title" style="font-size: 48px; color: #2c3e50; margin-bottom: 10px;">
                <i class="fas fa-chart-line"></i>
                My Grades
            </h1>
            <p class="page-subtitle" style="font-size: 18px; color: #666;">Academic Performance Overview</p>
        </div>

        <!-- GPA Overview -->
        <div class="gpa-overview" style="background: linear-gradient(135deg, #667eea, #764ba2); color: white; padding: 40px; border-radius: 20px; text-align: center; margin-bottom: 40px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 30px; align-items: center;">
                <div>
                    <div style="font-size: 48px; font-weight: bold; margin-bottom: 10px;"><?php echo $overall_gpa; ?></div>
                    <div style="font-size: 18px; opacity: 0.9;">Overall GPA</div>
                </div>
                <div>
                    <div style="font-size: 36px; font-weight: bold; margin-bottom: 10px;"><?php echo $total_credits; ?></div>
                    <div style="font-size: 18px; opacity: 0.9;">Total Credits</div>
                </div>
                <div>
                    <div style="font-size: 36px; font-weight: bold; margin-bottom: 10px;"><?php echo count($grades_data); ?></div>
                    <div style="font-size: 18px; opacity: 0.9;">Courses Taken</div>
                </div>
                <div>
                    <div style="font-size: 36px; font-weight: bold; margin-bottom: 10px;">A-</div>
                    <div style="font-size: 18px; opacity: 0.9;">Average Grade</div>
                </div>
            </div>
        </div>

        <!-- Courses Grades -->
        <div class="courses-grades">
            <?php foreach ($grades_data as $course): ?>
                <div class="course-grade-card" style="background: white; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); margin-bottom: 30px; overflow: hidden;">
                    <!-- Course Header -->
                    <div class="course-header" style="background: linear-gradient(135deg, #4facfe, #00f2fe); color: white; padding: 25px;">
                        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
                            <div>
                                <h3 style="font-size: 24px; margin-bottom: 5px;"><?php echo htmlspecialchars($course['course_name']); ?></h3>
                                <p style="opacity: 0.9; font-size: 16px;"><?php echo htmlspecialchars($course['course_code']); ?> • <?php echo $course['credits']; ?> Credits</p>
                                <p style="opacity: 0.8; font-size: 14px;">Instructor: <?php echo htmlspecialchars($course['teacher']); ?></p>
                            </div>
                            <div style="text-align: center;">
                                <div style="font-size: 36px; font-weight: bold; margin-bottom: 5px;"><?php echo $course['current_grade']; ?></div>
                                <div style="font-size: 14px; opacity: 0.9;">Current Grade</div>
                                <div style="font-size: 16px; margin-top: 5px;">GPA: <?php echo $course['gpa_points']; ?></div>
                            </div>
                        </div>
                    </div>

                    <!-- Assignments Breakdown -->
                    <div class="assignments-section" style="padding: 30px;">
                        <h4 style="color: #2c3e50; margin-bottom: 20px; font-size: 20px;">
                            <i class="fas fa-tasks"></i> Assignments & Exams
                        </h4>
                        
                        <div class="assignments-grid" style="display: grid; gap: 15px;">
                            <?php foreach ($course['assignments'] as $assignment): ?>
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
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <!-- Course Statistics -->
                        <div class="course-stats" style="margin-top: 25px; padding: 20px; background: linear-gradient(135deg, #f8f9fa, #e9ecef); border-radius: 15px;">
                            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 20px; text-align: center;">
                                <?php
                                $completed_assignments = array_filter($course['assignments'], function($a) { return $a['score'] !== null; });
                                $total_weighted_score = 0;
                                $total_weight = 0;
                                foreach ($completed_assignments as $assignment) {
                                    $percentage = ($assignment['score'] / $assignment['max_score']) * 100;
                                    $total_weighted_score += $percentage * ($assignment['weight'] / 100);
                                    $total_weight += $assignment['weight'];
                                }
                                $current_average = $total_weight > 0 ? round($total_weighted_score / ($total_weight / 100), 1) : 0;
                                ?>
                                <div>
                                    <div style="font-size: 24px; font-weight: bold; color: #495057; margin-bottom: 5px;"><?php echo $current_average; ?>%</div>
                                    <div style="font-size: 14px; color: #6c757d;">Current Average</div>
                                </div>
                                <div>
                                    <div style="font-size: 24px; font-weight: bold; color: #495057; margin-bottom: 5px;"><?php echo count($completed_assignments); ?>/<?php echo count($course['assignments']); ?></div>
                                    <div style="font-size: 14px; color: #6c757d;">Completed</div>
                                </div>
                                <div>
                                    <div style="font-size: 24px; font-weight: bold; color: #495057; margin-bottom: 5px;"><?php echo $total_weight; ?>%</div>
                                    <div style="font-size: 14px; color: #6c757d;">Weight Completed</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Grade Scale Reference -->
        <div class="grade-scale" style="background: white; padding: 30px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); margin-bottom: 30px;">
            <h3 style="color: #2c3e50; margin-bottom: 20px; font-size: 24px; text-align: center;">
                <i class="fas fa-info-circle"></i> Grading Scale
            </h3>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(120px, 1fr)); gap: 15px; text-align: center;">
                <div style="padding: 15px; background: #d4edda; border-radius: 10px; border: 2px solid #28a745;">
                    <div style="font-weight: bold; color: #155724;">A (90-100%)</div>
                    <div style="font-size: 14px; color: #155724;">4.0 GPA</div>
                </div>
                <div style="padding: 15px; background: #d1ecf1; border-radius: 10px; border: 2px solid #17a2b8;">
                    <div style="font-weight: bold; color: #0c5460;">A- (85-89%)</div>
                    <div style="font-size: 14px; color: #0c5460;">3.7 GPA</div>
                </div>
                <div style="padding: 15px; background: #fff3cd; border-radius: 10px; border: 2px solid #ffc107;">
                    <div style="font-weight: bold; color: #856404;">B+ (80-84%)</div>
                    <div style="font-size: 14px; color: #856404;">3.3 GPA</div>
                </div>
                <div style="padding: 15px; background: #ffeaa7; border-radius: 10px; border: 2px solid #fd7e14;">
                    <div style="font-weight: bold; color: #8a4a00;">B (75-79%)</div>
                    <div style="font-size: 14px; color: #8a4a00;">3.0 GPA</div>
                </div>
                <div style="padding: 15px; background: #f8d7da; border-radius: 10px; border: 2px solid #dc3545;">
                    <div style="font-weight: bold; color: #721c24;">C (70-74%)</div>
                    <div style="font-size: 14px; color: #721c24;">2.0 GPA</div>
                </div>
                <div style="padding: 15px; background: #f5c6cb; border-radius: 10px; border: 2px solid #dc3545;">
                    <div style="font-weight: bold; color: #721c24;">F (Below 70%)</div>
                    <div style="font-size: 14px; color: #721c24;">0.0 GPA</div>
                </div>
            </div>
        </div>

        <!-- Back to Dashboard -->
        <div style="text-align: center;">
            <a href="simple_dashboard.php" style="background: linear-gradient(135deg, #667eea, #764ba2); color: white; padding: 15px 30px; border-radius: 25px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 10px; transition: transform 0.2s;">
                <i class="fas fa-arrow-left"></i>
                Back to Dashboard
            </a>
        </div>
    </main>

    <script src="../assets/js/main.js"></script>
    
    <style>
        .course-grade-card:hover {
            transform: translateY(-5px);
            transition: transform 0.3s ease;
        }
        
        .assignment-item:hover {
            transform: translateX(5px);
            transition: transform 0.2s ease;
        }
        
        a:hover {
            transform: translateY(-2px);
        }
    </style>
</body>
</html>