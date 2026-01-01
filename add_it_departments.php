<?php
// Add IT-related departments and create admin department management
echo "<h1>🏢 Add IT Departments & Admin Management</h1>";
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
    
    // First, let's see current departments
    echo "<div class='box info'>";
    echo "<h3>📋 Current Departments</h3>";
    $stmt = $pdo->query("SELECT * FROM departments ORDER BY name");
    $currentDepts = $stmt->fetchAll();
    
    if (!empty($currentDepts)) {
        echo "<table>";
        echo "<tr><th>ID</th><th>Name</th><th>Code</th><th>Description</th></tr>";
        foreach ($currentDepts as $dept) {
            echo "<tr>";
            echo "<td>" . $dept['id'] . "</td>";
            echo "<td>" . htmlspecialchars($dept['name']) . "</td>";
            echo "<td>" . htmlspecialchars($dept['code']) . "</td>";
            echo "<td>" . htmlspecialchars($dept['description']) . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p>No departments found.</p>";
    }
    echo "</div>";
    
    // Add new IT-related departments
    echo "<div class='box warning'>";
    echo "<h3>🔧 Adding IT-Related Departments</h3>";
    
    $newDepartments = [
        ['name' => 'Information Systems', 'code' => 'IS', 'description' => 'Department of Information Systems - Focus on business information systems, database management, and enterprise systems'],
        ['name' => 'Information Technology', 'code' => 'IT', 'description' => 'Department of Information Technology - Network administration, cybersecurity, and IT infrastructure'],
        ['name' => 'Software Engineering', 'code' => 'SE', 'description' => 'Department of Software Engineering - Software development, programming, and system design'],
        ['name' => 'Data Science', 'code' => 'DS', 'description' => 'Department of Data Science - Big data analytics, machine learning, and statistical analysis'],
        ['name' => 'Cybersecurity', 'code' => 'CS', 'description' => 'Department of Cybersecurity - Information security, ethical hacking, and digital forensics'],
        ['name' => 'Artificial Intelligence', 'code' => 'AI', 'description' => 'Department of Artificial Intelligence - Machine learning, neural networks, and AI applications'],
        ['name' => 'Web Development', 'code' => 'WD', 'description' => 'Department of Web Development - Frontend, backend, and full-stack web development'],
        ['name' => 'Mobile App Development', 'code' => 'MAD', 'description' => 'Department of Mobile App Development - iOS, Android, and cross-platform mobile applications'],
        ['name' => 'Game Development', 'code' => 'GD', 'description' => 'Department of Game Development - Video game design, programming, and interactive media'],
        ['name' => 'Digital Marketing', 'code' => 'DM', 'description' => 'Department of Digital Marketing - Online marketing, social media, and e-commerce strategies']
    ];
    
    $addedCount = 0;
    foreach ($newDepartments as $dept) {
        // Check if department already exists
        $stmt = $pdo->prepare("SELECT id FROM departments WHERE code = ? OR name = ?");
        $stmt->execute([$dept['code'], $dept['name']]);
        
        if ($stmt->rowCount() == 0) {
            // Add new department
            $stmt = $pdo->prepare("INSERT INTO departments (name, code, description) VALUES (?, ?, ?)");
            $stmt->execute([$dept['name'], $dept['code'], $dept['description']]);
            echo "<p>✅ Added: " . $dept['name'] . " (" . $dept['code'] . ")</p>";
            $addedCount++;
        } else {
            echo "<p>ℹ️ Already exists: " . $dept['name'] . " (" . $dept['code'] . ")</p>";
        }
    }
    
    echo "<p><strong>Added $addedCount new departments!</strong></p>";
    echo "</div>";
    
    // Show updated departments list
    echo "<div class='box success'>";
    echo "<h3>📋 Updated Departments List</h3>";
    $stmt = $pdo->query("SELECT * FROM departments ORDER BY name");
    $allDepts = $stmt->fetchAll();
    
    echo "<table>";
    echo "<tr><th>ID</th><th>Name</th><th>Code</th><th>Description</th></tr>";
    foreach ($allDepts as $dept) {
        echo "<tr>";
        echo "<td>" . $dept['id'] . "</td>";
        echo "<td><strong>" . htmlspecialchars($dept['name']) . "</strong></td>";
        echo "<td>" . htmlspecialchars($dept['code']) . "</td>";
        echo "<td>" . htmlspecialchars($dept['description']) . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    echo "<p><strong>Total Departments: " . count($allDepts) . "</strong></p>";
    echo "</div>";
    
} catch (Exception $e) {
    echo "<div class='box error'>";
    echo "<h3>❌ Error</h3>";
    echo "<p>Error: " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "</div>";
}

echo "<div class='box info'>";
echo "<h3>🔗 Next Steps</h3>";
echo "<p><a href='admin/department_management.php' style='color: #28a745; font-weight: bold;'>🏢 Admin Department Management</a></p>";
echo "<p><a href='register.php' style='color: #007bff;'>📝 Test Registration with New Departments</a></p>";
echo "<p><a href='admin/simple_user_management.php' style='color: #dc3545;'>👨‍💼 User Management</a></p>";
echo "</div>";
?>