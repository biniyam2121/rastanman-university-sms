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
            $stmt = $pdo->prepare("UPDATE users SET status = 'active' WHERE id = ?");
            $stmt->execute([$user_id]);
            $_SESSION['success'] = "User approved successfully!";
            
        } elseif ($_POST['action'] === 'reject_user') {
            $user_id = (int)$_POST['user_id'];
            $stmt = $pdo->prepare("UPDATE users SET status = 'inactive' WHERE id = ?");
            $stmt->execute([$user_id]);
            $_SESSION['success'] = "User rejected successfully!";
            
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
            if ($user_id != $_SESSION['user_id']) {
                $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
                $stmt->execute([$user_id]);
                $_SESSION['success'] = "User deleted successfully!";
            } else {
                $_SESSION['error'] = "Cannot delete your own account.";
            }
        }
    } catch (Exception $e) {
        $_SESSION['error'] = "Action failed: " . $e->getMessage();
    }
    
    header("Location: simple_user_management.php");
    exit();
}

// Get user statistics
$stats = ['pending' => 0, 'active' => 0, 'inactive' => 0, 'total' => 0];
try {
    $stmt = $pdo->query("SELECT status, COUNT(*) as count FROM users GROUP BY status");
    while ($row = $stmt->fetch()) {
        $stats[$row['status']] = $row['count'];
    }
    $stats['total'] = array_sum($stats);
} catch (Exception $e) {
    // Ignore errors for stats
}

// Get all users
$users = [];
try {
    $stmt = $pdo->query("
        SELECT u.id, u.username, u.email, u.full_name, u.role, u.status, u.created_at, u.phone
        FROM users u 
        ORDER BY 
            CASE u.status 
                WHEN 'pending' THEN 1 
                WHEN 'active' THEN 2 
                WHEN 'inactive' THEN 3 
            END,
            u.created_at DESC
    ");
    $users = $stmt->fetchAll();
} catch (Exception $e) {
    $_SESSION['error'] = "Failed to load users: " . $e->getMessage();
}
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
                <li><a href="simple_user_management.php" class="active"><span><i class="fas fa-users-cog"></i> User Management</span></a></li>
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
                User Management System
            </h1>
            <p class="page-subtitle" style="font-size: 18px; color: #666;">Approve registrations and manage user accounts</p>
        </div>

        <!-- Statistics -->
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

        <!-- Messages -->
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

        <!-- Users Table -->
        <div style="background: white; padding: 30px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
            <h2 style="color: #2c3e50; margin-bottom: 25px; display: flex; align-items: center; gap: 10px;">
                <i class="fas fa-users" style="color: #667eea;"></i>
                All Users (<?php echo count($users); ?>)
            </h2>

            <?php if (!empty($users)): ?>
                <div style="overflow-x: auto;">
                    <table style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="background: linear-gradient(135deg, #667eea, #764ba2); color: white;">
                                <th style="padding: 15px; text-align: left; border-radius: 10px 0 0 0;">User</th>
                                <th style="padding: 15px; text-align: left;">Role</th>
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
                                                <small style="color: #999;">@<?php echo htmlspecialchars($user['username']); ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td style="padding: 15px;">
                                        <span style="background: <?php echo $user['role'] === 'admin' ? '#dc3545' : ($user['role'] === 'teacher' ? '#007bff' : '#28a745'); ?>; color: white; padding: 5px 10px; border-radius: 15px; font-size: 12px; text-transform: uppercase;">
                                            <?php echo htmlspecialchars($user['role']); ?>
                                        </span>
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
                                        <?php echo date('M j, Y', strtotime($user['created_at'])); ?><br>
                                        <small style="color: #666;"><?php echo date('g:i A', strtotime($user['created_at'])); ?></small>
                                    </td>
                                    <td style="padding: 15px; text-align: center;">
                                        <div style="display: flex; gap: 5px; justify-content: center;">
                                            <?php if ($user['status'] === 'pending'): ?>
                                                <form method="POST" style="display: inline;">
                                                    <input type="hidden" name="action" value="approve_user">
                                                    <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                                    <button type="submit" style="background: #28a745; color: white; border: none; padding: 8px 12px; border-radius: 5px; cursor: pointer;" title="Approve User" onclick="return confirm('Approve this user?')">
                                                        <i class="fas fa-check"></i> Approve
                                                    </button>
                                                </form>
                                                <form method="POST" style="display: inline;">
                                                    <input type="hidden" name="action" value="reject_user">
                                                    <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                                    <button type="submit" style="background: #dc3545; color: white; border: none; padding: 8px 12px; border-radius: 5px; cursor: pointer;" title="Reject User" onclick="return confirm('Reject this user?')">
                                                        <i class="fas fa-times"></i> Reject
                                                    </button>
                                                </form>
                                            <?php endif; ?>
                                            
                                            <?php if ($user['id'] != $_SESSION['user_id']): ?>
                                                <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this user?')">
                                                    <input type="hidden" name="action" value="delete_user">
                                                    <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                                    <button type="submit" style="background: #6c757d; color: white; border: none; padding: 8px 12px; border-radius: 5px; cursor: pointer;" title="Delete User">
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
            <?php else: ?>
                <div style="text-align: center; padding: 40px; color: #666;">
                    <i class="fas fa-users" style="font-size: 48px; margin-bottom: 20px;"></i>
                    <h3>No Users Found</h3>
                    <p>No users have registered yet.</p>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <script src="../assets/js/main.js"></script>
</body>
</html>