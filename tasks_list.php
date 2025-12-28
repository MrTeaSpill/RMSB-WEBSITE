<?php
session_start();
require_once("config.php");

/* Security check */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'staff') {
    header("Location: login.php");
    exit();
}

$staff_id = $_SESSION['user_id'];

/* Handle marking tasks completed */
if (isset($_POST['mark_completed']) && !empty($_POST['task_ids'])) {
    foreach ($_POST['task_ids'] as $task_id) {
        $stmt = $conn->prepare("UPDATE tasks SET status='completed', completed_at=NOW() WHERE id=? AND assigned_to=?");
        $stmt->bind_param("ii", $task_id, $staff_id);
        $stmt->execute();
        $stmt->close();
    }
    header("Location: tasks_list.php"); // refresh page
    exit();
}

/* Fetch all pending tasks for this staff */
$sql = "SELECT id, title, description, file_path, created_at, due_date, status
        FROM tasks
        WHERE assigned_to = ? AND status = 'pending'
        ORDER BY due_date ASC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $staff_id);
$stmt->execute();
$tasks_result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Tasks</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="d-flex">

    <?php include('sidebar.php'); ?>

    <div class="content-wrapper">
        <h1 class="welcome-header">
            My Tasks
        </h1>

        <form method="post">
            <div class="table-container">
                <table class="styled-table">
                    <thead>
                        <tr>
                            <th>Select</th>
                            <th>Title</th>
                            <th>Description</th>
                            <th>File</th>
                            <th>Date Assigned</th>
                            <th>Due Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($tasks_result->num_rows > 0): ?>
                            <?php while ($task = $tasks_result->fetch_assoc()): ?>
                                <tr>
                                    <td>
                                        <input type="checkbox" name="task_ids[]" value="<?php echo $task['id']; ?>">
                                    </td>
                                    <td><?php echo htmlspecialchars($task['title']); ?></td>
                                    <td><?php echo nl2br(htmlspecialchars($task['description'])); ?></td>
                                    <td>
                                        <?php if ($task['file_path']): ?>
                                            <a href="<?php echo htmlspecialchars($task['file_path']); ?>" target="_blank">View File</a>
                                        <?php else: ?>
                                            N/A
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo date("M d, Y", strtotime($task['created_at'])); ?></td>
                                    <td><?php echo $task['due_date'] ? date("M d, Y", strtotime($task['due_date'])) : "N/A"; ?></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" style="text-align:center; padding:20px; color:#888;">
                                    No pending tasks.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <?php if ($tasks_result->num_rows > 0): ?>
                <button type="submit" name="mark_completed" class="btn-confirm">
                    Mark Selected as Completed
                </button>
            <?php endif; ?>
        </form>
    </div>
</div>

</body>
</html>
