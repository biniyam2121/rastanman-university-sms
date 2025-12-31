<?php
require_once '../php/config.php';
require_role('admin');

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add':
                try {
                    $stmt = $pdo->prepare("
                        INSERT INTO courses (course_code, course_name, description, credits, department, semester, academic_year, teacher_id, max_students) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
                    ");
                    $stmt->execute([
                        $_POST['course_code'],
                        $_POST['course_name'],
                        $_POST['description'],
                        $_POST['credits'],
                        $_POST['department'],
                        $_POST['semester'],
                        $_POST['academic_year'],
                        $_POST['teacher_id'] ?: null,
                        $_POST['max_students']
                    ]);
                    
                    log_activity($_SESSION['user_id'], 'Added new course', 'courses', $pdo->lastInsertId());
                    handle_success('Course added successfully!', 'courses.php');
                    
                } catch (PDOException $e) {
                    handle_error('Error adding course: ' . $e->getMessage());
                }
                break;
                
            case 'edit':
                try {
                    $stmt = $pdo->prepare("
                        UPDATE courses SET course_name = ?, description = ?, credits = ?, department = ?, semester = ?, academic_year = ?, teacher_id = ?, max_students = ? 
                        WHERE id = ?
                    ");
                    $stmt->execute([
                        $_POST['course_name'],
                        $_POST['description'],
                        $_POST['credits'],
                        $_POST['department'],
                        $_POST['semester'],
                        $_POST['academic_year'],
                        $_POST['teacher_id'] ?: null,
                        $_POST['max_students'],
                        $_POST['course_id']
                    ]);
                    
                    log_activity($_SESSION['user_id'], 'Updated course', 'courses', $_POST['course_id']);
                    handle_success('Course updated successfully!', 'courses.php');
                    
                } catch (PDOException $e) {
                    handle_error('Error updating course: ' . $e->getMessage());
                }
                break;
                
            case 'delete':
                try {
                    $stmt = $pdo->prepare("DELETE FROM courses WHERE id = ?");
                    $stmt->execute([$_POST['course_id']]);
                    
                    log_activity($_SESSION['user_id'], 'Deleted course', 'courses', $_POST['course_id']);
                    handle_success('Course deleted successfully!', 'courses.php');
                    
                } catch (PDOException $e) {
                    handle_error('Error deleting course: ' . $e->getMessage());
                }
                break;
        }
    }
}

// Get courses list
try {
    $stmt = $pdo->query("SELECT * FROM course_details ORDER BY course_name");
    $courses = $stmt->fetchAll();
} catch (PDOException $e) {
    $error_message = "Database error: " . $e->getMessage();
}

// Get teachers for dropdown
try {
    $stmt = $pdo->query("SELECT t.id, t.teacher_id, u.full_name FROM teachers t JOIN users u ON t.user_id = u.id WHERE u.is_active = 1 ORDER BY u.full_name");
    $teachers = $stmt->fetchAll();
} catch (PDOException $e) {
    $teachers = [];
}

// Get specific course for editing
$edit_course = null;
if (isset($_GET['edit'])) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM courses WHERE id = ?");
        $stmt->execute([$_GET['edit']]);
        $edit_course = $stmt->fetch();
    } catch (PDOException $e) {
        handle_error('Error fetching course data: ' . $e->getMessage());
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Courses - <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="dashboard">
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-brand"><?php echo APP_NAME; ?></div>
            <ul class="nav-menu">
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="students.php">Students</a></li>
                <li><a href="teachers.php">Teachers</a></li>
                <li><a href="courses.php" class="active">Courses</a></li>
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
            <h1 class="page-title">Manage Courses</h1>
            <p class="page-subtitle">Add, edit, and manage course offerings</p>
        </div>

        <?php if (isset($_GET['action']) && $_GET['action'] === 'add' || $edit_course): ?>
            <div class="form-container">
                <h2><?php echo $edit_course ? 'Edit Course' : 'Add New Course'; ?></h2>
                <form method="POST">
                    <input type="hidden" name="action" value="<?php echo $edit_course ? 'edit' : 'add'; ?>">
                    <?php if ($edit_course): ?>
                        <input type="hidden" name="course_id" value="<?php echo $edit_course['id']; ?>">
                    <?php endif; ?>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="course_code">Course Code *</label>
                            <input type="text" id="course_code" name="course_code" required 
                                   value="<?php echo $edit_course ? htmlspecialchars($edit_course['course_code']) : ''; ?>"
                                   <?php echo $edit_course ? 'readonly' : ''; ?>
                                   placeholder="e.g., CS101">
                        </div>
                        <div class="form-group">
                            <label for="course_name">Course Name *</label>
                            <input type="text" id="course_name" name="course_name" required 
                                   value="<?php echo $edit_course ? htmlspecialchars($edit_course['course_name']) : ''; ?>"
                                   placeholder="e.g., Introduction to Programming">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="department">Department *</label>
                            <select id="department" name="department" required>
                                <option value="">Select Department</option>
                                <option value="Computer Science" <?php echo ($edit_course && $edit_course['department'] === 'Computer Science') ? 'selected' : ''; ?>>Computer Science</option>
                                <option value="Mathematics" <?php echo ($edit_course && $edit_course['department'] === 'Mathematics') ? 'selected' : ''; ?>>Mathematics</option>
                                <option value="Physics" <?php echo ($edit_course && $edit_course['department'] === 'Physics') ? 'selected' : ''; ?>>Physics</option>
                                <option value="Chemistry" <?php echo ($edit_course && $edit_course['department'] === 'Chemistry') ? 'selected' : ''; ?>>Chemistry</option>
                                <option value="Biology" <?php echo ($edit_course && $edit_course['department'] === 'Biology') ? 'selected' : ''; ?>>Biology</option>
                                <option value="English" <?php echo ($edit_course && $edit_course['department'] === 'English') ? 'selected' : ''; ?>>English</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="credits">Credits *</label>
                            <input type="number" id="credits" name="credits" required min="1" max="6" 
                                   value="<?php echo $edit_course ? $edit_course['credits'] : '3'; ?>">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="semester">Semester *</label>
                            <select id="semester" name="semester" required>
                                <option value="">Select Semester</option>
                                <option value="Fall" <?php echo ($edit_course && $edit_course['semester'] === 'Fall') ? 'selected' : ''; ?>>Fall</option>
                                <option value="Spring" <?php echo ($edit_course && $edit_course['semester'] === 'Spring') ? 'selected' : ''; ?>>Spring</option>
                                <option value="Summer" <?php echo ($edit_course && $edit_course['semester'] === 'Summer') ? 'selected' : ''; ?>>Summer</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="academic_year">Academic Year *</label>
                            <input type="text" id="academic_year" name="academic_year" required 
                                   value="<?php echo $edit_course ? htmlspecialchars($edit_course['academic_year']) : '2024/25'; ?>"
                                   placeholder="e.g., 2024/25">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="teacher_id">Assigned Teacher</label>
                            <select id="teacher_id" name="teacher_id">
                                <option value="">Select Teacher (Optional)</option>
                                <?php foreach ($teachers as $teacher): ?>
                                    <option value="<?php echo $teacher['id']; ?>" 
                                            <?php echo ($edit_course && $edit_course['teacher_id'] == $teacher['id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($teacher['teacher_id'] . ' - ' . $teacher['full_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="max_students">Max Students</label>
                            <input type="number" id="max_students" name="max_students" min="1" 
                                   value="<?php echo $edit_course ? $edit_course['max_students'] : '50'; ?>">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group form-group-full">
                            <label for="description">Description</label>
                            <textarea id="description" name="description" rows="4" 
                                      placeholder="Course description and objectives"><?php echo $edit_course ? htmlspecialchars($edit_course['description']) : ''; ?></textarea>
                        </div>
                    </div>
                    
                    <div style="margin-top: 20px;">
                        <button type="submit" class="btn btn-primary"><?php echo $edit_course ? 'Update Course' : 'Add Course'; ?></button>
                        <a href="courses.php" class="btn" style="margin-left: 10px;">Cancel</a>
                    </div>
                </form>
            </div>
        <?php else: ?>
            <div class="table-container">
                <div class="table-header">
                    <h2 class="table-title">Courses List</h2>
                    <a href="courses.php?action=add" class="btn btn-primary">Add New Course</a>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>Course Code</th>
                            <th>Course Name</th>
                            <th>Department</th>
                            <th>Credits</th>
                            <th>Teacher</th>
                            <th>Enrolled</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($courses)): ?>
                            <?php foreach ($courses as $course): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($course['course_code']); ?></td>
                                    <td><?php echo htmlspecialchars($course['course_name']); ?></td>
                                    <td><?php echo htmlspecialchars($course['department']); ?></td>
                                    <td><?php echo $course['credits']; ?></td>
                                    <td><?php echo htmlspecialchars($course['teacher_name'] ?? 'Not Assigned'); ?></td>
                                    <td><?php echo $course['enrolled_students']; ?>/<?php echo $course['max_students']; ?></td>
                                    <td>
                                        <a href="courses.php?edit=<?php echo $course['id']; ?>" class="btn btn-sm btn-primary">Edit</a>
                                        <form method="POST" style="display: inline;">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="course_id" value="<?php echo $course['id']; ?>">
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure? This will also remove all enrollments and attendance records.')">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" style="text-align: center;">No courses found</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </main>

    <script src="../assets/js/main.js"></script>
    <style>
        textarea {
            width: 100%;
            padding: 12px;
            border: 2px solid #e1e8ed;
            border-radius: 5px;
            font-size: 14px;
            font-family: inherit;
            resize: vertical;
            transition: border-color 0.3s;
        }
        
        textarea:focus {
            outline: none;
            border-color: #3498db;
        }
    </style>
</body>
</html>