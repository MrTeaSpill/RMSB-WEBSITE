<?php
session_start();
require_once("config.php");

/* Security check */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'director') {
    header("Location: login.php");
    exit();
}

$director_id = $_SESSION['user_id'];

/* Fetch tasks created by director */
$sql = "SELECT 
            t.id,
            t.title,
            t.status,
            t.due_date,
            u.name AS assigned_name
        FROM tasks t
        LEFT JOIN users u ON t.assigned_to = u.id
        WHERE t.created_by = ?
        ORDER BY t.due_date ASC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $director_id);
$stmt->execute();
$result = $stmt->get_result();
$row = 1;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Director Task List</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="d-flex">

    <?php include('sidebar.php'); ?>

    <div class="content-wrapper">
        <h1 class="welcome-header">Task List</h1>

        <!-- Add Task Button -->
        <a href="assign_task.php" class="menu-btn" style="margin-bottom:20px; display:inline-block;">
            + Add New Task
        </a>

        <div class="table-container">
            <table class="styled-table">
                <thead>
                    <tr>
                        <th>NO.</th>
                        <th>TITLE</th>
                        <th>ASSIGNED TO</th>
                        <th>DUE DATE</th>
                        <th>STATUS</th>
                        <th>ACTIONS</th>
                    </tr>
                </thead>
                <tbody>

                <?php if ($result->num_rows > 0): ?>
                    <?php while ($t = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $row++; ?></td>
                            <td><?php echo htmlspecialchars($t['title']); ?></td>
                            <td><?php echo htmlspecialchars($t['assigned_name'] ?? 'Unassigned'); ?></td>
                            <td>
                                <?php echo $t['due_date']
                                    ? date("M d, Y", strtotime($t['due_date']))
                                    : '<span style="color:#999;">None</span>'; ?>
                            </td>
                            <td>
                                <span class="<?php echo ($t['status'] === 'completed') ? 'status-completed' : 'status-pending'; ?>">
                                    <?php echo ucfirst($t['status']); ?>
                                </span>
                            </td>
                            <td>
                                <div class="task-actions">
                                    <a href="edit_task.php?id=<?php echo $t['id']; ?>" 
                                       class="task-btn edit">
                                       Edit
                                    </a>

                                    <a href="delete_task.php?id=<?php echo $t['id']; ?>" 
                                       class="task-btn delete"
                                       onclick="return confirm('Are you sure you want to delete this task?');">
                                       Delete
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="text-align:center; padding:30px; color:#888;">
                            No tasks found.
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
