<?php
echo "<h1>Basic PHP Test</h1>";
echo "<p>If you can see this, PHP is working!</p>";
echo "<p>Current directory: " . __DIR__ . "</p>";
echo "<p>Server info: " . $_SERVER['SERVER_SOFTWARE'] . "</p>";

// Test if we can access the login file
if (file_exists('php/login.php')) {
    echo "<p style='color: green;'>✅ login.php exists</p>";
} else {
    echo "<p style='color: red;'>❌ login.php not found</p>";
}

// Test if we can access the dashboard
if (file_exists('admin/simple_dashboard.php')) {
    echo "<p style='color: green;'>✅ simple_dashboard.php exists</p>";
} else {
    echo "<p style='color: red;'>❌ simple_dashboard.php not found</p>";
}

phpinfo();
?>