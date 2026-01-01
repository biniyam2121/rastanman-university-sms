<?php
session_start();

// Simple check for teacher role
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'teacher') {
    header("Location: ../index.php");
    exit();
}

$username = $_SESSION['username'] ?? 'teacher';
$full_name = $_SESSION['full_name'] ?? 'Teacher User';

// Sample teacher profile data
$teacher_profile = [
    'teacher_id' => 'T2024001',
    'full_name' => 'Biniyam Birhane MSc',
    'email' => 'biniyam.birhane@rastanman.edu.et',
    'phone' => '+251911234567',
    'date_of_birth' => '1985-03-20',
    'gender' => 'Male',
    'address' => 'Addis Ababa, Ethiopia',
    'department' => 'Computer Science',
    'position' => 'Assistant Professor',
    'hire_date' => '2020-09-01',
    'office_number' => 'CS-205',
    'office_hours' => 'Mon-Wed-Fri: 2:00-4:00 PM',
    'specialization' => 'Software Engineering, Database Systems',
    'education' => 'MSc Computer Science - Addis Ababa University',
    'experience_years' => 8,
    'status' => 'Active',
    'profile_picture' => null,
    'bio' => 'Experienced computer science instructor with expertise in software engineering and database systems. Passionate about teaching and research in modern software development practices.',
    'social_media' => [
        'github' => 'https://github.com/biniyam2121',
        'linkedin' => 'https://www.linkedin.com/in/biniyam-birhane-81935a388',
        'instagram' => '',
        'youtube' => 'https://youtube.com/@biniyambirhane',
        'twitter' => 'https://twitter.com/biniyambirhane',
        'facebook' => ''
    ]
];

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'update_profile':
                // Handle profile update
                $_SESSION['success'] = 'Profile updated successfully!';
                break;
            case 'change_password':
                // Handle password change
                $current_password = $_POST['current_password'] ?? '';
                $new_password = $_POST['new_password'] ?? '';
                $confirm_password = $_POST['confirm_password'] ?? '';
                
                if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
                    $_SESSION['error'] = 'All password fields are required.';
                } elseif ($new_password !== $confirm_password) {
                    $_SESSION['error'] = 'New passwords do not match.';
                } elseif (strlen($new_password) < 6) {
                    $_SESSION['error'] = 'Password must be at least 6 characters long.';
                } else {
                    $_SESSION['success'] = 'Password changed successfully!';
                }
                break;
            case 'upload_picture':
                // Handle profile picture upload
                if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] === 0) {
                    $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
                    $file_type = $_FILES['profile_picture']['type'];
                    
                    if (in_array($file_type, $allowed_types)) {
                        $_SESSION['success'] = 'Profile picture uploaded successfully!';
                        $teacher_profile['profile_picture'] = 'uploads/profile_' . $teacher_profile['teacher_id'] . '.jpg';
                    } else {
                        $_SESSION['error'] = 'Please upload a valid image file (JPG, PNG, GIF).';
                    }
                } else {
                    $_SESSION['error'] = 'Please select a file to upload.';
                }
                break;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - Rastanman University SMS</title>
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
                <li><a href="courses.php"><span><i class="fas fa-book"></i> My Courses</span></a></li>
                <li><a href="students.php"><span><i class="fas fa-users"></i> Students</span></a></li>
                <li><a href="grades.php"><span><i class="fas fa-chart-line"></i> Grades</span></a></li>
                <li><a href="profile.php" class="active"><span><i class="fas fa-user"></i> Profile</span></a></li>
            </ul>
            <div class="nav-user">
                <span><i class="fas fa-chalkboard-teacher"></i> <?php echo htmlspecialchars($full_name); ?></span>
                <a href="../php/logout.php" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>
    </nav>

    <main class="main-content" style="padding: 40px; background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%); min-height: 100vh;">
        <div class="page-header" style="text-align: center; margin-bottom: 40px;">
            <h1 class="page-title" style="font-size: 48px; color: #2c3e50; margin-bottom: 10px;">
                <i class="fas fa-chalkboard-teacher"></i>
                My Profile
            </h1>
            <p class="page-subtitle" style="font-size: 18px; color: #666;">Faculty Information & Settings</p>
        </div>

        <div class="profile-container" style="max-width: 1000px; margin: 0 auto;">
            <!-- Profile Header Card -->
            <div class="profile-header-card" style="background: linear-gradient(135deg, #4facfe, #00f2fe); color: white; padding: 40px; border-radius: 20px; text-align: center; margin-bottom: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                <div class="profile-avatar" style="width: 120px; height: 120px; background: rgba(255,255,255,0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; font-size: 48px;">
                    <i class="fas fa-chalkboard-teacher"></i>
                </div>
                <h2 style="font-size: 32px; margin-bottom: 10px;"><?php echo htmlspecialchars($teacher_profile['full_name']); ?></h2>
                <p style="font-size: 18px; opacity: 0.9; margin-bottom: 5px;">Teacher ID: <?php echo htmlspecialchars($teacher_profile['teacher_id']); ?></p>
                <p style="font-size: 16px; opacity: 0.8;"><?php echo htmlspecialchars($teacher_profile['department']); ?> - <?php echo htmlspecialchars($teacher_profile['position']); ?></p>
                <div style="margin-top: 20px;">
                    <span style="background: rgba(255,255,255,0.2); padding: 8px 20px; border-radius: 20px; font-size: 14px; font-weight: 600;">
                        <i class="fas fa-check-circle"></i> <?php echo $teacher_profile['status']; ?>
                    </span>
                </div>
            </div>

            <!-- Profile Information Grid -->
            <div class="profile-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
                <!-- Personal Information -->
                <div class="info-section" style="background: white; padding: 30px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                    <h3 style="color: #2c3e50; margin-bottom: 25px; font-size: 24px; display: flex; align-items: center; gap: 10px;">
                        <i class="fas fa-user-circle" style="color: #4facfe;"></i>
                        Personal Information
                    </h3>
                    
                    <div class="info-grid" style="display: grid; gap: 20px;">
                        <div class="info-item" style="padding: 15px; background: #f8f9fa; border-radius: 10px; border-left: 4px solid #4facfe;">
                            <strong style="color: #495057; display: block; margin-bottom: 5px;">Full Name</strong>
                            <span style="color: #6c757d;"><?php echo htmlspecialchars($teacher_profile['full_name']); ?></span>
                        </div>
                        
                        <div class="info-item" style="padding: 15px; background: #f8f9fa; border-radius: 10px; border-left: 4px solid #667eea;">
                            <strong style="color: #495057; display: block; margin-bottom: 5px;">Email Address</strong>
                            <span style="color: #6c757d;"><?php echo htmlspecialchars($teacher_profile['email']); ?></span>
                        </div>
                        
                        <div class="info-item" style="padding: 15px; background: #f8f9fa; border-radius: 10px; border-left: 4px solid #43e97b;">
                            <strong style="color: #495057; display: block; margin-bottom: 5px;">Phone Number</strong>
                            <span style="color: #6c757d;"><?php echo htmlspecialchars($teacher_profile['phone']); ?></span>
                        </div>
                        
                        <div class="info-item" style="padding: 15px; background: #f8f9fa; border-radius: 10px; border-left: 4px solid #fa709a;">
                            <strong style="color: #495057; display: block; margin-bottom: 5px;">Date of Birth</strong>
                            <span style="color: #6c757d;"><?php echo date('M j, Y', strtotime($teacher_profile['date_of_birth'])); ?></span>
                        </div>
                        
                        <div class="info-item" style="padding: 15px; background: #f8f9fa; border-radius: 10px; border-left: 4px solid #ffc107;">
                            <strong style="color: #495057; display: block; margin-bottom: 5px;">Gender</strong>
                            <span style="color: #6c757d;"><?php echo htmlspecialchars($teacher_profile['gender']); ?></span>
                        </div>
                        
                        <div class="info-item" style="padding: 15px; background: #f8f9fa; border-radius: 10px; border-left: 4px solid #6f42c1;">
                            <strong style="color: #495057; display: block; margin-bottom: 5px;">Address</strong>
                            <span style="color: #6c757d;"><?php echo htmlspecialchars($teacher_profile['address']); ?></span>
                        </div>
                    </div>
                </div>

                <!-- Professional Information -->
                <div class="info-section" style="background: white; padding: 30px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                    <h3 style="color: #2c3e50; margin-bottom: 25px; font-size: 24px; display: flex; align-items: center; gap: 10px;">
                        <i class="fas fa-briefcase" style="color: #43e97b;"></i>
                        Professional Information
                    </h3>
                    
                    <div class="info-grid" style="display: grid; gap: 20px;">
                        <div class="info-item" style="padding: 15px; background: #f8f9fa; border-radius: 10px; border-left: 4px solid #4facfe;">
                            <strong style="color: #495057; display: block; margin-bottom: 5px;">Teacher ID</strong>
                            <span style="color: #6c757d;"><?php echo htmlspecialchars($teacher_profile['teacher_id']); ?></span>
                        </div>
                        
                        <div class="info-item" style="padding: 15px; background: #f8f9fa; border-radius: 10px; border-left: 4px solid #667eea;">
                            <strong style="color: #495057; display: block; margin-bottom: 5px;">Department</strong>
                            <span style="color: #6c757d;"><?php echo htmlspecialchars($teacher_profile['department']); ?></span>
                        </div>
                        
                        <div class="info-item" style="padding: 15px; background: #f8f9fa; border-radius: 10px; border-left: 4px solid #43e97b;">
                            <strong style="color: #495057; display: block; margin-bottom: 5px;">Position</strong>
                            <span style="color: #6c757d;"><?php echo htmlspecialchars($teacher_profile['position']); ?></span>
                        </div>
                        
                        <div class="info-item" style="padding: 15px; background: #f8f9fa; border-radius: 10px; border-left: 4px solid #fa709a;">
                            <strong style="color: #495057; display: block; margin-bottom: 5px;">Hire Date</strong>
                            <span style="color: #6c757d;"><?php echo date('M j, Y', strtotime($teacher_profile['hire_date'])); ?></span>
                        </div>
                        
                        <div class="info-item" style="padding: 15px; background: #f8f9fa; border-radius: 10px; border-left: 4px solid #ffc107;">
                            <strong style="color: #495057; display: block; margin-bottom: 5px;">Experience</strong>
                            <span style="color: #6c757d;"><?php echo $teacher_profile['experience_years']; ?> years</span>
                        </div>
                        
                        <div class="info-item" style="padding: 15px; background: #f8f9fa; border-radius: 10px; border-left: 4px solid #6f42c1;">
                            <strong style="color: #495057; display: block; margin-bottom: 5px;">Office Number</strong>
                            <span style="color: #6c757d;"><?php echo htmlspecialchars($teacher_profile['office_number']); ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Academic Information -->
            <div class="academic-section" style="background: white; padding: 30px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); margin-top: 30px;">
                <h3 style="color: #2c3e50; margin-bottom: 25px; font-size: 24px; display: flex; align-items: center; gap: 10px;">
                    <i class="fas fa-graduation-cap" style="color: #667eea;"></i>
                    Academic Information
                </h3>
                
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px;">
                    <div class="info-item" style="padding: 20px; background: #f0f4ff; border-radius: 10px; border-left: 4px solid #667eea;">
                        <strong style="color: #495057; display: block; margin-bottom: 5px;">Education</strong>
                        <span style="color: #6c757d; font-size: 16px;"><?php echo htmlspecialchars($teacher_profile['education']); ?></span>
                    </div>
                    
                    <div class="info-item" style="padding: 20px; background: #f0f4ff; border-radius: 10px; border-left: 4px solid #4facfe;">
                        <strong style="color: #495057; display: block; margin-bottom: 5px;">Specialization</strong>
                        <span style="color: #6c757d; font-size: 16px;"><?php echo htmlspecialchars($teacher_profile['specialization']); ?></span>
                    </div>
                    
                    <div class="info-item" style="padding: 20px; background: #f0f4ff; border-radius: 10px; border-left: 4px solid #43e97b;">
                        <strong style="color: #495057; display: block; margin-bottom: 5px;">Office Hours</strong>
                        <span style="color: #6c757d; font-size: 16px;"><?php echo htmlspecialchars($teacher_profile['office_hours']); ?></span>
                    </div>
                </div>
            </div>
            <!-- Bio Section -->
            <div class="bio-section" style="background: white; padding: 30px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); margin-top: 30px;">
                <h3 style="color: #2c3e50; margin-bottom: 20px; font-size: 24px; display: flex; align-items: center; gap: 10px;">
                    <i class="fas fa-user-edit" style="color: #43e97b;"></i>
                    About Me
                </h3>
                <div style="padding: 20px; background: #f8f9fa; border-radius: 15px; border-left: 4px solid #43e97b;">
                    <p style="color: #6c757d; font-size: 16px; line-height: 1.6; margin: 0;"><?php echo htmlspecialchars($teacher_profile['bio']); ?></p>
                </div>
            </div>

            <!-- Social Media Links -->
            <div class="social-section" style="background: white; padding: 30px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); margin-top: 30px;">
                <h3 style="color: #2c3e50; margin-bottom: 25px; font-size: 24px; display: flex; align-items: center; gap: 10px;">
                    <i class="fas fa-share-alt" style="color: #4facfe;"></i>
                    Social Media & Professional Links
                </h3>
                <?php 
                $has_social_media = false;
                foreach ($teacher_profile['social_media'] as $platform => $url) {
                    if (!empty($url)) {
                        $has_social_media = true;
                        break;
                    }
                }
                ?>
                
                <?php if ($has_social_media): ?>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
                        <?php foreach ($teacher_profile['social_media'] as $platform => $url): ?>
                            <?php if (!empty($url)): ?>
                                <a href="<?php echo htmlspecialchars($url); ?>" target="_blank" style="display: flex; align-items: center; gap: 10px; padding: 15px; background: #f8f9fa; border-radius: 10px; text-decoration: none; color: #495057; transition: all 0.3s; border-left: 4px solid #4facfe;">
                                    <i class="fab fa-<?php echo $platform; ?>" style="font-size: 20px; color: #4facfe;"></i>
                                    <span style="font-weight: 500; text-transform: capitalize;"><?php echo ucfirst($platform); ?></span>
                                </a>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div style="text-align: center; padding: 40px; background: #f8f9fa; border-radius: 15px; border: 2px dashed #e1e8ed;">
                        <i class="fas fa-share-alt" style="font-size: 48px; color: #ccc; margin-bottom: 15px;"></i>
                        <p style="color: #6c757d; margin: 0; font-size: 16px;">No social media links added yet</p>
                        <p style="color: #999; margin: 5px 0 0 0; font-size: 14px;">Click "Edit Profile" to add your professional links</p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Action Buttons -->
            <div style="text-align: center; margin-top: 40px; display: flex; gap: 20px; justify-content: center; flex-wrap: wrap;">
                <button id="editProfileBtn" style="background: linear-gradient(135deg, #4facfe, #00f2fe); color: white; padding: 15px 30px; border: none; border-radius: 25px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 10px; transition: transform 0.2s;">
                    <i class="fas fa-edit"></i>
                    Edit Profile
                </button>
                
                <button id="changePasswordBtn" style="background: linear-gradient(135deg, #667eea, #764ba2); color: white; padding: 15px 30px; border: none; border-radius: 25px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 10px; transition: transform 0.2s;">
                    <i class="fas fa-key"></i>
                    Change Password
                </button>
                
                <button id="uploadPictureBtn" style="background: linear-gradient(135deg, #fa709a, #fee140); color: white; padding: 15px 30px; border: none; border-radius: 25px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 10px; transition: transform 0.2s;">
                    <i class="fas fa-camera"></i>
                    Upload Picture
                </button>
                
                <a href="simple_dashboard.php" style="background: linear-gradient(135deg, #43e97b, #38f9d7); color: white; padding: 15px 30px; border-radius: 25px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 10px; transition: transform 0.2s;">
                    <i class="fas fa-arrow-left"></i>
                    Back to Dashboard
                </a>
            </div>

            <!-- Edit Profile Modal -->
            <div id="editProfileModal" class="modal" style="display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.5); backdrop-filter: blur(5px);">
                <div class="modal-content" style="background: white; margin: 5% auto; padding: 0; width: 90%; max-width: 600px; border-radius: 20px; box-shadow: 0 20px 60px rgba(0,0,0,0.3); animation: slideDown 0.3s ease;">
                    <div class="modal-header" style="background: linear-gradient(135deg, #4facfe, #00f2fe); color: white; padding: 25px 30px; border-radius: 20px 20px 0 0; display: flex; justify-content: space-between; align-items: center;">
                        <h3 style="margin: 0; font-size: 24px; display: flex; align-items: center; gap: 10px;">
                            <i class="fas fa-edit"></i>
                            Edit Profile
                        </h3>
                        <span class="close" style="font-size: 28px; cursor: pointer; color: white; opacity: 0.8; transition: opacity 0.3s;">&times;</span>
                    </div>
                    <div class="modal-body" style="padding: 30px;">
                        <form method="POST" style="display: grid; gap: 20px;">
                            <input type="hidden" name="action" value="update_profile">
                            
                            <div class="form-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                                <div class="input-group">
                                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Full Name</label>
                                    <input type="text" name="full_name" value="<?php echo htmlspecialchars($teacher_profile['full_name']); ?>" style="width: 100%; padding: 12px 15px; border: 2px solid #e1e8ed; border-radius: 10px; font-size: 14px; transition: all 0.3s;">
                                </div>
                                <div class="input-group">
                                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Email</label>
                                    <input type="email" name="email" value="<?php echo htmlspecialchars($teacher_profile['email']); ?>" style="width: 100%; padding: 12px 15px; border: 2px solid #e1e8ed; border-radius: 10px; font-size: 14px; transition: all 0.3s;">
                                </div>
                            </div>
                            
                            <div class="form-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                                <div class="input-group">
                                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Phone</label>
                                    <input type="tel" name="phone" value="<?php echo htmlspecialchars($teacher_profile['phone']); ?>" style="width: 100%; padding: 12px 15px; border: 2px solid #e1e8ed; border-radius: 10px; font-size: 14px; transition: all 0.3s;">
                                </div>
                                <div class="input-group">
                                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Office Number</label>
                                    <input type="text" name="office_number" value="<?php echo htmlspecialchars($teacher_profile['office_number']); ?>" style="width: 100%; padding: 12px 15px; border: 2px solid #e1e8ed; border-radius: 10px; font-size: 14px; transition: all 0.3s;">
                                </div>
                            </div>
                            
                            <div class="input-group">
                                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Office Hours</label>
                                <input type="text" name="office_hours" value="<?php echo htmlspecialchars($teacher_profile['office_hours']); ?>" placeholder="e.g., Mon-Wed-Fri: 2:00-4:00 PM" style="width: 100%; padding: 12px 15px; border: 2px solid #e1e8ed; border-radius: 10px; font-size: 14px; transition: all 0.3s;">
                            </div>
                            
                            <div class="input-group">
                                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Address</label>
                                <input type="text" name="address" value="<?php echo htmlspecialchars($teacher_profile['address']); ?>" style="width: 100%; padding: 12px 15px; border: 2px solid #e1e8ed; border-radius: 10px; font-size: 14px; transition: all 0.3s;">
                            </div>
                            
                            <div class="input-group">
                                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Specialization</label>
                                <input type="text" name="specialization" value="<?php echo htmlspecialchars($teacher_profile['specialization']); ?>" placeholder="e.g., Software Engineering, Database Systems" style="width: 100%; padding: 12px 15px; border: 2px solid #e1e8ed; border-radius: 10px; font-size: 14px; transition: all 0.3s;">
                            </div>
                            
                            <div class="input-group">
                                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Bio</label>
                                <textarea name="bio" rows="4" style="width: 100%; padding: 12px 15px; border: 2px solid #e1e8ed; border-radius: 10px; font-size: 14px; transition: all 0.3s; resize: vertical; font-family: 'Poppins', sans-serif;"><?php echo htmlspecialchars($teacher_profile['bio']); ?></textarea>
                            </div>
                            
                            <h4 style="color: #495057; margin: 20px 0 10px 0; display: flex; align-items: center; gap: 10px;">
                                <i class="fas fa-share-alt" style="color: #4facfe;"></i>
                                Social Media & Professional Links
                            </h4>
                            
                            <div class="social-inputs" style="display: grid; gap: 15px;">
                                <?php foreach ($teacher_profile['social_media'] as $platform => $url): ?>
                                    <div class="input-group">
                                        <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057; text-transform: capitalize;">
                                            <i class="fab fa-<?php echo $platform; ?>" style="color: #4facfe; margin-right: 8px;"></i>
                                            <?php echo ucfirst($platform); ?>
                                        </label>
                                        <input type="url" name="social_<?php echo $platform; ?>" value="<?php echo htmlspecialchars($url); ?>" placeholder="https://<?php echo $platform; ?>.com/username" style="width: 100%; padding: 12px 15px; border: 2px solid #e1e8ed; border-radius: 10px; font-size: 14px; transition: all 0.3s;">
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            
                            <div style="display: flex; gap: 15px; justify-content: flex-end; margin-top: 20px;">
                                <button type="button" class="close" style="background: #6c757d; color: white; padding: 12px 25px; border: none; border-radius: 10px; cursor: pointer; font-weight: 600; transition: all 0.3s;">
                                    Cancel
                                </button>
                                <button type="submit" style="background: linear-gradient(135deg, #4facfe, #00f2fe); color: white; padding: 12px 25px; border: none; border-radius: 10px; cursor: pointer; font-weight: 600; transition: all 0.3s;">
                                    <i class="fas fa-save"></i>
                                    Save Changes
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Change Password Modal -->
            <div id="changePasswordModal" class="modal" style="display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.5); backdrop-filter: blur(5px);">
                <div class="modal-content" style="background: white; margin: 10% auto; padding: 0; width: 90%; max-width: 500px; border-radius: 20px; box-shadow: 0 20px 60px rgba(0,0,0,0.3); animation: slideDown 0.3s ease;">
                    <div class="modal-header" style="background: linear-gradient(135deg, #667eea, #764ba2); color: white; padding: 25px 30px; border-radius: 20px 20px 0 0; display: flex; justify-content: space-between; align-items: center;">
                        <h3 style="margin: 0; font-size: 24px; display: flex; align-items: center; gap: 10px;">
                            <i class="fas fa-key"></i>
                            Change Password
                        </h3>
                        <span class="close" style="font-size: 28px; cursor: pointer; color: white; opacity: 0.8; transition: opacity 0.3s;">&times;</span>
                    </div>
                    <div class="modal-body" style="padding: 30px;">
                        <form method="POST" style="display: grid; gap: 20px;">
                            <input type="hidden" name="action" value="change_password">
                            
                            <div class="input-group">
                                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Current Password</label>
                                <div style="position: relative;">
                                    <input type="password" name="current_password" id="currentPassword" required style="width: 100%; padding: 12px 45px 12px 15px; border: 2px solid #e1e8ed; border-radius: 10px; font-size: 14px; transition: all 0.3s;">
                                    <i class="fas fa-eye-slash toggle-password" onclick="togglePasswordField('currentPassword')" style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #6c757d;"></i>
                                </div>
                            </div>
                            
                            <div class="input-group">
                                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">New Password</label>
                                <div style="position: relative;">
                                    <input type="password" name="new_password" id="newPassword" required style="width: 100%; padding: 12px 45px 12px 15px; border: 2px solid #e1e8ed; border-radius: 10px; font-size: 14px; transition: all 0.3s;">
                                    <i class="fas fa-eye-slash toggle-password" onclick="togglePasswordField('newPassword')" style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #6c757d;"></i>
                                </div>
                                <small style="color: #6c757d; font-size: 12px; margin-top: 5px; display: block;">Password must be at least 6 characters long</small>
                            </div>
                            
                            <div class="input-group">
                                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Confirm New Password</label>
                                <div style="position: relative;">
                                    <input type="password" name="confirm_password" id="confirmPassword" required style="width: 100%; padding: 12px 45px 12px 15px; border: 2px solid #e1e8ed; border-radius: 10px; font-size: 14px; transition: all 0.3s;">
                                    <i class="fas fa-eye-slash toggle-password" onclick="togglePasswordField('confirmPassword')" style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #6c757d;"></i>
                                </div>
                            </div>
                            
                            <div style="display: flex; gap: 15px; justify-content: flex-end; margin-top: 20px;">
                                <button type="button" class="close" style="background: #6c757d; color: white; padding: 12px 25px; border: none; border-radius: 10px; cursor: pointer; font-weight: 600; transition: all 0.3s;">
                                    Cancel
                                </button>
                                <button type="submit" style="background: linear-gradient(135deg, #667eea, #764ba2); color: white; padding: 12px 25px; border: none; border-radius: 10px; cursor: pointer; font-weight: 600; transition: all 0.3s;">
                                    <i class="fas fa-key"></i>
                                    Change Password
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Upload Picture Modal -->
            <div id="uploadPictureModal" class="modal" style="display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.5); backdrop-filter: blur(5px);">
                <div class="modal-content" style="background: white; margin: 10% auto; padding: 0; width: 90%; max-width: 500px; border-radius: 20px; box-shadow: 0 20px 60px rgba(0,0,0,0.3); animation: slideDown 0.3s ease;">
                    <div class="modal-header" style="background: linear-gradient(135deg, #fa709a, #fee140); color: white; padding: 25px 30px; border-radius: 20px 20px 0 0; display: flex; justify-content: space-between; align-items: center;">
                        <h3 style="margin: 0; font-size: 24px; display: flex; align-items: center; gap: 10px;">
                            <i class="fas fa-camera"></i>
                            Upload Profile Picture
                        </h3>
                        <span class="close" style="font-size: 28px; cursor: pointer; color: white; opacity: 0.8; transition: opacity 0.3s;">&times;</span>
                    </div>
                    <div class="modal-body" style="padding: 30px;">
                        <form method="POST" enctype="multipart/form-data" style="display: grid; gap: 20px;">
                            <input type="hidden" name="action" value="upload_picture">
                            
                            <div class="upload-area" style="border: 2px dashed #e1e8ed; border-radius: 15px; padding: 40px; text-align: center; background: #f8f9fa; transition: all 0.3s;">
                                <i class="fas fa-cloud-upload-alt" style="font-size: 48px; color: #4facfe; margin-bottom: 20px;"></i>
                                <h4 style="color: #495057; margin-bottom: 10px;">Choose Profile Picture</h4>
                                <p style="color: #6c757d; margin-bottom: 20px;">Select a JPG, PNG, or GIF file (max 5MB)</p>
                                <input type="file" name="profile_picture" id="profilePicture" accept="image/*" required style="display: none;">
                                <button type="button" onclick="document.getElementById('profilePicture').click()" style="background: linear-gradient(135deg, #4facfe, #00f2fe); color: white; padding: 12px 25px; border: none; border-radius: 10px; cursor: pointer; font-weight: 600; transition: all 0.3s;">
                                    <i class="fas fa-folder-open"></i>
                                    Browse Files
                                </button>
                                <div id="fileName" style="margin-top: 15px; color: #495057; font-weight: 500;"></div>
                            </div>
                            
                            <div style="display: flex; gap: 15px; justify-content: flex-end;">
                                <button type="button" class="close" style="background: #6c757d; color: white; padding: 12px 25px; border: none; border-radius: 10px; cursor: pointer; font-weight: 600; transition: all 0.3s;">
                                    Cancel
                                </button>
                                <button type="submit" style="background: linear-gradient(135deg, #fa709a, #fee140); color: white; padding: 12px 25px; border: none; border-radius: 10px; cursor: pointer; font-weight: 600; transition: all 0.3s;">
                                    <i class="fas fa-upload"></i>
                                    Upload Picture
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="../assets/js/main.js"></script>
    
    <script>
        // Profile page specific JavaScript
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Teacher profile page loaded');
            
            // Modal functionality
            const editProfileBtn = document.getElementById('editProfileBtn');
            const changePasswordBtn = document.getElementById('changePasswordBtn');
            const uploadPictureBtn = document.getElementById('uploadPictureBtn');
            
            const editProfileModal = document.getElementById('editProfileModal');
            const changePasswordModal = document.getElementById('changePasswordModal');
            const uploadPictureModal = document.getElementById('uploadPictureModal');
            
            const closeBtns = document.querySelectorAll('.close');
            
            // Ensure buttons exist before adding event listeners
            if (editProfileBtn && editProfileModal) {
                editProfileBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    console.log('Edit profile button clicked');
                    editProfileModal.style.display = 'block';
                    document.body.style.overflow = 'hidden';
                });
            }
            
            if (changePasswordBtn && changePasswordModal) {
                changePasswordBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    console.log('Change password button clicked');
                    changePasswordModal.style.display = 'block';
                    document.body.style.overflow = 'hidden';
                });
            }
            
            if (uploadPictureBtn && uploadPictureModal) {
                uploadPictureBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    console.log('Upload picture button clicked');
                    uploadPictureModal.style.display = 'block';
                    document.body.style.overflow = 'hidden';
                });
            }
            
            // Close modals
            closeBtns.forEach(btn => {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    console.log('Close button clicked');
                    if (editProfileModal) editProfileModal.style.display = 'none';
                    if (changePasswordModal) changePasswordModal.style.display = 'none';
                    if (uploadPictureModal) uploadPictureModal.style.display = 'none';
                    document.body.style.overflow = 'auto';
                });
            });
            
            // Close modal when clicking outside
            window.addEventListener('click', function(e) {
                if (e.target.classList.contains('modal')) {
                    e.target.style.display = 'none';
                    document.body.style.overflow = 'auto';
                }
            });
            
            // File upload handling
            const profilePictureInput = document.getElementById('profilePicture');
            const fileNameDiv = document.getElementById('fileName');
            const uploadArea = document.querySelector('.upload-area');
            
            if (profilePictureInput && fileNameDiv && uploadArea) {
                profilePictureInput.addEventListener('change', function() {
                    if (this.files && this.files[0]) {
                        const file = this.files[0];
                        fileNameDiv.innerHTML = `<i class="fas fa-file-image"></i> ${file.name} (${(file.size / 1024 / 1024).toFixed(2)} MB)`;
                        uploadArea.style.borderColor = '#4facfe';
                        uploadArea.style.background = '#f0f8ff';
                    }
                });
                
                // Drag and drop functionality
                uploadArea.addEventListener('dragover', function(e) {
                    e.preventDefault();
                    this.style.borderColor = '#4facfe';
                    this.style.background = '#f0f8ff';
                });
                
                uploadArea.addEventListener('dragleave', function(e) {
                    e.preventDefault();
                    this.style.borderColor = '#e1e8ed';
                    this.style.background = '#f8f9fa';
                });
                
                uploadArea.addEventListener('drop', function(e) {
                    e.preventDefault();
                    const files = e.dataTransfer.files;
                    if (files.length > 0) {
                        profilePictureInput.files = files;
                        const file = files[0];
                        fileNameDiv.innerHTML = `<i class="fas fa-file-image"></i> ${file.name} (${(file.size / 1024 / 1024).toFixed(2)} MB)`;
                    }
                    this.style.borderColor = '#4facfe';
                    this.style.background = '#f0f8ff';
                });
            }
            
            // Form validation and submission
            const forms = document.querySelectorAll('form');
            forms.forEach(form => {
                form.addEventListener('submit', function(e) {
                    const inputs = this.querySelectorAll('input[required]');
                    let isValid = true;
                    
                    inputs.forEach(input => {
                        if (!input.value.trim()) {
                            input.style.borderColor = '#dc3545';
                            isValid = false;
                        } else {
                            input.style.borderColor = '#e1e8ed';
                        }
                    });
                    
                    // Password validation
                    if (this.querySelector('input[name="new_password"]')) {
                        const newPassword = this.querySelector('input[name="new_password"]').value;
                        const confirmPassword = this.querySelector('input[name="confirm_password"]').value;
                        
                        if (newPassword !== confirmPassword) {
                            alert('New passwords do not match!');
                            e.preventDefault();
                            return;
                        }
                        
                        if (newPassword.length < 6) {
                            alert('Password must be at least 6 characters long!');
                            e.preventDefault();
                            return;
                        }
                    }
                    
                    if (!isValid) {
                        e.preventDefault();
                        alert('Please fill in all required fields!');
                    } else {
                        // Show loading state
                        const submitBtn = this.querySelector('button[type="submit"]');
                        if (submitBtn) {
                            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';
                            submitBtn.disabled = true;
                        }
                    }
                });
            });
            
            // Input focus effects
            const inputs = document.querySelectorAll('input, textarea');
            inputs.forEach(input => {
                input.addEventListener('focus', function() {
                    this.style.borderColor = '#4facfe';
                    this.style.boxShadow = '0 0 0 3px rgba(79, 172, 254, 0.1)';
                });
                
                input.addEventListener('blur', function() {
                    this.style.borderColor = '#e1e8ed';
                    this.style.boxShadow = 'none';
                });
            });
            
            // Button hover effects
            const buttons = document.querySelectorAll('button, .btn');
            buttons.forEach(button => {
                button.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-2px)';
                });
                
                button.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });
        });
        
        // Toggle password visibility
        function togglePasswordField(fieldId) {
            const field = document.getElementById(fieldId);
            const icon = field.nextElementSibling;
            
            if (field.type === 'password') {
                field.type = 'text';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            } else {
                field.type = 'password';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            }
        }
        
        // Show success/error messages with better styling
        <?php if (isset($_SESSION['success'])): ?>
            document.addEventListener('DOMContentLoaded', function() {
                showNotification('<?php echo addslashes($_SESSION['success']); ?>', 'success');
            });
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['error'])): ?>
            document.addEventListener('DOMContentLoaded', function() {
                showNotification('<?php echo addslashes($_SESSION['error']); ?>', 'error');
            });
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>
        
        // Custom notification function
        function showNotification(message, type) {
            const notification = document.createElement('div');
            notification.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                padding: 15px 25px;
                border-radius: 10px;
                color: white;
                font-weight: 600;
                z-index: 10000;
                animation: slideInRight 0.3s ease;
                max-width: 400px;
                box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            `;
            
            if (type === 'success') {
                notification.style.background = 'linear-gradient(135deg, #43e97b, #38f9d7)';
                notification.innerHTML = `<i class="fas fa-check-circle"></i> ${message}`;
            } else {
                notification.style.background = 'linear-gradient(135deg, #fa709a, #fee140)';
                notification.innerHTML = `<i class="fas fa-exclamation-triangle"></i> ${message}`;
            }
            
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.style.animation = 'slideOutRight 0.3s ease';
                setTimeout(() => {
                    document.body.removeChild(notification);
                }, 300);
            }, 4000);
        }
    </script>
    
    <style>
        .info-item:hover {
            transform: translateY(-2px);
            transition: transform 0.2s ease;
        }
        
        button:hover, a:hover {
            transform: translateY(-2px);
        }
        
        .profile-avatar {
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }
        
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(100%);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        @keyframes slideOutRight {
            from {
                opacity: 1;
                transform: translateX(0);
            }
            to {
                opacity: 0;
                transform: translateX(100%);
            }
        }
        
        .modal {
            animation: fadeIn 0.3s ease;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        .modal-content {
            animation: slideDown 0.3s ease;
        }
        
        .close:hover {
            opacity: 1 !important;
            transform: scale(1.1);
        }
        
        .upload-area:hover {
            border-color: #4facfe !important;
            background: #f0f8ff !important;
        }
        
        input:focus, textarea:focus {
            border-color: #4facfe !important;
            box-shadow: 0 0 0 3px rgba(79, 172, 254, 0.1) !important;
        }
        
        button:hover {
            transform: translateY(-2px) !important;
            box-shadow: 0 8px 25px rgba(0,0,0,0.15) !important;
        }
        
        .social-inputs a:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        /* Button loading state */
        button:disabled {
            opacity: 0.7;
            cursor: not-allowed;
            transform: none !important;
        }
        
        /* Social media link hover effects */
        .social-section a:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            border-left-width: 6px;
        }
        
        @media (max-width: 768px) {
            .modal-content {
                width: 95% !important;
                margin: 10% auto !important;
            }
            
            .form-row {
                grid-template-columns: 1fr !important;
            }
            
            .profile-grid {
                grid-template-columns: 1fr !important;
            }
        }
    </style>
</body>
</html>