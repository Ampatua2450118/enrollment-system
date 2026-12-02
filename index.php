<?php
require_once 'config.php';

$stmt = $pdo->query('SELECT id, student_number, student_name, course_name, semester, status FROM enrollments ORDER BY id DESC');
$records = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enrollment Information System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Enrollment Information System</h1>

    <p><a class="btn" href="create.php">Add New</a></p>

    <?php if (count($records) == 0) { ?>
        <p>No records found.</p>
    <?php } else { ?>
        <table>
            <tr>
                <th>ID</th>
                <th>Student Number</th>
                <th>Student Name</th>
                <th>Course Name</th>
                <th>Semester</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
            <?php foreach ($records as $record) { ?>
            <tr>
                <td><?php echo htmlspecialchars($record['id'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars($record['student_number'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars($record['student_name'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars($record['course_name'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars($record['semester'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars($record['status'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td>
                    <a href="view.php?id=<?php echo (int) $record['id']; ?>">View</a> |
                    <a href="edit.php?id=<?php echo (int) $record['id']; ?>">Edit</a> |
                    <a href="delete.php?id=<?php echo (int) $record['id']; ?>">Delete</a>
                </td>
            </tr>
            <?php } ?>
        </table>
    <?php } ?>
</body>
</html>
