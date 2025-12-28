<?php
session_start();
require_once("config.php");

/* Security check */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

/* Handle marking tasks completed */
if (isset($_POST['mark_completed']) && !empty($_POST['task_ids'])) {
    foreach ($_POST['task_ids'] as $task_id) {
        $stmt = $conn->prepare(
            "UPDATE tasks 
             SET status='completed', completed_at=NOW() 
             WHERE id=?"
        );
        $stmt->bind_param("i", $task_id);
        $stmt->execute();
        $stmt->close();
    }
    header("Location: admin_task.php");
    exit();
}

/* Fetch ACTIVE tasks */
$active_sql = "
    SELECT 
        t.id, t.title, t.description, t.file_path,
        t.created_at, t.due_date,
        u.name AS assigned_name
    FROM tasks t
    LEFT JOIN users u ON t.assigned_to = u.id
    WHERE t.status != 'completed'
      AND t.created_by = (SELECT id FROM users WHERE role='director' LIMIT 1)
    ORDER BY t.due_date ASC
";
$active_tasks = $conn->query($active_sql);

/* Fetch COMPLETED tasks */
$completed_sql = "
    SELECT 
        t.title, t.description, t.file_path,
        t.completed_at,
        u.name AS assigned_name
    FROM tasks t
    LEFT JOIN users u ON t.assigned_to = u.id
    WHERE t.status = 'completed'
      AND t.created_by = (SELECT id FROM users WHERE role='director' LIMIT 1)
    ORDER BY t.completed_at DESC
";
$completed_tasks = $conn->query($completed_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tasks Assigned by Director</title>
    <link rel="stylesheet" href="style.css">

    <style>
        .btn-complete {
            background-color: #2f6f79;
            color: #fff;
            padding: 12px 26px;
            border: none;
            border-radius: 6px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 20px;
        }

        .file-link {
            color: #1976d2;
            text-decoration: none;
            font-weight: 500;
        }

        .file-link:hover {
            text-decoration: underline;
        }

        .completed-title {
            margin-top: 50px;
            color: #2f6f79;
        }
    </style>
</head>
<body>

<div class="d-flex">
<?php include('sidebar.php'); ?>

<div class="content-wrapper">
<h1 class="welcome-header">Tasks Assigned by Director</h1>

<form method="post">

<!-- ACTIVE TASKS TABLE -->
<div class="table-container">
<table class="styled-table">
<thead>
<tr>
    <th>Select</th>
    <th>Title</th>
    <th>Description</th>
    <th>File</th>
    <th>Assigned To</th>
    <th>Date Assigned</th>
    <th>Due Date</th>
</tr>
</thead>
<tbody>

<?php if ($active_tasks->num_rows > 0): ?>
<?php while ($task = $active_tasks->fetch_assoc()): ?>
<tr>
    <td>
        <input type="checkbox" name="task_ids[]" value="<?php echo $task['id']; ?>">
    </td>

    <td><?php echo htmlspecialchars($task['title']); ?></td>
    <td><?php echo nl2br(htmlspecialchars($task['description'])); ?></td>

    <td>
        <?php if ($task['file_path']): ?>
            <a class="file-link" target="_blank"
               href="<?php echo htmlspecialchars($task['file_path']); ?>">
                <?php echo htmlspecialchars(basename($task['file_path'])); ?>
            </a>
        <?php else: ?>
            <span style="color:#999;">N/A</span>
        <?php endif; ?>
    </td>

    <td><?php echo htmlspecialchars($task['assigned_name']); ?></td>
    <td><?php echo date("M d, Y", strtotime($task['created_at'])); ?></td>
    <td>
        <?php echo $task['due_date']
            ? date("M d, Y", strtotime($task['due_date']))
            : "<span style='color:#999;'>N/A</span>"; ?>
    </td>
</tr>
<?php endwhile; ?>
<?php else: ?>
<tr>
    <td colspan="7" style="text-align:center; padding:20px; color:#888;">
        No active tasks.
    </td>
</tr>
<?php endif; ?>

</tbody>
</table>
</div>

<?php if ($active_tasks->num_rows > 0): ?>
<button type="submit"
        name="mark_completed"
        class="btn-complete"
        onclick="return confirm('Mark selected tasks as completed?');">
    Mark Selected as Completed
</button>
<?php endif; ?>

</form>

<!-- COMPLETED TASKS TABLE -->
<h2 class="completed-title">Completed Tasks</h2>

<div class="table-container">
<table class="styled-table">
<thead>
<tr>
    <th>Title</th>
    <th>Description</th>
    <th>File</th>
    <th>Assigned To</th>
    <th>Date Completed</th>
</tr>
</thead>
<tbody>

<?php if ($completed_tasks->num_rows > 0): ?>
<?php while ($task = $completed_tasks->fetch_assoc()): ?>
<tr>
    <td><?php echo htmlspecialchars($task['title']); ?></td>
    <td><?php echo nl2br(htmlspecialchars($task['description'])); ?></td>

    <td>
        <?php if ($task['file_path']): ?>
            <a class="file-link" target="_blank"
               href="<?php echo htmlspecialchars($task['file_path']); ?>">
                <?php echo htmlspecialchars(basename($task['file_path'])); ?>
            </a>
        <?php else: ?>
            <span style="color:#999;">N/A</span>
        <?php endif; ?>
    </td>

    <td><?php echo htmlspecialchars($task['assigned_name']); ?></td>
    <td><?php echo date("M d, Y", strtotime($task['completed_at'])); ?></td>
</tr>
<?php endwhile; ?>
<?php else: ?>
<tr>
    <td colspan="5" style="text-align:center; padding:20px; color:#888;">
        No completed tasks yet.
    </td>
</tr>
<?php endif; ?>

</tbody>
</table>
</div>

</div>
</div>

</body>
</html>
