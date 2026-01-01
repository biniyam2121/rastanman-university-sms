<?php
session_start();
require_once '../php/config.php';

// Check if user is admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}

$username = $_SESSION['username'] ?? 'admin';
$full_name = $_SESSION['full_name'] ?? 'Administrator';

// Handle user actions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    try {
        if ($_POST['action'] === 'approve_user') {
            $user_id = (int)$_POST['user_id'];
            
            // Update user status to active
            $stmt = $pdo->prepare("UPDATE users SET status = 'active' WHERE id = ?");
            $stmt->execute([$user_id]);
            
            // Log the approval
            $stmt = $pdo->prepare("INSERT INTO system_logs (user_id, action, table_name, record_id, new_values, ip_address, user_agent) VALUES (?, 'USER_APPROVED', 'users', ?, ?, ?, ?)");
            $stmt->execute([
                $_SESSION['user_id'],
                $user_id,
                json_encode(['status' => 'active', 'approved_by' => $_SESSION['full_name']]),
                $_SERVER['REMOTE_ADDR'] ?? 'unknown',
                $_SERVER['HTTP_USER_AGENT'] ?? 'unknown'
            ]);
            
            $_SESSION['success'] = "User approved successfully! They can now log in.";
            
        } elseif ($_POST['action'] === 'reject_user') {
            $user_id = (int)$_POST['user_id'];
            $rejection_reason = $_POST['rejection_reason'] ?? 'No reason provided';
            
            // Update user status to inactive
            $stmt = $pdo->prepare("UPDATE users SET status = 'inactive' WHERE id = ?");
            $stmt->execute([$user_id]);
            
            // Log the rejection
            $stmt = $pdo->prepare("INSERT INTO system_logs (user_id, action, table_name, record_id, new_values, ip_address, user_agent) VALUES (?, 'USER_REJECTED', 'users', ?, ?, ?, ?)");
            $stmt->execute([
                $_SESSION['user_id'],
                $user_id,
                json_encode(['status' => 'inactive', 'reason' => $rejection_reason, 'rejected_by' => $_SESSION['full_name']]),
                $_SERVER['REMOTE_ADDR'] ?? 'unknown',
                $_SERVER['HTTP_USER_AGENT'] ?? 'unknown'
            ]);
            
            $_SESSION['success'] = "User registration rejected.";
            
        } elseif ($_POST['action'] === 'update_status') {
            $user_id = (int)$_POST['user_id'];
            $new_status = $_POST['status'];
            
            if (in_array($new_status, ['active', 'inactive', 'pending'])) {
                $stmt = $pdo->prepare("UPDATE users SET status = ? WHERE id = ?");
                $stmt->execute([$new_status, $user_id]);
                
                $_SESSION['success'] = "User status updated successfully!";
            }
            
        } elseif ($_POST['action'] === 'delete_user') {
            $user_id = (int)$_POST['user_id'];
            
            // Don't allow deleting the current admin
            if ($user_id != $_SESSION['user_id']) {
                // Delete user (cascade will handle related records)
                $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
                $stmt->execute([$user_id]);
                
                $_SESSION['success'] = "User deleted successfully!";
            } else {
                $_SESSION['error'] = "Cannot delete your own account.";
            }
            
        } elseif ($_POST['action'] === 'send_notification') {
            $user_id = (int)$_POST['user_id'];
            $message = $_POST['message'];
            
            // Create notifications table if it doesn't exist
            $pdo->exec("
                CREATE TABLE IF NOT EXISTS notifications (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    user_id INT NOT NULL,
                    title VARCHAR(255) NOT NULL,
                    message TEXT NOT NULL,
                    type ENUM('info', 'success', 'warning', 'error') DEFAULT 'info',
                    is_read BOOLEAN DEFAULT FALSE,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
                )
            ");
            
            // Insert notification
            $stmt = $pdo->prepare("INSERT INTO notifications (user_id, title, message, type) VALUES (?, 'Account Update', ?, 'info')");
            $stmt->execute([$user_id, $message]);
            
            $_SESSION['success'] = "Notification sent successfully!";
        }
        
    } catch (Exception $e) {
        $_SESSION['error'] = "Action failed: " . $e->getMessage();
    }
    
    header("Location: user_management.php");
    exit();
}

// Get statistics
$stats = [];
$stmt = $pdo->query("SELECT status, COUNT(*) as count FROM users GROUP BY status");
while ($row = $stmt->fetch()) {
    $stats[$row['status']] = $row['count'];
}

$stats['total'] = array_sum($stats);
$stats['pending'] = $stats['pending'] ?? 0;
$stats['active'] = $stats['active'] ?? 0;
$stats['inactive'] = $stats['inactive'] ?? 0;

// Get all users with their profiles
$users_query = "
    SELECT u.*, 
           CASE 
               WHEN u.role = 'student' THEN s.student_id
               WHEN u.role = 'teacher' THEN t.teacher_id
               ELSE NULL
           END as profile_id,
           CASE 
               WHEN u.role = 'student' THEN d1.name
               WHEN u.role = 'teacher' THEN d2.name
               ELSE NULL
           END as department_name,
           CASE 
               WHEN u.role = 'student' THEN s.year_of_study
               ELSE NULL
           END as year_of_study
    FROM users u
    LEFT JOIN students s ON u.id = s.user_id
    LEFT JOIN teachers t ON u.id = t.user_id
    LEFT JOIN departments d1 ON s.department_id = d1.id
    LEFT JOIN departments d2 ON t.department_id = d2.id
    ORDER BY 
        CASE u.status 
            WHEN 'pending' THEN 1 
            WHEN 'active' THEN 2 
            WHEN 'inactive' THEN 3 
        END,
        u.created_at DESC
";

$users_stmt = $pdo->query($users_query);
$users = $users_stmt->fetchAll();

// Get departments
$departments_stmt = $pdo->query("SELECT * FROM departments ORDER BY name");
$departments = $departments_stmt->fetchAll();

// Get recent activity logs
$logs_stmt = $pdo->query("
    SELECT sl.*, u.full_name 
    FROM system_logs sl 
    LEFT JOIN users u ON sl.user_id = u.id 
    WHERE sl.action IN ('USER_REGISTERED', 'USER_APPROVED', 'USER_REJECTED') 
    ORDER BY sl.created_at DESC 
    LIMIT 10
");
$recent_logs = $logs_stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management - Rastanman University SMS</title>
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
                <li><a href="students.php"><span><i class="fas fa-user-graduate"></i> Students</span></a></li>
                <li><a href="teachers.php"><span><i class="fas fa-chalkboard-teacher"></i> Teachers</span></a></li>
                <li><a href="courses.php"><span><i class="fas fa-book"></i> Courses</span></a></li>
                <li><a href="user_management.php" class="active"><span><i class="fas fa-users-cog"></i> User Management</span></a></li>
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
                <i class="fas fa-users-cog"></i>
                User Management & Approval System
            </h1>
            <p class="page-subtitle" style="font-size: 18px; color: #666;">Manage user registrations, approvals, and account status</p>
        </div>

        <!-- Statistics Dashboard -->
        <div class="stats-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px;">
            <div class="stat-card" style="background: linear-gradient(135deg, #ffc107, #ff8c00); color: white; padding: 25px; border-radius: 15px; text-align: center;">
                <div style="font-size: 36px; margin-bottom: 10px;"><i class="fas fa-clock"></i></div>
                <div style="font-size: 28px; font-weight: bold;"><?php echo $stats['pending']; ?></div>
                <div style="font-size: 14px;">Pending Approval</div>
            </div>
            <div class="stat-card" style="background: linear-gradient(135deg, #28a745, #20c997); color: white; padding: 25px; border-radius: 15px; text-align: center;">
                <div style="font-size: 36px; margin-bottom: 10px;"><i class="fas fa-check-circle"></i></div>
                <div style="font-size: 28px; font-weight: bold;"><?php echo $stats['active']; ?></div>
                <div style="font-size: 14px;">Active Users</div>
            </div>
            <div class="stat-card" style="background: linear-gradient(135deg, #dc3545, #c82333); color: white; padding: 25px; border-radius: 15px; text-align: center;">
                <div style="font-size: 36px; margin-bottom: 10px;"><i class="fas fa-times-circle"></i></div>
                <div style="font-size: 28px; font-weight: bold;"><?php echo $stats['inactive']; ?></div>
                <div style="font-size: 14px;">Inactive Users</div>
            </div>
            <div class="stat-card" style="background: linear-gradient(135deg, #667eea, #764ba2); color: white; padding: 25px; border-radius: 15px; text-align: center;">
                <div style="font-size: 36px; margin-bottom: 10px;"><i class="fas fa-users"></i></div>
                <div style="font-size: 28px; font-weight: bold;"><?php echo $stats['total']; ?></div>
                <div style="font-size: 14px;">Total Users</div>
            </div>
        </div>

        <!-- Success/Error Messages -->
        <?php if (isset($_SESSION['success'])): ?>
            <div style="background: linear-gradient(135deg, #43e97b, #38f9d7); color: white; padding: 15px; border-radius: 10px; margin-bottom: 20px; text-align: center;">
                <i class="fas fa-check-circle"></i>
                <?php echo htmlspecialchars($_SESSION['success']); ?>
            </div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <div style="background: linear-gradient(135deg, #fa709a, #fee140); color: white; padding: 15px; border-radius: 10px; margin-bottom: 20px; text-align: center;">
                <i class="fas fa-exclamation-triangle"></i>
                <?php echo htmlspecialchars($_SESSION['error']); ?>
            </div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <!-- Pending Approvals Section -->
        <?php 
        $pending_users = array_filter($users, function($user) { return $user['status'] === 'pending'; });
        if (!empty($pending_users)): 
        ?>
        <div style="background: white; padding: 30px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); margin-bottom: 30px; border-left: 5px solid #ffc107;">
            <h2 style="color: #2c3e50; margin-bottom: 25px; display: flex; align-items: center; gap: 10px;">
                <i class="fas fa-clock" style="color: #ffc107;"></i>
                Pending Registrations (<?php echo count($pending_users); ?>)
                <span style="background: #ffc107; color: white; padding: 5px 10px; border-radius: 15px; font-size: 14px;">Requires Action</span>
            </h2>

            <?php foreach ($pending_users as $user): ?>
            <div style="background: #fff3cd; border: 1px solid #ffeaa7; border-radius: 10px; padding: 20px; margin-bottom: 15px;">
                <div style="display: grid; grid-template-columns: 1fr auto; gap: 20px; align-items: center;">
                    <div>
                        <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 10px;">
                            <div style="width: 50px; height: 50px; background: linear-gradient(135deg, #667eea, #764ba2); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white;">
                                <i class="fas fa-<?php echo $user['role'] === 'teacher' ? 'chalkboard-teacher' : 'user-graduate'; ?>"></i>
                            </div>
                            <div>
                                <h4 style="margin: 0; color: #2c3e50;"><?php echo htmlspecialchars($user['full_name']); ?></h4>
                                <p style="margin: 5px 0; color: #666;"><?php echo htmlspecialchars($user['email']); ?> | <?php echo htmlspecialchars($user['phone'] ?? 'No phone'); ?></p>
                                <div style="display: flex; gap: 10px; align-items: center;">
                                    <span style="background: <?php echo $user['role'] === 'teacher' ? '#007bff' : '#28a745'; ?>; color: white; padding: 3px 8px; border-radius: 10px; font-size: 11px; text-transform: uppercase;">
                                        <?php echo htmlspecialchars($user['role']); ?>
                                    </span>
                                    <?php if ($user['department_name']): ?>
                                        <span style="background: #6c757d; color: white; padding: 3px 8px; border-radius: 10px; font-size: 11px;">
                                            <?php echo htmlspecialchars($user['department_name']); ?>
                                        </span>
                                    <?php endif; ?>
                                    <?php if ($user['year_of_study']): ?>
                                        <span style="background: #17a2b8; color: white; padding: 3px 8px; border-radius: 10px; font-size: 11px;">
                                            Year <?php echo $user['year_of_study']; ?>
                                        </span>
                                    <?php endif; ?>
                                </div>
                                <p style="margin: 10px 0 0 0; color: #666; font-size: 12px;">
                                    <i class="fas fa-calendar"></i> Registered: <?php echo date('M j, Y g:i A', strtotime($user['created_at'])); ?>
                                </p>
                            </div>
                        </div>
                    </div>
                    <div style="display: flex; gap: 10px; flex-direction: column;">
                        <!-- Approve Button -->
                        <form method="POST" style="margin: 0;">
                            <input type="hidden" name="action" value="approve_user">
                            <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                            <button type="submit" style="background: linear-gradient(135deg, #28a745, #20c997); color: white; border: none; padding: 10px 20px; border-radius: 8px; cursor: pointer; font-weight: bold; width: 120px;" onclick="return confirm('Approve this user registration?')">
                                <i class="fas fa-check"></i> Approve
                            </button>
                        </form>
                        
                        <!-- Reject Button -->
                        <button onclick="showRejectModal(<?php echo $user['id']; ?>, '<?php echo htmlspecialchars($user['full_name']); ?>')" style="background: linear-gradient(135deg, #dc3545, #c82333); color: white; border: none; padding: 10px 20px; border-radius: 8px; cursor: pointer; font-weight: bold; width: 120px;">
                            <i class="fas fa-times"></i> Reject
                        </button>
                        
                        <!-- Send Message Button -->
                        <button onclick="showMessageModal(<?php echo $user['id']; ?>, '<?php echo htmlspecialchars($user['full_name']); ?>')" style="background: linear-gradient(135deg, #007bff, #0056b3); color: white; border: none; padding: 10px 20px; border-radius: 8px; cursor: pointer; font-weight: bold; width: 120px;">
                            <i class="fas fa-envelope"></i> Message
                        </button>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div style="background: white; padding: 30px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); margin-bottom: 30px; text-align: center;">
            <i class="fas fa-check-circle" style="font-size: 48px; color: #28a745; margin-bottom: 15px;"></i>
            <h3 style="color: #2c3e50; margin-bottom: 10px;">All Caught Up!</h3>
            <p style="color: #666;">No pending registrations at this time.</p>
        </div>
        <?php endif; ?>

        <!-- All Users Table -->
        <div style="background: white; padding: 30px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); margin-bottom: 30px;">
            <h2 style="color: #2c3e50; margin-bottom: 25px; display: flex; align-items: center; gap: 10px;">
                <i class="fas fa-users" style="color: #667eea;"></i>
                All Registered Users
            </h2>

            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="background: linear-gradient(135deg, #667eea, #764ba2); color: white;">
                            <th style="padding: 15px; text-align: left; border-radius: 10px 0 0 0;">User</th>
                            <th style="padding: 15px; text-align: left;">Role</th>
                            <th style="padding: 15px; text-align: left;">Department</th>
                            <th style="padding: 15px; text-align: left;">Status</th>
                            <th style="padding: 15px; text-align: left;">Registered</th>
                            <th style="padding: 15px; text-align: center; border-radius: 0 10px 0 0;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                            <tr style="border-bottom: 1px solid #eee; <?php echo $user['status'] === 'pending' ? 'background: #fff3cd;' : ''; ?>">
                                <td style="padding: 15px;">
                                    <div style="display: flex; align-items: center; gap: 10px;">
                                        <div style="width: 40px; height: 40px; background: linear-gradient(135deg, #667eea, #764ba2); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white;">
                                            <i class="fas fa-<?php echo $user['role'] === 'admin' ? 'user-shield' : ($user['role'] === 'teacher' ? 'chalkboard-teacher' : 'user-graduate'); ?>"></i>
                                        </div>
                                        <div>
                                            <strong><?php echo htmlspecialchars($user['full_name']); ?></strong><br>
                                            <small style="color: #666;"><?php echo htmlspecialchars($user['email']); ?></small><br>
                                            <?php if ($user['profile_id']): ?>
                                                <small style="color: #667eea;">ID: <?php echo htmlspecialchars($user['profile_id']); ?></small>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </td>
                                <td style="padding: 15px;">
                                    <span style="background: <?php echo $user['role'] === 'admin' ? '#dc3545' : ($user['role'] === 'teacher' ? '#007bff' : '#28a745'); ?>; color: white; padding: 5px 10px; border-radius: 15px; font-size: 12px; text-transform: uppercase;">
                                        <?php echo htmlspecialchars($user['role']); ?>
                                    </span>
                                </td>
                                <td style="padding: 15px;">
                                    <?php echo $user['department_name'] ? htmlspecialchars($user['department_name']) : '-'; ?>
                                    <?php if ($user['year_of_study']): ?>
                                        <br><small style="color: #666;">Year <?php echo $user['year_of_study']; ?></small>
                                    <?php endif; ?>
                                </td>
                                <td style="padding: 15px;">
                                    <form method="POST" style="display: inline;">
                                        <input type="hidden" name="action" value="update_status">
                                        <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                        <select name="status" onchange="this.form.submit()" style="padding: 5px 10px; border: 1px solid #ddd; border-radius: 5px; background: <?php echo $user['status'] === 'active' ? '#d4edda' : ($user['status'] === 'pending' ? '#fff3cd' : '#f8d7da'); ?>;">
                                            <option value="active" <?php echo $user['status'] === 'active' ? 'selected' : ''; ?>>Active</option>
                                            <option value="pending" <?php echo $user['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                            <option value="inactive" <?php echo $user['status'] === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                                        </select>
                                    </form>
                                </td>
                                <td style="padding: 15px;">
                                    <?php echo date('M j, Y', strtotime($user['created_at'])); ?>
                                    <br><small style="color: #666;"><?php echo date('g:i A', strtotime($user['created_at'])); ?></small>
                                </td>
                                <td style="padding: 15px; text-align: center;">
                                    <div style="display: flex; gap: 5px; justify-content: center;">
                                        <?php if ($user['status'] === 'pending'): ?>
                                            <form method="POST" style="display: inline;">
                                                <input type="hidden" name="action" value="approve_user">
                                                <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                                <button type="submit" style="background: #28a745; color: white; border: none; padding: 6px 10px; border-radius: 4px; cursor: pointer; font-size: 12px;" title="Approve User">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                        
                                        <button onclick="showMessageModal(<?php echo $user['id']; ?>, '<?php echo htmlspecialchars($user['full_name']); ?>')" style="background: #007bff; color: white; border: none; padding: 6px 10px; border-radius: 4px; cursor: pointer; font-size: 12px;" title="Send Message">
                                            <i class="fas fa-envelope"></i>
                                        </button>
                                        
                                        <?php if ($user['id'] != $_SESSION['user_id']): ?>
                                            <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this user?')">
                                                <input type="hidden" name="action" value="delete_user">
                                                <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                                <button type="submit" style="background: #dc3545; color: white; border: none; padding: 6px 10px; border-radius: 4px; cursor: pointer; font-size: 12px;" title="Delete User">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Recent Activity Log -->
        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 30px;">
            <div style="background: white; padding: 30px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                <h2 style="color: #2c3e50; margin-bottom: 25px; display: flex; align-items: center; gap: 10px;">
                    <i class="fas fa-history" style="color: #17a2b8;"></i>
                    Recent Activity
                </h2>
                
                <?php if (!empty($recent_logs)): ?>
                    <?php foreach ($recent_logs as $log): ?>
                        <div style="padding: 15px; background: #f8f9fa; border-radius: 10px; margin-bottom: 10px; border-left: 4px solid <?php echo $log['action'] === 'USER_APPROVED' ? '#28a745' : ($log['action'] === 'USER_REJECTED' ? '#dc3545' : '#007bff'); ?>;">
                            <div style="display: flex; justify-content: between; align-items: center;">
                                <div>
                                    <strong style="color: #2c3e50;">
                                        <?php 
                                        echo $log['action'] === 'USER_REGISTERED' ? 'New Registration' : 
                                             ($log['action'] === 'USER_APPROVED' ? 'User Approved' : 'User Rejected');
                                        ?>
                                    </strong>
                                    <p style="margin: 5px 0; color: #666; font-size: 14px;">
                                        <?php echo $log['full_name'] ? 'by ' . htmlspecialchars($log['full_name']) : 'System action'; ?>
                                    </p>
                                </div>
                                <small style="color: #999;"><?php echo date('M j, g:i A', strtotime($log['created_at'])); ?></small>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p style="color: #666; text-align: center; padding: 20px;">No recent activity</p>
                <?php endif; ?>
            </div>
    </main>

    <script src="../assets/js/main.js"></script>
</body>
</html>
            <!-- Department Management -->
            <div style="background: white; padding: 30px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                <h2 style="color: #2c3e50; margin-bottom: 25px; display: flex; align-items: center; gap: 10px;">
                    <i class="fas fa-building" style="color: #4facfe;"></i>
                    Departments
                </h2>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px;">
                    <?php foreach ($departments as $dept): ?>
                        <div style="padding: 20px; background: #f8f9fa; border-radius: 15px; border-left: 4px solid #4facfe;">
                            <h4 style="color: #2c3e50; margin-bottom: 10px;"><?php echo htmlspecialchars($dept['name']); ?></h4>
                            <p style="color: #666; margin: 0; font-size: 14px;">Code: <?php echo htmlspecialchars($dept['code']); ?></p>
                            <?php if ($dept['description']): ?>
                                <p style="color: #666; margin: 10px 0 0 0; font-size: 12px;"><?php echo htmlspecialchars($dept['description']); ?></p>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </main>

    <!-- Reject User Modal -->
    <div id="rejectModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000;">
        <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background: white; padding: 30px; border-radius: 15px; width: 90%; max-width: 500px;">
            <h3 style="color: #2c3e50; margin-bottom: 20px;">
                <i class="fas fa-times-circle" style="color: #dc3545;"></i>
                Reject User Registration
            </h3>
            <p style="color: #666; margin-bottom: 20px;">
                Are you sure you want to reject the registration for <strong id="rejectUserName"></strong>?
            </p>
            <form method="POST">
                <input type="hidden" name="action" value="reject_user">
                <input type="hidden" name="user_id" id="rejectUserId">
                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 5px; color: #2c3e50; font-weight: bold;">Rejection Reason:</label>
                    <textarea name="rejection_reason" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; resize: vertical;" rows="3" placeholder="Enter reason for rejection (optional)"></textarea>
                </div>
                <div style="display: flex; gap: 10px; justify-content: flex-end;">
                    <button type="button" onclick="closeRejectModal()" style="background: #6c757d; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer;">
                        Cancel
                    </button>
                    <button type="submit" style="background: #dc3545; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer;">
                        <i class="fas fa-times"></i> Reject User
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Send Message Modal -->
    <div id="messageModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000;">
        <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background: white; padding: 30px; border-radius: 15px; width: 90%; max-width: 500px;">
            <h3 style="color: #2c3e50; margin-bottom: 20px;">
                <i class="fas fa-envelope" style="color: #007bff;"></i>
                Send Message to User
            </h3>
            <p style="color: #666; margin-bottom: 20px;">
                Send a notification message to <strong id="messageUserName"></strong>:
            </p>
            <form method="POST">
                <input type="hidden" name="action" value="send_notification">
                <input type="hidden" name="user_id" id="messageUserId">
                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 5px; color: #2c3e50; font-weight: bold;">Message:</label>
                    <textarea name="message" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; resize: vertical;" rows="4" placeholder="Enter your message..." required></textarea>
                </div>
                <div style="display: flex; gap: 10px; justify-content: flex-end;">
                    <button type="button" onclick="closeMessageModal()" style="background: #6c757d; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer;">
                        Cancel
                    </button>
                    <button type="submit" style="background: #007bff; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer;">
                        <i class="fas fa-paper-plane"></i> Send Message
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script src="../assets/js/main.js"></script>
    <script>
        function showRejectModal(userId, userName) {
            document.getElementById('rejectUserId').value = userId;
            document.getElementById('rejectUserName').textContent = userName;
            document.getElementById('rejectModal').style.display = 'block';
        }

        function closeRejectModal() {
            document.getElementById('rejectModal').style.display = 'none';
        }

        function showMessageModal(userId, userName) {
            document.getElementById('messageUserId').value = userId;
            document.getElementById('messageUserName').textContent = userName;
            document.getElementById('messageModal').style.display = 'block';
        }

        function closeMessageModal() {
            document.getElementById('messageModal').style.display = 'none';
        }

        // Close modals when clicking outside
        window.onclick = function(event) {
            const rejectModal = document.getElementById('rejectModal');
            const messageModal = document.getElementById('messageModal');
            
            if (event.target === rejectModal) {
                closeRejectModal();
            }
            if (event.target === messageModal) {
                closeMessageModal();
            }
        }

        // Auto-refresh page every 30 seconds to check for new registrations
        setTimeout(function() {
            location.reload();
        }, 30000);
    </script>
</body>
</html>