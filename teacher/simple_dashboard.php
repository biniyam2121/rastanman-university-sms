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
    <title>Teacher Dashboard - Rastanman University SMS</title>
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
                <i class="fas fa-chalkboard-teacher"></i>
                Teacher Dashboard
            </h1>
            <p class="page-subtitle" style="font-size: 18px; color: #666;">Welcome to your teaching portal</p>
        </div>

        <div class="success-message" style="background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%); color: #155724; padding: 30px; border-radius: 20px; text-align: center; margin-bottom: 40px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
            <i class="fas fa-check-circle" style="font-size: 48px; margin-bottom: 20px; color: #28a745;"></i>
            <h2 style="font-size: 32px; margin-bottom: 15px;">🎉 Welcome Back!</h2>
            <p style="font-size: 18px; margin-bottom: 10px;">Hello, <strong><?php echo htmlspecialchars($full_name); ?></strong>!</p>
            <p style="font-size: 16px;">You have successfully logged into your teacher portal.</p>
        </div>

        <div class="stats-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 30px; margin-bottom: 40px;">
            <div class="stat-card" style="background: linear-gradient(135deg, #667eea, #764ba2); color: white; padding: 30px; border-radius: 20px; text-align: center; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                <div class="stat-icon" style="font-size: 48px; margin-bottom: 15px;">
                    <i class="fas fa-book"></i>
                </div>
                <div class="stat-number" style="font-size: 36px; font-weight: bold; margin-bottom: 10px;">3</div>
                <div class="stat-label" style="font-size: 16px;">Courses Teaching</div>
            </div>
            
            <div class="stat-card" style="background: linear-gradient(135deg, #4facfe, #00f2fe); color: white; padding: 30px; border-radius: 20px; text-align: center; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                <div class="stat-icon" style="font-size: 48px; margin-bottom: 15px;">
                    <i class="fas fa-user-graduate"></i>
                </div>
                <div class="stat-number" style="font-size: 36px; font-weight: bold; margin-bottom: 10px;">85</div>
                <div class="stat-label" style="font-size: 16px;">Total Students</div>
            </div>
            
            <div class="stat-card" style="background: linear-gradient(135deg, #43e97b, #38f9d7); color: white; padding: 30px; border-radius: 20px; text-align: center; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                <div class="stat-icon" style="font-size: 48px; margin-bottom: 15px;">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <div class="stat-number" style="font-size: 36px; font-weight: bold; margin-bottom: 10px;">92%</div>
                <div class="stat-label" style="font-size: 16px;">Avg Attendance</div>
            </div>
            
            <div class="stat-card" style="background: linear-gradient(135deg, #fa709a, #fee140); color: white; padding: 30px; border-radius: 20px; text-align: center; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                <div class="stat-icon" style="font-size: 48px; margin-bottom: 15px;">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div class="stat-number" style="font-size: 36px; font-weight: bold; margin-bottom: 10px;">3.4</div>
                <div class="stat-label" style="font-size: 16px;">Avg Class GPA</div>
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
                        <p style="color: #666; margin-bottom: 10px;">35 Students • 3 Credits • Fall 2024/25</p>
                        <div style="display: flex; gap: 10px;">
                            <span style="background: #667eea; color: white; padding: 5px 10px; border-radius: 15px; font-size: 12px;">Active</span>
                            <span style="background: #28a745; color: white; padding: 5px 10px; border-radius: 15px; font-size: 12px;">86.7% Attendance</span>
                        </div>
                    </div>
                    
                    <div class="course-item" style="padding: 20px; background: #f8f9fa; border-radius: 10px; margin-bottom: 15px; border-left: 4px solid #4facfe;">
                        <h4 style="color: #2c3e50; margin-bottom: 5px;">CS201 - Data Structures and Algorithms</h4>
                        <p style="color: #666; margin-bottom: 10px;">25 Students • 4 Credits • Spring 2024/25</p>
                        <div style="display: flex; gap: 10px;">
                            <span style="background: #4facfe; color: white; padding: 5px 10px; border-radius: 15px; font-size: 12px;">Active</span>
                            <span style="background: #28a745; color: white; padding: 5px 10px; border-radius: 15px; font-size: 12px;">100% Attendance</span>
                        </div>
                    </div>
                    
                    <div class="course-item" style="padding: 20px; background: #f8f9fa; border-radius: 10px; margin-bottom: 15px; border-left: 4px solid #43e97b;">
                        <h4 style="color: #2c3e50; margin-bottom: 5px;">CS301 - Software Engineering</h4>
                        <p style="color: #666; margin-bottom: 10px;">25 Students • 4 Credits • Spring 2024/25</p>
                        <div style="display: flex; gap: 10px;">
                            <span style="background: #43e97b; color: white; padding: 5px 10px; border-radius: 15px; font-size: 12px;">Active</span>
                            <span style="background: #ffc107; color: white; padding: 5px 10px; border-radius: 15px; font-size: 12px;">88% Attendance</span>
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
                        <a href="attendance.php" style="background: linear-gradient(135deg, #667eea, #764ba2); color: white; padding: 15px; border-radius: 10px; text-decoration: none; text-align: center; transition: transform 0.2s;">
                            <i class="fas fa-calendar-check"></i> Take Attendance
                        </a>
                        <a href="grades.php" style="background: linear-gradient(135deg, #4facfe, #00f2fe); color: white; padding: 15px; border-radius: 10px; text-decoration: none; text-align: center; transition: transform 0.2s;">
                            <i class="fas fa-chart-line"></i> Grade Students
                        </a>
                        <a href="students.php" style="background: linear-gradient(135deg, #43e97b, #38f9d7); color: white; padding: 15px; border-radius: 10px; text-decoration: none; text-align: center; transition: transform 0.2s;">
                            <i class="fas fa-user-graduate"></i> View Students
                        </a>
                    </div>
                </div>

                <div class="schedule" style="background: white; padding: 25px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                    <h3 style="color: #2c3e50; margin-bottom: 20px;">
                        <i class="fas fa-clock"></i> Today's Schedule
                    </h3>
                    <div class="schedule-item" style="padding: 15px; background: #e3f2fd; border-radius: 10px; margin-bottom: 15px; border-left: 4px solid #2196f3;">
                        <h4 style="color: #0d47a1; margin-bottom: 5px;">CS101 - Programming</h4>
                        <p style="color: #1565c0; font-size: 14px;">9:00 AM - 10:30 AM</p>
                        <small style="color: #1976d2;">Room: A-201</small>
                    </div>
                    
                    <div class="schedule-item" style="padding: 15px; background: #f3e5f5; border-radius: 10px; margin-bottom: 15px; border-left: 4px solid #9c27b0;">
                        <h4 style="color: #4a148c; margin-bottom: 5px;">CS201 - Data Structures</h4>
                        <p style="color: #6a1b9a; font-size: 14px;">2:00 PM - 3:30 PM</p>
                        <small style="color: #7b1fa2;">Room: A-205</small>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="../assets/js/main.js"></script>
</body>
</html>