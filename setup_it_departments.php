<?php
// Quick setup script to add IT departments and test the system
echo "<h1>🚀 Setup IT Departments - Quick Start</h1>";
echo "<style>
body { font-family: Arial, sans-serif; padding: 20px; background: #f5f5f5; }
.box { background: white; padding: 20px; margin: 15px 0; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
.error { border-left: 4px solid #dc3545; }
.success { border-left: 4px solid #28a745; }
.info { border-left: 4px solid #17a2b8; }
.warning { border-left: 4px solid #ffc107; }
.btn { display: inline-block; padding: 10px 20px; margin: 5px; text-decoration: none; border-radius: 5px; color: white; font-weight: bold; }
.btn-primary { background: #007bff; }
.btn-success { background: #28a745; }
.btn-warning { background: #ffc107; color: #212529; }
</style>";

try {
    require_once 'php/config.php';
    
    echo "<div class='box success'><h3>✅ Database Connected</h3></div>";
    
    // Add comprehensive IT departments
    $itDepartments = [
        // Core IT Departments
        ['name' => 'Information Systems', 'code' => 'IS', 'description' => 'Business information systems, database management, and enterprise systems integration'],
        ['name' => 'Information Technology', 'code' => 'IT', 'description' => 'Network administration, cybersecurity, IT infrastructure, and technical support'],
        ['name' => 'Software Engineering', 'code' => 'SE', 'description' => 'Software development lifecycle, programming methodologies, and system architecture'],
        ['name' => 'Computer Science', 'code' => 'CS', 'description' => 'Algorithms, data structures, theoretical computer science, and programming fundamentals'],
        
        // Specialized IT Fields
        ['name' => 'Data Science & Analytics', 'code' => 'DSA', 'description' => 'Big data processing, machine learning, statistical analysis, and business intelligence'],
        ['name' => 'Cybersecurity', 'code' => 'CYB', 'description' => 'Information security, ethical hacking, digital forensics, and risk management'],
        ['name' => 'Artificial Intelligence', 'code' => 'AI', 'description' => 'Machine learning, neural networks, natural language processing, and AI applications'],
        ['name' => 'Web Development', 'code' => 'WEB', 'description' => 'Frontend development, backend systems, full-stack development, and web technologies'],
        ['name' => 'Mobile App Development', 'code' => 'MAD', 'description' => 'iOS development, Android development, cross-platform mobile applications'],
        ['name' => 'Game Development', 'code' => 'GAME', 'description' => 'Video game programming, game design, graphics programming, and interactive media'],
        
        // Emerging Technologies
        ['name' => 'Cloud Computing', 'code' => 'CLOUD', 'description' => 'AWS, Azure, Google Cloud, containerization, and distributed systems'],
        ['name' => 'DevOps Engineering', 'code' => 'DEVOPS', 'description' => 'CI/CD pipelines, infrastructure automation, monitoring, and deployment strategies'],
        ['name' => 'Blockchain Technology', 'code' => 'BLOCK', 'description' => 'Cryptocurrency, smart contracts, distributed ledger technology, and DeFi'],
        ['name' => 'Internet of Things', 'code' => 'IOT', 'description' => 'Connected devices, sensor networks, embedded systems, and smart technology'],
        
        // Digital Business
        ['name' => 'Digital Marketing', 'code' => 'DM', 'description' => 'Online marketing strategies, social media management, SEO/SEM, and e-commerce'],
        ['name' => 'UI/UX Design', 'code' => 'UIUX', 'description' => 'User interface design, user experience research, prototyping, and design thinking'],
        ['name' => 'Digital Media Production', 'code' => 'DMP', 'description' => 'Video production, graphic design, animation, and multimedia content creation'],
        
        // Traditional Departments (Enhanced)
        ['name' => 'Business Administration', 'code' => 'BA', 'description' => 'Management principles, entrepreneurship, business strategy, and organizational behavior'],
        ['name' => 'Engineering', 'code' => 'ENG', 'description' => 'Mechanical, electrical, civil engineering, and engineering mathematics'],
        ['name' => 'Medicine', 'code' => 'MED', 'description' => 'Medical sciences, healthcare technology, and biomedical engineering'],
        ['name' => 'Education', 'code' => 'EDU', 'description' => 'Educational technology, pedagogy, curriculum development, and learning sciences']
    ];
    
    echo "<div class='box warning'>";
    echo "<h3>🔧 Adding/Updating Departments</h3>";
    
    $addedCount = 0;
    $updatedCount = 0;
    
    foreach ($itDepartments as $dept) {
        // Check if department exists
        $stmt = $pdo->prepare("SELECT id, description FROM departments WHERE code = ?");
        $stmt->execute([$dept['code']]);
        $existing = $stmt->fetch();
        
        if ($existing) {
            // Update existing department with better description
            $stmt = $pdo->prepare("UPDATE departments SET name = ?, description = ? WHERE code = ?");
            $stmt->execute([$dept['name'], $dept['description'], $dept['code']]);
            echo "<p>🔄 Updated: " . $dept['name'] . " (" . $dept['code'] . ")</p>";
            $updatedCount++;
        } else {
            // Add new department
            $stmt = $pdo->prepare("INSERT INTO departments (name, code, description) VALUES (?, ?, ?)");
            $stmt->execute([$dept['name'], $dept['code'], $dept['description']]);
            echo "<p>✅ Added: " . $dept['name'] . " (" . $dept['code'] . ")</p>";
            $addedCount++;
        }
    }
    
    echo "<p><strong>Summary: Added $addedCount new departments, updated $updatedCount existing departments!</strong></p>";
    echo "</div>";
    
    // Show final departments list
    echo "<div class='box success'>";
    echo "<h3>📋 All Available Departments</h3>";
    $stmt = $pdo->query("SELECT * FROM departments ORDER BY name");
    $allDepts = $stmt->fetchAll();
    
    echo "<div style='display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 15px; margin-top: 20px;'>";
    foreach ($allDepts as $dept) {
        $colors = ['#667eea', '#28a745', '#007bff', '#ffc107', '#dc3545', '#17a2b8', '#6f42c1', '#fd7e14'];
        $color = $colors[array_rand($colors)];
        
        echo "<div style='padding: 15px; background: linear-gradient(135deg, $color, " . $color . "aa); color: white; border-radius: 10px;'>";
        echo "<h4 style='margin: 0 0 5px 0; font-size: 16px;'>" . htmlspecialchars($dept['name']) . "</h4>";
        echo "<p style='margin: 0 0 10px 0; font-size: 12px; opacity: 0.9;'>Code: " . htmlspecialchars($dept['code']) . "</p>";
        echo "<p style='margin: 0; font-size: 11px; opacity: 0.8;'>" . htmlspecialchars($dept['description']) . "</p>";
        echo "</div>";
    }
    echo "</div>";
    
    echo "<p style='margin-top: 20px;'><strong>Total Departments: " . count($allDepts) . "</strong></p>";
    echo "</div>";
    
    echo "<div class='box info'>";
    echo "<h3>🎯 What's New</h3>";
    echo "<ul>";
    echo "<li>✅ <strong>Dynamic Department Loading:</strong> Registration form now loads departments from database</li>";
    echo "<li>✅ <strong>Admin Department Management:</strong> Admins can add, edit, and delete departments</li>";
    echo "<li>✅ <strong>IT-Focused Departments:</strong> Added modern IT and technology departments</li>";
    echo "<li>✅ <strong>Comprehensive Descriptions:</strong> Each department has detailed descriptions</li>";
    echo "<li>✅ <strong>Validation & Safety:</strong> Cannot delete departments with assigned students/teachers</li>";
    echo "</ul>";
    echo "</div>";
    
} catch (Exception $e) {
    echo "<div class='box error'>";
    echo "<h3>❌ Setup Failed</h3>";
    echo "<p>Error: " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "</div>";
}

echo "<div class='box success'>";
echo "<h3>🚀 Ready to Use!</h3>";
echo "<p>Your department system is now fully set up with modern IT departments!</p>";
echo "<div style='text-align: center; margin-top: 20px;'>";
echo "<a href='admin/department_management.php' class='btn btn-primary'>🏢 Manage Departments (Admin)</a>";
echo "<a href='register.php' class='btn btn-success'>📝 Test Registration Form</a>";
echo "<a href='index.php' class='btn btn-warning'>🏠 Go to Login</a>";
echo "</div>";
echo "</div>";

echo "<div class='box info'>";
echo "<h3>📚 How to Use</h3>";
echo "<ol>";
echo "<li><strong>Admin Access:</strong> Login as admin and go to Department Management</li>";
echo "<li><strong>Add Departments:</strong> Use the form to add new departments anytime</li>";
echo "<li><strong>Edit Departments:</strong> Click edit button to modify existing departments</li>";
echo "<li><strong>Registration:</strong> Students/teachers can now select from all available departments</li>";
echo "<li><strong>Safety:</strong> Departments with assigned users cannot be deleted</li>";
echo "</ol>";
echo "</div>";
?>