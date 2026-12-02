<?php
require_once 'config.php';

// The ID comes from the hidden field (POST) or from the link (GET)
$id = 0;
if (isset($_POST['id']) && ctype_digit($_POST['id'])) {
    $id = (int) $_POST['id'];
} elseif (isset($_GET['id']) && ctype_digit($_GET['id'])) {
    $id = (int) $_GET['id'];
}

$record = false;
if ($id > 0) {
    $stmt = $pdo->prepare('SELECT id, student_number, student_name, course_name, semester, status FROM enrollments WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $record = $stmt->fetch();
}

$errors = [];
$student_number = '';
$student_name = '';
$course_name = '';
$semester = '';
$status = '';
if ($record) {
    $student_number = $record['student_number'];
    $student_name = $record['student_name'];
    $course_name = $record['course_name'];
    $semester = $record['semester'];
    $status = $record['status'];
}

if ($record && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $student_number = trim($_POST['student_number']);
    $student_name = trim($_POST['student_name']);
    $course_name = trim($_POST['course_name']);
    $semester = trim($_POST['semester']);
    $status = trim($_POST['status']);

    if ($student_number == '' || strlen($student_number) > 30) {
        $errors[] = 'Student Number is required (maximum 30 characters).';
    }
    if ($student_name == '' || strlen($student_name) > 100) {
        $errors[] = 'Student Name is required (maximum 100 characters).';
    }
    if ($course_name == '' || strlen($course_name) > 100) {
        $errors[] = 'Course Name is required (maximum 100 characters).';
    }
    if ($semester == '' || strlen($semester) > 50) {
        $errors[] = 'Semester is required (maximum 50 characters).';
    }
    if (!in_array($status, ['Enrolled', 'Dropped'], true)) {
        $errors[] = 'Status must be Enrolled or Dropped.';
    }

    if (count($errors) == 0) {
        $stmt = $pdo->prepare('UPDATE enrollments SET student_number = :student_number, student_name = :student_name, course_name = :course_name, semester = :semester, status = :status WHERE id = :id');
        $stmt->execute([':student_number' => $student_number, ':student_name' => $student_name, ':course_name' => $course_name, ':semester' => $semester, ':status' => $status, ':id' => $id]);
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Enrollment</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Edit Enrollment</h1>

    <?php if (!$record) { ?>
        <p>Record not found</p>
        <p><a href="index.php">Back</a></p>
    <?php } else { ?>
        <?php if (count($errors) > 0) { ?>
            <ul>
                <?php foreach ($errors as $error) { ?>
                    <li><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></li>
                <?php } ?>
            </ul>
        <?php } ?>
        <form method="post" action="edit.php" novalidate>
            <input type="hidden" name="id" value="<?php echo (int) $record['id']; ?>">
            <p>
                <label>Student Number:
                    <input type="text" name="student_number" maxlength="30" required value="<?php echo htmlspecialchars($student_number, ENT_QUOTES, 'UTF-8'); ?>">
                </label>
            </p>
            <p>
                <label>Student Name:
                    <input type="text" name="student_name" maxlength="100" required value="<?php echo htmlspecialchars($student_name, ENT_QUOTES, 'UTF-8'); ?>">
                </label>
            </p>
            <p>
                <label>Course Name:
                    <input type="text" name="course_name" maxlength="100" required value="<?php echo htmlspecialchars($course_name, ENT_QUOTES, 'UTF-8'); ?>">
                </label>
            </p>
            <p>
                <label>Semester:
                    <input type="text" name="semester" maxlength="50" required value="<?php echo htmlspecialchars($semester, ENT_QUOTES, 'UTF-8'); ?>">
                </label>
            </p>
            <p>
                <label>Status:
                    <select name="status" required>
                        <option value="">-- Select --</option>
                        <option value="Enrolled" <?php if ($status == 'Enrolled') echo 'selected'; ?>>Enrolled</option>
                        <option value="Dropped" <?php if ($status == 'Dropped') echo 'selected'; ?>>Dropped</option>
                    </select>
                </label>
            </p>
            <p><button type="submit">Update</button> <a href="index.php">Cancel</a></p>
        </form>
    <?php } ?>
</body>
</html>
