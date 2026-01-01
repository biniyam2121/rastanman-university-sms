<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <title>User Personalization Guide - Rastanman University SMS</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background: #f5f5f5; }
        .box { background: white; padding: 20px; margin: 15px 0; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .success { border-left: 4px solid #28a745; }
        .info { border-left: 4px solid #17a2b8; }
        .warning { border-left: 4px solid #ffc107; }
        .user-example { background: #f8f9fa; padding: 15px; border-radius: 5px; margin: 10px 0; }
        .feature-list { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; }
        .feature-card { background: linear-gradient(135deg, #667eea, #764ba2); color: white; padding: 20px; border-radius: 10px; }
        pre { background: #f8f9fa; padding: 10px; border-radius: 4px; overflow-x: auto; }
        .btn { display: inline-block; padding: 10px 20px; margin: 5px; text-decoration: none; border-radius: 5px; color: white; }
        .btn-primary { background: #007bff; }
        .btn-success { background: #28a745; }
    </style>
</head>
<body>
    <h1>👥 User Personalization Guide</h1>
    <p><strong>Rastanman University Student Management System</strong></p>

    <div class="box success">
        <h3>✅ How Individual User Accounts Work</h3>
        <p>Each registered user gets their own <strong>personalized dashboard</strong> with their own data:</p>
        <ul>
            <li>🔐 <strong>Unique Login:</strong> Each user has their own username and password</li>
            <li>📊 <strong>Personal Dashboard:</strong> Shows only their courses, grades, attendance</li>
            <li>👤 <strong>Individual Profile:</strong> Their own profile picture, bio, social media</li>
            <li>📚 <strong>Own Academic Data:</strong> Only their enrollment, grades, and progress</li>
            <li>🔒 <strong>Data Privacy:</strong> Users can only see and edit their own information</li>
        </ul>
    </div>

    <div class="box info">
        <h3>📝 Registration Examples (Each User is Unique)</h3>
        <div class="feature-list">
            <div class="user-example">
                <h4>👨‍🎓 Student Example 1: Ahmed Hassan</h4>
                <pre>
Full Name: Ahmed Hassan
Email: ahmed.hassan@student.com
Username: ahmed_hassan
Password: ahmed123
Role: Student
Department: Computer Science
Year: 2nd Year

Dashboard will show:
- Ahmed's courses only
- Ahmed's grades only  
- Ahmed's attendance record
- Ahmed's profile information
                </pre>
            </div>
            
            <div class="user-example">
                <h4>👩‍🎓 Student Example 2: Fatima Ali</h4>
                <pre>
Full Name: Fatima Ali
Email: fatima.ali@student.com
Username: fatima_ali
Password: fatima123
Role: Student
Department: Business Administration
Year: 1st Year

Dashboard will show:
- Fatima's courses only
- Fatima's grades only
- Fatima's attendance record
- Fatima's profile information
                </pre>
            </div>
            
            <div class="user-example">
                <h4>👨‍🏫 Teacher Example: Dr. Mohammed Ibrahim</h4>
                <pre>
Full Name: Dr. Mohammed Ibrahim
Email: mohammed.ibrahim@teacher.com
Username: dr_mohammed
Password: mohammed123
Role: Teacher
Department: Engineering
Position: Associate Professor

Dashboard will show:
- Mohammed's assigned courses
- Students in his classes
- His teaching schedule
- His profile information
                </pre>
            </div>
        </div>
    </div>

    <div class="box info">
        <h3>🔐 How Login Sessions Work</h3>
        <p>When a user logs in, the system stores their personal information in the session:</p>
        <pre>
// Example: When Ahmed Hassan logs in
$_SESSION['user_id'] = 15;           // Ahmed's unique ID
$_SESSION['username'] = 'ahmed_hassan';
$_SESSION['full_name'] = 'Ahmed Hassan';
$_SESSION['role'] = 'student';
$_SESSION['student_id'] = 'S2024015';
$_SESSION['department'] = 'Computer Science';
$_SESSION['year_of_study'] = 2;

// When Fatima Ali logs in (different session)
$_SESSION['user_id'] = 16;           // Fatima's unique ID  
$_SESSION['username'] = 'fatima_ali';
$_SESSION['full_name'] = 'Fatima Ali';
$_SESSION['role'] = 'student';
$_SESSION['student_id'] = 'S2024016';
$_SESSION['department'] = 'Business Administration';
$_SESSION['year_of_study'] = 1;
        </pre>
    </div>

    <div class="box success">
        <h3>🎯 Personalized Features</h3>
        <div class="feature-list">
            <div class="feature-card">
                <h4>📊 Personal Dashboard</h4>
                <p>Each user sees only their own:</p>
                <ul>
                    <li>Course enrollments</li>
                    <li>Grade reports</li>
                    <li>Attendance records</li>
                    <li>Academic progress</li>
                </ul>
            </div>
            
            <div class="feature-card">
                <h4>👤 Individual Profiles</h4>
                <p>Each user can customize:</p>
                <ul>
                    <li>Profile picture</li>
                    <li>Personal bio</li>
                    <li>Social media links</li>
                    <li>Contact information</li>
                </ul>
            </div>
            
            <div class="feature-card">
                <h4>🔒 Data Security</h4>
                <p>Privacy protection:</p>
                <ul>
                    <li>Users see only their data</li>
                    <li>Secure password hashing</li>
                    <li>Session-based access</li>
                    <li>Role-based permissions</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="box warning">
        <h3>⚠️ Important Notes</h3>
        <ul>
            <li><strong>No Shared Accounts:</strong> Each person must register with their own unique username and email</li>
            <li><strong>Personal Data Only:</strong> Students can only see their own grades, attendance, and courses</li>
            <li><strong>Secure Access:</strong> Each user must log in with their own credentials</li>
            <li><strong>Individual Dashboards:</strong> The dashboard content changes based on who is logged in</li>
        </ul>
    </div>

    <div class="box info">
        <h3>🧪 Test the Personalization</h3>
        <p>To see how individual accounts work:</p>
        <ol>
            <li><strong>Register multiple users</strong> with different names and usernames</li>
            <li><strong>Log in as each user</strong> separately</li>
            <li><strong>Notice how the dashboard shows different information</strong> for each user</li>
            <li><strong>Check that each user can only edit their own profile</strong></li>
        </ol>
        
        <div style="text-align: center; margin: 20px 0;">
            <a href="fix_database.php" class="btn btn-primary">🔧 Setup Database First</a>
            <a href="register.php" class="btn btn-success">📝 Register New User</a>
            <a href="index.php" class="btn btn-primary">🏠 Login Page</a>
        </div>
    </div>

    <div class="box success">
        <h3>✅ System Verification</h3>
        <p>The system is designed to ensure:</p>
        <ul>
            <li>✅ Each user has a unique account</li>
            <li>✅ Personal dashboards show individual data</li>
            <li>✅ Users cannot access other users' information</li>
            <li>✅ Registration creates separate database records</li>
            <li>✅ Login sessions are user-specific</li>
        </ul>
    </div>
</body>
</html>