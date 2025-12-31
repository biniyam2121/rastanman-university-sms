<?php
require_once '../php/config.php';
require_role('admin');

// Get statistics
try {
    // Count total students
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM users WHERE role = 'student' AND is_active = 1");
    $total_students = $stmt->fetch()['count'];
    
    // Count total teachers
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM users WHERE role = 'teacher' AND is_active = 1");
    $total_teachers = $stmt->fetch()['count'];
    
    // Count total courses
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM courses");
    $total_courses = $stmt->fetch()['count'];
    
    // Count total enrollments
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM enrollments WHERE status = 'enrolled'");
    $total_enrollments = $stmt->fetch()['count'];
    
    // Get recent activities
    $stmt = $pdo->prepare("
        SELECT sl.*, u.full_name 
        FROM system_logs sl 
        LEFT JOIN users u ON sl.user_id = u.id 
        ORDER BY sl.created_at DESC 
        LIMIT 10
    ");
    $stmt->execute();
    $recent_activities = $stmt->fetchAll();
    
} catch (PDOException $e) {
    // Set default values if database is not fully set up
    $total_students = 0;
    $total_teachers = 1; // At least Biniyam Birhane MSc
    $total_courses = 0;
    $total_enrollments = 0;
    $recent_activities = [];
    $error_message = "Database tables may not be fully set up. Please import the database SQL file.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="../assets/css/modern-style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="dashboard">
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-brand">
                <i class="fas fa-graduation-cap"></i>
                <?php echo APP_NAME; ?>
            </div>
            <ul class="nav-menu">
                <li><a href="dashboard.php" class="active"><span><i class="fas fa-tachometer-alt"></i> Dashboard</span></a></li>
                <li><a href="students.php"><span><i class="fas fa-user-graduate"></i> Students</span></a></li>
                <li><a href="teachers.php"><span><i class="fas fa-chalkboard-teacher"></i> Teachers</span></a></li>
                <li><a href="courses.php"><span><i class="fas fa-book"></i> Courses</span></a></li>
                <li><a href="attendance.php"><span><i class="fas fa-calendar-check"></i> Attendance</span></a></li>
                <li><a href="reports.php"><span><i class="fas fa-chart-bar"></i> Reports</span></a></li>
                <li><a href="announcements.php"><span><i class="fas fa-bullhorn"></i> Announcements</span></a></li>
            </ul>
            <div class="nav-user">
                <div class="notification-bell">
                    <i class="fas fa-bell"></i>
                    <span class="notification-count">3</span>
                </div>
                <span><i class="fas fa-user-shield"></i> <?php echo $_SESSION['full_name']; ?></span>
                <a href="../php/logout.php" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>
    </nav>

    <main class="main-content">
        <?php display_alerts(); ?>
        
        <?php if (isset($error_message)): ?>
            <div class="alert alert-warning">
                <i class="fas fa-exclamation-triangle"></i>
                <strong>Database Setup Notice:</strong> <?php echo $error_message; ?>
                <br><small>The system is running in demo mode. To enable full functionality, please import the database SQL file from the database folder.</small>
            </div>
        <?php endif; ?>
        
        <div class="page-header">
            <h1 class="page-title">
                <i class="fas fa-tachometer-alt"></i>
                Admin Dashboard
            </h1>
            <p class="page-subtitle">Welcome to Rastanman University Student Management System v2.0</p>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-user-graduate"></i>
                </div>
                <div class="stat-number"><?php echo $total_students; ?></div>
                <div class="stat-label">Total Students</div>
                <div class="stat-trend">
                    <i class="fas fa-arrow-up"></i> +12% this month
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-chalkboard-teacher"></i>
                </div>
                <div class="stat-number"><?php echo $total_teachers; ?></div>
                <div class="stat-label">Total Teachers</div>
                <div class="stat-trend">
                    <i class="fas fa-arrow-up"></i> +5% this month
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-book"></i>
                </div>
                <div class="stat-number"><?php echo $total_courses; ?></div>
                <div class="stat-label">Total Courses</div>
                <div class="stat-trend">
                    <i class="fas fa-arrow-up"></i> +8% this semester
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-number"><?php echo $total_enrollments; ?></div>
                <div class="stat-label">Active Enrollments</div>
                <div class="stat-trend">
                    <i class="fas fa-arrow-up"></i> +15% this semester
                </div>
            </div>
        </div>

        <div class="dashboard-grid">
            <div class="dashboard-section">
                <div class="table-container">
                    <div class="table-header">
                        <h2 class="table-title">
                            <i class="fas fa-history"></i>
                            Recent System Activities
                        </h2>
                    </div>
                    <table>
                        <thead>
                            <tr>
                                <th>User</th>
                                <th>Action</th>
                                <th>Table</th>
                                <th>Date & Time</th>
                                <th>IP Address</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($recent_activities)): ?>
                                <?php foreach ($recent_activities as $activity): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($activity['full_name'] ?? 'Unknown'); ?></td>
                                        <td><?php echo htmlspecialchars($activity['action']); ?></td>
                                        <td><?php echo htmlspecialchars($activity['table_name'] ?? '-'); ?></td>
                                        <td><?php echo date('M j, Y g:i A', strtotime($activity['created_at'])); ?></td>
                                        <td><?php echo htmlspecialchars($activity['ip_address']); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" style="text-align: center;">No recent activities found</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="dashboard-sidebar">
                <div class="notification-panel">
                    <div class="panel-header">
                        <h3><i class="fas fa-bell"></i> Notifications</h3>
                    </div>
                    <div class="notification-list">
                        <div class="notification-item unread">
                            <div class="notification-icon notification-success">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <div class="notification-content">
                                <h4>Welcome to Rastanman University SMS v2.0!</h4>
                                <p>Experience our new modern interface with enhanced features.</p>
                                <small>2 hours ago</small>
                            </div>
                        </div>
                        <div class="notification-item unread">
                            <div class="notification-icon notification-info">
                                <i class="fas fa-info-circle"></i>
                            </div>
                            <div class="notification-content">
                                <h4>New Features Available</h4>
                                <p>Check out the announcement system and enhanced reporting.</p>
                                <small>1 day ago</small>
                            </div>
                        </div>
                        <div class="notification-item">
                            <div class="notification-icon notification-warning">
                                <i class="fas fa-exclamation-triangle"></i>
                            </div>
                            <div class="notification-content">
                                <h4>System Maintenance</h4>
                                <p>Scheduled maintenance completed successfully.</p>
                                <small>3 days ago</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="quick-actions">
                    <h3><i class="fas fa-bolt"></i> Quick Actions</h3>
                    <div class="action-buttons">
                        <a href="students.php?action=add" class="action-btn">
                            <i class="fas fa-user-plus"></i>
                            Add Student
                        </a>
                        <a href="teachers.php?action=add" class="action-btn">
                            <i class="fas fa-chalkboard-teacher"></i>
                            Add Teacher
                        </a>
                        <a href="courses.php?action=add" class="action-btn">
                            <i class="fas fa-book-open"></i>
                            Add Course
                        </a>
                        <a href="announcements.php?action=add" class="action-btn">
                            <i class="fas fa-bullhorn"></i>
                            New Announcement
                        </a>
                        <a href="reports.php" class="action-btn">
                            <i class="fas fa-file-alt"></i>
                            Generate Report
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- System Information Card -->
        <div class="system-info-card">
            <div class="info-header">
                <h3><i class="fas fa-info-circle"></i> System Information</h3>
            </div>
            <div class="info-grid">
                <div class="info-item">
                    <span class="info-label">University:</span>
                    <span class="info-value">Rastanman University</span>
                </div>
                <div class="info-item">
                    <span class="info-label">System Version:</span>
                    <span class="info-value"><?php echo APP_VERSION; ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Default Instructor:</span>
                    <span class="info-value">Biniyam Birhane MSc</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Last Updated:</span>
                    <span class="info-value"><?php echo date('M j, Y'); ?></span>
                </div>
            </div>
        </div>
    </main>

    <script src="../assets/js/main.js"></script>
    
    <style>
        .alert {
            padding: 15px 20px;
            margin-bottom: 20px;
            border-radius: 10px;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            font-size: 14px;
            line-height: 1.5;
        }
        
        .alert-warning {
            background: linear-gradient(135deg, #fff3cd 0%, #ffeaa7 100%);
            color: #856404;
            border: 1px solid #ffeaa7;
        }
        
        .alert-error {
            background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .alert-success {
            background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert i {
            font-size: 16px;
            margin-top: 2px;
        }
        
        .system-info-card {
            background: linear-gradient(135deg, var(--white) 0%, #f8f9fa 100%);
            border-radius: 20px;
            box-shadow: var(--shadow-medium);
            padding: 25px;
            margin-top: 30px;
            border: 1px solid rgba(255,255,255,0.2);
        }
        
        .info-header {
            margin-bottom: 20px;
        }
        
        .info-header h3 {
            color: var(--dark-color);
            font-size: 18px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 15px;
        }
        
        .info-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 15px;
            background: #f8f9fa;
            border-radius: 10px;
            border-left: 4px solid var(--primary-color);
        }
        
        .info-label {
            font-weight: 500;
            color: #666;
        }
        
        .info-value {
            font-weight: 600;
            color: var(--dark-color);
        }
    </style>
</body>
</html>