<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/classes/Student.php';
require_once __DIR__ . '/classes/Attendance.php';

// Ensure PDO is initialized
if (!isset($pdo) || !$pdo instanceof PDO) {
    die('Database connection failed: $pdo is not initialized.');
}

$student = new Student($pdo);
$attendance = new Attendance($pdo);

$action = $_GET['action'] ?? 'list';
$type = $_GET['type'] ?? 'student';

$message = '';

// Handle POST actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($type === 'student') {
        if (isset($_POST['create_student'])) {
            if ($student->createStudent($_POST['name'], $_POST['email'], $_POST['phone'], $_POST['course'])) {
                $message = 'Student created successfully!';
            } else {
                $message = 'Error creating student!';
            }
        } elseif (isset($_POST['update_student'])) {
            if ($student->updateStudent((int)$_POST['id'], $_POST['name'], $_POST['email'], $_POST['phone'], $_POST['course'])) {
                $message = 'Student updated successfully!';
            } else {
                $message = 'Error updating student!';
            }
        }
    } elseif ($type === 'attendance') {
        if (isset($_POST['create_attendance'])) {
            if ($attendance->createAttendance((int)$_POST['student_id'], $_POST['date'], $_POST['status'])) {
                $message = 'Attendance recorded successfully!';
            } else {
                $message = 'Error recording attendance!';
            }
        } elseif (isset($_POST['update_attendance'])) {
            if ($attendance->updateAttendance((int)$_POST['id'], (int)$_POST['student_id'], $_POST['date'], $_POST['status'])) {
                $message = 'Attendance updated successfully!';
            } else {
                $message = 'Error updating attendance!';
            }
        }
    }
}

// Handle deletes
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    if ($type === 'student') {
        $message = $student->delete($id) ? 'Student deleted successfully!' : 'Error deleting student!';
    } elseif ($type === 'attendance') {
        $message = $attendance->delete($id) ? 'Attendance deleted successfully!' : 'Error deleting attendance!';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>School Management System</title>
    <link rel="stylesheet" href="css/styles.css"><!-- fixed path -->
</head>
<body>
    <div class="container">
        <header>
            <h1>School Management System</h1>
            <nav>
                <a href="?type=student" class="<?php echo $type === 'student' ? 'active' : ''; ?>">Students</a>
                <a href="?type=attendance" class="<?php echo $type === 'attendance' ? 'active' : ''; ?>">Attendance</a>
            </nav>
        </header>

        <?php if ($message): ?>
            <div class="message"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <main>
            <?php if ($type === 'student'): ?>
                <?php include __DIR__ . '/templates/student_crud.php'; ?>
            <?php else: ?>
                <?php include __DIR__ . '/templates/attendance_crud.php'; ?>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>
