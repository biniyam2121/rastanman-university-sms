<?php
// Debug version of user management to identify errors
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>🔍 User Management Debug</h1>";
echo "<style>
body { font-family: Arial, sans-serif; padding: 20px; background: #f5f5f5; }
.box { background: white; padding: 20px; margin: 15px 0; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
.error { border-left: 4px solid #dc3545; }
.success { border-left: 4px solid #28a745; }
.info { border-left: 4px solid #17a2b8; }
pre { background: #f8f9fa; padding: 10px; border-radius: 4px; overflow-x: auto; }
</style>";

try {
    session_start();
    echo "<div class='box success'><h3>✅ Session Started</h3></div>";
    
    // Check session
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
        echo "<div class='box error'>";
        echo "<h3>❌ Access Denied</h3>";
        echo "<p>You need to be logged in as admin to access this page.</p>";
        echo "<p><a href='../index.php'>Go to Login</a></p>";
        echo "</div>";
        exit();
    }
    
    echo "<div class='box success'><h3>✅ Admin Access Verified</h3></div>";
    
    // Include config
    require_once '../php/config.php';
    echo "<div class='box success'><h3>✅ Config Loaded</h3></div>";
    
    // Test database connection
    if (isset($pdo)) {
        echo "<div class='box success'><h3>✅ PDO Connection Available</h3></div>";
        
        // Test query
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM users");
        $result = $stmt->fetch();
        echo "<div class='box info'><h3>📊 Database Test</h3>";
        echo "<p>Total users in database: " . $result['count'] . "</p>";
        echo "</div>";
        
        // Get user statistics
        $stats = [];
        $stmt = $pdo->query("SELECT status, COUNT(*) as count FROM users GROUP BY status");
        while ($row = $stmt->fetch()) {
            $stats[$row['status']] = $row['count'];
        }
        
        echo "<div class='box info'><h3>📈 User Statistics</h3>";
        echo "<ul>";
        echo "<li>Pending: " . ($stats['pending'] ?? 0) . "</li>";
        echo "<li>Active: " . ($stats['active'] ?? 0) . "</li>";
        echo "<li>Inactive: " . ($stats['inactive'] ?? 0) . "</li>";
        echo "</ul>";
        echo "</div>";
        
        // Test user query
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
                   END as department_name
            FROM users u
            LEFT JOIN students s ON u.id = s.user_id
            LEFT JOIN teachers t ON u.id = t.user_id
            LEFT JOIN departments d1 ON s.department_id = d1.id
            LEFT JOIN departments d2 ON t.department_id = d2.id
            ORDER BY u.created_at DESC
            LIMIT 5
        ";
        
        $users_stmt = $pdo->query($users_query);
        $users = $users_stmt->fetchAll();
        
        echo "<div class='box info'><h3>👥 Sample Users (First 5)</h3>";
        if (!empty($users)) {
            echo "<table style='width: 100%; border-collapse: collapse;'>";
            echo "<tr style='background: #f8f9fa;'>";
            echo "<th style='padding: 10px; border: 1px solid #ddd;'>Name</th>";
            echo "<th style='padding: 10px; border: 1px solid #ddd;'>Email</th>";
            echo "<th style='padding: 10px; border: 1px solid #ddd;'>Role</th>";
            echo "<th style='padding: 10px; border: 1px solid #ddd;'>Status</th>";
            echo "</tr>";
            
            foreach ($users as $user) {
                echo "<tr>";
                echo "<td style='padding: 10px; border: 1px solid #ddd;'>" . htmlspecialchars($user['full_name']) . "</td>";
                echo "<td style='padding: 10px; border: 1px solid #ddd;'>" . htmlspecialchars($user['email']) . "</td>";
                echo "<td style='padding: 10px; border: 1px solid #ddd;'>" . htmlspecialchars($user['role']) . "</td>";
                echo "<td style='padding: 10px; border: 1px solid #ddd;'>" . htmlspecialchars($user['status']) . "</td>";
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "<p>No users found in database.</p>";
        }
        echo "</div>";
        
    } else {
        echo "<div class='box error'><h3>❌ PDO Connection Not Available</h3></div>";
    }
    
} catch (Exception $e) {
    echo "<div class='box error'>";
    echo "<h3>❌ Error Occurred</h3>";
    echo "<p><strong>Error Message:</strong> " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<p><strong>File:</strong> " . $e->getFile() . "</p>";
    echo "<p><strong>Line:</strong> " . $e->getLine() . "</p>";
    echo "<pre>" . htmlspecialchars($e->getTraceAsString()) . "</pre>";
    echo "</div>";
}

echo "<div class='box info'>";
echo "<h3>🔗 Navigation</h3>";
echo "<p><a href='user_management.php'>🔄 Try User Management Again</a></p>";
echo "<p><a href='simple_dashboard.php'>🏠 Admin Dashboard</a></p>";
echo "<p><a href='../emergency_fix.php'>🔧 Emergency Database Fix</a></p>";
echo "</div>";
?>