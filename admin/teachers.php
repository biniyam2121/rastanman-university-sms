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
                        VALUES (?, ?, 'teacher', ?, ?, ?, ?)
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
                    
                    // Insert teacher profile
                    $stmt = $pdo->prepare("
                        INSERT INTO teachers (user_id, teacher_id, department, qualification, specialization, hire_date, salary, office_location) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
                    ");
                    $stmt->execute([
                        $user_id,
                        $_POST['teacher_id'],
                        $_POST['department'],
                        $_POST['qualification'],
                        $_POST['specialization'],
                        $_POST['hire_date'],
                        $_POST['salary'],
                        $_POST['office_location']
                    ]);
                    
                    $pdo->commit();
                    log_activity($_SESSION['user_id'], 'Added new teacher', 'teachers', $user_id);
                    handle_success('Teacher added successfully!', 'teachers.php');
                    
                } catch (PDOException $e) {
                    $pdo->rollBack();
                    handle_error('Error adding teacher: ' . $e->getMessage());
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
                    
                    // Update teacher profile
                    $stmt = $pdo->prepare("
                        UPDATE teachers SET department = ?, qualification = ?, specialization = ?, hire_date = ?, salary = ?, office_location = ? 
                        WHERE user_id = ?
                    ");
                    $stmt->execute([
                        $_POST['department'],
                        $_POST['qualification'],
                        $_POST['specialization'],
                        $_POST['hire_date'],
                        $_POST['salary'],
                        $_POST['office_location'],
                        $_POST['user_id']
                    ]);
                    
                    $pdo->commit();
                    log_activity($_SESSION['user_id'], 'Updated teacher', 'teachers', $_POST['user_id']);
                    handle_success('Teacher updated successfully!', 'teachers.php');
                    
                } catch (PDOException $e) {
                    $pdo->rollBack();
                    handle_error('Error updating teacher: ' . $e->getMessage());
                }
                break;
                
            case 'delete':
                try {
                    $stmt = $pdo->prepare("UPDATE users SET is_active = 0 WHERE id = ?");
                    $stmt->execute([$_POST['user_id']]);
                    
                    log_activity($_SESSION['user_id'], 'Deactivated teacher', 'users', $_POST['user_id']);
                    handle_success('Teacher deactivated successfully!', 'teachers.php');
                    
                } catch (PDOException $e) {
                    handle_error('Error deactivating teacher: ' . $e->getMessage());
                }
                break;
        }
    }
}

// Get teachers list
try {
    $stmt = $pdo->query("SELECT * FROM teacher_details ORDER BY full_name");
    $teachers = $stmt->fetchAll();
} catch (PDOException $e) {
    $error_message = "Database error: " . $e->getMessage();
}

// Get specific teacher for editing
$edit_teacher = null;
if (isset($_GET['edit'])) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM teacher_details WHERE user_id = ?");
        $stmt->execute([$_GET['edit']]);
        $edit_teacher = $stmt->fetch();
    } catch (PDOException $e) {
        handle_error('Error fetching teacher data: ' . $e->getMessage());
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Teachers - <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="dashboard">
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-brand"><?php echo APP_NAME; ?></div>
            <ul class="nav-menu">
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="students.php">Students</a></li>
                <li><a href="teachers.php" class="active">Teachers</a></li>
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
            <h1 class="page-title">Manage Teachers</h1>
            <p class="page-subtitle">Add, edit, and manage teacher records</p>
        </div>

        <?php if (isset($_GET['action']) && $_GET['action'] === 'add' || $edit_teacher): ?>
            <div class="form-container">
                <h2><?php echo $edit_teacher ? 'Edit Teacher' : 'Add New Teacher'; ?></h2>
                <form method="POST">
                    <input type="hidden" name="action" value="<?php echo $edit_teacher ? 'edit' : 'add'; ?>">
                    <?php if ($edit_teacher): ?>
                        <input type="hidden" name="user_id" value="<?php echo $edit_teacher['user_id']; ?>">
                    <?php endif; ?>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="full_name">Full Name *</label>
                            <input type="text" id="full_name" name="full_name" required 
                                   value="<?php echo $edit_teacher ? htmlspecialchars($edit_teacher['full_name']) : ''; ?>">
                        </div>
                        <div class="form-group">
                            <label for="teacher_id">Teacher ID *</label>
                            <input type="text" id="teacher_id" name="teacher_id" required 
                                   value="<?php echo $edit_teacher ? htmlspecialchars($edit_teacher['teacher_id']) : ''; ?>"
                                   <?php echo $edit_teacher ? 'readonly' : ''; ?>>
                        </div>
                    </div>
                    
                    <?php if (!$edit_teacher): ?>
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
                                   value="<?php echo $edit_teacher ? htmlspecialchars($edit_teacher['email']) : ''; ?>">
                        </div>
                        <div class="form-group">
                            <label for="phone">Phone</label>
                            <input type="tel" id="phone" name="phone" 
                                   value="<?php echo $edit_teacher ? htmlspecialchars($edit_teacher['phone']) : ''; ?>">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="department">Department *</label>
                            <select id="department" name="department" required>
                                <option value="">Select Department</option>
                                <option value="Computer Science" <?php echo ($edit_teacher && $edit_teacher['department'] === 'Computer Science') ? 'selected' : ''; ?>>Computer Science</option>
                                <option value="Mathematics" <?php echo ($edit_teacher && $edit_teacher['department'] === 'Mathematics') ? 'selected' : ''; ?>>Mathematics</option>
                                <option value="Physics" <?php echo ($edit_teacher && $edit_teacher['department'] === 'Physics') ? 'selected' : ''; ?>>Physics</option>
                                <option value="Chemistry" <?php echo ($edit_teacher && $edit_teacher['department'] === 'Chemistry') ? 'selected' : ''; ?>>Chemistry</option>
                                <option value="Biology" <?php echo ($edit_teacher && $edit_teacher['department'] === 'Biology') ? 'selected' : ''; ?>>Biology</option>
                                <option value="English" <?php echo ($edit_teacher && $edit_teacher['department'] === 'English') ? 'selected' : ''; ?>>English</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="qualification">Qualification *</label>
                            <input type="text" id="qualification" name="qualification" required 
                                   value="<?php echo $edit_teacher ? htmlspecialchars($edit_teacher['qualification']) : ''; ?>"
                                   placeholder="e.g., PhD in Computer Science">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="specialization">Specialization</label>
                            <input type="text" id="specialization" name="specialization" 
                                   value="<?php echo $edit_teacher ? htmlspecialchars($edit_teacher['specialization']) : ''; ?>"
                                   placeholder="e.g., Software Engineering">
                        </div>
                        <div class="form-group">
                            <label for="hire_date">Hire Date</label>
                            <input type="date" id="hire_date" name="hire_date" 
                                   value="<?php echo $edit_teacher ? $edit_teacher['hire_date'] : ''; ?>">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="salary">Salary</label>
                            <input type="number" id="salary" name="salary" step="0.01" 
                                   value="<?php echo $edit_teacher ? $edit_teacher['salary'] : ''; ?>"
                                   placeholder="Monthly salary">
                        </div>
                        <div class="form-group">
                            <label for="office_location">Office Location</label>
                            <input type="text" id="office_location" name="office_location" 
                                   value="<?php echo $edit_teacher ? htmlspecialchars($edit_teacher['office_location']) : ''; ?>"
                                   placeholder="e.g., Building A, Room 201">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group form-group-full">
                            <label for="address">Address</label>
                            <input type="text" id="address" name="address" 
                                   value="<?php echo $edit_teacher ? htmlspecialchars($edit_teacher['address']) : ''; ?>">
                        </div>
                    </div>
                    
                    <div style="margin-top: 20px;">
                        <button type="submit" class="btn btn-primary"><?php echo $edit_teacher ? 'Update Teacher' : 'Add Teacher'; ?></button>
                        <a href="teachers.php" class="btn" style="margin-left: 10px;">Cancel</a>
                    </div>
                </form>
            </div>
        <?php else: ?>
            <div class="table-container">
                <div class="table-header">
                    <h2 class="table-title">Teachers List</h2>
                    <a href="teachers.php?action=add" class="btn btn-primary">Add New Teacher</a>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>Teacher ID</th>
                            <th>Full Name</th>
                            <th>Email</th>
                            <th>Department</th>
                            <th>Qualification</th>
                            <th>Phone</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($teachers)): ?>
                            <?php foreach ($teachers as $teacher): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($teacher['teacher_id']); ?></td>
                                    <td><?php echo htmlspecialchars($teacher['full_name']); ?></td>
                                    <td><?php echo htmlspecialchars($teacher['email']); ?></td>
                                    <td><?php echo htmlspecialchars($teacher['department']); ?></td>
                                    <td><?php echo htmlspecialchars($teacher['qualification']); ?></td>
                                    <td><?php echo htmlspecialchars($teacher['phone']); ?></td>
                                    <td>
                                        <a href="teachers.php?edit=<?php echo $teacher['user_id']; ?>" class="btn btn-sm btn-primary">Edit</a>
                                        <form method="POST" style="display: inline;">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="user_id" value="<?php echo $teacher['user_id']; ?>">
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" style="text-align: center;">No teachers found</td>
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