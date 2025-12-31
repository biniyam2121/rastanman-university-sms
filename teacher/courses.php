<?php
session_start();

// Simple check for teacher role
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'teacher') {
    header("Location: ../index.php");
    exit();
}

$username = $_SESSION['username'] ?? 'teacher';
$full_name = $_SESSION['full_name'] ?? 'Biniyam Birhane MSc';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Courses - Rastanman University SMS</title>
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
                <li><a href="courses.php" class="active"><span><i class="fas fa-book"></i> My Courses</span></a></li>
                <li><a href="attendance.php"><span><i class="fas fa-calendar-check"></i> Attendance</span></a></li>
                <li><a href="students.php"><span><i class="fas fa-user-graduate"></i> Students</span></a></li>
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
        <div class="page-header" style="text-align: center; margin-bottom: 40px;">
            <h1 class="page-title" style="font-size: 48px; color: #2c3e50; margin-bottom: 10px;">
                <i class="fas fa-book"></i>
                My Courses
            </h1>
            <p class="page-subtitle" style="font-size: 18px; color: #666;">Courses I'm Teaching - Academic Year 2024/25</p>
        </div>

        <div class="courses-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 30px;">
            <!-- Course 1: Introduction to Programming -->
            <div class="course-card" style="background: white; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); overflow: hidden; transition: transform 0.3s ease;">
                <div class="course-header" style="background: linear-gradient(135deg, #667eea, #764ba2); color: white; padding: 25px;">
                    <div style="display: flex; justify-content: between; align-items: start; margin-bottom: 15px;">
                        <div>
                            <h3 style="font-size: 20px; margin-bottom: 5px;">Introduction to Programming</h3>
                            <p style="opacity: 0.9; font-size: 16px;">CS101</p>
                        </div>
                        <span style="background: rgba(255,255,255,0.2); padding: 8px 15px; border-radius: 20px; font-size: 12px; font-weight: 600;">ACTIVE</span>
                    </div>
                </div>
                
                <div class="course-body" style="padding: 25px;">
                    <div class="course-info" style="margin-bottom: 20px;">
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px;">
                            <div>
                                <strong style="color: #495057;">Credits:</strong><br>
                                <span style="color: #6c757d;">3</span>
                            </div>
                            <div>
                                <strong style="color: #495057;">Students:</strong><br>
                                <span style="color: #6c757d;">35</span>
                            </div>
                            <div>
                                <strong style="color: #495057;">Semester:</strong><br>
                                <span style="color: #6c757d;">Fall</span>
                            </div>
                            <div>
                                <strong style="color: #495057;">Room:</strong><br>
                                <span style="color: #6c757d;">A-201</span>
                            </div>
                        </div>
                        
                        <div style="margin-bottom: 15px;">
                            <strong style="color: #495057;">Schedule:</strong><br>
                            <span style="color: #6c757d;">Mon, Wed, Fri - 9:00 AM to 10:30 AM</span>
                        </div>
                        
                        <div style="margin-bottom: 15px;">
                            <strong style="color: #495057;">Department:</strong><br>
                            <span style="color: #6c757d;">Computer Science</span>
                        </div>
                        
                        <div style="margin-bottom: 20px;">
                            <strong style="color: #495057;">Attendance Rate:</strong><br>
                            <span style="color: #ffc107; font-weight: 600;">86.7% (Average)</span>
                        </div>
                    </div>
                    
                    <div class="course-description" style="margin-bottom: 20px;">
                        <strong style="color: #495057;">Description:</strong><br>
                        <p style="color: #6c757d; margin-top: 5px; line-height: 1.5;">Basic programming concepts using Python. Introduction to variables, control structures, functions, and object-oriented programming.</p>
                    </div>
                    
                    <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                        <a href="attendance.php?course_id=1" style="background: linear-gradient(135deg, #667eea, #764ba2); color: white; padding: 10px 20px; border-radius: 20px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 8px; font-size: 14px;">
                            <i class="fas fa-calendar-check"></i>
                            ATTENDANCE
                        </a>
                        <a href="students.php?course_id=1" style="background: linear-gradient(135deg, #4facfe, #00f2fe); color: white; padding: 10px 20px; border-radius: 20px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 8px; font-size: 14px;">
                            <i class="fas fa-user-graduate"></i>
                            STUDENTS
                        </a>
                        <a href="grades.php?course_id=1" style="background: linear-gradient(135deg, #43e97b, #38f9d7); color: white; padding: 10px 20px; border-radius: 20px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 8px; font-size: 14px;">
                            <i class="fas fa-chart-line"></i>
                            GRADES
                        </a>
                    </div>
                </div>
            </div>

            <!-- Course 2: Data Structures and Algorithms -->
            <div class="course-card" style="background: white; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); overflow: hidden; transition: transform 0.3s ease;">
                <div class="course-header" style="background: linear-gradient(135deg, #4facfe, #00f2fe); color: white; padding: 25px;">
                    <div style="display: flex; justify-content: between; align-items: start; margin-bottom: 15px;">
                        <div>
                            <h3 style="font-size: 20px; margin-bottom: 5px;">Data Structures and Algorithms</h3>
                            <p style="opacity: 0.9; font-size: 16px;">CS201</p>
                        </div>
                        <span style="background: rgba(255,255,255,0.2); padding: 8px 15px; border-radius: 20px; font-size: 12px; font-weight: 600;">ACTIVE</span>
                    </div>
                </div>
                
                <div class="course-body" style="padding: 25px;">
                    <div class="course-info" style="margin-bottom: 20px;">
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px;">
                            <div>
                                <strong style="color: #495057;">Credits:</strong><br>
                                <span style="color: #6c757d;">4</span>
                            </div>
                            <div>
                                <strong style="color: #495057;">Students:</strong><br>
                                <span style="color: #6c757d;">25</span>
                            </div>
                            <div>
                                <strong style="color: #495057;">Semester:</strong><br>
                                <span style="color: #6c757d;">Spring</span>
                            </div>
                            <div>
                                <strong style="color: #495057;">Room:</strong><br>
                                <span style="color: #6c757d;">A-205</span>
                            </div>
                        </div>
                        
                        <div style="margin-bottom: 15px;">
                            <strong style="color: #495057;">Schedule:</strong><br>
                            <span style="color: #6c757d;">Tue, Thu - 2:00 PM to 3:30 PM</span>
                        </div>
                        
                        <div style="margin-bottom: 15px;">
                            <strong style="color: #495057;">Department:</strong><br>
                            <span style="color: #6c757d;">Computer Science</span>
                        </div>
                        
                        <div style="margin-bottom: 20px;">
                            <strong style="color: #495057;">Attendance Rate:</strong><br>
                            <span style="color: #28a745; font-weight: 600;">100% (Excellent)</span>
                        </div>
                    </div>
                    
                    <div class="course-description" style="margin-bottom: 20px;">
                        <strong style="color: #495057;">Description:</strong><br>
                        <p style="color: #6c757d; margin-top: 5px; line-height: 1.5;">Advanced data structures and algorithm design. Topics include arrays, linked lists, trees, graphs, sorting, and searching algorithms.</p>
                    </div>
                    
                    <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                        <a href="attendance.php?course_id=2" style="background: linear-gradient(135deg, #4facfe, #00f2fe); color: white; padding: 10px 20px; border-radius: 20px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 8px; font-size: 14px;">
                            <i class="fas fa-calendar-check"></i>
                            ATTENDANCE
                        </a>
                        <a href="students.php?course_id=2" style="background: linear-gradient(135deg, #43e97b, #38f9d7); color: white; padding: 10px 20px; border-radius: 20px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 8px; font-size: 14px;">
                            <i class="fas fa-user-graduate"></i>
                            STUDENTS
                        </a>
                        <a href="grades.php?course_id=2" style="background: linear-gradient(135deg, #fa709a, #fee140); color: white; padding: 10px 20px; border-radius: 20px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 8px; font-size: 14px;">
                            <i class="fas fa-chart-line"></i>
                            GRADES
                        </a>
                    </div>
                </div>
            </div>

            <!-- Course 3: Software Engineering -->
            <div class="course-card" style="background: white; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); overflow: hidden; transition: transform 0.3s ease;">
                <div class="course-header" style="background: linear-gradient(135deg, #43e97b, #38f9d7); color: white; padding: 25px;">
                    <div style="display: flex; justify-content: between; align-items: start; margin-bottom: 15px;">
                        <div>
                            <h3 style="font-size: 20px; margin-bottom: 5px;">Software Engineering</h3>
                            <p style="opacity: 0.9; font-size: 16px;">CS301</p>
                        </div>
                        <span style="background: rgba(255,255,255,0.2); padding: 8px 15px; border-radius: 20px; font-size: 12px; font-weight: 600;">ACTIVE</span>
                    </div>
                </div>
                
                <div class="course-body" style="padding: 25px;">
                    <div class="course-info" style="margin-bottom: 20px;">
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px;">
                            <div>
                                <strong style="color: #495057;">Credits:</strong><br>
                                <span style="color: #6c757d;">4</span>
                            </div>
                            <div>
                                <strong style="color: #495057;">Students:</strong><br>
                                <span style="color: #6c757d;">25</span>
                            </div>
                            <div>
                                <strong style="color: #495057;">Semester:</strong><br>
                                <span style="color: #6c757d;">Spring</span>
                            </div>
                            <div>
                                <strong style="color: #495057;">Room:</strong><br>
                                <span style="color: #6c757d;">A-301</span>
                            </div>
                        </div>
                        
                        <div style="margin-bottom: 15px;">
                            <strong style="color: #495057;">Schedule:</strong><br>
                            <span style="color: #6c757d;">Mon, Wed - 11:00 AM to 12:30 PM</span>
                        </div>
                        
                        <div style="margin-bottom: 15px;">
                            <strong style="color: #495057;">Department:</strong><br>
                            <span style="color: #6c757d;">Computer Science</span>
                        </div>
                        
                        <div style="margin-bottom: 20px;">
                            <strong style="color: #495057;">Attendance Rate:</strong><br>
                            <span style="color: #ffc107; font-weight: 600;">88% (Good)</span>
                        </div>
                    </div>
                    
                    <div class="course-description" style="margin-bottom: 20px;">
                        <strong style="color: #495057;">Description:</strong><br>
                        <p style="color: #6c757d; margin-top: 5px; line-height: 1.5;">Software development methodologies, project management, testing, and quality assurance. Hands-on experience with team projects.</p>
                    </div>
                    
                    <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                        <a href="attendance.php?course_id=3" style="background: linear-gradient(135deg, #43e97b, #38f9d7); color: white; padding: 10px 20px; border-radius: 20px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 8px; font-size: 14px;">
                            <i class="fas fa-calendar-check"></i>
                            ATTENDANCE
                        </a>
                        <a href="students.php?course_id=3" style="background: linear-gradient(135deg, #fa709a, #fee140); color: white; padding: 10px 20px; border-radius: 20px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 8px; font-size: 14px;">
                            <i class="fas fa-user-graduate"></i>
                            STUDENTS
                        </a>
                        <a href="grades.php?course_id=3" style="background: linear-gradient(135deg, #667eea, #764ba2); color: white; padding: 10px 20px; border-radius: 20px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 8px; font-size: 14px;">
                            <i class="fas fa-chart-line"></i>
                            GRADES
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Back to Dashboard -->
        <div style="text-align: center; margin-top: 40px;">
            <a href="simple_dashboard.php" style="background: linear-gradient(135deg, #667eea, #764ba2); color: white; padding: 15px 30px; border-radius: 25px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 10px; transition: transform 0.2s;">
                <i class="fas fa-arrow-left"></i>
                Back to Dashboard
            </a>
        </div>
    </main>

    <script src="../assets/js/main.js"></script>
    
    <style>
        .course-card:hover {
            transform: translateY(-5px);
        }
        
        .course-card a:hover {
            transform: translateY(-2px);
        }
    </style>
</body>
</html>