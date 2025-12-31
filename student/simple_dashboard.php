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
    <title>Student Dashboard - Rastanman University SMS</title>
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
                <li><a href="simple_dashboard.php" class="active"><span><i class="fas fa-tachometer-alt"></i> Dashboard</span></a></li>
                <li><a href="courses.php"><span><i class="fas fa-book"></i> My Courses</span></a></li>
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
                <i class="fas fa-user-graduate"></i>
                Student Dashboard
            </h1>
            <p class="page-subtitle" style="font-size: 18px; color: #666;">Welcome to your academic portal</p>
        </div>

        <div class="success-message" style="background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%); color: #155724; padding: 30px; border-radius: 20px; text-align: center; margin-bottom: 40px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
            <i class="fas fa-check-circle" style="font-size: 48px; margin-bottom: 20px; color: #28a745;"></i>
            <h2 style="font-size: 32px; margin-bottom: 15px;">🎉 Welcome Back!</h2>
            <p style="font-size: 18px; margin-bottom: 10px;">Hello, <strong><?php echo htmlspecialchars($full_name); ?></strong>!</p>
            <p style="font-size: 16px;">You have successfully logged into your student portal.</p>
        </div>

        <div class="stats-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 30px; margin-bottom: 40px;">
            <div class="stat-card" style="background: linear-gradient(135deg, #667eea, #764ba2); color: white; padding: 30px; border-radius: 20px; text-align: center; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                <div class="stat-icon" style="font-size: 48px; margin-bottom: 15px;">
                    <i class="fas fa-book"></i>
                </div>
                <div class="stat-number" style="font-size: 36px; font-weight: bold; margin-bottom: 10px;">5</div>
                <div class="stat-label" style="font-size: 16px;">Enrolled Courses</div>
            </div>
            
            <div class="stat-card" style="background: linear-gradient(135deg, #4facfe, #00f2fe); color: white; padding: 30px; border-radius: 20px; text-align: center; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                <div class="stat-icon" style="font-size: 48px; margin-bottom: 15px;">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <div class="stat-number" style="font-size: 36px; font-weight: bold; margin-bottom: 10px;">85%</div>
                <div class="stat-label" style="font-size: 16px;">Attendance Rate</div>
            </div>
            
            <div class="stat-card" style="background: linear-gradient(135deg, #43e97b, #38f9d7); color: white; padding: 30px; border-radius: 20px; text-align: center; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                <div class="stat-icon" style="font-size: 48px; margin-bottom: 15px;">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div class="stat-number" style="font-size: 36px; font-weight: bold; margin-bottom: 10px;">3.7</div>
                <div class="stat-label" style="font-size: 16px;">Current GPA</div>
            </div>
            
            <div class="stat-card" style="background: linear-gradient(135deg, #fa709a, #fee140); color: white; padding: 30px; border-radius: 20px; text-align: center; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                <div class="stat-icon" style="font-size: 48px; margin-bottom: 15px;">
                    <i class="fas fa-trophy"></i>
                </div>
                <div class="stat-number" style="font-size: 36px; font-weight: bold; margin-bottom: 10px;">12</div>
                <div class="stat-label" style="font-size: 16px;">Credits Earned</div>
            </div>
        </div>

        <div class="dashboard-grid" style="display: grid; grid-template-columns: 2fr 1fr; gap: 30px;">
            <div class="courses-section" style="background: white; padding: 30px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                <h3 style="color: #2c3e50; margin-bottom: 20px; font-size: 24px;">
                    <i class="fas fa-book"></i> My Courses
                </h3>
                <div class="course-list">
                    <div class="course-item" style="padding: 20px; background: #f8f9fa; border-radius: 10px; margin-bottom: 15px; border-left: 4px solid #667eea;">
                        <h4 style="color: #2c3e50; margin-bottom: 5px;">CS101 - Introduction to Programming</h4>
                        <p style="color: #666; margin-bottom: 10px;">Instructor: Biniyam Birhane MSc</p>
                        <div style="display: flex; gap: 10px;">
                            <span style="background: #667eea; color: white; padding: 5px 10px; border-radius: 15px; font-size: 12px;">3 Credits</span>
                            <span style="background: #28a745; color: white; padding: 5px 10px; border-radius: 15px; font-size: 12px;">Active</span>
                        </div>
                    </div>
                    
                    <div class="course-item" style="padding: 20px; background: #f8f9fa; border-radius: 10px; margin-bottom: 15px; border-left: 4px solid #4facfe;">
                        <h4 style="color: #2c3e50; margin-bottom: 5px;">MATH101 - Calculus I</h4>
                        <p style="color: #666; margin-bottom: 10px;">Instructor: Dr. Ahmed Hassan</p>
                        <div style="display: flex; gap: 10px;">
                            <span style="background: #4facfe; color: white; padding: 5px 10px; border-radius: 15px; font-size: 12px;">4 Credits</span>
                            <span style="background: #28a745; color: white; padding: 5px 10px; border-radius: 15px; font-size: 12px;">Active</span>
                        </div>
                    </div>
                    
                    <div class="course-item" style="padding: 20px; background: #f8f9fa; border-radius: 10px; margin-bottom: 15px; border-left: 4px solid #43e97b;">
                        <h4 style="color: #2c3e50; margin-bottom: 5px;">ENG101 - English Composition</h4>
                        <p style="color: #666; margin-bottom: 10px;">Instructor: Prof. Sarah Johnson</p>
                        <div style="display: flex; gap: 10px;">
                            <span style="background: #43e97b; color: white; padding: 5px 10px; border-radius: 15px; font-size: 12px;">3 Credits</span>
                            <span style="background: #28a745; color: white; padding: 5px 10px; border-radius: 15px; font-size: 12px;">Active</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="sidebar">
                <div class="quick-actions" style="background: white; padding: 25px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); margin-bottom: 20px;">
                    <h3 style="color: #2c3e50; margin-bottom: 20px;">
                        <i class="fas fa-bolt"></i> Quick Actions
                    </h3>
                    <div class="action-buttons" style="display: flex; flex-direction: column; gap: 10px;">
                        <a href="courses.php" style="background: linear-gradient(135deg, #667eea, #764ba2); color: white; padding: 15px; border-radius: 10px; text-decoration: none; text-align: center; transition: transform 0.2s;">
                            <i class="fas fa-book"></i> View All Courses
                        </a>
                        <a href="attendance.php" style="background: linear-gradient(135deg, #4facfe, #00f2fe); color: white; padding: 15px; border-radius: 10px; text-decoration: none; text-align: center; transition: transform 0.2s;">
                            <i class="fas fa-calendar-check"></i> Check Attendance
                        </a>
                        <a href="grades.php" style="background: linear-gradient(135deg, #43e97b, #38f9d7); color: white; padding: 15px; border-radius: 10px; text-decoration: none; text-align: center; transition: transform 0.2s;">
                            <i class="fas fa-chart-line"></i> View Grades
                        </a>
                    </div>
                </div>

                <div class="announcements" style="background: white; padding: 25px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                    <h3 style="color: #2c3e50; margin-bottom: 20px;">
                        <i class="fas fa-bullhorn"></i> Announcements
                    </h3>
                    <div class="announcement-item" style="padding: 15px; background: #fff3cd; border-radius: 10px; margin-bottom: 15px; border-left: 4px solid #ffc107;">
                        <h4 style="color: #856404; margin-bottom: 5px;">Midterm Exams</h4>
                        <p style="color: #856404; font-size: 14px;">Midterm examinations will begin next week. Please check your course schedules.</p>
                        <small style="color: #856404;">2 days ago</small>
                    </div>
                    
                    <div class="announcement-item" style="padding: 15px; background: #d1ecf1; border-radius: 10px; margin-bottom: 15px; border-left: 4px solid #17a2b8;">
                        <h4 style="color: #0c5460; margin-bottom: 5px;">Library Hours</h4>
                        <p style="color: #0c5460; font-size: 14px;">Extended library hours during exam period. Open until 10 PM.</p>
                        <small style="color: #0c5460;">1 week ago</small>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="../assets/js/main.js"></script>
</body>
</html>