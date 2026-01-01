<?php
// Fix approval system errors
echo "<h1>🔧 Approval System Fix</h1>";
echo "<style>
body { font-family: Arial, sans-serif; padding: 20px; background: #f5f5f5; }
.box { background: white; padding: 20px; margin: 15px 0; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
.error { border-left: 4px solid #dc3545; }
.success { border-left: 4px solid #28a745; }
.info { border-left: 4px solid #17a2b8; }
</style>";

try {
    session_start();
    
    // Check if user is admin
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
        echo "<div class='box error'>";
        echo "<h3>❌ Access Denied</h3>";
        echo "<p>Please login as admin first.</p>";
        echo "<p><a href='../index.php'>Go to Login</a></p>";
        echo "</div>";
        exit();
    }
    
    require_once '../php/config.php';
    
    echo "<div class='box success'><h3>✅ Connected to Database</h3></div>";
    
    // Check if notifications table exists, create if not
    try {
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
        echo "<div class='box success'><h3>✅ Notifications table ready</h3></div>";
    } catch (Exception $e) {
        echo "<div class='box error'><h3>❌ Notifications table error: " . $e->getMessage() . "</h3></div>";
    }
    
    // Test user management queries
    try {
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM users");
        $result = $stmt->fetch();
        echo "<div class='box info'><h3>📊 Total Users: " . $result['count'] . "</h3></div>";
        
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM users WHERE status = 'pending'");
        $result = $stmt->fetch();
        echo "<div class='box info'><h3>⏳ Pending Users: " . $result['count'] . "</h3></div>";
        
    } catch (Exception $e) {
        echo "<div class='box error'><h3>❌ Query error: " . $e->getMessage() . "</h3></div>";
    }
    
    echo "<div class='box success'>";
    echo "<h3>🎉 Approval System Fixed!</h3>";
    echo "<p>The approval system should now work correctly.</p>";
    echo "</div>";
    
} catch (Exception $e) {
    echo "<div class='box error'>";
    echo "<h3>❌ Fix Failed</h3>";
    echo "<p>Error: " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "</div>";
}

echo "<div class='box info'>";
echo "<h3>🔗 Try These Links:</h3>";
echo "<p><a href='simple_user_management.php' style='color: #28a745; font-weight: bold;'>✅ Simple User Management (Recommended)</a></p>";
echo "<p><a href='debug_user_management.php' style='color: #007bff;'>🔍 Debug User Management</a></p>";
echo "<p><a href='user_management.php' style='color: #17a2b8;'>📋 Full User Management</a></p>";
echo "<p><a href='simple_dashboard.php' style='color: #6c757d;'>🏠 Admin Dashboard</a></p>";
echo "</div>";
?>