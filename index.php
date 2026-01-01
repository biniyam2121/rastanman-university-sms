<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rastanman University - Student Management System</title>
    <link rel="stylesheet" href="assets/css/modern-style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="login-page">
    <!-- Animated Background -->
    <div class="animated-bg">
        <div class="floating-shapes">
            <div class="shape shape-1"></div>
            <div class="shape shape-2"></div>
            <div class="shape shape-3"></div>
            <div class="shape shape-4"></div>
            <div class="shape shape-5"></div>
        </div>
    </div>

    <div class="login-container">
        <div class="login-card">
            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-error" style="margin: 20px; padding: 15px; background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%); color: #721c24; border-radius: 10px; border: 1px solid #f5c6cb; display: flex; align-items: center; gap: 10px;">
                    <i class="fas fa-exclamation-circle"></i>
                    <span><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></span>
                </div>
            <?php endif; ?>
            
            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success" style="margin: 20px; padding: 15px; background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%); color: #155724; border-radius: 10px; border: 1px solid #c3e6cb; display: flex; align-items: center; gap: 10px;">
                    <i class="fas fa-check-circle"></i>
                    <span><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></span>
                </div>
            <?php endif; ?>
            
            <div class="login-header">
                <div class="university-logo">
                    <div class="logo-circle">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <div class="logo-text">
                        <h1>Rastanman University</h1>
                        <p>Excellence in Education</p>
                    </div>
                </div>
                <div class="system-title">
                    <h2><i class="fas fa-desktop"></i> Student Management System</h2>
                    <p>Secure Access Portal</p>
                </div>
            </div>
            
            <form class="login-form" action="php/login.php" method="POST">
                <div class="input-group">
                    <div class="input-wrapper">
                        <i class="fas fa-user input-icon"></i>
                        <input type="text" id="username" name="username" required>
                        <label for="username">Username</label>
                    </div>
                </div>
                
                <div class="input-group">
                    <div class="input-wrapper">
                        <i class="fas fa-lock input-icon"></i>
                        <input type="password" id="password" name="password" required>
                        <label for="password">Password</label>
                        <i class="fas fa-eye-slash toggle-password" onclick="togglePassword()"></i>
                    </div>
                </div>
                
                <div class="input-group">
                    <div class="input-wrapper">
                        <i class="fas fa-user-tag input-icon"></i>
                        <select id="role" name="role" required>
                            <option value="">Select Your Role</option>
                            <option value="admin">System Administrator</option>
                            <option value="teacher">Faculty Member</option>
                            <option value="student">Student</option>
                        </select>
                        <label for="role">User Role</label>
                    </div>
                </div>
                
                <button type="submit" class="login-btn">
                    <span class="btn-text">
                        <i class="fas fa-sign-in-alt"></i>
                        Access Dashboard
                    </span>
                </button>

                <!-- Registration Link -->
                <div style="text-align: center; margin: 20px 0; padding: 15px; background: rgba(102, 126, 234, 0.1); border-radius: 10px; border: 2px solid #667eea;">
                    <p style="color: #667eea; margin: 0 0 10px 0; font-size: 16px; font-weight: 600;">
                        <i class="fas fa-user-plus"></i>
                        Don't have an account? 
                        <a href="register.php" style="color: #667eea; text-decoration: none; font-weight: 700; text-transform: uppercase;">
                            Register Here
                        </a>
                    </p>
                    <p style="color: #666; margin: 0; font-size: 14px;">
                        Create your student or teacher account
                    </p>
                </div>

                <!-- Error Messages -->
                <?php if (isset($_SESSION['login_error'])): ?>
                    <div style="background: linear-gradient(135deg, #fa709a, #fee140); color: white; padding: 15px; border-radius: 10px; margin-bottom: 20px; text-align: center;">
                        <i class="fas fa-exclamation-triangle"></i>
                        <?php echo htmlspecialchars($_SESSION['login_error']); ?>
                    </div>
                    <?php unset($_SESSION['login_error']); ?>
                <?php endif; ?>

                <!-- Success Messages -->
                <?php if (isset($_SESSION['registration_success'])): ?>
                    <div style="background: linear-gradient(135deg, #43e97b, #38f9d7); color: white; padding: 15px; border-radius: 10px; margin-bottom: 20px; text-align: center;">
                        <i class="fas fa-check-circle"></i>
                        <?php echo htmlspecialchars($_SESSION['registration_success']); ?>
                    </div>
                    <?php unset($_SESSION['registration_success']); ?>
                <?php endif; ?>
                
                <div class="demo-section">
                    <div class="demo-header">
                        <i class="fas fa-info-circle"></i>
                        <h3>Demo Access Credentials</h3>
                    </div>
                    <div class="demo-grid">
                        <div class="demo-card admin">
                            <div class="demo-icon">
                                <i class="fas fa-user-shield"></i>
                            </div>
                            <div class="demo-info">
                                <h4>Administrator</h4>
                                <p><strong>Username:</strong> admin</p>
                                <p><strong>Password:</strong> admin123</p>
                            </div>
                        </div>
                        <div class="demo-card teacher">
                            <div class="demo-icon">
                                <i class="fas fa-chalkboard-teacher"></i>
                            </div>
                            <div class="demo-info">
                                <h4>Faculty (Biniyam Birhane MSc)</h4>
                                <p><strong>Username:</strong> teacher</p>
                                <p><strong>Password:</strong> teacher123</p>
                            </div>
                        </div>
                        <div class="demo-card student">
                            <div class="demo-icon">
                                <i class="fas fa-user-graduate"></i>
                            </div>
                            <div class="demo-info">
                                <h4>Student</h4>
                                <p><strong>Username:</strong> student</p>
                                <p><strong>Password:</strong> student123</p>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
    
    <footer class="login-footer">
        <p>&copy; 2024 Rastanman University. All rights reserved. | Powered by Advanced SMS v2.0</p>
    </footer>
    
    <script src="assets/js/main.js"></script>
</body>
</html>