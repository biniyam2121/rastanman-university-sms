<?php
session_start();

// Simple check for student role
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
    header("Location: ../index.php");
    exit();
}

$username = $_SESSION['username'] ?? 'student';
$full_name = $_SESSION['full_name'] ?? 'Student User';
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
        <div class="page-header" style="text-align: center; margin-bottom: 40px;">
            <h1 class="page-title" style="font-size: 48px; color: #2c3e50; margin-bottom: 10px;">
                <i class="fas fa-book"></i>
                My Courses
            </h1>
            <p class="page-subtitle" style="font-size: 18px; color: #666;">Spring 2024/25 Academic Year</p>
        </div>

        <div class="courses-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 30px;">
            <!-- Course 1: Data Structures and Algorithms -->
            <div class="course-card" style="background: white; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); overflow: hidden; transition: transform 0.3s ease;">
                <div class="course-header" style="background: linear-gradient(135deg, #667eea, #764ba2); color: white; padding: 25px;">
                    <div style="display: flex; justify-content: between; align-items: start; margin-bottom: 15px;">
                        <div>
                            <h3 style="font-size: 20px; margin-bottom: 5px;">Data Structures and Algorithms</h3>
                            <p style="opacity: 0.9; font-size: 16px;">CS201</p>
                        </div>
                        <span style="background: rgba(255,255,255,0.2); padding: 8px 15px; border-radius: 20px; font-size: 12px; font-weight: 600;">ENROLLED</span>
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
                                <strong style="color: #495057;">Department:</strong><br>
                                <span style="color: #6c757d;">Computer Science</span>
                            </div>
                            <div>
                                <strong style="color: #495057;">Semester:</strong><br>
                                <span style="color: #6c757d;">Spring</span>
                            </div>
                            <div>
                                <strong style="color: #495057;">Academic Year:</strong><br>
                                <span style="color: #6c757d;">2024/25</span>
                            </div>
                        </div>
                        
                        <div style="margin-bottom: 15px;">
                            <strong style="color: #495057;">Teacher:</strong><br>
                            <span style="color: #6c757d;">Biniyam Birhane MSc</span>
                        </div>
                        
                        <div style="margin-bottom: 15px;">
                            <strong style="color: #495057;">Enrollment Date:</strong><br>
                            <span style="color: #6c757d;">Sep 1, 2024</span>
                        </div>
                        
                        <div style="margin-bottom: 15px;">
                            <strong style="color: #495057;">Grade:</strong><br>
                            <span style="color: #6c757d;">Not Graded</span>
                        </div>
                        
                        <div style="margin-bottom: 20px;">
                            <strong style="color: #495057;">Attendance:</strong><br>
                            <span style="color: #28a745; font-weight: 600;">100% (5/5)</span>
                        </div>
                    </div>
                    
                    <div class="course-description" style="margin-bottom: 20px;">
                        <strong style="color: #495057;">Description:</strong><br>
                        <p style="color: #6c757d; margin-top: 5px; line-height: 1.5;">Advanced data structures and algorithm design</p>
                    </div>
                    
                    <a href="attendance.php?course_id=1" style="background: linear-gradient(135deg, #667eea, #764ba2); color: white; padding: 12px 25px; border-radius: 25px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 8px; transition: transform 0.2s;">
                        <i class="fas fa-calendar-check"></i>
                        VIEW ATTENDANCE
                    </a>
                </div>
            </div>

            <!-- Course 2: Introduction to Programming -->
            <div class="course-card" style="background: white; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); overflow: hidden; transition: transform 0.3s ease;">
                <div class="course-header" style="background: linear-gradient(135deg, #4facfe, #00f2fe); color: white; padding: 25px;">
                    <div style="display: flex; justify-content: between; align-items: start; margin-bottom: 15px;">
                        <div>
                            <h3 style="font-size: 20px; margin-bottom: 5px;">Introduction to Programming</h3>
                            <p style="opacity: 0.9; font-size: 16px;">CS101</p>
                        </div>
                        <span style="background: rgba(255,255,255,0.2); padding: 8px 15px; border-radius: 20px; font-size: 12px; font-weight: 600;">ENROLLED</span>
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
                                <strong style="color: #495057;">Department:</strong><br>
                                <span style="color: #6c757d;">Computer Science</span>
                            </div>
                            <div>
                                <strong style="color: #495057;">Semester:</strong><br>
                                <span style="color: #6c757d;">Fall</span>
                            </div>
                            <div>
                                <strong style="color: #495057;">Academic Year:</strong><br>
                                <span style="color: #6c757d;">2024/25</span>
                            </div>
                        </div>
                        
                        <div style="margin-bottom: 15px;">
                            <strong style="color: #495057;">Teacher:</strong><br>
                            <span style="color: #6c757d;">Biniyam Birhane MSc</span>
                        </div>
                        
                        <div style="margin-bottom: 15px;">
                            <strong style="color: #495057;">Enrollment Date:</strong><br>
                            <span style="color: #6c757d;">Sep 1, 2024</span>
                        </div>
                        
                        <div style="margin-bottom: 15px;">
                            <strong style="color: #495057;">Grade:</strong><br>
                            <span style="color: #6c757d;">Not Graded</span>
                        </div>
                        
                        <div style="margin-bottom: 20px;">
                            <strong style="color: #495057;">Attendance:</strong><br>
                            <span style="color: #ffc107; font-weight: 600;">86.7% (13/15)</span>
                        </div>
                    </div>
                    
                    <div class="course-description" style="margin-bottom: 20px;">
                        <strong style="color: #495057;">Description:</strong><br>
                        <p style="color: #6c757d; margin-top: 5px; line-height: 1.5;">Basic programming concepts using Python</p>
                    </div>
                    
                    <a href="attendance.php?course_id=2" style="background: linear-gradient(135deg, #4facfe, #00f2fe); color: white; padding: 12px 25px; border-radius: 25px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 8px; transition: transform 0.2s;">
                        <i class="fas fa-calendar-check"></i>
                        VIEW ATTENDANCE
                    </a>
                </div>
            </div>

            <!-- Course 3: English Composition -->
            <div class="course-card" style="background: white; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); overflow: hidden; transition: transform 0.3s ease;">
                <div class="course-header" style="background: linear-gradient(135deg, #43e97b, #38f9d7); color: white; padding: 25px;">
                    <div style="display: flex; justify-content: between; align-items: start; margin-bottom: 15px;">
                        <div>
                            <h3 style="font-size: 20px; margin-bottom: 5px;">English Composition</h3>
                            <p style="opacity: 0.9; font-size: 16px;">ENG101</p>
                        </div>
                        <span style="background: rgba(255,255,255,0.2); padding: 8px 15px; border-radius: 20px; font-size: 12px; font-weight: 600;">ENROLLED</span>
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
                                <strong style="color: #495057;">Department:</strong><br>
                                <span style="color: #6c757d;">English</span>
                            </div>
                            <div>
                                <strong style="color: #495057;">Semester:</strong><br>
                                <span style="color: #6c757d;">Spring</span>
                            </div>
                            <div>
                                <strong style="color: #495057;">Academic Year:</strong><br>
                                <span style="color: #6c757d;">2024/25</span>
                            </div>
                        </div>
                        
                        <div style="margin-bottom: 15px;">
                            <strong style="color: #495057;">Teacher:</strong><br>
                            <span style="color: #6c757d;">Prof. Sarah Johnson</span>
                        </div>
                        
                        <div style="margin-bottom: 15px;">
                            <strong style="color: #495057;">Enrollment Date:</strong><br>
                            <span style="color: #6c757d;">Sep 1, 2024</span>
                        </div>
                        
                        <div style="margin-bottom: 15px;">
                            <strong style="color: #495057;">Grade:</strong><br>
                            <span style="color: #6c757d;">Not Graded</span>
                        </div>
                        
                        <div style="margin-bottom: 20px;">
                            <strong style="color: #495057;">Attendance:</strong><br>
                            <span style="color: #28a745; font-weight: 600;">92% (23/25)</span>
                        </div>
                    </div>
                    
                    <div class="course-description" style="margin-bottom: 20px;">
                        <strong style="color: #495057;">Description:</strong><br>
                        <p style="color: #6c757d; margin-top: 5px; line-height: 1.5;">Academic writing and composition skills</p>
                    </div>
                    
                    <a href="attendance.php?course_id=3" style="background: linear-gradient(135deg, #43e97b, #38f9d7); color: white; padding: 12px 25px; border-radius: 25px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 8px; transition: transform 0.2s;">
                        <i class="fas fa-calendar-check"></i>
                        VIEW ATTENDANCE
                    </a>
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