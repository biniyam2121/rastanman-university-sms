<?php
session_start();
require_once '../php/config.php';

// Check if user is admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}

$username = $_SESSION['username'] ?? 'admin';
$full_name = $_SESSION['full_name'] ?? 'Administrator';

// Handle department actions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    try {
        if ($_POST['action'] === 'add_department') {
            $name = trim($_POST['name']);
            $code = strtoupper(trim($_POST['code']));
            $description = trim($_POST['description']);
            
            // Validation
            if (empty($name) || empty($code)) {
                $_SESSION['error'] = "Department name and code are required.";
            } else {
                // Check if department already exists
                $stmt = $pdo->prepare("SELECT id FROM departments WHERE name = ? OR code = ?");
                $stmt->execute([$name, $code]);
                
                if ($stmt->rowCount() > 0) {
                    $_SESSION['error'] = "Department name or code already exists.";
                } else {
                    // Add new department
                    $stmt = $pdo->prepare("INSERT INTO departments (name, code, description) VALUES (?, ?, ?)");
                    $stmt->execute([$name, $code, $description]);
                    $_SESSION['success'] = "Department '$name' added successfully!";
                }
            }
            
        } elseif ($_POST['action'] === 'update_department') {
            $id = (int)$_POST['id'];
            $name = trim($_POST['name']);
            $code = strtoupper(trim($_POST['code']));
            $description = trim($_POST['description']);
            
            if (empty($name) || empty($code)) {
                $_SESSION['error'] = "Department name and code are required.";
            } else {
                // Check if name/code conflicts with other departments
                $stmt = $pdo->prepare("SELECT id FROM departments WHERE (name = ? OR code = ?) AND id != ?");
                $stmt->execute([$name, $code, $id]);
                
                if ($stmt->rowCount() > 0) {
                    $_SESSION['error'] = "Department name or code already exists.";
                } else {
                    // Update department
                    $stmt = $pdo->prepare("UPDATE departments SET name = ?, code = ?, description = ? WHERE id = ?");
                    $stmt->execute([$name, $code, $description, $id]);
                    $_SESSION['success'] = "Department updated successfully!";
                }
            }
            
        } elseif ($_POST['action'] === 'delete_department') {
            $id = (int)$_POST['id'];
            
            // Check if department has students or teachers
            $stmt = $pdo->prepare("SELECT COUNT(*) as student_count FROM students WHERE department_id = ?");
            $stmt->execute([$id]);
            $studentCount = $stmt->fetch()['student_count'];
            
            $stmt = $pdo->prepare("SELECT COUNT(*) as teacher_count FROM teachers WHERE department_id = ?");
            $stmt->execute([$id]);
            $teacherCount = $stmt->fetch()['teacher_count'];
            
            if ($studentCount > 0 || $teacherCount > 0) {
                $_SESSION['error'] = "Cannot delete department. It has $studentCount students and $teacherCount teachers assigned.";
            } else {
                // Delete department
                $stmt = $pdo->prepare("DELETE FROM departments WHERE id = ?");
                $stmt->execute([$id]);
                $_SESSION['success'] = "Department deleted successfully!";
            }
        }
        
    } catch (Exception $e) {
        $_SESSION['error'] = "Action failed: " . $e->getMessage();
    }
    
    header("Location: department_management.php");
    exit();
}

// Get all departments with statistics
$stmt = $pdo->query("
    SELECT d.*, 
           COUNT(DISTINCT s.id) as student_count,
           COUNT(DISTINCT t.id) as teacher_count
    FROM departments d
    LEFT JOIN students s ON d.id = s.department_id
    LEFT JOIN teachers t ON d.id = t.department_id
    GROUP BY d.id
    ORDER BY d.name
");
$departments = $stmt->fetchAll();

// Get total statistics
$totalDepartments = count($departments);
$totalStudents = array_sum(array_column($departments, 'student_count'));
$totalTeachers = array_sum(array_column($departments, 'teacher_count'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Department Management - Rastanman University SMS</title>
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
                <li><a href="students.php"><span><i class="fas fa-user-graduate"></i> Students</span></a></li>
                <li><a href="teachers.php"><span><i class="fas fa-chalkboard-teacher"></i> Teachers</span></a></li>
                <li><a href="courses.php"><span><i class="fas fa-book"></i> Courses</span></a></li>
                <li><a href="department_management.php" class="active"><span><i class="fas fa-building"></i> Departments</span></a></li>
                <li><a href="simple_user_management.php"><span><i class="fas fa-users-cog"></i> Users</span></a></li>
                <li><a href="reports.php"><span><i class="fas fa-chart-bar"></i> Reports</span></a></li>
            </ul>
            <div class="nav-user">
                <span><i class="fas fa-user-shield"></i> <?php echo htmlspecialchars($full_name); ?></span>
                <a href="../php/logout.php" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>
    </nav>

    <main class="main-content" style="padding: 40px; background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%); min-height: 100vh;">
        <div class="page-header" style="text-align: center; margin-bottom: 40px;">
            <h1 class="page-title" style="font-size: 48px; color: #2c3e50; margin-bottom: 10px;">
                <i class="fas fa-building"></i>
                Department Management
            </h1>
            <p class="page-subtitle" style="font-size: 18px; color: #666;">Manage university departments and academic divisions</p>
        </div>

        <!-- Statistics -->
        <div class="stats-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px;">
            <div class="stat-card" style="background: linear-gradient(135deg, #667eea, #764ba2); color: white; padding: 25px; border-radius: 15px; text-align: center;">
                <div style="font-size: 36px; margin-bottom: 10px;"><i class="fas fa-building"></i></div>
                <div style="font-size: 28px; font-weight: bold;"><?php echo $totalDepartments; ?></div>
                <div style="font-size: 14px;">Total Departments</div>
            </div>
            <div class="stat-card" style="background: linear-gradient(135deg, #28a745, #20c997); color: white; padding: 25px; border-radius: 15px; text-align: center;">
                <div style="font-size: 36px; margin-bottom: 10px;"><i class="fas fa-user-graduate"></i></div>
                <div style="font-size: 28px; font-weight: bold;"><?php echo $totalStudents; ?></div>
                <div style="font-size: 14px;">Total Students</div>
            </div>
            <div class="stat-card" style="background: linear-gradient(135deg, #007bff, #0056b3); color: white; padding: 25px; border-radius: 15px; text-align: center;">
                <div style="font-size: 36px; margin-bottom: 10px;"><i class="fas fa-chalkboard-teacher"></i></div>
                <div style="font-size: 28px; font-weight: bold;"><?php echo $totalTeachers; ?></div>
                <div style="font-size: 14px;">Total Teachers</div>
            </div>
        </div>

        <!-- Messages -->
        <?php if (isset($_SESSION['success'])): ?>
            <div style="background: linear-gradient(135deg, #43e97b, #38f9d7); color: white; padding: 15px; border-radius: 10px; margin-bottom: 20px; text-align: center;">
                <i class="fas fa-check-circle"></i>
                <?php echo htmlspecialchars($_SESSION['success']); ?>
            </div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <div style="background: linear-gradient(135deg, #fa709a, #fee140); color: white; padding: 15px; border-radius: 10px; margin-bottom: 20px; text-align: center;">
                <i class="fas fa-exclamation-triangle"></i>
                <?php echo htmlspecialchars($_SESSION['error']); ?>
            </div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <!-- Add New Department -->
        <div style="background: white; padding: 30px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); margin-bottom: 30px;">
            <h2 style="color: #2c3e50; margin-bottom: 25px; display: flex; align-items: center; gap: 10px;">
                <i class="fas fa-plus-circle" style="color: #28a745;"></i>
                Add New Department
            </h2>

            <form method="POST" style="display: grid; grid-template-columns: 1fr 1fr 2fr auto; gap: 15px; align-items: end;">
                <input type="hidden" name="action" value="add_department">
                
                <div>
                    <label style="display: block; margin-bottom: 5px; color: #2c3e50; font-weight: bold;">Department Name</label>
                    <input type="text" name="name" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;" placeholder="e.g., Information Systems">
                </div>
                
                <div>
                    <label style="display: block; margin-bottom: 5px; color: #2c3e50; font-weight: bold;">Department Code</label>
                    <input type="text" name="code" required maxlength="10" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; text-transform: uppercase;" placeholder="e.g., IS">
                </div>
                
                <div>
                    <label style="display: block; margin-bottom: 5px; color: #2c3e50; font-weight: bold;">Description</label>
                    <input type="text" name="description" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;" placeholder="Brief description of the department">
                </div>
                
                <button type="submit" style="background: linear-gradient(135deg, #28a745, #20c997); color: white; border: none; padding: 12px 20px; border-radius: 5px; cursor: pointer; font-weight: bold;">
                    <i class="fas fa-plus"></i> Add Department
                </button>
            </form>
        </div>

        <!-- Departments List -->
        <div style="background: white; padding: 30px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
            <h2 style="color: #2c3e50; margin-bottom: 25px; display: flex; align-items: center; gap: 10px;">
                <i class="fas fa-list" style="color: #667eea;"></i>
                All Departments (<?php echo count($departments); ?>)
            </h2>

            <?php if (!empty($departments)): ?>
                <div style="overflow-x: auto;">
                    <table style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="background: linear-gradient(135deg, #667eea, #764ba2); color: white;">
                                <th style="padding: 15px; text-align: left; border-radius: 10px 0 0 0;">Department</th>
                                <th style="padding: 15px; text-align: left;">Code</th>
                                <th style="padding: 15px; text-align: left;">Description</th>
                                <th style="padding: 15px; text-align: center;">Students</th>
                                <th style="padding: 15px; text-align: center;">Teachers</th>
                                <th style="padding: 15px; text-align: center; border-radius: 0 10px 0 0;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($departments as $dept): ?>
                                <tr style="border-bottom: 1px solid #eee;" id="dept-row-<?php echo $dept['id']; ?>">
                                    <td style="padding: 15px;">
                                        <div style="display: flex; align-items: center; gap: 10px;">
                                            <div style="width: 40px; height: 40px; background: linear-gradient(135deg, #667eea, #764ba2); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white;">
                                                <i class="fas fa-building"></i>
                                            </div>
                                            <div>
                                                <strong><?php echo htmlspecialchars($dept['name']); ?></strong>
                                            </div>
                                        </div>
                                    </td>
                                    <td style="padding: 15px;">
                                        <span style="background: #667eea; color: white; padding: 5px 10px; border-radius: 15px; font-size: 12px; font-weight: bold;">
                                            <?php echo htmlspecialchars($dept['code']); ?>
                                        </span>
                                    </td>
                                    <td style="padding: 15px;">
                                        <?php echo htmlspecialchars($dept['description'] ?: 'No description'); ?>
                                    </td>
                                    <td style="padding: 15px; text-align: center;">
                                        <span style="background: #28a745; color: white; padding: 5px 10px; border-radius: 15px; font-size: 12px;">
                                            <?php echo $dept['student_count']; ?>
                                        </span>
                                    </td>
                                    <td style="padding: 15px; text-align: center;">
                                        <span style="background: #007bff; color: white; padding: 5px 10px; border-radius: 15px; font-size: 12px;">
                                            <?php echo $dept['teacher_count']; ?>
                                        </span>
                                    </td>
                                    <td style="padding: 15px; text-align: center;">
                                        <div style="display: flex; gap: 5px; justify-content: center;">
                                            <button onclick="editDepartment(<?php echo $dept['id']; ?>, '<?php echo htmlspecialchars($dept['name']); ?>', '<?php echo htmlspecialchars($dept['code']); ?>', '<?php echo htmlspecialchars($dept['description']); ?>')" style="background: #ffc107; color: #212529; border: none; padding: 6px 10px; border-radius: 4px; cursor: pointer;" title="Edit Department">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            
                                            <?php if ($dept['student_count'] == 0 && $dept['teacher_count'] == 0): ?>
                                                <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this department?')">
                                                    <input type="hidden" name="action" value="delete_department">
                                                    <input type="hidden" name="id" value="<?php echo $dept['id']; ?>">
                                                    <button type="submit" style="background: #dc3545; color: white; border: none; padding: 6px 10px; border-radius: 4px; cursor: pointer;" title="Delete Department">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            <?php else: ?>
                                                <button disabled style="background: #6c757d; color: white; border: none; padding: 6px 10px; border-radius: 4px; cursor: not-allowed;" title="Cannot delete - has students/teachers">
                                                    <i class="fas fa-lock"></i>
                                                </button>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div style="text-align: center; padding: 40px; color: #666;">
                    <i class="fas fa-building" style="font-size: 48px; margin-bottom: 20px;"></i>
                    <h3>No Departments Found</h3>
                    <p>Add your first department using the form above.</p>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <!-- Edit Department Modal -->
    <div id="editModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000;">
        <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background: white; padding: 30px; border-radius: 15px; width: 90%; max-width: 500px;">
            <h3 style="color: #2c3e50; margin-bottom: 20px;">
                <i class="fas fa-edit" style="color: #ffc107;"></i>
                Edit Department
            </h3>
            <form method="POST">
                <input type="hidden" name="action" value="update_department">
                <input type="hidden" name="id" id="editId">
                
                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 5px; color: #2c3e50; font-weight: bold;">Department Name:</label>
                    <input type="text" name="name" id="editName" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                </div>
                
                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 5px; color: #2c3e50; font-weight: bold;">Department Code:</label>
                    <input type="text" name="code" id="editCode" required maxlength="10" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; text-transform: uppercase;">
                </div>
                
                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 5px; color: #2c3e50; font-weight: bold;">Description:</label>
                    <textarea name="description" id="editDescription" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; resize: vertical;" rows="3"></textarea>
                </div>
                
                <div style="display: flex; gap: 10px; justify-content: flex-end;">
                    <button type="button" onclick="closeEditModal()" style="background: #6c757d; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer;">
                        Cancel
                    </button>
                    <button type="submit" style="background: #ffc107; color: #212529; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; font-weight: bold;">
                        <i class="fas fa-save"></i> Update Department
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script src="../assets/js/main.js"></script>
    <script>
        function editDepartment(id, name, code, description) {
            document.getElementById('editId').value = id;
            document.getElementById('editName').value = name;
            document.getElementById('editCode').value = code;
            document.getElementById('editDescription').value = description;
            document.getElementById('editModal').style.display = 'block';
        }

        function closeEditModal() {
            document.getElementById('editModal').style.display = 'none';
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('editModal');
            if (event.target === modal) {
                closeEditModal();
            }
        }

        // Auto-uppercase department codes
        document.addEventListener('DOMContentLoaded', function() {
            const codeInputs = document.querySelectorAll('input[name="code"]');
            codeInputs.forEach(input => {
                input.addEventListener('input', function() {
                    this.value = this.value.toUpperCase();
                });
            });
        });
    </script>
</body>
</html>