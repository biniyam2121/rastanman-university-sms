<?php
session_start();

// Simple check for admin role
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}

$username = $_SESSION['username'] ?? 'admin';
$full_name = $_SESSION['full_name'] ?? 'System Administrator';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Rastanman University SMS</title>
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
                <li><a href="students.php"><span><i class="fas fa-user-graduate"></i> Students</span></a></li>
                <li><a href="teachers.php"><span><i class="fas fa-chalkboard-teacher"></i> Teachers</span></a></li>
                <li><a href="courses.php"><span><i class="fas fa-book"></i> Courses</span></a></li>
                <li><a href="user_management.php"><span><i class="fas fa-users-cog"></i> User Management</span></a></li>
                <li><a href="reports.php"><span><i class="fas fa-chart-bar"></i> Reports</span></a></li>
            </ul>
            <div class="nav-user">
                <span><i class="fas fa-user-shield"></i> <?php echo htmlspecialchars($full_name); ?></span>
                <a href="../php/logout.php" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>
    </nav>

    <main class="main-content" style="padding: 40px; background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%); min-height: 100vh;">
        <div class="page-header" style="text-align: center; margin-bottom: 40px;">
            <h1 class="page-title" style="font-size: 48px; color: #2c3e50; margin-bottom: 10px;">
                <i class="fas fa-tachometer-alt"></i>
                Admin Dashboard
            </h1>
            <p class="page-subtitle" style="font-size: 18px; color: #666;">Welcome to Rastanman University Student Management System v2.0</p>
        </div>

        <div class="success-message" style="background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%); color: #155724; padding: 30px; border-radius: 20px; text-align: center; margin-bottom: 40px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
            <i class="fas fa-check-circle" style="font-size: 48px; margin-bottom: 20px; color: #28a745;"></i>
            <h2 style="font-size: 32px; margin-bottom: 15px;">🎉 Login Successful!</h2>
            <p style="font-size: 18px; margin-bottom: 10px;">Welcome back, <strong><?php echo htmlspecialchars($full_name); ?></strong>!</p>
            <p style="font-size: 16px;">You have successfully logged into the Rastanman University Student Management System.</p>
        </div>

        <div class="stats-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 30px; margin-bottom: 40px;">
            <div class="stat-card" style="background: linear-gradient(135deg, #667eea, #764ba2); color: white; padding: 30px; border-radius: 20px; text-align: center; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                <div class="stat-icon" style="font-size: 48px; margin-bottom: 15px;">
                    <i class="fas fa-user-graduate"></i>
                </div>
                <div class="stat-number" style="font-size: 36px; font-weight: bold; margin-bottom: 10px;">150+</div>
                <div class="stat-label" style="font-size: 16px;">Total Students</div>
            </div>
            
            <div class="stat-card" style="background: linear-gradient(135deg, #4facfe, #00f2fe); color: white; padding: 30px; border-radius: 20px; text-align: center; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                <div class="stat-icon" style="font-size: 48px; margin-bottom: 15px;">
                    <i class="fas fa-chalkboard-teacher"></i>
                </div>
                <div class="stat-number" style="font-size: 36px; font-weight: bold; margin-bottom: 10px;">25+</div>
                <div class="stat-label" style="font-size: 16px;">Faculty Members</div>
            </div>
            
            <div class="stat-card" style="background: linear-gradient(135deg, #43e97b, #38f9d7); color: white; padding: 30px; border-radius: 20px; text-align: center; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                <div class="stat-icon" style="font-size: 48px; margin-bottom: 15px;">
                    <i class="fas fa-book"></i>
                </div>
                <div class="stat-number" style="font-size: 36px; font-weight: bold; margin-bottom: 10px;">50+</div>
                <div class="stat-label" style="font-size: 16px;">Active Courses</div>
            </div>
            
            <div class="stat-card" style="background: linear-gradient(135deg, #fa709a, #fee140); color: white; padding: 30px; border-radius: 20px; text-align: center; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                <div class="stat-icon" style="font-size: 48px; margin-bottom: 15px;">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-number" style="font-size: 36px; font-weight: bold; margin-bottom: 10px;">300+</div>
                <div class="stat-label" style="font-size: 16px;">Enrollments</div>
            </div>
        </div>

        <div class="system-info" style="background: white; padding: 30px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
            <h3 style="color: #2c3e50; margin-bottom: 20px; font-size: 24px;">
                <i class="fas fa-info-circle"></i> System Information
            </h3>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px;">
                <div style="padding: 15px; background: #f8f9fa; border-radius: 10px; border-left: 4px solid #667eea;">
                    <strong>University:</strong> Rastanman University
                </div>
                <div style="padding: 15px; background: #f8f9fa; border-radius: 10px; border-left: 4px solid #4facfe;">
                    <strong>System Version:</strong> v2.0.0
                </div>
                <div style="padding: 15px; background: #f8f9fa; border-radius: 10px; border-left: 4px solid #43e97b;">
                    <strong>Default Instructor:</strong> Biniyam Birhane MSc
                </div>
                <div style="padding: 15px; background: #f8f9fa; border-radius: 10px; border-left: 4px solid #fa709a;">
                    <strong>Login Status:</strong> Demo Mode Active
                </div>
            </div>
        </div>
    </main>

    <script src="../assets/js/main.js"></script>
</body>
</html>