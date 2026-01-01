<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Rastanman University SMS</title>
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
            <!-- Header -->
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
                    <h2>Student Management System</h2>
                    <p>Create Your Account</p>
                </div>
            </div>

            <!-- Registration Form -->
            <div class="login-form">
                <!-- Error Messages -->
                <?php if (isset($_SESSION['registration_errors'])): ?>
                    <div style="background: linear-gradient(135deg, #fa709a, #fee140); color: white; padding: 15px; border-radius: 10px; margin-bottom: 20px;">
                        <i class="fas fa-exclamation-triangle"></i>
                        <strong>Registration Failed:</strong>
                        <ul style="margin: 10px 0 0 20px;">
                            <?php foreach ($_SESSION['registration_errors'] as $error): ?>
                                <li><?php echo htmlspecialchars($error); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <?php unset($_SESSION['registration_errors']); ?>
                <?php endif; ?>

                <form id="registrationForm" method="POST" action="php/register_process.php">
                    <!-- Personal Information -->
                    <div class="form-section">
                        <h3 style="color: #667eea; margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
                            <i class="fas fa-user"></i>
                            Personal Information
                        </h3>
                        
                        <div class="input-group">
                            <div class="input-wrapper">
                                <i class="fas fa-user input-icon"></i>
                                <input type="text" id="full_name" name="full_name" required>
                                <label for="full_name">Full Name</label>
                            </div>
                        </div>

                        <div class="input-group">
                            <div class="input-wrapper">
                                <i class="fas fa-envelope input-icon"></i>
                                <input type="email" id="email" name="email" required>
                                <label for="email">Email Address</label>
                            </div>
                        </div>

                        <div class="input-group">
                            <div class="input-wrapper">
                                <i class="fas fa-phone input-icon"></i>
                                <input type="tel" id="phone" name="phone" required>
                                <label for="phone">Phone Number</label>
                            </div>
                        </div>

                        <div class="input-group">
                            <div class="input-wrapper">
                                <i class="fas fa-calendar input-icon"></i>
                                <input type="date" id="date_of_birth" name="date_of_birth" required>
                                <label for="date_of_birth">Date of Birth</label>
                            </div>
                        </div>

                        <div class="input-group">
                            <div class="input-wrapper">
                                <i class="fas fa-venus-mars input-icon"></i>
                                <select id="gender" name="gender" required>
                                    <option value="">Select Gender</option>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                    <option value="Other">Other</option>
                                </select>
                                <label for="gender">Gender</label>
                            </div>
                        </div>
                    </div>

                    <!-- Account Information -->
                    <div class="form-section">
                        <h3 style="color: #667eea; margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
                            <i class="fas fa-key"></i>
                            Account Information
                        </h3>

                        <div class="input-group">
                            <div class="input-wrapper">
                                <i class="fas fa-user-circle input-icon"></i>
                                <input type="text" id="username" name="username" required>
                                <label for="username">Username</label>
                            </div>
                        </div>

                        <div class="input-group">
                            <div class="input-wrapper">
                                <i class="fas fa-lock input-icon"></i>
                                <input type="password" id="password" name="password" required>
                                <label for="password">Password</label>
                                <i class="fas fa-eye-slash toggle-password" onclick="togglePassword('password')"></i>
                            </div>
                        </div>

                        <div class="input-group">
                            <div class="input-wrapper">
                                <i class="fas fa-lock input-icon"></i>
                                <input type="password" id="confirm_password" name="confirm_password" required>
                                <label for="confirm_password">Confirm Password</label>
                                <i class="fas fa-eye-slash toggle-password" onclick="togglePassword('confirm_password')"></i>
                            </div>
                        </div>

                        <div class="input-group">
                            <div class="input-wrapper">
                                <i class="fas fa-user-tag input-icon"></i>
                                <select id="role" name="role" required>
                                    <option value="">Select Role</option>
                                    <option value="student">Student</option>
                                    <option value="teacher">Teacher</option>
                                </select>
                                <label for="role">Register As</label>
                            </div>
                        </div>
                    </div>

                    <!-- Academic Information (for students) -->
                    <div class="form-section" id="studentSection" style="display: none;">
                        <h3 style="color: #667eea; margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
                            <i class="fas fa-graduation-cap"></i>
                            Academic Information
                        </h3>

                        <div class="input-group">
                            <div class="input-wrapper">
                                <i class="fas fa-building input-icon"></i>
                                <select id="department_id" name="department_id">
                                    <option value="">Select Department</option>
                                    <?php
                                    // Load departments from database
                                    try {
                                        require_once 'php/config.php';
                                        $stmt = $pdo->query("SELECT id, name, code FROM departments ORDER BY name");
                                        while ($dept = $stmt->fetch()) {
                                            echo '<option value="' . $dept['id'] . '">' . htmlspecialchars($dept['name']) . ' (' . htmlspecialchars($dept['code']) . ')</option>';
                                        }
                                    } catch (Exception $e) {
                                        // Fallback options if database fails
                                        echo '<option value="1">Computer Science (CS)</option>';
                                        echo '<option value="2">Information Systems (IS)</option>';
                                        echo '<option value="3">Software Engineering (SE)</option>';
                                    }
                                    ?>
                                </select>
                                <label for="department_id">Department</label>
                            </div>
                        </div>

                        <div class="input-group">
                            <div class="input-wrapper">
                                <i class="fas fa-layer-group input-icon"></i>
                                <select id="year_of_study" name="year_of_study">
                                    <option value="">Select Year</option>
                                    <option value="1">1st Year</option>
                                    <option value="2">2nd Year</option>
                                    <option value="3">3rd Year</option>
                                    <option value="4">4th Year</option>
                                    <option value="5">5th Year</option>
                                </select>
                                <label for="year_of_study">Year of Study</label>
                            </div>
                        </div>
                    </div>

                    <!-- Professional Information (for teachers) -->
                    <div class="form-section" id="teacherSection" style="display: none;">
                        <h3 style="color: #667eea; margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
                            <i class="fas fa-chalkboard-teacher"></i>
                            Professional Information
                        </h3>

                        <div class="input-group">
                            <div class="input-wrapper">
                                <i class="fas fa-building input-icon"></i>
                                <select id="teacher_department_id" name="teacher_department_id">
                                    <option value="">Select Department</option>
                                    <?php
                                    // Load departments from database for teachers
                                    try {
                                        if (isset($pdo)) {
                                            $stmt = $pdo->query("SELECT id, name, code FROM departments ORDER BY name");
                                            while ($dept = $stmt->fetch()) {
                                                echo '<option value="' . $dept['id'] . '">' . htmlspecialchars($dept['name']) . ' (' . htmlspecialchars($dept['code']) . ')</option>';
                                            }
                                        }
                                    } catch (Exception $e) {
                                        // Fallback options if database fails
                                        echo '<option value="1">Computer Science (CS)</option>';
                                        echo '<option value="2">Information Systems (IS)</option>';
                                        echo '<option value="3">Software Engineering (SE)</option>';
                                    }
                                    ?>
                                </select>
                                <label for="teacher_department_id">Department</label>
                            </div>
                        </div>

                        <div class="input-group">
                            <div class="input-wrapper">
                                <i class="fas fa-briefcase input-icon"></i>
                                <input type="text" id="position" name="position">
                                <label for="position">Position (e.g., Assistant Professor)</label>
                            </div>
                        </div>

                        <div class="input-group">
                            <div class="input-wrapper">
                                <i class="fas fa-graduation-cap input-icon"></i>
                                <input type="text" id="education" name="education">
                                <label for="education">Education (e.g., MSc Computer Science)</label>
                            </div>
                        </div>

                        <div class="input-group">
                            <div class="input-wrapper">
                                <i class="fas fa-book input-icon"></i>
                                <input type="text" id="specialization" name="specialization">
                                <label for="specialization">Specialization</label>
                            </div>
                        </div>
                    </div>

                    <!-- Additional Information -->
                    <div class="form-section">
                        <h3 style="color: #667eea; margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
                            <i class="fas fa-map-marker-alt"></i>
                            Additional Information
                        </h3>

                        <div class="input-group">
                            <div class="input-wrapper">
                                <i class="fas fa-home input-icon"></i>
                                <textarea id="address" name="address" rows="3" style="resize: vertical; font-family: 'Poppins', sans-serif;"></textarea>
                                <label for="address">Address</label>
                            </div>
                        </div>
                    </div>

                    <!-- Terms and Conditions -->
                    <div class="input-group">
                        <label style="display: flex; align-items: center; gap: 10px; cursor: pointer; color: #495057;">
                            <input type="checkbox" id="terms" name="terms" required style="margin: 0;">
                            <span>I agree to the <a href="#" style="color: #667eea; text-decoration: none;">Terms and Conditions</a></span>
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="login-btn">
                        <span class="btn-text">
                            <i class="fas fa-user-plus"></i>
                            Create Account
                        </span>
                    </button>

                    <!-- Login Link -->
                    <div style="text-align: center; margin-top: 20px;">
                        <p style="color: #666; margin: 0;">
                            Already have an account? 
                            <a href="index.php" style="color: #667eea; text-decoration: none; font-weight: 600;">
                                Sign In Here
                            </a>
                        </p>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div class="login-footer">
        <p>&copy; 2024 Rastanman University. All rights reserved.</p>
    </div>

    <script src="assets/js/main.js"></script>
    <script>
        // Registration form specific JavaScript
        document.addEventListener('DOMContentLoaded', function() {
            const roleSelect = document.getElementById('role');
            const studentSection = document.getElementById('studentSection');
            const teacherSection = document.getElementById('teacherSection');
            const form = document.getElementById('registrationForm');

            // Show/hide sections based on role selection
            roleSelect.addEventListener('change', function() {
                if (this.value === 'student') {
                    studentSection.style.display = 'block';
                    teacherSection.style.display = 'none';
                    // Make student fields required
                    document.getElementById('department_id').required = true;
                    document.getElementById('year_of_study').required = true;
                    // Make teacher fields optional
                    document.getElementById('teacher_department_id').required = false;
                } else if (this.value === 'teacher') {
                    studentSection.style.display = 'none';
                    teacherSection.style.display = 'block';
                    // Make teacher fields required
                    document.getElementById('teacher_department_id').required = true;
                    // Make student fields optional
                    document.getElementById('department_id').required = false;
                    document.getElementById('year_of_study').required = false;
                } else {
                    studentSection.style.display = 'none';
                    teacherSection.style.display = 'none';
                    // Make all optional
                    document.getElementById('department_id').required = false;
                    document.getElementById('year_of_study').required = false;
                    document.getElementById('teacher_department_id').required = false;
                }
            });

            // Form validation
            form.addEventListener('submit', function(e) {
                const password = document.getElementById('password').value;
                const confirmPassword = document.getElementById('confirm_password').value;
                const terms = document.getElementById('terms').checked;

                // Password validation
                if (password !== confirmPassword) {
                    e.preventDefault();
                    alert('Passwords do not match!');
                    return;
                }

                if (password.length < 6) {
                    e.preventDefault();
                    alert('Password must be at least 6 characters long!');
                    return;
                }

                // Terms validation
                if (!terms) {
                    e.preventDefault();
                    alert('Please accept the Terms and Conditions!');
                    return;
                }

                // Role validation
                if (!roleSelect.value) {
                    e.preventDefault();
                    alert('Please select your role!');
                    return;
                }
            });

            // Initialize input labels
            updateLabelPositions();
        });

        // Toggle password visibility
        function togglePassword(fieldId) {
            const field = document.getElementById(fieldId);
            const icon = field.nextElementSibling.nextElementSibling;
            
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
    </script>

    <style>
        .form-section {
            margin-bottom: 30px;
            padding: 20px;
            background: rgba(248, 249, 250, 0.5);
            border-radius: 15px;
            border-left: 4px solid #667eea;
        }

        .form-section h3 {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 20px;
        }

        textarea {
            width: 100% !important;
            padding: 18px 20px 18px 55px !important;
            border: 2px solid #e1e8ed !important;
            border-radius: 15px !important;
            font-size: 16px !important;
            font-family: 'Poppins', sans-serif !important;
            background: #f8f9fa !important;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
            outline: none !important;
            min-height: 80px !important;
        }

        textarea:focus {
            border-color: #667eea !important;
            background: #ffffff !important;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1) !important;
        }

        .login-card {
            max-height: 90vh;
            overflow-y: auto;
        }

        .login-form {
            max-height: 70vh;
            overflow-y: auto;
            padding: 30px;
        }

        /* Custom scrollbar */
        .login-form::-webkit-scrollbar {
            width: 6px;
        }

        .login-form::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        .login-form::-webkit-scrollbar-thumb {
            background: #667eea;
            border-radius: 10px;
        }

        .login-form::-webkit-scrollbar-thumb:hover {
            background: #5a6fd8;
        }
    </style>
</body>
</html>