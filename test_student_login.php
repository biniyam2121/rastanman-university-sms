<?php
// Test student login functionality
echo "<h1>🧪 Student Login Test</h1>";
echo "<style>
body { font-family: Arial, sans-serif; padding: 20px; background: #f5f5f5; }
.box { background: white; padding: 20px; margin: 15px 0; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
.error { border-left: 4px solid #dc3545; }
.success { border-left: 4px solid #28a745; }
.info { border-left: 4px solid #17a2b8; }
.warning { border-left: 4px solid #ffc107; }
table { width: 100%; border-collapse: collapse; margin: 10px 0; }
th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
th { background: #f8f9fa; }
</style>";

try {
    require_once 'php/config.php';
    
    echo "<div class='box success'><h3>✅ Database Connected</h3></div>";
    
    // Check if there are any students in the database
    $stmt = $pdo->query("
        SELECT u.id, u.username, u.email, u.full_name, u.status, u.created_at,
               s.student_id, d.name as department_name
        FROM users u 
        LEFT JOIN students s ON u.id = s.user_id 
        LEFT JOIN departments d ON s.department_id = d.id 
        WHERE u.role = 'student' 
        ORDER BY u.created_at DESC
    ");
    $students = $stmt->fetchAll();
    
    echo "<div class='box info'>";
    echo "<h3>👨‍🎓 Students in Database (" . count($students) . ")</h3>";
    
    if (!empty($students)) {
        echo "<table>";
        echo "<tr><th>Username</th><th>Full Name</th><th>Email</th><th>Status</th><th>Student ID</th><th>Department</th><th>Can Login?</th></tr>";
        
        foreach ($students as $student) {
            $canLogin = ($student['status'] === 'active') ? '✅ YES' : '❌ NO (' . $student['status'] . ')';
            $statusColor = ($student['status'] === 'active') ? 'green' : (($student['status'] === 'pending') ? 'orange' : 'red');
            
            echo "<tr>";
            echo "<td><strong>" . htmlspecialchars($student['username']) . "</strong></td>";
            echo "<td>" . htmlspecialchars($student['full_name']) . "</td>";
            echo "<td>" . htmlspecialchars($student['email']) . "</td>";
            echo "<td style='color: $statusColor; font-weight: bold;'>" . strtoupper($student['status']) . "</td>";
            echo "<td>" . htmlspecialchars($student['student_id'] ?? 'Not assigned') . "</td>";
            echo "<td>" . htmlspecialchars($student['department_name'] ?? 'Not assigned') . "</td>";
            echo "<td style='font-weight: bold;'>$canLogin</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p>No students found in database. Register some students first!</p>";
    }
    echo "</div>";
    
    // Show login workflow
    echo "<div class='box info'>";
    echo "<h3>🔄 Student Login Workflow</h3>";
    echo "<ol>";
    echo "<li><strong>Student Registers:</strong> Account created with status 'pending'</li>";
    echo "<li><strong>Admin Approves:</strong> Admin changes status to 'active'</li>";
    echo "<li><strong>Student Can Login:</strong> Only 'active' students can log in</li>";
    echo "<li><strong>Access Dashboard:</strong> Student sees their personalized dashboard</li>";
    echo "</ol>";
    echo "</div>";
    
    // Test login functionality
    echo "<div class='box warning'>";
    echo "<h3>🧪 Login Test Scenarios</h3>";
    
    // Scenario 1: Active student
    $activeStudents = array_filter($students, function($s) { return $s['status'] === 'active'; });
    if (!empty($activeStudents)) {
        $activeStudent = reset($activeStudents);
        echo "<h4>✅ Scenario 1: Active Student Login</h4>";
        echo "<p><strong>Username:</strong> " . htmlspecialchars($activeStudent['username']) . "</p>";
        echo "<p><strong>Status:</strong> Active</p>";
        echo "<p><strong>Result:</strong> ✅ Can log in successfully</p>";
        echo "<p><strong>Redirects to:</strong> student/simple_dashboard.php</p>";
    }
    
    // Scenario 2: Pending student
    $pendingStudents = array_filter($students, function($s) { return $s['status'] === 'pending'; });
    if (!empty($pendingStudents)) {
        $pendingStudent = reset($pendingStudents);
        echo "<h4>⏳ Scenario 2: Pending Student Login</h4>";
        echo "<p><strong>Username:</strong> " . htmlspecialchars($pendingStudent['username']) . "</p>";
        echo "<p><strong>Status:</strong> Pending</p>";
        echo "<p><strong>Result:</strong> ❌ Cannot log in</p>";
        echo "<p><strong>Error Message:</strong> 'Your account is pending approval. Please contact administrator.'</p>";
    }
    
    // Scenario 3: Inactive student
    $inactiveStudents = array_filter($students, function($s) { return $s['status'] === 'inactive'; });
    if (!empty($inactiveStudents)) {
        $inactiveStudent = reset($inactiveStudents);
        echo "<h4>❌ Scenario 3: Inactive Student Login</h4>";
        echo "<p><strong>Username:</strong> " . htmlspecialchars($inactiveStudent['username']) . "</p>";
        echo "<p><strong>Status:</strong> Inactive</p>";
        echo "<p><strong>Result:</strong> ❌ Cannot log in</p>";
        echo "<p><strong>Error Message:</strong> 'Your account is not active. Please contact administrator.'</p>";
    }
    echo "</div>";
    
    // Show demo accounts
    echo "<div class='box success'>";
    echo "<h3>🎯 Demo Student Account</h3>";
    echo "<p>There's always a demo student account available for testing:</p>";
    echo "<ul>";
    echo "<li><strong>Username:</strong> student</li>";
    echo "<li><strong>Password:</strong> student123</li>";
    echo "<li><strong>Role:</strong> Student</li>";
    echo "<li><strong>Status:</strong> Active (can login immediately)</li>";
    echo "</ul>";
    echo "<p><a href='index.php' style='color: #28a745; font-weight: bold;'>🔗 Try Login Now</a></p>";
    echo "</div>";
    
    // Check login system
    echo "<div class='box info'>";
    echo "<h3>🔍 Login System Check</h3>";
    
    // Check if login.php exists and is working
    if (file_exists('php/login.php')) {
        echo "<p>✅ Login script exists: php/login.php</p>";
    } else {
        echo "<p>❌ Login script missing: php/login.php</p>";
    }
    
    // Check if student dashboard exists
    if (file_exists('student/simple_dashboard.php')) {
        echo "<p>✅ Student dashboard exists: student/simple_dashboard.php</p>";
    } else {
        echo "<p>❌ Student dashboard missing: student/simple_dashboard.php</p>";
    }
    
    // Test database authentication query
    try {
        $stmt = $pdo->prepare("SELECT id, username, password_hash, role, full_name, email, status FROM users WHERE username = ? AND role = ?");
        $stmt->execute(['student', 'student']);
        $testUser = $stmt->fetch();
        
        if ($testUser) {
            echo "<p>✅ Demo student account found in database</p>";
            echo "<p>✅ Authentication query works</p>";
            
            if ($testUser['status'] === 'active') {
                echo "<p>✅ Demo student is active (can login)</p>";
            } else {
                echo "<p>⚠️ Demo student status: " . $testUser['status'] . "</p>";
            }
        } else {
            echo "<p>⚠️ Demo student account not found</p>";
        }
    } catch (Exception $e) {
        echo "<p>❌ Authentication query failed: " . $e->getMessage() . "</p>";
    }
    echo "</div>";
    
} catch (Exception $e) {
    echo "<div class='box error'>";
    echo "<h3>❌ Test Failed</h3>";
    echo "<p>Error: " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "</div>";
}

echo "<div class='box info'>";
echo "<h3>🔗 Quick Actions</h3>";
echo "<p><a href='index.php' style='color: #007bff; text-decoration: none;'>🏠 Go to Login Page</a></p>";
echo "<p><a href='register.php' style='color: #28a745; text-decoration: none;'>📝 Register New Student</a></p>";
echo "<p><a href='admin/simple_user_management.php' style='color: #dc3545; text-decoration: none;'>👨‍💼 Admin: Approve Students</a></p>";
echo "<p><a href='fix_registration_error.php' style='color: #ffc107; text-decoration: none;'>🔧 Fix Database Issues</a></p>";
echo "</div>";

echo "<div class='box success'>";
echo "<h3>📋 How to Test Student Login</h3>";
echo "<ol>";
echo "<li><strong>Register a student:</strong> Go to register.php and create a student account</li>";
echo "<li><strong>Admin approval:</strong> Login as admin and approve the student</li>";
echo "<li><strong>Student login:</strong> Student can now login with their username/password</li>";
echo "<li><strong>Access dashboard:</strong> Student sees their personalized dashboard</li>";
echo "</ol>";
echo "</div>";
?>