<?php
require_once '../php/config.php';
require_role('admin');

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add':
                try {
                    $pdo->beginTransaction();
                    
                    // Insert user
                    $stmt = $pdo->prepare("
                        INSERT INTO users (username, password, role, email, full_name, phone, address) 
                        VALUES (?, ?, 'student', ?, ?, ?, ?)
                    ");
                    $stmt->execute([
                        $_POST['username'],
                        hash_password($_POST['password']),
                        $_POST['email'],
                        $_POST['full_name'],
                        $_POST['phone'],
                        $_POST['address']
                    ]);
                    
                    $user_id = $pdo->lastInsertId();
                    
                    // Insert student profile
                    $stmt = $pdo->prepare("
                        INSERT INTO students (user_id, student_id, department, year_of_study, enrollment_date, date_of_birth, gender, guardian_name, guardian_phone, emergency_contact) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                    ");
                    $stmt->execute([
                        $user_id,
                        $_POST['student_id'],
                        $_POST['department'],
                        $_POST['year_of_study'],
                        $_POST['enrollment_date'],
                        $_POST['date_of_birth'],
                        $_POST['gender'],
                        $_POST['guardian_name'],
                        $_POST['guardian_phone'],
                        $_POST['emergency_contact']
                    ]);
                    
                    $pdo->commit();
                    log_activity($_SESSION['user_id'], 'Added new student', 'students', $user_id);
                    handle_success('Student added successfully!', 'students.php');
                    
                } catch (PDOException $e) {
                    $pdo->rollBack();
                    handle_error('Error adding student: ' . $e->getMessage());
                }
                break;
                
            case 'edit':
                try {
                    $pdo->beginTransaction();
                    
                    // Update user
                    $stmt = $pdo->prepare("
                        UPDATE users SET email = ?, full_name = ?, phone = ?, address = ? 
                        WHERE id = ?
                    ");
                    $stmt->execute([
                        $_POST['email'],
                        $_POST['full_name'],
                        $_POST['phone'],
                        $_POST['address'],
                        $_POST['user_id']
                    ]);
                    
                    // Update student profile
                    $stmt = $pdo->prepare("
                        UPDATE students SET department = ?, year_of_study = ?, date_of_birth = ?, gender = ?, guardian_name = ?, guardian_phone = ?, emergency_contact = ? 
                        WHERE user_id = ?
                    ");
                    $stmt->execute([
                        $_POST['department'],
                        $_POST['year_of_study'],
                        $_POST['date_of_birth'],
                        $_POST['gender'],
                        $_POST['guardian_name'],
                        $_POST['guardian_phone'],
                        $_POST['emergency_contact'],
                        $_POST['user_id']
                    ]);
                    
                    $pdo->commit();
                    log_activity($_SESSION['user_id'], 'Updated student', 'students', $_POST['user_id']);
                    handle_success('Student updated successfully!', 'students.php');
                    
                } catch (PDOException $e) {
                    $pdo->rollBack();
                    handle_error('Error updating student: ' . $e->getMessage());
                }
                break;
                
            case 'delete':
                try {
                    $stmt = $pdo->prepare("UPDATE users SET is_active = 0 WHERE id = ?");
                    $stmt->execute([$_POST['user_id']]);
                    
                    log_activity($_SESSION['user_id'], 'Deactivated student', 'users', $_POST['user_id']);
                    handle_success('Student deactivated successfully!', 'students.php');
                    
                } catch (PDOException $e) {
                    handle_error('Error deactivating student: ' . $e->getMessage());
                }
                break;
        }
    }
}

// Get students list
try {
    $stmt = $pdo->query("SELECT * FROM student_details ORDER BY full_name");
    $students = $stmt->fetchAll();
} catch (PDOException $e) {
    $error_message = "Database error: " . $e->getMessage();
}

// Get specific student for editing
$edit_student = null;
if (isset($_GET['edit'])) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM student_details WHERE user_id = ?");
        $stmt->execute([$_GET['edit']]);
        $edit_student = $stmt->fetch();
    } catch (PDOException $e) {
        handle_error('Error fetching student data: ' . $e->getMessage());
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Students - <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="dashboard">
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-brand"><?php echo APP_NAME; ?></div>
            <ul class="nav-menu">
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="students.php" class="active">Students</a></li>
                <li><a href="teachers.php">Teachers</a></li>
                <li><a href="courses.php">Courses</a></li>
                <li><a href="attendance.php">Attendance</a></li>
                <li><a href="reports.php">Reports</a></li>
            </ul>
            <div class="nav-user">
                <span>Welcome, <?php echo $_SESSION['full_name']; ?></span>
                <a href="../php/logout.php" class="logout-btn">Logout</a>
            </div>
        </div>
    </nav>

    <main class="main-content">
        <?php display_alerts(); ?>
        
        <div class="page-header">
            <h1 class="page-title">Manage Students</h1>
            <p class="page-subtitle">Add, edit, and manage student records</p>
        </div>

        <?php if (isset($_GET['action']) && $_GET['action'] === 'add' || $edit_student): ?>
            <div class="form-container">
                <h2><?php echo $edit_student ? 'Edit Student' : 'Add New Student'; ?></h2>
                <form method="POST">
                    <input type="hidden" name="action" value="<?php echo $edit_student ? 'edit' : 'add'; ?>">
                    <?php if ($edit_student): ?>
                        <input type="hidden" name="user_id" value="<?php echo $edit_student['user_id']; ?>">
                    <?php endif; ?>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="full_name">Full Name *</label>
                            <input type="text" id="full_name" name="full_name" required 
                                   value="<?php echo $edit_student ? htmlspecialchars($edit_student['full_name']) : ''; ?>">
                        </div>
                        <div class="form-group">
                            <label for="student_id">Student ID *</label>
                            <input type="text" id="student_id" name="student_id" required 
                                   value="<?php echo $edit_student ? htmlspecialchars($edit_student['student_id']) : ''; ?>"
                                   <?php echo $edit_student ? 'readonly' : ''; ?>>
                        </div>
                    </div>
                    
                    <?php if (!$edit_student): ?>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="username">Username *</label>
                            <input type="text" id="username" name="username" required>
                        </div>
                        <div class="form-group">
                            <label for="password">Password *</label>
                            <input type="password" id="password" name="password" required>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="email">Email *</label>
                            <input type="email" id="email" name="email" required 
                                   value="<?php echo $edit_student ? htmlspecialchars($edit_student['email']) : ''; ?>">
                        </div>
                        <div class="form-group">
                            <label for="phone">Phone</label>
                            <input type="tel" id="phone" name="phone" 
                                   value="<?php echo $edit_student ? htmlspecialchars($edit_student['phone']) : ''; ?>">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="department">Department *</label>
                            <select id="department" name="department" required>
                                <option value="">Select Department</option>
                                <option value="Computer Science" <?php echo ($edit_student && $edit_student['department'] === 'Computer Science') ? 'selected' : ''; ?>>Computer Science</option>
                                <option value="Mathematics" <?php echo ($edit_student && $edit_student['department'] === 'Mathematics') ? 'selected' : ''; ?>>Mathematics</option>
                                <option value="Physics" <?php echo ($edit_student && $edit_student['department'] === 'Physics') ? 'selected' : ''; ?>>Physics</option>
                                <option value="Chemistry" <?php echo ($edit_student && $edit_student['department'] === 'Chemistry') ? 'selected' : ''; ?>>Chemistry</option>
                                <option value="Biology" <?php echo ($edit_student && $edit_student['department'] === 'Biology') ? 'selected' : ''; ?>>Biology</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="year_of_study">Year of Study *</label>
                            <select id="year_of_study" name="year_of_study" required>
                                <option value="">Select Year</option>
                                <option value="1" <?php echo ($edit_student && $edit_student['year_of_study'] == 1) ? 'selected' : ''; ?>>1st Year</option>
                                <option value="2" <?php echo ($edit_student && $edit_student['year_of_study'] == 2) ? 'selected' : ''; ?>>2nd Year</option>
                                <option value="3" <?php echo ($edit_student && $edit_student['year_of_study'] == 3) ? 'selected' : ''; ?>>3rd Year</option>
                                <option value="4" <?php echo ($edit_student && $edit_student['year_of_study'] == 4) ? 'selected' : ''; ?>>4th Year</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="date_of_birth">Date of Birth</label>
                            <input type="date" id="date_of_birth" name="date_of_birth" 
                                   value="<?php echo $edit_student ? $edit_student['date_of_birth'] : ''; ?>">
                        </div>
                        <div class="form-group">
                            <label for="gender">Gender</label>
                            <select id="gender" name="gender">
                                <option value="">Select Gender</option>
                                <option value="Male" <?php echo ($edit_student && $edit_student['gender'] === 'Male') ? 'selected' : ''; ?>>Male</option>
                                <option value="Female" <?php echo ($edit_student && $edit_student['gender'] === 'Female') ? 'selected' : ''; ?>>Female</option>
                                <option value="Other" <?php echo ($edit_student && $edit_student['gender'] === 'Other') ? 'selected' : ''; ?>>Other</option>
                            </select>
                        </div>
                    </div>
                    
                    <?php if (!$edit_student): ?>
                    <div class="form-row">
                        <div class="form-group form-group-full">
                            <label for="enrollment_date">Enrollment Date *</label>
                            <input type="date" id="enrollment_date" name="enrollment_date" required>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="guardian_name">Guardian Name</label>
                            <input type="text" id="guardian_name" name="guardian_name" 
                                   value="<?php echo $edit_student ? htmlspecialchars($edit_student['guardian_name']) : ''; ?>">
                        </div>
                        <div class="form-group">
                            <label for="guardian_phone">Guardian Phone</label>
                            <input type="tel" id="guardian_phone" name="guardian_phone" 
                                   value="<?php echo $edit_student ? htmlspecialchars($edit_student['guardian_phone']) : ''; ?>">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="emergency_contact">Emergency Contact</label>
                            <input type="tel" id="emergency_contact" name="emergency_contact" 
                                   value="<?php echo $edit_student ? htmlspecialchars($edit_student['emergency_contact']) : ''; ?>">
                        </div>
                        <div class="form-group">
                            <label for="address">Address</label>
                            <input type="text" id="address" name="address" 
                                   value="<?php echo $edit_student ? htmlspecialchars($edit_student['address']) : ''; ?>">
                        </div>
                    </div>
                    
                    <div style="margin-top: 20px;">
                        <button type="submit" class="btn btn-primary"><?php echo $edit_student ? 'Update Student' : 'Add Student'; ?></button>
                        <a href="students.php" class="btn" style="margin-left: 10px;">Cancel</a>
                    </div>
                </form>
            </div>
        <?php else: ?>
            <div class="table-container">
                <div class="table-header">
                    <h2 class="table-title">Students List</h2>
                    <a href="students.php?action=add" class="btn btn-primary">Add New Student</a>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>Student ID</th>
                            <th>Full Name</th>
                            <th>Email</th>
                            <th>Department</th>
                            <th>Year</th>
                            <th>Phone</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($students)): ?>
                            <?php foreach ($students as $student): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($student['student_id']); ?></td>
                                    <td><?php echo htmlspecialchars($student['full_name']); ?></td>
                                    <td><?php echo htmlspecialchars($student['email']); ?></td>
                                    <td><?php echo htmlspecialchars($student['department']); ?></td>
                                    <td><?php echo $student['year_of_study']; ?></td>
                                    <td><?php echo htmlspecialchars($student['phone']); ?></td>
                                    <td>
                                        <a href="students.php?edit=<?php echo $student['user_id']; ?>" class="btn btn-sm btn-primary">Edit</a>
                                        <form method="POST" style="display: inline;">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="user_id" value="<?php echo $student['user_id']; ?>">
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" style="text-align: center;">No students found</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </main>

    <script src="../assets/js/main.js"></script>
</body>
</html>